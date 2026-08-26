<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Diagnostic extends Model
{
    use HasFactory;
    protected $fillable = ['deposit_id', 'notes', 'technician_id', 'status'];
    public function deposit(): BelongsTo { return $this->belongsTo(Deposit::class); }
    public function technician(): BelongsTo { return $this->belongsTo(User::class, 'technician_id'); }
    public function repair(): BelongsTo { return $this->belongsTo(Repair::class); }
}
