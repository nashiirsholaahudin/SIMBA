<nav class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-40">
    <div class="max-w-full mx-auto px-4 sm:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center md:hidden">
                <button @click="openSidebar = !openSidebar" class="p-3 rounded-2xl text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 transition-all duration-200">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': openSidebar, 'inline-flex': !openSidebar }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !openSidebar, 'inline-flex': openSidebar }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="flex items-center space-x-6 ml-auto">
                <!-- Real-time Clock -->
                <div x-data="{ 
                    time: '', 
                    date: '',
                    updateClock() {
                        const now = new Date();
                        this.time = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                        this.date = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long' });
                    }
                }" x-init="updateClock(); setInterval(() => updateClock(), 1000)" class="hidden lg:flex flex-col items-end leading-none space-y-1">
                    <span class="text-lg font-black text-indigo-600 tabular-nums tracking-tight" x-text="time"></span>
                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-[0.2em]" x-text="date"></span>
                </div>

                <div class="flex items-center pl-6 border-l border-gray-100">
                    <div class="text-right mr-4 hidden sm:block">
                        <p class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-widest">Super Administrator</p>
                    </div>
                    <div class="group relative">
                        <div class="h-11 w-11 rounded-2xl bg-gradient-to-br from-indigo-600 to-blue-700 flex items-center justify-center text-white font-bold shadow-lg shadow-indigo-200 cursor-pointer transition-transform duration-200 hover:scale-105 active:scale-95">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>


