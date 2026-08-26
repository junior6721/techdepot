<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientConfirmation extends Model
{
    use HasFactory;

    protected $fillable = [
        'deposit_id',
        'confirmed_at',
        'notes',
    ];

    protected $casts = [
        'confirmed_at' => 'datetime',
    ];

    public $timestamps = true;

    public function deposit(): BelongsTo
    {
        return $this->belongsTo(Deposit::class);
    }
}
