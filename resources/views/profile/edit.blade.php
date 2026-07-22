@php
    $layout = 'app-layout';
    if (Auth::user()->hasRole('admin')) {
        $layout = 'admin-layout';
    } elseif (Auth::user()->hasRole('pembimbing')) {
        $layout = 'pembimbing-layout';
    } elseif (Auth::user()->hasRole('peserta')) {
        $layout = 'peserta-layout';
    }
@endphp

<x-dynamic-component :component="$layout">
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <div class="p-3 bg-indigo-600 rounded-2xl shadow-lg shadow-indigo-100">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-black text-gray-900 tracking-tight">Profil Saya</h1>
                <p class="text-sm text-gray-500">Kelola informasi akun dan keamanan Anda.</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-8">
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl shadow-sm flex items-center">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="font-bold text-sm">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('status') === 'password-updated')
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl shadow-sm flex items-center">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="font-bold text-sm">Kata sandi berhasil diperbarui.</span>
            </div>
        @endif

        <!-- Informasi Profil -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-50 flex items-center space-x-3">
                <div class="w-8 h-8 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </div>
                <h3 class="text-lg font-black text-gray-900">Informasi Pribadi</h3>
            </div>
            
            <form method="post" action="{{ route('profile.update') }}" class="p-8 space-y-6">
                @csrf
                @method('patch')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div class="space-y-2">
                        <label for="name" class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="block w-full bg-gray-50 border-gray-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all px-4 py-3 font-semibold text-gray-700">
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <!-- Username (Readonly) -->
                    <div class="space-y-2">
                        <label for="username" class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Username</label>
                        <input id="username" type="text" value="{{ $user->username }}" disabled class="block w-full bg-gray-100 border-gray-100 rounded-2xl px-4 py-3 font-semibold text-gray-400 cursor-not-allowed">
                        <p class="text-[10px] text-gray-400 mt-1 ml-1">* Username tidak dapat diubah.</p>
                    </div>

                    <!-- Nomor Telepon -->
                    @if($user->hasRole('peserta') || $user->hasRole('pembimbing'))
                    <div class="space-y-2">
                        <label for="nomor_telepon" class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Nomor Telepon / WA</label>
                        <input id="nomor_telepon" name="nomor_telepon" type="text" value="{{ old('nomor_telepon', $user->peserta->nomor_telepon ?? ($user->pembimbing->nomor_telepon ?? '')) }}" class="block w-full bg-gray-50 border-gray-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all px-4 py-3 font-semibold text-gray-700">
                        <x-input-error class="mt-2" :messages="$errors->get('nomor_telepon')" />
                    </div>
                    @endif

                    <!-- Role Specific Info -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">
                            @if($user->hasRole('peserta')) Asal Instansi @elseif($user->hasRole('pembimbing')) Jabatan @else Peran @endif
                        </label>
                        <div class="block w-full bg-gray-100 border-gray-100 rounded-2xl px-4 py-3 font-bold text-indigo-600">
                            @if($user->hasRole('peserta'))
                                {{ $user->peserta?->asal_instansi }}
                            @elseif($user->hasRole('pembimbing'))
                                {{ $user->pembimbing?->jabatan }}
                            @else
                                Administrator
                            @endif
                        </div>
                    </div>
                </div>

                @if($user->hasRole('peserta'))
                <div class="p-4 bg-indigo-50/50 rounded-2xl border border-indigo-100/50 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center">
                        <div class="p-2 bg-white rounded-xl shadow-sm mr-3">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest">Bidang Penempatan</div>
                            <div class="text-sm font-black text-indigo-900">{{ $user->peserta?->bidang }}</div>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="p-2 bg-white rounded-xl shadow-sm mr-3">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest">Pembimbing</div>
                            <div class="text-sm font-black text-indigo-900">{{ $user->peserta->pembimbing?->name ?? '-' }}</div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="flex items-center justify-end pt-4">
                    <button type="submit" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-2xl shadow-lg shadow-indigo-100 transition-all active:scale-[0.98]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Keamanan -->
        @if (Auth::user()->hasRole('admin'))
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-50 flex items-center space-x-3">
                <div class="w-8 h-8 bg-rose-50 rounded-lg flex items-center justify-center text-rose-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h3 class="text-lg font-black text-gray-900">Ubah Kata Sandi</h3>
            </div>
            
            <form method="post" action="{{ route('password.update') }}" class="p-8 space-y-6">
                @csrf
                @method('put')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label for="current_password" class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Kata Sandi Saat Ini</label>
                        <input id="current_password" name="current_password" type="password" class="block w-full bg-gray-50 border-gray-100 rounded-2xl focus:ring-4 focus:ring-rose-500/10 focus:border-rose-500 transition-all px-4 py-3 font-semibold text-gray-700">
                        <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                    </div>

                    <div class="space-y-2">
                        <label for="password" class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Kata Sandi Baru</label>
                        <input id="password" name="password" type="password" class="block w-full bg-gray-50 border-gray-100 rounded-2xl focus:ring-4 focus:ring-rose-500/10 focus:border-rose-500 transition-all px-4 py-3 font-semibold text-gray-700">
                        <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                    </div>

                    <div class="space-y-2">
                        <label for="password_confirmation" class="text-xs font-bold text-gray-400 uppercase tracking-widest ml-1">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="block w-full bg-gray-50 border-gray-100 rounded-2xl focus:ring-4 focus:ring-rose-500/10 focus:border-rose-500 transition-all px-4 py-3 font-semibold text-gray-700">
                        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                    </div>
                </div>

                <div class="flex items-center justify-end pt-4">
                    <button type="submit" class="px-8 py-3 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-2xl shadow-lg shadow-rose-100 transition-all active:scale-[0.98]">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
        @endif
    </div>
</x-dynamic-component>
