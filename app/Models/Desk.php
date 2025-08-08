<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Desk extends Model
{
    protected $fillable = [
        'desk_number',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
     public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
