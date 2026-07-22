<x-pembimbing-layout>
    <x-slot name="header">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Dashboard Pembimbing</h1>
        <p class="text-sm text-slate-500 mt-1">Pantau kehadiran dan aktifitas peserta magang hari ini.</p>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Stat Card 1 -->
                <div class="bg-gradient-to-br from-indigo-500 to-indigo-700 rounded-2xl p-6 text-white shadow-lg">
                    <h4 class="text-sm font-bold uppercase opacity-80 mb-1">Total Peserta</h4>
                    <p class="text-4xl font-black">{{ $pesertas->count() }}</p>
                    <div class="mt-4 flex items-center text-xs opacity-90">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a7 7 0 017 7v1H1v-1a7 7 0 017-7z"></path></svg>
                        Aktif dalam bimbingan Anda
                    </div>
                </div>

                <!-- Stat Card 2 (Menu Verifikasi) -->
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 flex flex-col justify-between">
                    <div>
                        <h4 class="text-sm font-bold text-gray-400 uppercase mb-1">Verifikasi Izin</h4>
                        <p class="text-3xl font-black text-gray-800">{{ $pendingIzin->count() }} <span class="text-sm font-normal text-gray-500">Menunggu</span></p>
                    </div>
                    <a href="{{ route('pembimbing.izin') }}" class="mt-4 inline-flex items-center justify-center px-4 py-2 bg-indigo-50 text-indigo-700 font-bold rounded-xl hover:bg-indigo-100 transition">
                        Kelola Perizinan
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>

                <!-- Stat Card 3 -->
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                    <h4 class="text-sm font-bold text-gray-400 uppercase mb-1">Hari Ini</h4>
                    <p class="text-2xl font-black text-gray-800">{{ now()->format('d F Y') }}</p>
                    <p class="text-xs text-indigo-600 mt-2 font-semibold italic">Selamat Bertugas!</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-6">
                <div class="flex justify-between items-center mb-4 border-b pb-2">
                    <h3 class="text-xl font-bold text-gray-800">Pantauan Absensi Peserta Magang</h3>
                    <a href="{{ route('pembimbing.absensi') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800 flex items-center">
                        Lihat Semua Riwayat & Aktivitas
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Peserta</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Instansi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Absen Terakhir</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($pesertas as $peserta)
                                @php
                                    $latestAttendance = $peserta->user->absensi->first();
                                @endphp
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-indigo-100 rounded-full flex items-center justify-center">
                                                <span class="text-indigo-800 font-bold">{{ substr($peserta->user->name, 0, 1) }}</span>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $peserta->user->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $peserta->nomor_telepon }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $peserta->asal_instansi }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        @if($latestAttendance)
                                            <div>{{ \Carbon\Carbon::parse($latestAttendance->date)->format('d M Y') }}</div>
                                            <div class="text-xs space-y-1 mt-1">
                                                <div class="flex items-center">
                                                    <span class="font-bold mr-1">In:</span> {{ $latestAttendance->clock_in_time ?? '-' }}
                                                    @if($latestAttendance->clock_in_status)
                                                        <span class="ml-2 text-[9px] px-1.5 py-0.5 rounded-full {{ $latestAttendance->clock_in_status == 'Terlambat' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }} font-bold uppercase">
                                                            {{ $latestAttendance->clock_in_status }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="flex items-center">
                                                    <span class="font-bold mr-1">Out:</span> {{ $latestAttendance->clock_out_time ?? '-' }}
                                                    @if($latestAttendance->clock_out_status)
                                                        <span class="ml-2 text-[9px] px-1.5 py-0.5 rounded-full {{ $latestAttendance->clock_out_status == 'Pulang Awal' ? 'bg-yellow-100 text-yellow-600' : 'bg-green-100 text-green-600' }} font-bold uppercase">
                                                            {{ $latestAttendance->clock_out_status }}
                                                        </span>
                                                    @endif
                                                </div>
                                                
                                                <div class="flex items-center space-x-3 mt-2 pt-2 border-t border-gray-100">
                                                    @if($latestAttendance->clock_in_photo)
                                                        <a href="{{ Storage::url($latestAttendance->clock_in_photo) }}" target="_blank" class="text-[10px] text-indigo-600 hover:underline flex items-center">
                                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                            Foto In
                                                        </a>
                                                    @endif
                                                    @if($latestAttendance->clock_out_photo)
                                                        <a href="{{ Storage::url($latestAttendance->clock_out_photo) }}" target="_blank" class="text-[10px] text-purple-600 hover:underline flex items-center">
                                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                            Foto Out
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-gray-400 italic">Belum ada data</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($latestAttendance)
                                            <div class="flex flex-col space-y-2">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    {{ $latestAttendance->status == 'hadir' ? 'bg-green-100 text-green-800' : 
                                                      ($latestAttendance->status == 'izin' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                    {{ ucfirst($latestAttendance->status) }}
                                                </span>
                                                @if($latestAttendance->status == 'hadir' && $latestAttendance->clock_in_latitude)
                                                    <a href="https://www.google.com/maps?q={{ $latestAttendance->clock_in_latitude }},{{ $latestAttendance->clock_in_longitude }}" target="_blank" class="text-[10px] text-blue-600 hover:underline flex items-center">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                        Cek GPS
                                                    </a>
                                                @endif
                                            </div>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-pembimbing-layout>
