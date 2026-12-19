<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'phone', 'vehicle_type', 'kwh_rate', 'reminder_hour', 'avatar'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function orders()     { return $this->hasMany(Order::class, 'customer_id'); }
    public function deliveries() { return $this->hasMany(Order::class, 'courier_id'); }
    public function expenses()   { return $this->hasMany(Expense::class, 'courier_id'); }

    public function doneCount(): int
    {
        return $this->orders()->where('status', 'delivered')->count();
    }

    // Tier loyalitas customer: makin sering memakai jasa, makin tinggi prioritas antar.
    public static function tierFor(int $done): array
    {
        if ($done >= 15) return ['name' => 'Gold', 'level' => 3, 'next' => null];
        if ($done >= 5)  return ['name' => 'Silver', 'level' => 2, 'next' => 15];
        return ['name' => 'Bronze', 'level' => 1, 'next' => 5];
    }
}
