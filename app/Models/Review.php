<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['user_id', 'customer_id', 'rating', 'comment', 'photo'];

    public function user()        // laundry
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function customer()    // pelanggan yg memberi ulasan
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}
