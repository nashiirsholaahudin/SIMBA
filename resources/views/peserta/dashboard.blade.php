<x-peserta-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Dashboard Absensi</h1>
        <p class="text-sm text-gray-500 mt-1">Silakan lakukan absensi harian Anda di sini.</p>
        <!-- Leaflet CSS -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
        <style>
            .map-container { height: 350px; border-radius: 1rem; overflow: hidden; }
            #map { height: 100%; width: 100%; z-index: 10; }
            .camera-preview { position: relative; width: 100%; aspect-ratio: 4/3; background: #000; border-radius: 1rem; overflow: hidden; }
            video { width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1); }
        </style>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Alerts -->
            @if($errors->any() || session('success'))
                <div class="mb-6">
                    @if($errors->any())
                        <div class="bg-red-50 border border-red-100 text-red-600 p-4 rounded-xl text-sm font-bold">
                            <ul class="list-disc ml-5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-100 text-green-600 p-4 rounded-xl text-sm font-bold">
                            {{ session('success') }}
                        </div>
                    @endif
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- Camera & Actions Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Kamera Verifikasi
                        </h3>
                        <span class="px-2 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-full uppercase tracking-tighter">Live</span>
                    </div>

                    @if($attendance && $attendance->status == 'izin')
                        <div class="camera-preview flex flex-col items-center justify-center text-center p-6 bg-slate-900">
                            <div class="w-16 h-16 bg-yellow-400 rounded-full flex items-center justify-center mb-4 shadow-lg shadow-yellow-400/20">
                                <svg class="w-8 h-8 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h4 class="text-xl font-black text-white uppercase tracking-wider">STATUS: IZIN</h4>
                            <p class="text-sm text-slate-300 mt-2">Anda telah mengajukan izin hari ini.</p>
                            <div class="mt-6 px-5 py-2 bg-yellow-400/10 border border-yellow-400/50 rounded-full">
                                <span class="text-xs font-black text-yellow-400 uppercase">Persetujuan: {{ strtoupper($attendance->izin_status ?? 'Menunggu') }}</span>
                            </div>
                        </div>
                    @else
                        <div class="camera-preview">
                            <video id="camera" autoplay playsinline></video>
                            <div id="dark-overlay" class="absolute inset-0 bg-black/70 hidden flex-col items-center justify-center text-white p-6 text-center z-20">
                                <svg class="w-10 h-10 text-yellow-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707m12.728 0A9 9 0 115.636 5.636m12.728 12.728A9 9 0 015.636 5.636"></path></svg>
                                <p class="text-sm font-bold">Area Terlalu Gelap!</p>
                                <p class="text-[10px] opacity-70">Mohon cari tempat yang lebih terang.</p>
                            </div>
                        </div>
                        <canvas id="canvas" class="hidden"></canvas>
                        
                        <div class="mt-6 flex flex-col gap-4">
                            @if(!$attendance || !$attendance->clock_in_time)
                                <button id="btn-clock-in" disabled class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-md transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                                    ABSEN MASUK
                                </button>
                            @elseif(!$attendance->clock_out_time)
                                <div class="space-y-3">
                                    <textarea id="activity_report" rows="2" placeholder="Tuliskan aktifitas harian Anda..." class="w-full px-4 py-3 rounded-xl border-gray-200 focus:ring-indigo-500 focus:border-indigo-500 text-sm"></textarea>
                                    <button id="btn-clock-out" disabled class="w-full py-4 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl shadow-md transition-all active:scale-95 disabled:opacity-50">
                                        ABSEN PULANG
                                    </button>
                                </div>
                            @else
                                <div class="w-full py-4 bg-green-50 text-green-700 font-bold rounded-xl text-center border border-green-100 flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Absensi Hari Ini Selesai
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Status & Map Card -->
                <div class="flex flex-col gap-6">
                    <!-- Status Cards (Matching User Screenshot) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Absen Masuk Card -->
                        <div class="rounded-2xl p-5 border {{ $attendance && $attendance->clock_in_time ? 'bg-emerald-50 border-emerald-100' : 'bg-gray-50 border-gray-100' }}">
                            <p class="text-xs font-bold text-gray-400 mb-2">Absen Masuk</p>
                            <div class="flex items-center justify-between">
                                <h3 class="text-2xl font-black {{ $attendance && $attendance->clock_in_time ? 'text-emerald-700' : 'text-gray-300' }} tabular-nums">
                                    {{ $attendance && $attendance->clock_in_time ? \Carbon\Carbon::parse($attendance->clock_in_time)->format('H:i:s') : '--:--' }}
                                </h3>
                                @if($attendance && $attendance->clock_in_status == 'Terlambat')
                                    <span class="px-3 py-1 bg-red-100 text-red-600 text-[10px] font-black rounded-full uppercase">TERLAMBAT</span>
                                @elseif($attendance && $attendance->clock_in_time)
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-600 text-[10px] font-black rounded-full uppercase">HADIR</span>
                                @endif
                            </div>
                        </div>

                        <!-- Absen Pulang Card -->
                        <div class="rounded-2xl p-5 border {{ $attendance && $attendance->clock_out_time ? 'bg-purple-50 border-purple-100' : 'bg-gray-50 border-gray-100' }}">
                            <p class="text-xs font-bold text-gray-400 mb-2">Absen Pulang</p>
                            <div class="flex items-center justify-between">
                                <h3 class="text-2xl font-black {{ $attendance && $attendance->clock_out_time ? 'text-purple-700' : 'text-gray-300' }} tabular-nums">
                                    {{ $attendance && $attendance->clock_out_time ? \Carbon\Carbon::parse($attendance->clock_out_time)->format('H:i:s') : '--:--' }}
                                </h3>
                                @if($attendance && $attendance->clock_out_status == 'Pulang Awal')
                                    <span class="px-3 py-1 bg-amber-100 text-amber-600 text-[10px] font-black rounded-full uppercase">PULANG AWAL</span>
                                @elseif($attendance && $attendance->clock_out_time)
                                    <span class="px-3 py-1 bg-purple-100 text-purple-600 text-[10px] font-black rounded-full uppercase">SELESAI</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Izin Button Section (Prominent Indigo Button) -->
                    @if(!$attendance || !$attendance->clock_in_time)
                    <div class="mt-2">
                        <button onclick="document.getElementById('leaveModal').classList.remove('hidden')" class="w-full py-4 bg-white border-2 border-indigo-100 text-indigo-600 hover:bg-indigo-600 hover:text-white hover:border-indigo-600 font-black rounded-2xl shadow-sm transition-all flex items-center justify-center gap-3 group active:scale-95">
                            <div class="w-8 h-8 bg-indigo-50 group-hover:bg-indigo-500 rounded-lg flex items-center justify-center transition-colors">
                                <svg class="w-5 h-5 text-indigo-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            TIDAK BISA HADIR? AJUKAN IZIN DISINI
                        </button>
                    </div>
                    @endif

                    <!-- Map container -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex-grow">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-gray-800 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Lokasi Presensi
                            </h3>
                            <div id="location-indicator" class="text-[10px] font-bold text-gray-400 uppercase">Memuat GPS...</div>
                        </div>
                        <div class="map-container relative">
                            <div id="map"></div>
                            <div id="location-status" class="absolute bottom-4 left-4 right-4 z-[1000] bg-white/90 backdrop-blur px-4 py-2 rounded-lg shadow-sm border border-gray-100 text-[11px] font-medium text-gray-600 flex items-center gap-2">
                                <div class="w-2 h-2 bg-yellow-400 rounded-full animate-pulse"></div>
                                Mencari koordinat...
                            </div>
                        </div>
                    </div>
                </div>
            </div>



        </div>
    </div>

    <!-- Modal Izin -->
    <div id="leaveModal" class="fixed inset-0 z-[2000] hidden flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm" onclick="document.getElementById('leaveModal').classList.add('hidden')"></div>
        <div class="relative bg-white w-full max-w-md rounded-2xl shadow-xl overflow-hidden">
            <form action="{{ route('absensi.leave') }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                <h3 class="text-xl font-bold text-gray-900 mb-4">Form Pengajuan Izin</h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Mulai Tanggal</label>
                            <input type="date" name="start_date" id="izin_start_date" min="{{ date('Y-m-d') }}" class="w-full rounded-xl border-gray-200 focus:ring-indigo-500 focus:border-indigo-500" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Sampai Tanggal</label>
                            <input type="date" name="end_date" id="izin_end_date" min="{{ date('Y-m-d') }}" class="w-full rounded-xl border-gray-200 focus:ring-indigo-500 focus:border-indigo-500" required value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Alasan Izin</label>
                        <textarea name="reason" rows="3" class="w-full rounded-xl border-gray-200 focus:ring-indigo-500 focus:border-indigo-500" required placeholder="Tulis alasan Anda..."></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Bukti Foto (Maks 2MB)</label>
                        <input type="file" name="photo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" required>
                    </div>
                </div>
                <div class="mt-6 flex gap-3">
                    <button type="submit" class="flex-1 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition">Kirim</button>
                    <button type="button" onclick="document.getElementById('leaveModal').classList.add('hidden')" class="flex-1 py-3 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        const video = document.getElementById('camera');
        const canvas = document.getElementById('canvas');
        const locationStatus = document.getElementById('location-status');
        const locationIndicator = document.getElementById('location-indicator');
        
        let userLat = null;
        let userLng = null;
        let userAccuracy = null;
        let isMocked = false;
        let isDesktop = !(/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent));
        let isCameraActive = false; // Status keaktifan kamera
        let isTooDark = false; // Status jika area sekitar terlalu gelap

        const targetLat = {{ $location->latitude ?? -6.200000 }};
        const targetLng = {{ $location->longitude ?? 106.816666 }};
        const targetRadius = {{ $location->radius ?? 50 }};
        
        // Memperbaiki inisialisasi peta
        const map = L.map('map', { zoomControl: false }).setView([targetLat, targetLng], 16);
        
        // Menggunakan tile OSM standar
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Menambahkan penanda kantor
        const officeIcon = L.divIcon({
            html: `<div class="relative w-8 h-8 flex items-center justify-center">
                    <svg viewBox="0 0 24 24" class="w-10 h-10 drop-shadow-md" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21C16 17 20 13.4183 20 9C20 4.58172 16.4183 1 12 1C7.58172 1 4 4.58172 4 9C4 13.4183 8 17 12 21Z" fill="#2563eb" stroke="white" stroke-width="2"/>
                        <circle cx="12" cy="9" r="3" fill="white"/>
                    </svg>
                   </div>`,
            className: '',
            iconSize: [40, 40],
            iconAnchor: [20, 40]
        });
        L.marker([targetLat, targetLng], { icon: officeIcon }).addTo(map).bindPopup("<b>Lokasi Kantor</b>");

        // Menambahkan lingkaran radius target
        const circle = L.circle([targetLat, targetLng], {
            color: '#2563eb',
            fillColor: '#2563eb',
            fillOpacity: 0.1,
            radius: targetRadius
        }).addTo(map);
        
        let userMarker = null;

        // Memaksa peta menyesuaikan ukuran untuk memperbaiki masalah area abu-abu
        setTimeout(() => { map.invalidateSize(); }, 500);

        // Fungsi memperbarui status aktif/nonaktif tombol absensi
        function updateButtonStates() {
            const btnIn = document.getElementById('btn-clock-in');
            const btnOut = document.getElementById('btn-clock-out');
            
            // Tombol hanya aktif jika koordinat GPS sudah didapatkan, kamera aktif, dan area tidak terlalu gelap
            const shouldDisable = (userLat === null) || !isCameraActive || isTooDark;
            
            if (btnIn) btnIn.disabled = shouldDisable;
            if (btnOut) btnOut.disabled = shouldDisable;
        }

        // Menampilkan pesan error jika akses kamera ditolak atau tidak ditemukan
        function showCameraError() {
            const darkOverlay = document.getElementById('dark-overlay');
            if (darkOverlay) {
                darkOverlay.innerHTML = `
                    <svg class="w-10 h-10 text-red-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <p class="text-sm font-bold">Akses Kamera Ditolak / Tidak Ditemukan!</p>
                    <p class="text-[10px] opacity-70">Mohon aktifkan dan izinkan akses kamera pada browser Anda untuk dapat melakukan absensi.</p>
                `;
                darkOverlay.classList.remove('hidden');
                darkOverlay.classList.add('flex');
            }
            updateButtonStates();
        }

        // Inisialisasi kamera
        async function initCamera() {
            if (!video) return;
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } });
                video.srcObject = stream;
                isCameraActive = true;
                video.onloadedmetadata = () => {
                    setInterval(checkBrightness, 1000);
                };
                updateButtonStates();
            } catch (err) {
                console.error("Camera error:", err);
                isCameraActive = false;
                showCameraError();
            }
        }

        const tempCanvas = document.createElement('canvas');
        const tempCtx = tempCanvas.getContext('2d');
        tempCanvas.width = 50;
        tempCanvas.height = 50;

        // Memeriksa kecerahan gambar kamera
        function checkBrightness() {
            if (!video || video.paused || video.ended) return;
            tempCtx.drawImage(video, 0, 0, tempCanvas.width, tempCanvas.height);
            const data = tempCtx.getImageData(0, 0, tempCanvas.width, tempCanvas.height).data;
            let sum = 0;
            for (let i = 0; i < data.length; i += 4) sum += (data[i] + data[i+1] + data[i+2]) / 3;
            const brightness = sum / (tempCanvas.width * tempCanvas.height);
            
            const darkOverlay = document.getElementById('dark-overlay');
            
            if (brightness < 40) {
                isTooDark = true;
                if (darkOverlay) {
                    darkOverlay.innerHTML = `
                        <svg class="w-10 h-10 text-yellow-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707m12.728 0A9 9 0 115.636 5.636m12.728 12.728A9 9 0 015.636 5.636"></path></svg>
                        <p class="text-sm font-bold">Area Terlalu Gelap!</p>
                        <p class="text-[10px] opacity-70">Mohon cari tempat yang lebih terang.</p>
                    `;
                    darkOverlay.classList.remove('hidden');
                    darkOverlay.classList.add('flex');
                }
            } else {
                isTooDark = false;
                if (darkOverlay && isCameraActive) {
                    darkOverlay.classList.add('hidden');
                    darkOverlay.classList.remove('flex');
                }
            }
            updateButtonStates();
        }

        // Menghitung jarak antara koordinat
        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371e3;
            const φ1 = lat1 * Math.PI/180;
            const φ2 = lat2 * Math.PI/180;
            const Δφ = (lat2-lat1) * Math.PI/180;
            const Δλ = (lon2-lon1) * Math.PI/180;
            const a = Math.sin(Δφ/2) * Math.sin(Δφ/2) +
                    Math.cos(φ1) * Math.cos(φ2) *
                    Math.sin(Δλ/2) * Math.sin(Δλ/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c;
        }
        
        // Inisialisasi pelacakan lokasi
        function initLocation() {
            if ("geolocation" in navigator) {
                navigator.geolocation.watchPosition(
                    (position) => {
                        userLat = position.coords.latitude;
                        userLng = position.coords.longitude;
                        userAccuracy = position.coords.accuracy;
                        isMocked = position.mocked || false;

                        const distance = calculateDistance(userLat, userLng, targetLat, targetLng);
                        const isOutside = distance > targetRadius;

                        locationIndicator.innerHTML = "GPS AKTIF (" + Math.round(userAccuracy) + "m)";
                        locationIndicator.className = "text-[10px] font-bold " + (isOutside ? "text-red-500" : "text-green-500") + " uppercase";

                        if (isOutside) {
                            locationStatus.innerHTML = `
                                <div class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
                                <span class="text-red-600 font-bold">Luar Radius: ${Math.round(distance)}m</span>
                            `;
                        } else {
                            locationStatus.innerHTML = `
                                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                <span class="text-green-600 font-bold">Dalam Radius: ${Math.round(distance)}m</span>
                            `;
                        }
                        
                        if(userMarker) {
                            userMarker.setLatLng([userLat, userLng]);
                        } else {
                            userMarker = L.circleMarker([userLat, userLng], {
                                radius: 7,
                                fillColor: "#22c55e",
                                color: "#fff",
                                weight: 2,
                                opacity: 1,
                                fillOpacity: 1
                            }).addTo(map);
                            
                            // Efek zoom pada kunci koordinat pertama kali
                            map.setView([userLat, userLng], 17);
                        }
                        
                        // Jaga agar pengguna tetap terlihat di peta
                        const bounds = L.latLngBounds([[targetLat, targetLng], [userLat, userLng]]);
                        map.fitBounds(bounds, { padding: [40, 40], maxZoom: 17 });
                        
                        updateButtonStates();
                    },
                    (error) => {
                        locationStatus.innerHTML = "<span class='text-red-500'>Gagal GPS: Silakan aktifkan Lokasi</span>";
                    },
                    { enableHighAccuracy: true, maximumAge: 0, timeout: 10000 }
                );
            }
        }
        
        initCamera();
        initLocation();
        
        // Mengambil foto snapshot dari video
        function takeSnapshot() {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const ctx = canvas.getContext('2d');
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            return canvas.toDataURL('image/png');
        }
        
        const btnClockIn = document.getElementById('btn-clock-in');
        if (btnClockIn) {
            btnClockIn.addEventListener('click', async () => {
                if (!userLat) return window.showToast("Menunggu GPS...", "warning");
                if (!isCameraActive) return window.showToast("Kamera tidak aktif!", "warning");
                btnClockIn.disabled = true;
                btnClockIn.innerHTML = "Memproses...";
                
                try {
                    const response = await fetch('{{ route('absensi.clock_in') }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({
                            photo: takeSnapshot(),
                            latitude: userLat, longitude: userLng,
                            accuracy: userAccuracy, is_mocked: isMocked, is_desktop: isDesktop
                        })
                    });
                    const data = await response.json();
                    if (data.success) window.location.reload();
                    else { window.showToast(data.message, "error"); btnClockIn.disabled = false; btnClockIn.innerHTML = "ABSEN MASUK"; }
                } catch (err) { window.showToast("Terjadi kesalahan server", "error"); btnClockIn.disabled = false; }
            });
        }
        
        const btnClockOut = document.getElementById('btn-clock-out');
        if (btnClockOut) {
            btnClockOut.addEventListener('click', async () => {
                const report = document.getElementById('activity_report').value;
                if (!report) return window.showToast("Mohon isi laporan aktifitas!", "warning");
                if (!isCameraActive) return window.showToast("Kamera tidak aktif!", "warning");
                btnClockOut.disabled = true;
                btnClockOut.innerHTML = "Mengirim...";
                
                try {
                    const response = await fetch('{{ route('absensi.clock_out') }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({
                            photo: takeSnapshot(),
                            latitude: userLat, longitude: userLng,
                            activity_report: report,
                            accuracy: userAccuracy, is_mocked: isMocked, is_desktop: isDesktop
                        })
                    });
                    const data = await response.json();
                    if (data.success) window.location.reload();
                    else { window.showToast(data.message, "error"); btnClockOut.disabled = false; btnClockOut.innerHTML = "ABSEN PULANG"; }
                } catch (err) { window.showToast("Terjadi kesalahan server", "error"); btnClockOut.disabled = false; }
            });
        }

        // Logika untuk form pengajuan izin (membatasi tanggal minimal)
        const izinStartDate = document.getElementById('izin_start_date');
        const izinEndDate = document.getElementById('izin_end_date');
        if (izinStartDate && izinEndDate) {
            izinStartDate.addEventListener('change', function() {
                // Set nilai minimum tanggal selesai sesuai dengan tanggal mulai yang dipilih
                izinEndDate.min = this.value;
                // Jika tanggal selesai saat ini lebih kecil dari tanggal mulai yang baru, ubah nilainya
                if (izinEndDate.value < this.value) {
                    izinEndDate.value = this.value;
                }
            });
        }
    </script>
</x-peserta-layout>
