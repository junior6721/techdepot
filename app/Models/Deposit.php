<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Deposit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'device_id', 'client_id', 'depot_number', 'status',
        'date_reception', 'etat_reception', 'probleme_declare', 'accessoires',
        'diagnostic_notes', 'repair_notes', 'estimated_cost', 'final_cost',
        'payment_status', 'quotation_status',
    ];

    protected $casts = [
        'accessoires' => 'array',
        'date_reception' => 'date',
        'estimated_cost' => 'decimal:2',
        'final_cost' => 'decimal:2',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function device(): BelongsTo { return $this->belongsTo(Device::class); }
    public function diagnostics(): HasMany { return $this->hasMany(Diagnostic::class); }
    public function quotes(): HasMany { return $this->hasMany(Quote::class); }
    public function repairs(): HasMany { return $this->hasMany(Repair::class); }
    public function restitution(): HasOne { return $this->hasOne(Restitution::class); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }
    public function statusHistories(): HasMany { return $this->hasMany(StatusHistory::class); }
    public function deviceCondition(): HasOne { return $this->hasOne(DeviceCondition::class); }
    public function depositAccessories(): HasMany { return $this->hasMany(DepositAccessory::class); }
    public function documents(): HasMany { return $this->hasMany(Document::class); }
    public function photos(): HasMany { return $this->hasMany(DevicePhoto::class); }
    public function signature(): HasOne { return $this->hasOne(Signature::class); }

    public function getCompletionPercentageAttribute(): int
    {
        if ($this->status === 'restitue') return 100;
        $steps = ['depose','a_diagnostiquer','diagnostic','en_reparation','pret_a_recuperer','reparation_terminee','restitution_en_cours','restitue'];
        $index = array_search($this->status, $steps);
        return $index !== false ? (int)(($index + 1) / count($steps) * 100) : 0;
    }

    public function getStatusLabelAttribute(): string
    {
        return \App\Enums\DepositStatus::tryFrom($this->status)?->label() ?? $this->status;
    }
}
