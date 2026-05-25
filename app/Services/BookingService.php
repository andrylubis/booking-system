<?php

namespace App\Services;

use App\Models\RoomBooking;
use App\Models\VehicleBooking;
use Exception;
use Illuminate\Support\Str;

class BookingService
{
    /**
     * Check if a room is available for the given time slot.
     */
    public function checkRoomAvailability($roomId, $startDatetime, $endDatetime, $excludeBookingId = null): bool
    {
        $query = RoomBooking::where('room_id', $roomId)
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) use ($startDatetime, $endDatetime) {
                $q->whereBetween('start_datetime', [$startDatetime, $endDatetime])
                  ->orWhereBetween('end_datetime', [$startDatetime, $endDatetime])
                  ->orWhere(function ($q2) use ($startDatetime, $endDatetime) {
                      $q2->where('start_datetime', '<=', $startDatetime)
                         ->where('end_datetime', '>=', $endDatetime);
                  });
            });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return !$query->exists();
    }

    /**
     * Generate unique booking code.
     */
    public function generateBookingCode($prefix = 'RB-'): string
    {
        do {
            $code = $prefix . strtoupper(Str::random(6));
        } while (RoomBooking::where('booking_code', $code)->exists() || VehicleBooking::where('id', $code)->exists());

        return $code;
    }

    public function checkVehicleAvailability($vehicleId, $startDatetime, $endDatetime, $excludeBookingId = null): bool
    {
        $query = VehicleBooking::where('vehicle_id', $vehicleId)
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) use ($startDatetime, $endDatetime) {
                $q->whereBetween('start_datetime', [$startDatetime, $endDatetime])
                  ->orWhereBetween('end_datetime', [$startDatetime, $endDatetime])
                  ->orWhere(function ($q2) use ($startDatetime, $endDatetime) {
                      $q2->where('start_datetime', '<=', $startDatetime)
                         ->where('end_datetime', '>=', $endDatetime);
                  });
            });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return !$query->exists();
    }
}
