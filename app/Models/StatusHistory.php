<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StatusHistory extends Model
{
    use HasFactory;

    protected $table = 'status_history';

    protected $fillable = [
        'deposit_id',
        'from_status',
        'to_status',
        'notes',
        'changed_by',
    ];

    protected $casts = [];

    public $timestamps = true;

    public function deposit(): BelongsTo
    {
        return $this->belongsTo(Deposit::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
