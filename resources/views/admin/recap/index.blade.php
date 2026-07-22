<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Rekapitulasi Kehadiran</h1>
                <p class="text-sm text-gray-500 mt-1">Ringkasan kehadiran seluruh peserta magang per periode.</p>
            </div>
            
            <form action="{{ route('admin.recap.index') }}" method="GET" class="flex flex-wrap items-center gap-3 bg-white p-2 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex items-center">
                    <select name="month" class="bg-gray-50 border-none rounded-xl focus:ring-0 font-bold text-gray-700 text-sm">
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="flex items-center border-l border-gray-100 pl-3">
                    <select name="year" class="bg-gray-50 border-none rounded-xl focus:ring-0 font-bold text-gray-700 text-sm">
                        @for($y = date('Y'); $y >= date('Y') - 2; $y--)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <button type="submit" class="p-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition-all active:scale-[0.95] shadow-md shadow-indigo-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
            </form>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Stats Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                $totalHadir = $recapData->sum('hadir');
                $totalIzin = $recapData->sum('izin');
                $totalAlfa = $recapData->sum('alfa');
            @endphp
            
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-emerald-50 rounded-2xl text-emerald-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="text-2xl font-black text-gray-900">{{ $totalHadir }}</div>
                <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Total Hadir</div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-blue-50 rounded-2xl text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                </div>
                <div class="text-2xl font-black text-gray-900">{{ $totalIzin }}</div>
                <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Total Izin</div>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-rose-50 rounded-2xl text-rose-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="text-2xl font-black text-gray-900">{{ $totalAlfa }}</div>
                <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Total Alfa</div>
            </div>
        </div>

        <!-- Recap Table -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-8 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Nama Peserta</th>
                            <th class="px-8 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Instansi</th>
                            <th class="px-4 py-5 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">Hadir</th>
                            <th class="px-4 py-5 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">Izin</th>
                            <th class="px-4 py-5 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">Alfa</th>
                            <th class="px-4 py-5 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">Terlambat</th>
                            <th class="px-4 py-5 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($recapData as $data)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-8 py-6">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-black text-lg mr-4">
                                            {{ substr($data['name'], 0, 1) }}
                                        </div>
                                        <div class="text-sm font-black text-gray-900">{{ $data['name'] }}</div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="text-sm font-bold text-gray-600">{{ $data['asal_instansi'] }}</div>
                                </td>
                                <td class="px-4 py-6 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-emerald-50 text-emerald-600">
                                        {{ $data['hadir'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-6 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-blue-50 text-blue-600">
                                        {{ $data['izin'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-6 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-rose-50 text-rose-600">
                                        {{ $data['alfa'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-6 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-orange-50 text-orange-600">
                                        {{ $data['terlambat'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-6 text-center">
                                    <div class="text-sm font-black text-gray-900">
                                        {{ $data['hadir'] + $data['izin'] + $data['alfa'] }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-8 py-12 text-center text-gray-400 font-bold uppercase tracking-widest text-xs">
                                    Tidak ada data untuk periode ini
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>
