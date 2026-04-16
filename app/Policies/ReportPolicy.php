<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->isSuperadmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Report $report): bool
    {
        return $user->canViewReport($report);
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function reply(User $user, Report $report): bool
    {
        return $user->canReplyToReport($report);
    }

    public function updateStatus(User $user, Report $report): bool
    {
        return $user->canUpdateReportStatus($report);
    }

    public function assign(User $user, Report $report): bool
    {
        return $user->isChair() && $this->view($user, $report);
    }
}
