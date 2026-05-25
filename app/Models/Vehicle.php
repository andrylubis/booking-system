<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'vehicle_name',
        'plate_number',
        'status',
    ];

    public function bookings()
    {
        return $this->hasMany(VehicleBooking::class);
    }
}
