<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laundry extends Model
{
    use HasFactory;

    protected $fillable = ['mitra_id', 'laundry_name', 'address', 'city', 'contact_number'];

    public function mitra()
    {
        return $this->belongsTo(User::class, 'mitra_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
