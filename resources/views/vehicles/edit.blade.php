<x-app-layout>
    <x-slot name="header">
        Ubah Kendaraan
    </x-slot>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Form Ubah Kendaraan</h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('vehicles.update', $vehicle) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label" for="vehicle_name">Nama Kendaraan</label>
                            <input type="text" class="form-control" id="vehicle_name" name="vehicle_name" value="{{ old('vehicle_name', $vehicle->vehicle_name) }}" required />
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label" for="plate_number">Plat Nomor</label>
                            <input type="text" class="form-control" id="plate_number" name="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}" required />
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="status">Status</label>
                            <select id="status" name="status" class="form-select" required>
                                <option value="active" {{ old('status', $vehicle->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="maintenance" {{ old('status', $vehicle->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary me-2">Batal</a>
                            <button type="submit" class="btn btn-primary">Perbarui</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
