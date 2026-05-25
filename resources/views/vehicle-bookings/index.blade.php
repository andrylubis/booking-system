<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Vehicle Booking') }}
            </h2>
            <button x-data @click="$dispatch('open-vehicle-booking-modal')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow-sm font-medium transition-colors">
                + Buat Booking
            </button>
        </div>
    </x-slot>

    <div class="py-12" x-data="{ 
        bookingModalOpen: false,
        eventModalOpen: false,
        selectedEvent: {},
        initDate: '',
        initTime: ''
    }" 
    @open-vehicle-booking-modal.window="
        bookingModalOpen = true;
        if($event.detail) {
            initDate = $event.detail.date || '';
            if($event.detail.time) {
                initTime = $event.detail.time.substring(0, 5);
            }
        }
    " 
    @close-vehicle-booking-modal.window="bookingModalOpen = false"
    @open-event-modal.window="
        eventModalOpen = true;
        selectedEvent = $event.detail;
    ">
        
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <div class="p-6 text-gray-900">
                    @if (session('success'))
                        <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-lg shadow-sm">
                            <p class="font-medium">{{ session('success') }}</p>
                        </div>
                    @endif
                    
                    @if ($errors->any())
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-lg shadow-sm">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div id="calendar" class="w-full"></div>
                </div>
            </div>
        </div>

        <!-- Booking Modal -->
        <div x-show="bookingModalOpen" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="bookingModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="bookingModalOpen = false"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="bookingModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100">
                    <form action="{{ route('vehicle-bookings.store') }}" method="POST">
                        @csrf
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                    <h3 class="text-xl leading-6 font-bold text-gray-900 mb-6" id="modal-title">
                                        Buat Booking Kendaraan
                                    </h3>
                                    
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Kendaraan</label>
                                            <select name="vehicle_id" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" required>
                                                <option value="">-- Pilih Kendaraan --</option>
                                                @foreach($vehicles as $vehicle)
                                                    <option value="{{ $vehicle->id }}">{{ $vehicle->vehicle_name }} ({{ $vehicle->plate_number }})</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                                            <input type="date" name="booking_date" id="booking_date" x-model="initDate" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" required>
                                        </div>

                                        <div class="flex gap-4">
                                            <div class="w-1/2">
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Jam Mulai</label>
                                                <input type="time" name="start_time" id="start_time" x-model="initTime" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" required>
                                            </div>
                                            <div class="w-1/2">
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Jam Selesai</label>
                                                <input type="time" name="end_time" id="end_time" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" required>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Tujuan / Lokasi</label>
                                            <input type="text" name="destination" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" required placeholder="Contoh: Kantor Cabang Sudirman">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Keperluan</label>
                                            <textarea name="purpose" rows="2" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" required placeholder="Contoh: Mengantar dokumen klien"></textarea>
                                        </div>

                                        <div class="flex items-center">
                                            <input id="driver_required" name="driver_required" value="1" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                            <label for="driver_required" class="ml-2 block text-sm text-gray-900">
                                                Membutuhkan Driver / Supir?
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-100">
                            <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                                Booking Sekarang
                            </button>
                            <button type="button" @click="bookingModalOpen = false" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Event Detail Modal -->
        <div x-show="eventModalOpen" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="eventModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="eventModalOpen = false"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="eventModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-gray-100">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-bold text-gray-900 mb-2" x-text="selectedEvent.title"></h3>
                                <div class="mt-2 space-y-3">
                                    <p class="text-sm text-gray-500 border-b pb-2">
                                        <span class="font-semibold text-gray-700 block">Kendaraan:</span>
                                        <span x-text="selectedEvent.vehicle"></span>
                                    </p>
                                    <p class="text-sm text-gray-500 border-b pb-2">
                                        <span class="font-semibold text-gray-700 block">Tujuan:</span>
                                        <span x-text="selectedEvent.destination"></span>
                                    </p>
                                    <p class="text-sm text-gray-500 border-b pb-2">
                                        <span class="font-semibold text-gray-700 block">Driver:</span>
                                        <span x-text="selectedEvent.driver_required ? 'Ya, Butuh Driver' : 'Tidak (Bawa Sendiri)'"></span>
                                    </p>
                                    <p class="text-sm text-gray-500 border-b pb-2">
                                        <span class="font-semibold text-gray-700 block">Dipesan Oleh:</span>
                                        <span x-text="selectedEvent.user"></span>
                                    </p>
                                    <p class="text-sm text-gray-500 pb-2">
                                        <span class="font-semibold text-gray-700 block">Waktu:</span>
                                        <span x-text="selectedEvent.time"></span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-100">
                        <button type="button" @click="eventModalOpen = false" class="w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- FullCalendar Integration -->
    <style>
        .fc-event { cursor: pointer; border-radius: 4px; border: none; padding: 2px 4px; }
        .fc-toolbar.fc-header-toolbar { margin-bottom: 1.5rem !important; }
        .fc-button { font-weight: 500 !important; text-transform: capitalize !important; padding: 0.4rem 1rem !important; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important; transition: all 0.2s ease-in-out !important; }
        .fc-button-primary { background-color: #ffffff !important; border: 1px solid #d1d5db !important; color: #374151 !important; }
        .fc-button-primary:hover { background-color: #f9fafb !important; border-color: #d1d5db !important; color: #1f2937 !important; }
        .fc-button-primary:not(:disabled):active, .fc-button-primary:not(:disabled).fc-button-active { background-color: #f3f4f6 !important; color: #4f46e5 !important; border-color: #d1d5db !important; box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06) !important; }
        .fc-button-primary:disabled { opacity: 0.6 !important; }
        .fc-button-group > .fc-button { border-radius: 0 !important; }
        .fc-button-group > .fc-button:first-child { border-top-left-radius: 0.375rem !important; border-bottom-left-radius: 0.375rem !important; }
        .fc-button-group > .fc-button:last-child { border-top-right-radius: 0.375rem !important; border-bottom-right-radius: 0.375rem !important; }
        .fc-button-group > .fc-button:not(:first-child) { margin-left: -1px !important; }
        .fc-toolbar-title { font-size: 1.125rem !important; font-weight: 700 !important; color: #111827 !important; }
        .fc-theme-standard td, .fc-theme-standard th { border-color: #e5e7eb; }
        .fc-col-header-cell-cushion { color: #4b5563; font-weight: 600; padding: 8px 0 !important; }
        .fc-daygrid-day-number { color: #4b5563; font-weight: 500; }
        .fc-timegrid-slot-label-cushion { color: #6b7280; font-size: 0.875rem; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                slotMinTime: '06:00:00',
                slotMaxTime: '22:00:00',
                allDaySlot: false,
                height: 700,
                events: '/api/vehicle-bookings',
                dateClick: function(info) {
                    let clickedDate = info.dateStr.split('T')[0];
                    let clickedTime = info.dateStr.split('T')[1];
                    
                    window.dispatchEvent(new CustomEvent('open-vehicle-booking-modal', {
                        detail: {
                            date: clickedDate,
                            time: clickedTime
                        }
                    }));
                },
                eventClick: function(info) {
                    let eventObj = info.event;
                    let props = eventObj.extendedProps;
                    
                    let startDate = eventObj.start.toLocaleString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute:'2-digit' });
                    let endDate = eventObj.end ? eventObj.end.toLocaleTimeString('id-ID', { hour: '2-digit', minute:'2-digit' }) : '';
                    
                    let timeString = startDate + (endDate ? ' - ' + endDate : '');

                    window.dispatchEvent(new CustomEvent('open-event-modal', {
                        detail: {
                            title: eventObj.title.split(' - ')[1] || eventObj.title,
                            vehicle: props.vehicle,
                            destination: props.destination,
                            driver_required: props.driver_required,
                            purpose: props.purpose,
                            user: props.user,
                            time: timeString
                        }
                    }));
                }
            });
            calendar.render();
        });
    </script>
</x-app-layout>
