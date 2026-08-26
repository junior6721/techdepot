<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restitution extends Model
{
    use HasFactory;
    protected $fillable = ['deposit_id', 'notes', 'restitution_date', 'returned_by'];
    public function deposit() { return $this->belongsTo(Deposit::class); }
    public function returnedBy() { return $this->belongsTo(User::class, 'returned_by'); }
    public function signature()
    {
        return $this->belongsTo(Signature::class, 'deposit_id', 'deposit_id');
    }
}
