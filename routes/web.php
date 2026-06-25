<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $roomBookings = collect();
    $vehicleBookings = collect();
    
    if (auth()->check() && auth()->user()->hasRole(['Super Admin', 'Admin'])) {
        $roomBookings = \App\Models\RoomBooking::with('user', 'room')->latest('start_datetime')->get();
        $vehicleBookings = \App\Models\VehicleBooking::with('user', 'vehicle')->latest('start_datetime')->get();
    }
    
    return view('dashboard', compact('roomBookings', 'vehicleBookings'));
})->middleware(['auth', 'verified'])->name('dashboard');

use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomBookingController;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rooms & Bookings
    Route::resource('rooms', RoomController::class)->middleware('role:Super Admin|Admin');
    Route::resource('room-bookings', RoomBookingController::class);
    Route::get('/api/room-bookings', [RoomBookingController::class, 'apiGetBookings'])->name('room-bookings.api');

    // Vehicles & Bookings
    Route::resource('vehicles', \App\Http\Controllers\VehicleController::class)->middleware('role:Super Admin|Admin');
    Route::resource('vehicle-bookings', \App\Http\Controllers\VehicleBookingController::class);
    Route::get('/api/vehicle-bookings', [\App\Http\Controllers\VehicleBookingController::class, 'apiGetBookings'])->name('vehicle-bookings.api');

    // Approvals
    Route::patch('/room-bookings/{room_booking}/status', [RoomBookingController::class, 'updateStatus'])->name('room-bookings.status');
    Route::patch('/vehicle-bookings/{vehicle_booking}/status', [\App\Http\Controllers\VehicleBookingController::class, 'updateStatus'])->name('vehicle-bookings.status');

    // User Management
    Route::resource('users', \App\Http\Controllers\UserController::class);

    // Exports
    Route::get('/export/room-bookings', function () {
        if (!auth()->user()->hasRole(['Super Admin', 'Admin'])) abort(403);
        
        $bookings = \App\Models\RoomBooking::with('user', 'room')->latest('start_datetime')->get();
        
        $filename = "laporan_ruangan_" . date('Ymd') . ".csv";
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        fputcsv($handle, ['ID', 'Pemohon', 'Ruangan', 'Tujuan', 'Waktu Mulai', 'Waktu Selesai']);
        
        foreach ($bookings as $b) {
            fputcsv($handle, [
                $b->id,
                $b->user->name,
                $b->room->name,
                $b->purpose,
                $b->start_datetime,
                $b->end_datetime
            ]);
        }
        
        fclose($handle);
        exit;
    })->name('export.rooms');

    Route::get('/export/vehicle-bookings', function () {
        if (!auth()->user()->hasRole(['Super Admin', 'Admin'])) abort(403);
        
        $bookings = \App\Models\VehicleBooking::with('user', 'vehicle')->latest('start_datetime')->get();
        
        $filename = "laporan_kendaraan_" . date('Ymd') . ".csv";
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        fputcsv($handle, ['ID', 'Pemohon', 'Kendaraan', 'Plat', 'Tujuan', 'Keperluan', 'Pakai Supir?', 'Waktu Mulai', 'Waktu Selesai']);
        
        foreach ($bookings as $b) {
            fputcsv($handle, [
                $b->id,
                $b->user->name,
                $b->vehicle->vehicle_name,
                $b->vehicle->plate_number,
                $b->destination,
                $b->purpose,
                $b->driver_required ? 'Ya' : 'Tidak',
                $b->start_datetime,
                $b->end_datetime
            ]);
        }
        
        fclose($handle);
        exit;
    })->name('export.vehicles');
});

require __DIR__.'/auth.php';
