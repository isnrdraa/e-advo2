<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nim', 'name', 'email', 'password', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles')->withTimestamps();
    }

    public function committeeMemberships(): HasMany
    {
        return $this->hasMany(AdvocacyCommitteeMember::class);
    }

    public function activeCommitteeMembership(): HasOne
    {
        return $this->hasOne(AdvocacyCommitteeMember::class)->where('is_active', true);
    }

    public function createdReports(): HasMany
    {
        return $this->hasMany(Report::class, 'creator_user_id');
    }

    public function assignedReports(): HasMany
    {
        return $this->hasMany(Report::class, 'current_pic_user_id');
    }

    public function reportMessages(): HasMany
    {
        return $this->hasMany(ReportMessage::class, 'sender_user_id');
    }

    public function reportEvents(): HasMany
    {
        return $this->hasMany(ReportEvent::class, 'actor_user_id');
    }

    public function notificationsFeed(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function hasRole(string $code): bool
    {
        return $this->roles()->where('code', $code)->exists();
    }

    public function isChair(): bool
    {
        if ($this->isSuperadmin()) {
            return true;
        }

        return $this->hasRole('chair')
            && $this->committeeMemberships()
                ->where('member_type', 'chair')
                ->where('is_active', true)
                ->exists();
    }

    public function isActivePic(): bool
    {
        if ($this->isSuperadmin()) {
            return true;
        }

        return $this->hasRole('pic')
            && $this->committeeMemberships()
                ->where('member_type', 'pic')
                ->where('is_active', true)
                ->exists();
    }

    public function isSuperadmin(): bool
    {
        return $this->hasRole('superadmin');
    }

    public function canViewReport(Report $report): bool
    {
        if ($this->isSuperadmin() || $this->isChair()) {
            return true;
        }

        if ($report->creator_user_id === $this->id) {
            return true;
        }

        return $report->current_pic_user_id === $this->id;
    }

    public function canUpdateReportStatus(Report $report): bool
    {
        return $this->isSuperadmin() || $this->isChair() || $report->current_pic_user_id === $this->id;
    }

    public function canReplyToReport(Report $report): bool
    {
        if (in_array($report->status, ['selesai', 'ditolak'], true)) {
            return false;
        }

        return $this->canViewReport($report);
    }

    public function availableRoleCodes(): Collection
    {
        return $this->roles()->pluck('code');
    }
}
