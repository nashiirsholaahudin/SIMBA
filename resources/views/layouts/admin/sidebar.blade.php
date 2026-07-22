<div class="fixed inset-y-0 left-0 z-[1050] w-64 bg-white border-r border-gray-100 transition-transform duration-300 transform md:translate-x-0" :class="{'translate-x-0': openSidebar, '-translate-x-full': !openSidebar}" id="sidebar">
    <div class="flex items-center h-20 px-6 border-b border-gray-50">
        <div class="flex items-center space-x-3">
            <img src="{{ asset('img/logo-simba.png') }}" alt="Logo SIMBA" class="h-10 w-auto object-contain">
            
        </div>
    </div>


    
    <nav class="mt-4 px-6 space-y-1.5">
        <div class="pb-2">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-4">Main Menu</span>
        </div>

        <a href="{{ route('dashboard') }}" class="group flex items-center px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-gray-500 hover:bg-indigo-50 hover:text-indigo-600' }}">
            <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('dashboard') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="font-semibold text-sm">Dashboard</span>
        </a>

        <div class="pt-6 pb-2">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-4">User Management</span>
        </div>

        <a href="{{ route('admin.pembimbing.index') }}" class="group flex items-center px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('admin.pembimbing.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-gray-500 hover:bg-indigo-50 hover:text-indigo-600' }}">
            <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('admin.pembimbing.*') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            <span class="font-semibold text-sm">Pembimbing</span>
        </a>

        <a href="{{ route('admin.peserta.index') }}" class="group flex items-center px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('admin.peserta.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-gray-500 hover:bg-indigo-50 hover:text-indigo-600' }}">
            <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('admin.peserta.*') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
            <span class="font-semibold text-sm">Peserta Magang</span>
        </a>

        <div class="pt-6 pb-2">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-4">Laporan</span>
        </div>

        <a href="{{ route('admin.recap.index') }}" class="group flex items-center px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('admin.recap.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-gray-500 hover:bg-indigo-50 hover:text-indigo-600' }}">
            <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('admin.recap.*') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a4 4 0 014-4h4m0 0l-4-4m4 4l-4 4m6-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="font-semibold text-sm">Rekap Kehadiran</span>
        </a>

        <div class="pt-6 pb-2">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-4">System Settings</span>
        </div>

        <a href="{{ route('admin.settings') }}" class="group flex items-center px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('admin.settings') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-gray-500 hover:bg-indigo-50 hover:text-indigo-600' }}">
            <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('admin.settings') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <span class="font-semibold text-sm">Pengaturan</span>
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

