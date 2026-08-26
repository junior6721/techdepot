<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlatformNotification extends Model
{
    protected $fillable = [
        'sender_id',
        'user_id',
        'is_broadcast',
        'title',
        'message',
        'type',
        'is_read',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('user_id', $userId)->orWhere('is_broadcast', true);
        });
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function typeIcon(): string
    {
        return match ($this->type) {
            'warning' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z',
            'success' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
            'urgent' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            default => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        };
    }

    public function typeColor(): string
    {
        return match ($this->type) {
            'warning' => 'text-amber-500 bg-amber-50',
            'success' => 'text-emerald-500 bg-emerald-50',
            'urgent' => 'text-red-500 bg-red-50',
            default => 'text-blue-500 bg-blue-50',
        };
    }
}
