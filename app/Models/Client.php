<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Client extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'phone', 'email', 'address', 'notes'];

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(Deposit::class);
    }
}
