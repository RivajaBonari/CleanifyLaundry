<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Driver extends Authenticatable
{
    use Notifiable;
    protected $table = 'drivers';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'plate',
        'photo',
        'sim',
        'stnk',
        'ktp',
        'status',
        'password',
        'latitude',
        'longitude',
        'is_online',
        'current_order_id',
    ];

    protected $hidden = [
        'password',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }
    public function currentOrder()
    {
        return $this->belongsTo(Order::class, 'current_order_id');
    }
}
