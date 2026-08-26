<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DevicePhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'deposit_id',
        'file_path',
        'type',
        'caption',
    ];

    public $timestamps = true;

    public function deposit(): BelongsTo
    {
        return $this->belongsTo(Deposit::class);
    }
}
