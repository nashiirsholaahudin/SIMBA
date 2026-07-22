<x-admin-layout>
    @push('head')
        <!-- Leaflet CSS -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
        <style>
            .settings-card {
                background: white;
                border-radius: 24px;
                border: 1px solid #f1f5f9;
                box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
            }
            .input-field {
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                padding: 0.75rem 1rem;
                transition: all 0.2s;
            }
            .input-field:focus {
                background: white;
                border-color: #4f46e5;
                box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
                outline: none;
            }
        </style>
    @endpush

    <x-slot name="header">
        <div class="flex flex-col">
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Konfigurasi Sistem</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola radius lokasi absensi dan jam operasional magang.</p>
        </div>
    </x-slot>

    <div class="space-y-8">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl shadow-sm flex items-center">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Lokasi Section -->
            <div class="lg:col-span-2 space-y-6">
                <div class="settings-card p-8">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Lokasi Pusat Absensi</h2>
                            <p class="text-sm text-gray-500">Tentukan titik koordinat dan radius maksimal kehadiran.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <form action="{{ route('admin.update_location') }}" method="POST" class="space-y-6">
                            @csrf
                            <div class="space-y-4">
                                <div>
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Latitude</label>
                                    <input type="text" id="latitude" name="latitude" value="{{ $location->latitude ?? '' }}" class="input-field w-full mt-1 font-mono text-sm" readonly>
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Longitude</label>
                                    <input type="text" id="longitude" name="longitude" value="{{ $location->longitude ?? '' }}" class="input-field w-full mt-1 font-mono text-sm" readonly>
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Radius Jangkauan (Meter)</label>
                                    <div class="relative">
                                        <input type="number" id="radius" name="radius" value="{{ $location->radius ?? 50 }}" class="input-field w-full mt-1 pr-12 font-bold text-indigo-600">
                                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold text-sm">m</span>
                                    </div>
                                </div>
                            </div>
                            <div class="p-4 bg-amber-50 rounded-2xl border border-amber-100">
                                <p class="text-xs text-amber-700 flex items-start leading-relaxed">
                                    <svg class="w-4 h-4 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Klik pada peta di samping untuk mengubah titik lokasi secara otomatis. Gunakan radius yang wajar untuk akurasi GPS.
                                </p>
                            </div>
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-indigo-100 transition-all active:scale-[0.98]">
                                Simpan Perubahan Lokasi
                            </button>
                        </form>

                        <div class="h-[400px] rounded-3xl overflow-hidden border border-gray-100 shadow-inner relative">
                            <div id="admin-map" class="absolute inset-0"></div>
                            <div class="absolute bottom-4 left-4 right-4 z-[400] bg-white/90 backdrop-blur p-3 rounded-xl shadow-lg border border-gray-100">
                                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Preview Mode</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jam Kerja Section -->
            <div class="space-y-6">
                <div class="settings-card p-8">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-purple-50 rounded-2xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Jam Kerja Global</h2>
                            <p class="text-sm text-gray-500">Berlaku untuk seluruh peserta.</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.update_work_hours') }}" method="POST" class="space-y-6">
                        @csrf
                        @php
                            $defaultWorkHour = $workHours->first();
                            $startTime = $defaultWorkHour ? substr($defaultWorkHour->start_time, 0, 5) : '08:00';
                            $endTime = $defaultWorkHour ? substr($defaultWorkHour->end_time, 0, 5) : '17:00';
                        @endphp
                        <div class="space-y-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Jam Masuk</label>
                                    <input type="time" name="start_time" value="{{ $startTime }}" class="input-field w-full mt-1 font-bold text-gray-700">
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Jam Pulang</label>
                                    <input type="time" name="end_time" value="{{ $endTime }}" class="input-field w-full mt-1 font-bold text-gray-700">
                                </div>
                            </div>
                            
                            <div class="p-6 bg-gradient-to-br from-purple-600 to-indigo-700 rounded-3xl text-white shadow-xl shadow-purple-100">
                                <h4 class="text-sm font-bold opacity-80 uppercase tracking-widest">Informasi</h4>
                                <p class="text-2xl font-black mt-2">{{ $startTime }} — {{ $endTime }}</p>
                                <p class="text-xs mt-3 opacity-70">Sistem akan otomatis mencatat keterlambatan bagi peserta yang masuk setelah jam kerja dimulai.</p>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-white border-2 border-purple-600 text-purple-600 hover:bg-purple-50 font-bold py-4 rounded-2xl transition-all active:scale-[0.98]">
                            Perbarui Jam Kerja
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');
            const radiusInput = document.getElementById('radius');

            let currentLat = parseFloat(latInput.value) || -6.200000;
            let currentLng = parseFloat(lngInput.value) || 106.816666;
            let currentRadius = parseFloat(radiusInput.value) || 50;

            const map = L.map('admin-map').setView([currentLat, currentLng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);

            let marker = L.marker([currentLat, currentLng]).addTo(map);
            let circle = L.circle([currentLat, currentLng], {
                color: '#4f46e5',
                fillColor: '#4f46e5',
                fillOpacity: 0.15,
                weight: 2,
                radius: currentRadius
            }).addTo(map);

            radiusInput.addEventListener('input', function() {
                const newRadius = parseFloat(this.value) || 50;
                circle.setRadius(newRadius);
            });

            map.on('click', function(e) {
                const lat = e.latlng.lat;
                const lng = e.latlng.lng;

                latInput.value = lat.toFixed(8);
                lngInput.value = lng.toFixed(8);

                marker.setLatLng([lat, lng]);
                circle.setLatLng([lat, lng]);
            });
        });
    </script>
    @endpush
</x-admin-layout>
