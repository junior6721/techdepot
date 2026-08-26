<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan_name',
        'amount',
        'currency',
        'duration_days',
        'starts_at',
        'ends_at',
        'status',
        'fedapay_transaction_id',
        'fedapay_reference',
    ];

    protected $casts = [
        'amount' => 'integer',
        'duration_days' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public $timestamps = true;

    /** Relations */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SubscriptionPayment::class);
    }

    /** Méthodes utiles */
    public function isActive(): bool
    {
        return $this->status === 'active' && $this->ends_at && $this->ends_at->isFuture();
    }

    public function isExpiringSoon(): bool
    {
        if (!$this->isActive()) return false;
        return $this->ends_at->diffInDays(now()) <= config('subscription.expiring_soon_days', 30);
    }

    public function daysRemaining(): int
    {
        if (!$this->ends_at || $this->ends_at->isPast()) return 0;
        return (int) now()->diffInDays($this->ends_at);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'active' => $this->isExpiringSoon() ? 'Expire bientôt' : 'Actif',
            'pending' => 'En attente',
            'expired' => 'Expiré',
            'cancelled' => 'Annulé',
            'failed' => 'Échoué',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        if ($this->status === 'active' && !$this->isExpiringSoon()) return 'green';
        if ($this->status === 'active' && $this->isExpiringSoon()) return 'yellow';
        if ($this->status === 'pending') return 'blue';
        return 'red';
    }
}