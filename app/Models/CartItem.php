<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'user_id',
        'service_id',
        'quantity'
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
