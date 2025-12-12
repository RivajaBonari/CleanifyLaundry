<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{ 
     use HasFactory;

    protected $fillable = ['customer_id', 'address', 'note', 'ongkir', 'latitude', 'longitude', 'phone', 'midtrans_order_id', 'laundry_id', 'driver_id', 'status', 'total_price'];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function laundry()
    {
        return $this->belongsTo(User::class, 'laundry_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
