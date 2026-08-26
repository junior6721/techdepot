<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DeviceCondition extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'deposit_id',
        'ecran',
        'coque',
        'arriere',
        'dessous',
        'boutons',
        'port_charge',
        'battery_level',
        'system_password',
        'other_notes',
    ];

    public $timestamps = true;

    public function deposit(): BelongsTo
    {
        return $this->belongsTo(Deposit::class);
    }
}
