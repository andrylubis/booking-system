<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomBooking extends Model
{
    protected $fillable = [
        'booking_code',
        'room_id',
        'user_id',
        'booking_date',
        'start_datetime',
        'end_datetime',
        'participant_count',
        'purpose',
        'status',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
