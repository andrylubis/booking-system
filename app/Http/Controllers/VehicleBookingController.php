<?php

namespace App\Http\Controllers;

use App\Models\VehicleBooking;
use App\Models\Vehicle;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehicleBookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index()
    {
        $vehicles = Vehicle::where('status', 'active')->get();
        return view('vehicle-bookings.index', compact('vehicles'));
    }

    public function apiGetBookings(Request $request)
    {
        $bookings = VehicleBooking::with('vehicle', 'user')
            ->whereIn('status', ['pending', 'approved'])
            ->get()
            ->map(function ($booking) {
                return [
                    'id' => $booking->id,
                    'title' => $booking->vehicle->vehicle_name . ' - ' . $booking->destination,
                    'start' => $booking->start_datetime,
                    'end' => $booking->end_datetime,
                    'backgroundColor' => $booking->status === 'approved' ? '#3b82f6' : '#f59e0b',
                    'extendedProps' => [
                        'vehicle' => $booking->vehicle->vehicle_name,
                        'destination' => $booking->destination,
                        'driver_required' => $booking->driver_required,
                        'purpose' => $booking->purpose,
                        'user' => $booking->user->name
                    ]
                ];
            });

        return response()->json($bookings);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'booking_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'destination' => 'required|string|max:255',
            'driver_required' => 'boolean',
            'purpose' => 'required|string',
        ]);

        $startDatetime = $validated['booking_date'] . ' ' . $validated['start_time'] . ':00';
        $endDatetime = $validated['booking_date'] . ' ' . $validated['end_time'] . ':00';

        if (!$this->bookingService->checkVehicleAvailability($validated['vehicle_id'], $startDatetime, $endDatetime)) {
            return back()->withErrors(['conflict' => 'Kendaraan sudah dibooking pada waktu tersebut.']);
        }

        VehicleBooking::create([
            'vehicle_id' => $validated['vehicle_id'],
            'user_id' => Auth::id(),
            'destination' => $validated['destination'],
            'start_datetime' => $startDatetime,
            'end_datetime' => $endDatetime,
            'driver_required' => $request->has('driver_required'),
            'purpose' => $validated['purpose'],
            'status' => 'approved',
        ]);

        return back()->with('success', 'Booking Kendaraan berhasil dibuat dan otomatis disetujui.');
    }

    public function updateStatus(Request $request, VehicleBooking $vehicleBooking)
    {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $vehicleBooking->update(['status' => $validated['status']]);

        return back()->with('success', 'Status booking kendaraan berhasil diubah menjadi ' . $validated['status']);
    }
}
