<!-- Wadah Utama Notifikasi Toast (Diletakkan di pojok kanan bawah) -->
<div id="global-toast-container" class="fixed bottom-5 right-5 z-[9999] flex flex-col gap-3 max-w-sm w-full px-4 sm:px-0 pointer-events-none"></div>

<!-- Overlay Pop-up Loading Global -->
<div id="global-loading-overlay" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white px-8 py-6 rounded-2xl shadow-xl border border-gray-100 flex flex-col items-center space-y-4 max-w-xs text-center transform scale-95 transition-transform duration-300">
        <!-- Indikator Putar (Spinner) -->
        <div class="relative w-12 h-12">
            <div class="absolute inset-0 rounded-full border-4 border-indigo-100"></div>
            <div class="absolute inset-0 rounded-full border-4 border-t-indigo-600 animate-spin"></div>
        </div>
        <div>
            <p class="text-sm font-bold text-gray-900">Memproses Data...</p>
            <p class="text-xs text-gray-500 mt-1">Harap tunggu sebentar, sistem sedang memproses permintaan Anda.</p>
        </div>
    </div>
</div>

<script>
    // Fungsi global untuk menampilkan loading overlay
    window.showLoading = function() {
        const overlay = document.getElementById('global-loading-overlay');
        if (overlay) {
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            // Memberi jeda milidetik agar transisi scale animasi berjalan mulus
            setTimeout(() => {
                const card = overlay.querySelector('div');
                if (card) card.classList.replace('scale-95', 'scale-100');
            }, 10);
        }
    };

    // Fungsi global untuk menyembunyikan loading overlay
    window.hideLoading = function() {
        const overlay = document.getElementById('global-loading-overlay');
        if (overlay) {
            const card = overlay.querySelector('div');
            if (card) card.classList.replace('scale-100', 'scale-95');
            setTimeout(() => {
                overlay.classList.remove('flex');
                overlay.classList.add('hidden');
            }, 150);
        }
    };

    // Fungsi global untuk membuat dan memunculkan toast pemberitahuan
    window.showToast = function(message, type = 'success') {
        const container = document.getElementById('global-toast-container');
        if (!container) return;
        
        // Membuat elemen toast baru
        const toast = document.createElement('div');
        toast.className = 'bg-white rounded-2xl shadow-xl border border-gray-100 p-4 transform translate-y-10 opacity-0 transition-all duration-300 ease-out flex items-start space-x-3 pointer-events-auto cursor-pointer';
        
        const isSuccess = type === 'success';
        const isWarning = type === 'warning';
        
        let iconColor = 'bg-emerald-50 text-emerald-600';
        let iconSvg = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
        let title = 'Berhasil!';
        
        if (isWarning) {
            iconColor = 'bg-amber-50 text-amber-600';
            iconSvg = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
            title = 'Perhatian!';
        } else if (!isSuccess) {
            iconColor = 'bg-rose-50 text-rose-600';
            iconSvg = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
            title = 'Terjadi Kesalahan!';
        }
        
        toast.innerHTML = `
            <div class="flex-shrink-0">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl ${iconColor}">
                    ${iconSvg}
                </span>
            </div>
            <div class="flex-1 pt-0.5">
                <p class="text-sm font-bold text-gray-900">${title}</p>
                <p class="text-xs text-gray-500 mt-1">${message}</p>
            </div>
            <button class="flex-shrink-0 text-gray-400 hover:text-gray-600 transition-colors close-btn">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        `;
        
        container.appendChild(toast);
        
        // Memicu animasi transisi masuk (slide-in & fade-in)
        setTimeout(() => {
            toast.classList.remove('translate-y-10', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');
        }, 10);
        
        // Menyiapkan aksi penutupan toast
        const closeBtn = toast.querySelector('.close-btn');
        const dismiss = () => {
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('translate-y-10', 'opacity-0');
            setTimeout(() => {
                toast.remove();
            }, 300);
        };
        
        closeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            dismiss();
        });
        
        // Klik di area manapun pada toast untuk menutup
        toast.addEventListener('click', dismiss);
        
        // Otomatis menutup toast dalam 4 detik
        setTimeout(dismiss, 4000);
    };

    // Deteksi form submit biasa (bukan AJAX) untuk memicu loading overlay
    document.addEventListener('submit', function(e) {
        // Jangan tampilkan loading jika form menargetkan tab baru (misal cetak PDF)
        if (e.target.target === '_blank') return;
        window.showLoading();
    });

    // Intersepsi API fetch AJAX secara global
    const originalFetch = window.fetch;
    window.fetch = async function(...args) {
        window.showLoading();
        try {
            const response = await originalFetch(...args);
            return response;
        } catch (error) {
            window.showToast("Koneksi gagal atau terjadi kesalahan server.", "error");
            throw error;
        } finally {
            window.hideLoading();
        }
    };

    // Tampilkan notifikasi bawaan Laravel (Flash Session) jika tersedia
    @if(session('success'))
        window.showToast("{{ session('success') }}", 'success');
    @endif

    @if(session('error'))
        window.showToast("{{ session('error') }}", 'error');
    @endif

    @if($errors->any())
        window.showToast("{{ $errors->first() }}", 'error');
    @endif
</script>
