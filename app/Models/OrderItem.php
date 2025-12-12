<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'item_name',
        'quantity',
        'price',
        'jumlah_kg',
        'catatan'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
