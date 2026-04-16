<?php

namespace App\Policies;

use App\Models\AdvocacyCommitteeMember;
use App\Models\User;

class AdvocacyCommitteeMemberPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->isSuperadmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isChair();
    }

    public function create(User $user): bool
    {
        return $user->isChair();
    }

    public function update(User $user, AdvocacyCommitteeMember $committeeMember): bool
    {
        return $user->isChair();
    }
}
