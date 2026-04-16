<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportMessage extends Model
{
    protected $fillable = [
        'report_id',
        'sender_user_id',
        'message_html',
        'message_json',
    ];

    protected function casts(): array
    {
        return [
            'message_json' => 'array',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_user_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ReportMessageAttachment::class);
    }
}
