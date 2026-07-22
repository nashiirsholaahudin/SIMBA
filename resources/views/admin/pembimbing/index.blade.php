<x-admin-layout>
    <div x-data="pembimbingManager()" x-on:open-pembimbing-modal.window="openModal($event.detail.mode, $event.detail.data || null)">
        <x-slot name="header">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-black text-gray-900 tracking-tight">Manajemen Pembimbing</h1>
                    <p class="text-sm text-gray-500 mt-1">Daftar mentor dan koordinator lapangan untuk peserta magang.</p>
                </div>
                <button @click="$dispatch('open-pembimbing-modal', { mode: 'create' })" class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-2xl shadow-lg shadow-indigo-100 transition-all active:scale-[0.98]">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Tambah Pembimbing
                </button>
            </div>
        </x-slot>

        <div class="space-y-6">


        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl shadow-sm flex items-center">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Daftar Pembimbing Card -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-8 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Informasi Dasar</th>
                            <th class="px-8 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Jabatan & Bidang</th>
                            <th class="px-8 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Kontak</th>
                            <th class="px-8 py-5 text-right text-xs font-bold text-gray-400 uppercase tracking-widest">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($pembimbings as $p)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-8 py-6">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold text-lg mr-4">
                                            {{ substr($p->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-black text-gray-900">{{ $p->user->name }}</div>
                                            <div class="text-xs text-gray-400 font-medium">@ {{ $p->user->username }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="text-sm font-bold text-gray-700">{{ $p->jabatan }}</div>
                                    <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-600 mt-1 uppercase tracking-wider">
                                        {{ $p->bidang }}
                                    </div>
                                </td>
                                <td class="px-8 py-6 whitespace-nowrap">
                                    <div class="text-sm text-gray-600 font-medium tracking-wide">
                                        {{ $p->nomor_telepon }}
                                    </div>
                                </td>

                                <td class="px-8 py-6 text-right space-x-2">
                                    <button @click="openModal('edit', {{ json_encode($p) }})" class="p-2 text-indigo-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('admin.pembimbing.destroy', $p->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus akun ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-300 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Form (Tambah/Edit) -->
        <div x-show="showModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[2000] overflow-y-auto" 
             x-cloak>

            <!-- Backdrop -->
            <div x-show="showModal" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" 
                 aria-hidden="true"></div>

            <!-- Modal Content -->
            <div class="flex min-h-full items-center justify-center p-4">
                <div x-show="showModal"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden transform transition-all" 
                     @click.away="showModal = false">
                    
                    <div class="px-8 py-6 border-b border-gray-50 flex items-center justify-between">
                        <h3 class="text-xl font-black text-gray-900" x-text="modalMode === 'create' ? 'Tambah Pembimbing' : 'Edit Pembimbing'"></h3>
                        <button @click="showModal = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <form :action="modalAction" method="POST" class="p-8">

                    @csrf
                    <template x-if="modalMode === 'edit'">
                        @method('PUT')
                    </template>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                            <input type="text" name="name" x-model="formData.name" required class="block w-full mt-1 bg-gray-50 border-gray-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all px-4 py-3 font-semibold">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Username</label>
                            <input type="text" name="username" x-model="formData.username" required class="block w-full mt-1 bg-gray-50 border-gray-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all px-4 py-3 font-semibold">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Password</label>
                            <input type="password" name="password" :placeholder="modalMode === 'edit' ? '(Kosongkan jika tidak diubah)' : 'Masukkan password'" :required="modalMode === 'create'" class="block w-full mt-1 bg-gray-50 border-gray-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all px-4 py-3 font-semibold">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Nomor HP / WA</label>
                            <input type="text" name="nomor_telepon" x-model="formData.nomor_telepon" required class="block w-full mt-1 bg-gray-50 border-gray-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all px-4 py-3 font-semibold">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Jabatan</label>
                            <input type="text" name="jabatan" x-model="formData.jabatan" required class="block w-full mt-1 bg-gray-50 border-gray-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all px-4 py-3 font-semibold" placeholder="Contoh: Staff IT">
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Bidang</label>
                            <input type="text" name="bidang" x-model="formData.bidang" required class="block w-full mt-1 bg-gray-50 border-gray-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all px-4 py-3 font-semibold" placeholder="Contoh: Infrastruktur Jaringan">
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-50 flex items-center justify-end space-x-4">
                        <button type="button" @click="showModal = false" class="px-6 py-3 text-sm font-bold text-gray-500 hover:text-gray-700 transition-colors">
                            Batal
                        </button>
                        <button type="submit" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-2xl shadow-lg shadow-indigo-100 transition-all active:scale-[0.98]" x-text="modalMode === 'create' ? 'Simpan' : 'Simpan Perubahan'">
                        </button>

                    </div>
                </form>
            </div>
        </div>
    </div>


    @push('scripts')
    <script>
        function pembimbingManager() {
            return {
                showModal: false,
                modalMode: 'create',
                modalAction: '{{ route("admin.pembimbing.store") }}',
                formData: {
                    name: '',
                    username: '',
                    nomor_telepon: '',
                    jabatan: '',
                    bidang: ''
                },
                openModal(mode, data = null) {
                    this.modalMode = mode;
                    if (mode === 'create') {
                        this.modalAction = '{{ route("admin.pembimbing.store") }}';
                        this.formData = {
                            name: '',
                            username: '',
                            nomor_telepon: '',
                            jabatan: '',
                            bidang: ''
                        };
                    } else {
                        this.modalAction = `/admin/pembimbing/${data.id}`;
                        this.formData = {
                            name: data.user.name,
                            username: data.user.username,
                            nomor_telepon: data.nomor_telepon,
                            jabatan: data.jabatan,
                            bidang: data.bidang
                        };
                    }
                    this.showModal = true;
                }
            }
        }
    </script>
    @endpush
    </div>
</x-admin-layout>


