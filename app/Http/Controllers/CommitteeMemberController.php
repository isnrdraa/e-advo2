<?php

namespace App\Http\Controllers;

use App\Models\AdvocacyCommitteeMember;
use App\Models\Report;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommitteeMemberController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', AdvocacyCommitteeMember::class);

        $members = AdvocacyCommitteeMember::query()
            ->with('user.roles')
            ->when($request->filled('type'), fn ($query) => $query->where('member_type', $request->string('type')))
            ->orderByRaw("CASE WHEN member_type = 'chair' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        $activeCounts = Report::query()
            ->whereIn('status', ['baru', 'diproses'])
            ->whereNotNull('current_pic_user_id')
            ->selectRaw('current_pic_user_id, COUNT(*) as total')
            ->groupBy('current_pic_user_id')
            ->pluck('total', 'current_pic_user_id');

        return view('committee-members.index', [
            'members' => $members,
            'activeCounts' => $activeCounts,
        ]);
    }

    public function searchUser(Request $request): JsonResponse
    {
        $this->authorize('create', AdvocacyCommitteeMember::class);

        $request->validate(['q' => ['required', 'string', 'min:2']]);

        $superadminRoleId = Role::query()->where('code', 'superadmin')->value('id');

        $existingUserIds = AdvocacyCommitteeMember::query()->pluck('user_id');

        $users = User::query()
            ->where('is_active', true)
            ->whereNotIn('id', $existingUserIds)
            ->when($superadminRoleId, function ($query) use ($superadminRoleId) {
                $query->whereDoesntHave('roles', fn ($q) => $q->where('roles.id', $superadminRoleId));
            })
            ->where(function ($query) use ($request) {
                $q = $request->string('q')->trim();
                $query->where('nim', 'like', "%{$q}%")
                    ->orWhere('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            })
            ->limit(10)
            ->get(['id', 'nim', 'name', 'email']);

        return response()->json($users);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', AdvocacyCommitteeMember::class);

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'member_type' => ['required', Rule::in(['pic'])],
        ]);

        $targetUser = User::findOrFail($validated['user_id']);

        if ($targetUser->isSuperadmin()) {
            return back()->withErrors(['user_id' => 'Superadmin tidak dapat ditambahkan sebagai pengurus.']);
        }

        $member = AdvocacyCommitteeMember::query()->updateOrCreate(
            [
                'user_id' => $validated['user_id'],
                'member_type' => $validated['member_type'],
            ],
            [
                'is_active' => true,
                'appointed_at' => now(),
                'ended_at' => null,
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
            ],
        );

        $role = Role::query()->where('code', $validated['member_type'])->first();

        if ($role) {
            $member->user->roles()->syncWithoutDetaching([$role->id]);
        }

        $member->user->roles()->syncWithoutDetaching(
            Role::query()->where('code', 'student')->pluck('id')->all()
        );

        return back()->with('status', 'Pengurus komisi berhasil disimpan.');
    }

    public function update(Request $request, AdvocacyCommitteeMember $committeeMember): RedirectResponse
    {
        $this->authorize('update', $committeeMember);

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        if (! $validated['is_active'] && $committeeMember->member_type === 'chair' && $committeeMember->user_id === $request->user()->id) {
            return back()->withErrors([
                'committee' => 'Anda tidak dapat menonaktifkan diri sendiri sebagai ketua.',
            ]);
        }

        if (! $validated['is_active']
            && $committeeMember->member_type === 'pic'
            && Report::query()
                ->where('current_pic_user_id', $committeeMember->user_id)
                ->whereIn('status', ['baru', 'diproses'])
                ->exists()) {
            return back()->withErrors([
                'committee' => 'PIC masih memegang laporan aktif. Reassign seluruh laporan terlebih dahulu.',
            ]);
        }

        $committeeMember->update([
            'is_active' => (bool) $validated['is_active'],
            'ended_at' => $validated['is_active'] ? null : now(),
            'updated_by' => $request->user()->id,
        ]);

        return back()->with('status', 'Status pengurus berhasil diperbarui.');
    }
}
