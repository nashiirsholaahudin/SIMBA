<div class="fixed inset-y-0 left-0 z-[1050] w-64 bg-white border-r border-gray-100 transition-transform duration-300 transform md:translate-x-0" :class="{'translate-x-0': openSidebar, '-translate-x-full': !openSidebar}" id="sidebar-pembimbing">
    <div class="flex items-center h-20 px-6 border-b border-gray-50">
        <div class="flex items-center space-x-3">
            <img src="{{ asset('img/logo-simba.png') }}" alt="Logo SIMBA" class="h-10 w-auto object-contain">
        </div>
    </div>
    
    <nav class="mt-4 px-6 space-y-1.5">
        <div class="pb-2">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-4">Menu Utama</span>
        </div>

        <a href="{{ route('dashboard') }}" class="group flex items-center px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-gray-500 hover:bg-indigo-50 hover:text-indigo-600' }}">
            <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('dashboard') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="font-semibold text-sm">Dashboard</span>
        </a>

        <div class="pt-6 pb-2">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-4">Monitoring</span>
        </div>

        <a href="{{ route('pembimbing.izin') }}" class="group flex items-center px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('pembimbing.izin') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-gray-500 hover:bg-indigo-50 hover:text-indigo-600' }}">
            <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('pembimbing.izin') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="font-semibold text-sm">Verifikasi Izin</span>
        </a>

        <a href="{{ route('pembimbing.absensi') }}" class="group flex items-center px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('pembimbing.absensi') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-gray-500 hover:bg-indigo-50 hover:text-indigo-600' }}">
            <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('pembimbing.absensi') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="font-semibold text-sm">Riwayat Kehadiran</span>
        </a>

        <div class="pt-6 pb-2">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-4">Akun</span>
        </div>

        <a href="{{ route('profile.edit') }}" class="group flex items-center px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('profile.edit') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-gray-500 hover:bg-indigo-50 hover:text-indigo-600' }}">
            <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('profile.edit') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span class="font-semibold text-sm">Profil Saya</span>
        </a>
    </nav>
    
    <div class="absolute bottom-8 w-full px-6">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center px-4 py-3.5 text-red-500 bg-red-50 hover:bg-red-100 rounded-2xl transition-all duration-200">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                <span class="font-bold text-sm uppercase tracking-wider">Keluar</span>
            </button>
        </form>
    </div>
</div>

