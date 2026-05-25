<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'name',
        'status',
    ];

    public function bookings()
    {
        return $this->hasMany(RoomBooking::class);
    }
}
