<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['customer_id', 'courier_id', 'item', 'pickup', 'destination', 'option', 'fee',
        'pickup_slot', 'priority', 'status', 'rating', 'delivered_at'];
    protected $casts = ['delivered_at' => 'datetime', 'pickup_slot' => 'datetime'];

    public function customer() { return $this->belongsTo(User::class, 'customer_id'); }
    public function courier()  { return $this->belongsTo(User::class, 'courier_id'); }
}
