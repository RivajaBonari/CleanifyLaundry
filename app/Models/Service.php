<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'image',
        'description',
        'price'
    ];

    // RELASI → “Satu layanan dimiliki oleh satu mitra”
    public function mitra()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function laundry()
    {
        return $this->belongsTo(Laundry::class);
    }
}
