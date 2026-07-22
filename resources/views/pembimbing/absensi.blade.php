<x-pembimbing-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-black text-gray-900 tracking-tight">Data Kehadiran</h1>
        <p class="text-sm text-gray-500 mt-1">Monitoring kehadiran dan laporan harian peserta magang.</p>
    </x-slot>

    <div class="py-6 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Filter & Pencarian -->
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
                <form action="{{ route('pembimbing.absensi') }}" method="GET" class="flex flex-col md:flex-row items-center gap-4">
                    <div class="flex-1 w-full relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" 
                               name="search" 
                               value="{{ $search ?? '' }}"
                               placeholder="Cari nama peserta..." 
                               class="block w-full pl-10 pr-4 py-2.5 bg-gray-50 border-gray-100 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                    </div>
                    <div class="flex items-center gap-2 w-full md:w-auto">
                        <button type="submit" class="w-full md:w-auto px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold transition-all shadow-lg shadow-indigo-100">
                            Cari
                        </button>
                        @if($search)
                            <a href="{{ route('pembimbing.absensi') }}" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl text-sm font-bold transition-all">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Tabel Kehadiran -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Peserta</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Tanggal</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Masuk</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Pulang</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Aktivitas</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">Status</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($attendances as $item)
                            <tr class="hover:bg-gray-50/50 transition-all group">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-3">
                                        <div class="h-9 w-9 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-sm">
                                            {{ substr($item->user->name, 0, 1) }}
                                        </div>
                                        <span class="text-sm font-bold text-gray-900">{{ $item->user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">
                                    {{ \Carbon\Carbon::parse($item->date)->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($item->clock_in_time)
                                        <div class="flex flex-col">
                                            <span class="text-sm font-bold text-gray-800">{{ $item->clock_in_time }}</span>
                                            <div class="flex items-center space-x-1 mt-1">
                                                <span class="text-[10px] px-1.5 py-0.5 rounded-md font-bold uppercase {{ $item->clock_in_status == 'Terlambat' ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-600' }}">
                                                    {{ $item->clock_in_status }}
                                                </span>
                                                @if($item->is_mocked)
                                                    <span class="text-[10px] px-1.5 py-0.5 rounded-md bg-red-600 text-white font-black animate-pulse">PALSU</span>
                                                @endif
                                                @if($item->clock_in_photo)
                                                    <a href="{{ Storage::url($item->clock_in_photo) }}" target="_blank" class="text-gray-400 hover:text-indigo-600">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-gray-300 text-xs italic">--:--</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($item->clock_out_time)
                                        <div class="flex flex-col">
                                            <span class="text-sm font-bold text-gray-800">{{ $item->clock_out_time }}</span>
                                            <div class="flex items-center space-x-1 mt-1">
                                                <span class="text-[10px] px-1.5 py-0.5 rounded-md font-bold uppercase {{ $item->clock_out_status == 'Pulang Awal' ? 'bg-amber-50 text-amber-600' : 'bg-green-50 text-green-600' }}">
                                                    {{ $item->clock_out_status }}
                                                </span>
                                                @if($item->clock_out_photo)
                                                    <a href="{{ Storage::url($item->clock_out_photo) }}" target="_blank" class="text-gray-400 hover:text-indigo-600">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-gray-300 text-xs italic">--:--</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="max-w-xs truncate text-xs text-gray-600 font-medium italic" title="{{ $item->activity_report }}">
                                        {{ $item->activity_report ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                        {{ $item->status == 'hadir' ? 'bg-emerald-100 text-emerald-700' : 
                                          ($item->status == 'izin' ? 'bg-indigo-100 text-indigo-700' : 'bg-rose-100 text-rose-700') }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @if($item->status == 'hadir')
                                        <form action="{{ route('pembimbing.reject_absensi', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menolak absensi ini?')">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 hover:text-rose-700 text-xs font-bold rounded-xl transition-all shadow-sm">
                                                Tolak
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-20 text-center">
                                    <p class="text-gray-400 text-sm font-medium">Tidak ada data kehadiran ditemukan.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Navigasi Halaman Data -->
            <div class="py-4">
                {{ $attendances->links() }}
            </div>
        </div>
    </div>
</x-pembimbing-layout>
