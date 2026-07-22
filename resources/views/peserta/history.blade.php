<x-peserta-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Riwayat Kehadiran</h1>
                <p class="text-sm text-gray-500 mt-1">Daftar lengkap absensi dan status izin Anda.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="group px-6 py-3 bg-white border border-gray-100 text-gray-600 font-bold rounded-2xl shadow-sm hover:shadow-md hover:bg-gray-50 transition-all flex items-center transform hover:-translate-y-0.5 active:scale-95">
                <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-6 md:py-10 bg-gradient-to-br from-slate-50 via-indigo-50/30 to-purple-50/30 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-xl overflow-hidden shadow-2xl rounded-[2.5rem] border border-white/20">
                <div class="p-6 md:p-10">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-2xl font-black text-gray-800 flex items-center">
                            <span class="w-2 h-8 bg-indigo-600 rounded-full mr-4"></span>
                            Log Kehadiran
                        </h3>
                        <div class="flex gap-2">
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-600 text-[10px] font-black rounded-full uppercase tracking-tighter">
                                {{ count($attendances) }} Entri Terdaftar
                            </span>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-3xl border border-gray-100 shadow-inner bg-white">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50/50 text-gray-400 text-[10px] font-black uppercase tracking-[0.2em]">
                                        <th class="px-8 py-5">Tanggal</th>
                                        <th class="px-8 py-5">Status</th>
                                        <th class="px-8 py-5">Jam Masuk</th>
                                        <th class="px-8 py-5">Jam Pulang</th>
                                        <th class="px-8 py-5 text-right">Laporan / Detail</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @forelse($attendances as $attendance)
                                        <tr class="hover:bg-indigo-50/20 transition-colors group">
                                            <td class="px-8 py-6 whitespace-nowrap">
                                                <div class="flex flex-col">
                                                    <span class="text-sm font-black text-gray-800">
                                                        {{ \Carbon\Carbon::parse($attendance->date)->translatedFormat('d F Y') }}
                                                    </span>
                                                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tight">
                                                        {{ \Carbon\Carbon::parse($attendance->date)->translatedFormat('l') }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="px-8 py-6 whitespace-nowrap">
                                                @if($attendance->status == 'hadir')
                                                    <span class="px-3 py-1.5 bg-emerald-50 text-emerald-600 text-[10px] font-black rounded-xl uppercase border border-emerald-100/50">Hadir</span>
                                                @elseif($attendance->status == 'izin')
                                                    <span class="px-3 py-1.5 bg-amber-50 text-amber-600 text-[10px] font-black rounded-xl uppercase border border-amber-100/50">Izin</span>
                                                @else
                                                    <span class="px-3 py-1.5 bg-rose-50 text-rose-600 text-[10px] font-black rounded-xl uppercase border border-rose-100/50">{{ $attendance->status }}</span>
                                                @endif
                                            </td>
                                            <td class="px-8 py-6 whitespace-nowrap">
                                                @if($attendance->clock_in_time)
                                                    <div class="flex flex-col">
                                                        <span class="text-sm font-black text-slate-700 tabular-nums">{{ \Carbon\Carbon::parse($attendance->clock_in_time)->format('H:i') }}</span>
                                                        @if($attendance->clock_in_status)
                                                            <span class="text-[9px] font-bold {{ $attendance->clock_in_status == 'Terlambat' ? 'text-rose-500' : 'text-emerald-500' }} uppercase tracking-tighter">{{ $attendance->clock_in_status }}</span>
                                                        @endif
                                                    </div>
                                                @else
                                                    <div class="w-8 h-1 bg-gray-100 rounded-full"></div>
                                                @endif
                                            </td>
                                            <td class="px-8 py-6 whitespace-nowrap">
                                                @if($attendance->clock_out_time)
                                                    <div class="flex flex-col">
                                                        <span class="text-sm font-black text-slate-700 tabular-nums">{{ \Carbon\Carbon::parse($attendance->clock_out_time)->format('H:i') }}</span>
                                                        @if($attendance->clock_out_status)
                                                            <span class="text-[9px] font-bold {{ $attendance->clock_out_status == 'Pulang Awal' ? 'text-amber-600' : 'text-emerald-500' }} uppercase tracking-tighter">{{ $attendance->clock_out_status }}</span>
                                                        @endif
                                                    </div>
                                                @else
                                                    <div class="w-8 h-1 bg-gray-100 rounded-full"></div>
                                                @endif
                                            </td>
                                            <td class="px-8 py-6 text-right">
                                                @if($attendance->status == 'izin')
                                                    <div class="flex flex-col items-end text-right">
                                                        @if($attendance->izin_start_date && $attendance->izin_end_date)
                                                            <span class="text-[9px] font-bold text-indigo-500 uppercase tracking-tighter mb-1">
                                                                Periode: {{ \Carbon\Carbon::parse($attendance->izin_start_date)->translatedFormat('d M') }} - {{ \Carbon\Carbon::parse($attendance->izin_end_date)->translatedFormat('d M Y') }}
                                                            </span>
                                                        @endif
                                                        <span class="text-xs text-gray-500 italic max-w-[200px] truncate" title="{{ $attendance->izin_reason }}">"{{ $attendance->izin_reason }}"</span>
                                                        <div class="mt-2">
                                                            @if($attendance->izin_status == 'menunggu')
                                                                <span class="inline-flex items-center text-[9px] font-black text-amber-600 bg-amber-50 px-2 py-1 rounded-lg border border-amber-100 uppercase">
                                                                    <svg class="w-2.5 h-2.5 mr-1 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                                    Menunggu
                                                                </span>
                                                            @elseif($attendance->izin_status == 'disetujui')
                                                                <span class="text-[9px] font-black text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-100 uppercase tracking-tighter">Disetujui</span>
                                                            @else
                                                                <span class="text-[9px] font-black text-rose-600 bg-rose-50 px-2 py-1 rounded-lg border border-rose-100 uppercase tracking-tighter">Ditolak</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @elseif($attendance->activity_report)
                                                    <div class="flex flex-col items-end">
                                                        <p class="text-xs text-gray-600 max-w-[250px] leading-relaxed line-clamp-2 italic" title="{{ $attendance->activity_report }}">
                                                            {{ $attendance->activity_report }}
                                                        </p>
                                                    </div>
                                                @else
                                                    <span class="text-[10px] font-bold text-gray-300 uppercase italic">Tidak Ada Laporan</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-8 py-24 text-center">
                                                <div class="flex flex-col items-center">
                                                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                                        <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    </div>
                                                    <p class="text-gray-400 font-bold tracking-tight uppercase text-xs">Belum ada riwayat absensi terdaftar</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="mt-8 flex flex-col md:flex-row items-center justify-between gap-4 p-6 bg-slate-50 rounded-3xl border border-gray-100 shadow-inner">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-indigo-100 rounded-2xl flex items-center justify-center mr-4">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <p class="text-xs text-gray-500 font-medium max-w-md">
                                Riwayat ini mencakup semua aktifitas absensi harian dan pengajuan izin Anda. Jika terdapat kesalahan data, silakan hubungi Pembimbing Anda.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-peserta-layout>

