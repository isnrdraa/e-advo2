<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    protected $fillable = [
        'report_number',
        'title',
        'content_html',
        'content_json',
        'creator_user_id',
        'is_anonymous',
        'status',
        'current_pic_user_id',
        'rejection_reason',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'content_json' => 'array',
            'is_anonymous' => 'boolean',
            'closed_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_user_id');
    }

    public function currentPic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'current_pic_user_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ReportAttachment::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ReportMessage::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(ReportEvent::class);
    }

    public function isClosed(): bool
    {
        return in_array($this->status, ['selesai', 'ditolak'], true);
    }
}
