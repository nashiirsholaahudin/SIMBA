<x-pembimbing-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Verifikasi Izin</h1>
                <p class="text-sm text-gray-500 mt-1">Tinjau dan kelola permohonan izin/cuti peserta bimbingan Anda.</p>
            </div>
            <div class="flex items-center space-x-3 bg-white p-1.5 rounded-2xl shadow-sm border border-gray-100">
                <div class="px-4 py-2 bg-indigo-50 rounded-xl">
                    <span class="text-xs font-bold text-indigo-600 uppercase tracking-widest">Total: {{ $allIzin->count() }}</span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50/50 min-h-screen" x-data="{ activeTab: 'all' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-2xl shadow-sm mb-6 flex items-center" x-data="{ show: true }" x-show="show" x-transition>
                    <svg class="w-5 h-5 mr-3 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                    <button @click="show = false" class="ml-auto text-emerald-400 hover:text-emerald-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif

            <!-- Tabs -->
            <div class="flex items-center space-x-1 bg-gray-200/50 p-1 rounded-2xl w-full md:w-max mb-6">
                <button @click="activeTab = 'all'" :class="activeTab === 'all' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all duration-200">Semua</button>
                <button @click="activeTab = 'menunggu'" :class="activeTab === 'menunggu' ? 'bg-white text-indigo-600 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all duration-200">Menunggu</button>
                <button @click="activeTab = 'disetujui'" :class="activeTab === 'disetujui' ? 'bg-white text-emerald-600 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all duration-200">Disetujui</button>
                <button @click="activeTab = 'ditolak'" :class="activeTab === 'ditolak' ? 'bg-white text-rose-600 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all duration-200">Ditolak</button>
            </div>
            
            <div class="grid grid-cols-1 gap-6">
                @forelse($allIzin as $izin)
                    <div x-show="activeTab === 'all' || activeTab === '{{ $izin->izin_status }}'" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="bg-white border border-gray-100 rounded-[2.5rem] p-6 md:p-8 shadow-sm hover:shadow-xl hover:shadow-indigo-500/5 transition-all duration-300 group">
                        
                        <div class="flex flex-col lg:flex-row gap-8">
                            <!-- Left: User Info -->
                            <div class="flex-1">
                                <div class="flex items-center space-x-4 mb-6">
                                    <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center text-white text-xl font-black shadow-lg shadow-indigo-100 group-hover:scale-110 transition-transform duration-300">
                                        {{ substr($izin->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <h4 class="text-xl font-black text-gray-900 tracking-tight">{{ $izin->user->name }}</h4>
                                        <div class="flex items-center text-sm text-gray-400 font-semibold mt-0.5">
                                            <svg class="w-4 h-4 mr-1.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            @if($izin->izin_start_date && $izin->izin_end_date)
                                                {{ \Carbon\Carbon::parse($izin->izin_start_date)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($izin->izin_end_date)->translatedFormat('d M Y') }}
                                            @else
                                                {{ \Carbon\Carbon::parse($izin->date)->translatedFormat('l, d F Y') }}
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 rounded-3xl p-6 mb-6 relative overflow-hidden group/reason">
                                    <div class="absolute top-0 right-0 p-4 opacity-5">
                                        <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11M10 21L10 18C10 16.8954 9.10457 16 8 16H5C4.44772 16 4 15.5523 4 15V9C4 8.44772 4.44772 8 5 8H9C9.55228 8 10 8.44772 10 9V11"></path></svg>
                                    </div>
                                    <p class="text-gray-700 leading-relaxed font-medium">"{{ $izin->izin_reason }}"</p>
                                </div>

                                @if($izin->izin_photo)
                                    <div class="space-y-3">
                                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-4">Lampiran Bukti</span>
                                        <div class="relative inline-block group/img">
                                            <img src="{{ Storage::url($izin->izin_photo) }}" class="w-full md:w-64 h-40 object-cover rounded-3xl border-4 border-white shadow-md group-hover/img:scale-[1.02] transition-transform duration-300">
                                            <a href="{{ Storage::url($izin->izin_photo) }}" target="_blank" class="absolute inset-0 flex items-center justify-center bg-indigo-900/40 backdrop-blur-sm opacity-0 group-hover/img:opacity-100 rounded-3xl transition-opacity duration-300">
                                                <span class="bg-white text-indigo-600 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest shadow-xl">Lihat Foto</span>
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Right: Status & Action -->
                            <div class="lg:w-80 flex flex-col justify-between border-t lg:border-t-0 lg:border-l border-gray-100 pt-8 lg:pt-0 lg:pl-8">
                                <div class="mb-6">
                                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 block">Status Pengajuan</span>
                                    @if($izin->izin_status == 'menunggu')
                                        <div class="inline-flex items-center px-4 py-2 bg-amber-50 text-amber-600 rounded-xl border border-amber-100">
                                            <div class="w-2 h-2 bg-amber-500 rounded-full mr-2 animate-pulse"></div>
                                            <span class="text-xs font-black uppercase tracking-widest">Menunggu</span>
                                        </div>
                                    @elseif($izin->izin_status == 'disetujui')
                                        <div class="inline-flex items-center px-4 py-2 bg-emerald-50 text-emerald-600 rounded-xl border border-emerald-100">
                                            <div class="w-2 h-2 bg-emerald-500 rounded-full mr-2"></div>
                                            <span class="text-xs font-black uppercase tracking-widest">Disetujui</span>
                                        </div>
                                    @else
                                        <div class="inline-flex items-center px-4 py-2 bg-rose-50 text-rose-600 rounded-xl border border-rose-100">
                                            <div class="w-2 h-2 bg-rose-500 rounded-full mr-2"></div>
                                            <span class="text-xs font-black uppercase tracking-widest">Ditolak</span>
                                        </div>
                                    @endif
                                </div>

                                @if($izin->izin_status == 'menunggu')
                                    <form action="{{ route('pembimbing.verify_izin', $izin->id) }}" method="POST" class="space-y-4">
                                        @csrf
                                        <div>
                                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-2">Catatan Verifikasi</label>
                                            <textarea name="note" rows="3" class="w-full bg-gray-50 border-gray-100 rounded-2xl text-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all placeholder:text-gray-400" placeholder="Tambahkan alasan atau pesan..."></textarea>
                                        </div>
                                        <div class="flex gap-2">
                                            <button type="submit" name="status" value="disetujui" class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white py-3 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-emerald-100 transition-all active:scale-95">Setujui</button>
                                            <button type="submit" name="status" value="ditolak" class="flex-1 bg-gray-100 hover:bg-rose-50 hover:text-rose-600 text-gray-500 py-3 rounded-2xl font-black text-xs uppercase tracking-widest transition-all active:scale-95 border border-transparent hover:border-rose-100">Tolak</button>
                                        </div>
                                    </form>
                                @else
                                    <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
                                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 block">Catatan Verifikasi</span>
                                        <p class="text-sm text-gray-600 font-medium italic leading-relaxed">
                                            {{ $izin->izin_verification_note ? '"' . $izin->izin_verification_note . '"' : 'Tidak ada catatan.' }}
                                        </p>
                                        <div class="mt-4 pt-4 border-t border-gray-200/50 flex items-center justify-between">
                                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Terverifikasi pada</span>
                                            <span class="text-[10px] text-gray-500 font-black">{{ \Carbon\Carbon::parse($izin->updated_at)->format('d/m/y H:i') }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-[2.5rem] p-16 text-center shadow-sm border border-gray-100">
                        <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight mb-2">Belum Ada Pengajuan</h3>
                        <p class="text-gray-500 text-sm max-w-xs mx-auto">Saat ini belum ada peserta bimbingan Anda yang mengajukan izin atau cuti.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-pembimbing-layout>

