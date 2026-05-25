<?php

namespace App\Http\Controllers;

use App\Models\RoomBooking;
use App\Models\Room;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoomBookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rooms = Room::where('status', 'active')->get();
        return view('room-bookings.index', compact('rooms'));
    }

    public function apiGetBookings(Request $request)
    {
        $bookings = RoomBooking::with('room', 'user')
            ->whereIn('status', ['pending', 'approved'])
            ->get()
            ->map(function ($booking) {
                return [
                    'id' => $booking->id,
                    'title' => $booking->room->name . ' - ' . $booking->purpose,
                    'start' => $booking->start_datetime,
                    'end' => $booking->end_datetime,
                    'backgroundColor' => $booking->status === 'approved' ? '#10b981' : '#f59e0b',
                    'extendedProps' => [
                        'room_id' => $booking->room_id,
                        'purpose' => $booking->purpose,
                        'user' => $booking->user->name
                    ]
                ];
            });

        return response()->json($bookings);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'booking_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'participant_count' => 'required|integer|min:1',
            'purpose' => 'required|string',
        ]);

        $startDatetime = $validated['booking_date'] . ' ' . $validated['start_time'] . ':00';
        $endDatetime = $validated['booking_date'] . ' ' . $validated['end_time'] . ':00';

        if (!$this->bookingService->checkRoomAvailability($validated['room_id'], $startDatetime, $endDatetime)) {
            return back()->withErrors(['conflict' => 'Ruangan sudah dibooking pada waktu tersebut.']);
        }

        RoomBooking::create([
            'booking_code' => $this->bookingService->generateBookingCode(),
            'room_id' => $validated['room_id'],
            'user_id' => Auth::id(),
            'booking_date' => $validated['booking_date'],
            'start_datetime' => $startDatetime,
            'end_datetime' => $endDatetime,
            'participant_count' => $validated['participant_count'],
            'purpose' => $validated['purpose'],
            'status' => 'approved',
        ]);

        return back()->with('success', 'Booking berhasil dibuat dan otomatis disetujui.');
    }

    /**
     * Display the specified resource.
     */
    public function show(RoomBooking $roomBooking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RoomBooking $roomBooking)
    {
        //
    }

    public function updateStatus(Request $request, RoomBooking $roomBooking)
    {
        if (!Auth::user()->hasRole(['Super Admin', 'Admin'])) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $roomBooking->update(['status' => $validated['status']]);

        return back()->with('success', 'Status booking ruangan berhasil diubah menjadi ' . $validated['status']);
    }
}
