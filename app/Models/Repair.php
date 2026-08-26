<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Repair extends Model
{
    use HasFactory;

    protected $fillable = [
        'deposit_id',
        'notes',
        'start_date',
        'end_date',
        'status',
        'priority',
        'due_date',
        'quality_check',
        'technician_id',
        'parts_used',
    ];

    protected $casts = [
        'quality_check' => 'array',
    ];

    public function deposit(): BelongsTo
    {
        return $this->belongsTo(Deposit::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function interventions(): HasMany
    {
        return $this->hasMany(Intervention::class);
    }

    public function repairPhotos(): HasMany
    {
        return $this->hasMany(RepairPhoto::class);
    }

    public function technicalNotes(): HasMany
    {
        return $this->hasMany(TechnicalNote::class);
    }
}
