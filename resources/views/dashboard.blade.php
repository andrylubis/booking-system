<x-app-layout>
    <x-slot name="header">
        Dashboard Laporan
    </x-slot>

    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Selamat datang, {{ Auth::user()->name }}! 🎉</h5>
                            <p class="mb-4">
                                Anda login sebagai <strong>{{ Auth::user()->getRoleNames()->first() ?? 'User' }}</strong>. 
                                Silakan gunakan menu di sebelah kiri untuk menavigasi sistem.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @hasanyrole('Super Admin|Admin')
        
        @if (session('success'))
            <div class="col-12 mb-4">
                <div class="alert alert-success alert-dismissible" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        <!-- Laporan Room Bookings -->
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Laporan Peminjaman Ruangan</h5>
                    <a href="{{ route('export.rooms') }}" class="btn btn-sm btn-success">
                        <i class="bx bx-export me-1"></i> Export Excel (CSV)
                    </a>
                </div>
                
                @if($roomBookings->isEmpty())
                    <div class="card-body">
                        <p class="text-muted mb-0">Belum ada data peminjaman ruangan.</p>
                    </div>
                @else
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Pemohon</th>
                                    <th>Ruangan</th>
                                    <th>Tujuan</th>
                                    <th>Jadwal</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @foreach($roomBookings as $rb)
                                <tr>
                                    <td><strong>{{ $rb->user->name }}</strong></td>
                                    <td><span class="badge bg-label-primary me-1">{{ $rb->room->name }}</span></td>
                                    <td>{{ $rb->purpose }}</td>
                                    <td>
                                        <small>
                                            {{ \Carbon\Carbon::parse($rb->start_datetime)->format('d M Y, H:i') }} <br>
                                            s/d {{ \Carbon\Carbon::parse($rb->end_datetime)->format('H:i') }}
                                        </small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Laporan Vehicle Bookings -->
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Laporan Peminjaman Kendaraan</h5>
                    <a href="{{ route('export.vehicles') }}" class="btn btn-sm btn-success">
                        <i class="bx bx-export me-1"></i> Export Excel (CSV)
                    </a>
                </div>
                
                @if($vehicleBookings->isEmpty())
                    <div class="card-body">
                        <p class="text-muted mb-0">Belum ada data peminjaman kendaraan.</p>
                    </div>
                @else
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Pemohon</th>
                                    <th>Kendaraan</th>
                                    <th>Tujuan</th>
                                    <th>Supir?</th>
                                    <th>Jadwal</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @foreach($vehicleBookings as $vb)
                                <tr>
                                    <td><strong>{{ $vb->user->name }}</strong></td>
                                    <td>
                                        <span class="badge bg-label-info">{{ $vb->vehicle->vehicle_name }}</span><br>
                                        <small class="text-muted">{{ $vb->vehicle->plate_number }}</small>
                                    </td>
                                    <td>
                                        {{ $vb->destination }}<br>
                                        <small class="text-muted fst-italic">{{ $vb->purpose }}</small>
                                    </td>
                                    <td>
                                        @if($vb->driver_required)
                                            <span class="badge bg-warning">Ya</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>
                                            {{ \Carbon\Carbon::parse($vb->start_datetime)->format('d M Y, H:i') }} <br>
                                            s/d {{ \Carbon\Carbon::parse($vb->end_datetime)->format('H:i') }}
                                        </small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
        @endhasanyrole
    </div>
</x-app-layout>
