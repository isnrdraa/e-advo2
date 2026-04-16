<?php

namespace App\Http\Controllers;

use App\Models\AdvocacyCommitteeMember;
use App\Models\Notification;
use App\Models\Report;
use App\Models\ReportAttachment;
use App\Models\ReportEvent;
use App\Models\ReportMessage;
use App\Models\ReportMessageAttachment;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    /**
     * @throws AuthorizationException
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Report::class);

        $user = $request->user();

        $reports = Report::query()
            ->with(['creator', 'currentPic', 'messages'])
            ->when(! $user->isChair(), function ($query) use ($user) {
                $query->where(function ($innerQuery) use ($user) {
                    $innerQuery->where('creator_user_id', $user->id)
                        ->orWhere('current_pic_user_id', $user->id);
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('assignment'), function ($query) use ($request) {
                if ($request->string('assignment')->toString() === 'unassigned') {
                    $query->whereNull('current_pic_user_id');
                }

                if ($request->string('assignment')->toString() === 'assigned') {
                    $query->whereNotNull('current_pic_user_id');
                }
            })
            ->when($request->boolean('anonymous_only'), fn ($query) => $query->where('is_anonymous', true))
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('title', 'like', '%'.$request->string('q')->trim().'%');
            })
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('reports.index', [
            'reports' => $reports,
            'filters' => $request->only(['status', 'assignment', 'anonymous_only', 'q']),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Report::class);

        return view('reports.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Report::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content_html' => ['required', 'string'],
            'content_json' => ['nullable', 'string'],
            'is_anonymous' => ['nullable', 'boolean'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'max:5120', 'mimes:jpg,jpeg,png,pdf,doc,docx'],
        ]);

        $user = $request->user();

        $report = DB::transaction(function () use ($validated, $user, $request) {
            $report = Report::query()->create([
                'report_number' => $this->generateReportNumber(),
                'title' => $validated['title'],
                'content_html' => $validated['content_html'],
                'content_json' => $validated['content_json'] ? json_decode($validated['content_json'], true) : null,
                'creator_user_id' => $user->id,
                'is_anonymous' => (bool) ($validated['is_anonymous'] ?? false),
                'status' => 'baru',
            ]);

            $this->recordEvent($report, 'report_created', $user->id, [
                'status' => 'baru',
            ]);

            $this->storeReportAttachments($report, $request->file('attachments', []), $user->id);

            $this->notifyUsers(
                User::query()->get()->filter(fn (User $candidate) => $candidate->isChair()),
                'report_created',
                'Laporan baru masuk',
                "Laporan {$report->report_number} baru dibuat.",
                ['report_id' => $report->id],
                $user->id,
            );

            return $report;
        });

        return redirect()
            ->route('reports.show', $report)
            ->with('status', 'Laporan berhasil dibuat.');
    }

    public function show(Request $request, Report $report): View
    {
        $this->authorize('view', $report);

        $report->load([
            'creator.roles',
            'currentPic.roles',
            'attachments',
            'messages.sender.roles',
            'messages.attachments',
            'events.actor',
        ]);

        return view('reports.show', [
            'report' => $report,
            'timelineItems' => $this->timelineItems($report, $request->user()),
            'picCandidates' => $request->user()->isChair()
                ? $this->activePicCandidates($report)
                : collect(),
            'availableStatuses' => $this->availableStatusOptions($report, $request->user()),
        ]);
    }

    public function storeMessage(Request $request, Report $report): RedirectResponse
    {
        $this->authorize('reply', $report);

        $validated = $request->validate([
            'message_html' => ['required', 'string'],
            'message_json' => ['nullable', 'string'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'max:5120', 'mimes:jpg,jpeg,png,pdf,doc,docx'],
        ]);

        DB::transaction(function () use ($request, $report, $validated) {
            $message = ReportMessage::query()->create([
                'report_id' => $report->id,
                'sender_user_id' => $request->user()->id,
                'message_html' => $validated['message_html'],
                'message_json' => $validated['message_json'] ? json_decode($validated['message_json'], true) : null,
            ]);

            $this->storeMessageAttachments($message, $request->file('attachments', []), $request->user()->id);

            $this->recordEvent($report, 'reply_added', $request->user()->id, []);

            $recipients = $this->reportParticipants($report);
            $this->notifyUsers(
                $recipients,
                'reply_added',
                'Balasan baru pada laporan',
                "Ada balasan baru pada laporan {$report->report_number}.",
                ['report_id' => $report->id],
                $request->user()->id,
            );
        });

        return redirect()
            ->route('reports.show', $report)
            ->with('status', 'Balasan berhasil ditambahkan.');
    }

    public function updateStatus(Request $request, Report $report): RedirectResponse
    {
        $this->authorize('updateStatus', $report);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['baru', 'diproses', 'selesai', 'ditolak'])],
            'rejection_reason' => ['nullable', 'string'],
        ]);

        $from = $report->status;
        $to = $validated['status'];
        $allowedTransitions = [
            'baru' => ['diproses', 'ditolak'],
            'diproses' => ['selesai', 'ditolak'],
            'selesai' => [],
            'ditolak' => [],
        ];

        if (! in_array($to, $allowedTransitions[$from] ?? [], true)) {
            return back()->withErrors(['status' => 'Transisi status tidak valid.']);
        }

        if ($to === 'ditolak' && blank($validated['rejection_reason'] ?? null)) {
            return back()->withErrors(['rejection_reason' => 'Alasan penolakan wajib diisi.']);
        }

        DB::transaction(function () use ($report, $request, $from, $to, $validated) {
            $report->update([
                'status' => $to,
                'rejection_reason' => $to === 'ditolak' ? $validated['rejection_reason'] : null,
                'closed_at' => in_array($to, ['selesai', 'ditolak'], true) ? now() : null,
            ]);

            $this->recordEvent($report, 'status_changed', $request->user()->id, [
                'from' => $from,
                'to' => $to,
            ]);

            if ($to === 'ditolak') {
                $this->recordEvent($report, 'report_rejected', $request->user()->id, [
                    'reason' => $validated['rejection_reason'],
                ]);
            }

            if ($to === 'selesai') {
                $this->recordEvent($report, 'report_closed', $request->user()->id, [
                    'status' => $to,
                ]);
            }

            $this->notifyUsers(
                $this->reportParticipants($report),
                'status_changed',
                'Status laporan berubah',
                "Status laporan {$report->report_number} berubah menjadi {$to}.",
                ['report_id' => $report->id, 'status' => $to],
                $request->user()->id,
            );
        });

        return redirect()
            ->route('reports.show', $report)
            ->with('status', 'Status laporan berhasil diperbarui.');
    }

    public function updateAssignment(Request $request, Report $report): RedirectResponse
    {
        $this->authorize('assign', $report);

        $validated = $request->validate([
            'current_pic_user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $selectedPic = User::query()->findOrFail($validated['current_pic_user_id']);
        $oldPicId = $report->current_pic_user_id;

        if ($selectedPic->id === $report->creator_user_id) {
            return back()->withErrors(['current_pic_user_id' => 'PIC tidak boleh menangani laporannya sendiri.']);
        }

        $isEligiblePic = AdvocacyCommitteeMember::query()
            ->where('user_id', $selectedPic->id)
            ->where('member_type', 'pic')
            ->where('is_active', true)
            ->exists();

        if (! $isEligiblePic) {
            return back()->withErrors(['current_pic_user_id' => 'PIC yang dipilih tidak aktif di komisi advokasi.']);
        }

        DB::transaction(function () use ($report, $selectedPic, $oldPicId, $request) {
            $report->update([
                'current_pic_user_id' => $selectedPic->id,
            ]);

            $eventType = $oldPicId ? 'pic_reassigned' : 'pic_assigned';
            $this->recordEvent($report, $eventType, $request->user()->id, [
                'from_pic_id' => $oldPicId,
                'to_pic_id' => $selectedPic->id,
            ]);

            $this->notifyUsers(
                collect([$selectedPic]),
                $eventType,
                $oldPicId ? 'Anda menerima reassign laporan' : 'Anda ditugaskan sebagai PIC',
                "Laporan {$report->report_number} sekarang ditugaskan ke Anda.",
                ['report_id' => $report->id],
                $request->user()->id,
            );
        });

        return redirect()
            ->route('reports.show', $report)
            ->with('status', $oldPicId ? 'PIC berhasil diganti.' : 'PIC berhasil ditugaskan.');
    }

    public function destroyAttachment(Request $request, Report $report, ReportAttachment $attachment): RedirectResponse
    {
        $this->authorize('view', $report);

        if ($attachment->report_id !== $report->id) {
            abort(404);
        }

        if (! $this->canDeleteAttachment($request->user(), $report, $attachment->uploaded_by_user_id)) {
            abort(403);
        }

        DB::transaction(function () use ($attachment, $report, $request) {
            Storage::disk('public')->delete($attachment->file_path);
            $deletedName = $attachment->file_name;
            $attachment->delete();

            $this->recordEvent($report, 'attachment_deleted', $request->user()->id, [
                'scope' => 'report',
                'file_name' => $deletedName,
            ]);
        });

        return redirect()
            ->route('reports.show', $report)
            ->with('status', 'Lampiran laporan berhasil dihapus.');
    }

    public function destroyMessageAttachment(Request $request, Report $report, ReportMessageAttachment $attachment): RedirectResponse
    {
        $this->authorize('view', $report);

        $attachment->loadMissing('message');

        if ($attachment->message->report_id !== $report->id) {
            abort(404);
        }

        if (! $this->canDeleteAttachment($request->user(), $report, $attachment->uploaded_by_user_id)) {
            abort(403);
        }

        DB::transaction(function () use ($attachment, $report, $request) {
            Storage::disk('public')->delete($attachment->file_path);
            $deletedName = $attachment->file_name;
            $attachment->delete();

            $this->recordEvent($report, 'attachment_deleted', $request->user()->id, [
                'scope' => 'message',
                'file_name' => $deletedName,
            ]);
        });

        return redirect()
            ->route('reports.show', $report)
            ->with('status', 'Lampiran balasan berhasil dihapus.');
    }

    private function generateReportNumber(): string
    {
        $dateSegment = now()->format('Y');
        $nextSequence = str_pad((string) (Report::query()->count() + 1), 4, '0', STR_PAD_LEFT);

        return "ADV-{$dateSegment}-{$nextSequence}";
    }

    private function activePicCandidates(Report $report)
    {
        return User::query()
            ->whereKey(
                AdvocacyCommitteeMember::query()
                    ->where('member_type', 'pic')
                    ->where('is_active', true)
                    ->pluck('user_id')
            )
            ->whereKeyNot($report->creator_user_id)
            ->orderBy('name')
            ->get();
    }

    private function reportParticipants(Report $report)
    {
        return User::query()
            ->whereIn('id', array_filter([
                $report->creator_user_id,
                $report->current_pic_user_id,
            ]))
            ->get()
            ->merge(User::query()->get()->filter(fn (User $candidate) => $candidate->isChair()))
            ->unique('id')
            ->values();
    }

    private function recordEvent(Report $report, string $type, ?int $actorId, array $meta): void
    {
        ReportEvent::query()->create([
            'report_id' => $report->id,
            'event_type' => $type,
            'actor_user_id' => $actorId,
            'meta_json' => $meta,
        ]);
    }

    private function notifyUsers($users, string $type, string $title, string $body, array $payload, ?int $excludeUserId = null): void
    {
        foreach ($users as $user) {
            if ($excludeUserId && $user->id === $excludeUserId) {
                continue;
            }

            Notification::query()->create([
                'user_id' => $user->id,
                'type' => $type,
                'title' => $title,
                'body' => $body,
                'data_json' => $payload,
            ]);
        }
    }

    private function timelineItems(Report $report, User $viewer): array
    {
        $items = [
            [
                'kind' => 'report',
                'created_at' => $report->created_at,
                'actor' => $report->creator,
                'label' => $this->displayActorName($viewer, $report, $report->creator),
                'content_html' => $report->content_html,
                'attachments' => $report->attachments,
            ],
        ];

        foreach ($report->events as $event) {
            $items[] = [
                'kind' => 'event',
                'created_at' => $event->created_at,
                'actor' => $event->actor,
                'label' => $this->eventLabel($event),
                'meta' => $event->meta_json ?? [],
            ];
        }

        foreach ($report->messages as $message) {
            $items[] = [
                'kind' => 'message',
                'created_at' => $message->created_at,
                'actor' => $message->sender,
                'label' => $this->displayActorName($viewer, $report, $message->sender),
                'content_html' => $message->message_html,
                'attachments' => $message->attachments,
            ];
        }

        usort($items, fn (array $left, array $right) => $left['created_at'] <=> $right['created_at']);

        return $items;
    }

    private function displayActorName(User $viewer, Report $report, ?User $actor): string
    {
        if (! $actor) {
            return 'Sistem';
        }

        if ($report->is_anonymous && $actor->id === $report->creator_user_id && $viewer->id !== $actor->id) {
            return 'Anonim';
        }

        return $actor->name;
    }

    private function eventLabel(ReportEvent $event): string
    {
        $meta = $event->meta_json ?? [];

        return match ($event->event_type) {
            'report_created' => 'Laporan dibuat',
            'reply_added' => 'Balasan baru ditambahkan',
            'status_changed' => "Status diubah dari {$meta['from']} ke {$meta['to']}",
            'pic_assigned' => 'PIC ditugaskan ke laporan',
            'pic_reassigned' => 'PIC laporan diganti',
            'report_rejected' => 'Laporan ditolak: '.($meta['reason'] ?? '-'),
            'report_closed' => 'Laporan ditutup sebagai selesai',
            'attachment_deleted' => 'Lampiran dihapus: '.($meta['file_name'] ?? '-'),
            default => Str::headline(str_replace('_', ' ', $event->event_type)),
        };
    }

    private function availableStatusOptions(Report $report, User $user): array
    {
        if (! $user->canUpdateReportStatus($report)) {
            return [];
        }

        return match ($report->status) {
            'baru' => ['diproses', 'ditolak'],
            'diproses' => ['selesai', 'ditolak'],
            default => [],
        };
    }

    /**
     * @param  array<int, UploadedFile>  $files
     */
    private function storeReportAttachments(Report $report, array $files, int $uploaderId): void
    {
        foreach ($files as $file) {
            $path = $file->store("reports/{$report->id}", 'public');

            ReportAttachment::query()->create([
                'report_id' => $report->id,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
                'uploaded_by_user_id' => $uploaderId,
            ]);
        }
    }

    /**
     * @param  array<int, UploadedFile>  $files
     */
    private function storeMessageAttachments(ReportMessage $message, array $files, int $uploaderId): void
    {
        foreach ($files as $file) {
            $path = $file->store("reports/{$message->report_id}/messages/{$message->id}", 'public');

            ReportMessageAttachment::query()->create([
                'report_message_id' => $message->id,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
                'uploaded_by_user_id' => $uploaderId,
            ]);
        }
    }

    private function canDeleteAttachment(User $user, Report $report, int $uploaderId): bool
    {
        if ($report->isClosed()) {
            return false;
        }

        return $user->isChair() || $user->id === $uploaderId;
    }
}
