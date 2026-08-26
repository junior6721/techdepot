<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string|object|bool>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the user's full name.
     *
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return ucfirst($this->name);
    }

    /**
     * Get the user's initials.
     *
     * @return string
     */
    public function getInitialsAttribute(): ?string
    {
        $initials = '';
        $nameParts = preg_split('/\s+/', trim($this->name));
        foreach ($nameParts as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1), 'UTF-8');
        }
        return strlen($initials) >= 2 ? $initials : $this->name;
    }

    /**
     * Get the user's role.
     *
     * @return string
     */
    public function getRoleAttribute(): string
    {
        return $this->attributes['role'] ?? 'technicien';
    }

    /**
     * Check if the user has an administrative role.
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if the user is a technician.
     *
     * @return bool
     */
    public function isTechnician(): bool
    {
        return $this->role === 'technicien';
    }

    /**
     * Get the user's active subscription.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->latest('ends_at');
    }

    /**
     * Check if the user has an active subscription.
     *
     * @return bool
     */
    public function hasActiveSubscription(): bool
    {
        $sub = $this->activeSubscription()->first();
        return $sub && $sub->isActive();
    }

    /**
     * Check if the user's subscription expires soon.
     *
     * @return bool
     */
    public function isExpiringSoon(): bool
    {
        $sub = $this->activeSubscription()->first();
        return $sub && $sub->isExpiringSoon();
    }

    /**
     * Get the number of days remaining on the subscription.
     *
     * @return int
     */
    public function daysRemaining(): int
    {
        $sub = $this->activeSubscription()->first();
        return $sub ? $sub->daysRemaining() : 0;
    }

    /**
     * Get the user's deposits with optional status filtering.
     *
     * @param string|null $status
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function deposits($status = null)
    {
        $query = $this->hasMany(Deposit::class);

        if ($status) {
            $query->where('status', $status);
        }

        return $query;
    }

    /**
     * Get the user's payments through deposits.
     * Payments are linked to deposits, not directly to users.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough
     */
    public function payments()
    {
        return $this->hasManyThrough(
            Payment::class,
            Deposit::class,
            'user_id',
            'deposit_id'
        );
    }

    /**
     * Get the user's subscriptions.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Get the user's active subscription (with relationship).
     *
     * @return \App\Models\Subscription|null
     */
    public function getActiveSubscriptionObject(): ?Subscription
    {
        return $this->activeSubscription()->first();
    }

    /**
     * Scope a query to only include users with a specific role.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string|int $role
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }
}