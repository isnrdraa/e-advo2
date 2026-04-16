<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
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
        return $this->roles->contains('code', $code);
    }
}
