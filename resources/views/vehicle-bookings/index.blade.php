<x-app-layout>
    <x-slot name="header">
        Vehicle Booking
    </x-slot>

    <div class="row">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card app-calendar-wrapper">
                <div class="row g-0">
                    <!-- Calendar Sidebar -->
                    <div class="col-lg-3 col-md-4 app-calendar-sidebar border-end" id="app-calendar-sidebar">
                        <div class="p-4">
                            <button class="btn btn-primary w-100" onclick="openVehicleBookingModal()">
                                <i class="bx bx-plus me-1"></i> Buat Booking
                            </button>
                        </div>
                        
                        <div class="p-4 pt-0">
                            <hr class="mb-4 mt-0">
                            <div class="mb-4">
                                <h6 class="text-uppercase mb-3">Filter Kendaraan</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="selectAllVehicles" checked>
                                    <label class="form-check-label" for="selectAllVehicles">View All</label>
                                </div>
                                @foreach($vehicles as $vehicle)
                                <div class="form-check mb-2">
                                    <input class="form-check-input vehicle-filter" type="checkbox" id="vehicle-{{ $vehicle->id }}" value="{{ $vehicle->vehicle_name }}" checked>
                                    <label class="form-check-label" for="vehicle-{{ $vehicle->id }}">{{ $vehicle->vehicle_name }} ({{ $vehicle->plate_number }})</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <!-- /Calendar Sidebar -->

                    <!-- Calendar Content -->
                    <div class="col-lg-9 col-md-8 app-calendar-content">
                        <div class="card-body">
                            <!-- FullCalendar -->
                            <div id="calendar"></div>
                        </div>
                    </div>
                    <!-- /Calendar Content -->
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Modal -->
    <div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form action="{{ route('vehicle-bookings.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="bookingModalTitle">Buat Booking Kendaraan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label" for="vehicle_id">Pilih Kendaraan</label>
                            <select name="vehicle_id" id="vehicle_id" class="form-select" required>
                                <option value="">-- Pilih Kendaraan --</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}">{{ $vehicle->vehicle_name }} ({{ $vehicle->plate_number }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="booking_date">Tanggal</label>
                            <input type="date" name="booking_date" id="booking_date" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="start_time">Jam Mulai</label>
                                <input type="time" name="start_time" id="start_time" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="end_time">Jam Selesai</label>
                                <input type="time" name="end_time" id="end_time" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="destination">Tujuan / Lokasi</label>
                            <input type="text" name="destination" id="destination" class="form-control" required placeholder="Contoh: Kantor Cabang Sudirman">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="purpose">Keperluan</label>
                            <textarea name="purpose" id="purpose" rows="2" class="form-control" required placeholder="Contoh: Mengantar dokumen klien"></textarea>
                        </div>
                        <div class="mb-3 form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="driver_required" id="driver_required" value="1">
                            <label class="form-check-label" for="driver_required">
                                Membutuhkan Driver / Supir?
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Booking Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Event Detail Modal -->
    <div class="modal fade" id="eventModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="eventModalTitle">Detail Booking Kendaraan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar avatar-md me-3">
                            <span class="avatar-initial rounded-circle bg-label-info"><i class="bx bx-car"></i></span>
                        </div>
                        <div>
                            <h6 class="mb-0" id="event_title"></h6>
                        </div>
                    </div>
                    
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3">
                            <span class="fw-semibold">Kendaraan:</span>
                            <span id="event_vehicle" class="ms-2 text-info"></span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-semibold">Tujuan:</span>
                            <span id="event_destination" class="ms-2"></span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-semibold">Keperluan:</span>
                            <span id="event_purpose" class="ms-2"></span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-semibold">Driver:</span>
                            <span id="event_driver" class="ms-2"></span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-semibold">Dipesan Oleh:</span>
                            <span id="event_user" class="ms-2"></span>
                        </li>
                        <li>
                            <span class="fw-semibold">Waktu:</span>
                            <span id="event_time" class="ms-2"></span>
                        </li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .fc-event { cursor: pointer; padding: 2px 4px; }
        .fc-toolbar.fc-header-toolbar { margin-bottom: 1.5rem !important; }
        .app-calendar-wrapper { min-height: calc(100vh - 12rem); }
        .app-calendar-sidebar { height: 100%; min-height: 600px; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script>
        // Modal Instances
        let bookingModal;
        let eventModal;
        let calendar;

        document.addEventListener('DOMContentLoaded', function() {
            bookingModal = new bootstrap.Modal(document.getElementById('bookingModal'));
            eventModal = new bootstrap.Modal(document.getElementById('eventModal'));

            var calendarEl = document.getElementById('calendar');
            calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                themeSystem: 'bootstrap5',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                slotMinTime: '06:00:00',
                slotMaxTime: '22:00:00',
                allDaySlot: false,
                height: 'auto',
                events: '/api/vehicle-bookings',
                eventDidMount: function(info) {
                    // Filter Check (vehicle name might be in props or parsed from title)
                    // If props has vehicle object, or we parse from title
                    let vehicleName = info.event.extendedProps.vehicle || info.event.title.split(' - ')[0];
                    let visible = Array.from(document.querySelectorAll('.vehicle-filter:checked')).map(cb => cb.value).includes(vehicleName);
                    if (!visible) {
                        info.el.style.display = 'none';
                    }
                },
                dateClick: function(info) {
                    let clickedDate = info.dateStr.split('T')[0];
                    let clickedTime = info.dateStr.split('T')[1];
                    
                    openVehicleBookingModal(clickedDate, clickedTime);
                },
                eventClick: function(info) {
                    let eventObj = info.event;
                    let props = eventObj.extendedProps;
                    
                    let startDate = eventObj.start.toLocaleString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute:'2-digit' });
                    let endDate = eventObj.end ? eventObj.end.toLocaleTimeString('id-ID', { hour: '2-digit', minute:'2-digit' }) : '';
                    
                    let timeString = startDate + (endDate ? ' - ' + endDate : '');

                    document.getElementById('event_title').innerText = eventObj.title.split(' - ')[1] || eventObj.title;
                    document.getElementById('event_vehicle').innerText = props.vehicle || eventObj.title.split(' - ')[0];
                    document.getElementById('event_destination').innerText = props.destination;
                    document.getElementById('event_purpose').innerText = props.purpose;
                    document.getElementById('event_driver').innerText = props.driver_required ? 'Ya, Butuh Driver' : 'Tidak (Bawa Sendiri)';
                    document.getElementById('event_user').innerText = props.user;
                    document.getElementById('event_time').innerText = timeString;

                    eventModal.show();
                }
            });
            calendar.render();

            // Setup Event Listeners for Filters
            document.getElementById('selectAllVehicles').addEventListener('change', function() {
                let checkboxes = document.querySelectorAll('.vehicle-filter');
                checkboxes.forEach(cb => cb.checked = this.checked);
                calendar.refetchEvents();
            });

            document.querySelectorAll('.vehicle-filter').forEach(cb => {
                cb.addEventListener('change', function() {
                    let allChecked = document.querySelectorAll('.vehicle-filter:checked').length === document.querySelectorAll('.vehicle-filter').length;
                    document.getElementById('selectAllVehicles').checked = allChecked;
                    calendar.refetchEvents();
                });
            });
        });

        function openVehicleBookingModal(date = '', time = '') {
            document.getElementById('booking_date').value = date;
            if(time) {
                document.getElementById('start_time').value = time.substring(0, 5);
            } else {
                document.getElementById('start_time').value = '';
            }
            bookingModal.show();
        }
    </script>
</x-app-layout>
