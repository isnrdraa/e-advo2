<?php

namespace App\Http\Controllers;

use App\Models\AdvocacyCommitteeMember;
use App\Models\Notification;
use App\Models\Report;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();
        $visibleReports = Report::query()
            ->when(! $user->isChair(), function ($query) use ($user) {
                $query->where(function ($innerQuery) use ($user) {
                    $innerQuery->where('creator_user_id', $user->id)
                        ->orWhere('current_pic_user_id', $user->id);
                });
            });

        return view('dashboard', [
            'stats' => [
                'total_reports' => (clone $visibleReports)->count(),
                'open_reports' => (clone $visibleReports)->whereIn('status', ['baru', 'diproses'])->count(),
                'closed_reports' => (clone $visibleReports)->whereIn('status', ['selesai', 'ditolak'])->count(),
                'unread_notifications' => Notification::query()->where('user_id', $user->id)->where('is_read', false)->count(),
                'active_committee_members' => $user->isChair()
                    ? AdvocacyCommitteeMember::query()->where('is_active', true)->count()
                    : null,
            ],
            'recentReports' => (clone $visibleReports)
                ->with(['creator', 'currentPic'])
                ->latest('updated_at')
                ->limit(8)
                ->get(),
            'recentNotifications' => Notification::query()
                ->where('user_id', $user->id)
                ->latest()
                ->limit(6)
                ->get(),
        ]);
    }
}
