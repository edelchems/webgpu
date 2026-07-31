<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Kasir')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] {
            display: none !important;
        }

        /* Sembunyikan scrollbar tapi tetap bisa di-scroll */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

    </style>
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased overflow-hidden selection:bg-violet-200">

    <div @yield('alpine-data') class="h-screen w-full flex flex-col">

        <header class="h-16 bg-white border-b border-slate-200 shadow-sm px-4 flex items-center justify-between shrink-0 z-10">
            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard.index') }}" class="w-10 h-10 flex items-center justify-center bg-slate-100 text-slate-500 rounded-xl hover:bg-rose-100 hover:text-rose-600 transition-colors" title="Keluar dari POS">
                    <i class="ph-bold ph-power text-lg"></i>
                </a>
                <div class="h-8 w-px bg-slate-200"></div>
                <div>
                    <h1 class="text-sm font-black text-slate-900 tracking-tight">{{ $unit->name ?? 'Unit Usaha' }}</h1>
                    <p class="text-[10px] font-bold text-violet-600 uppercase tracking-widest">Sistem Kasir</p>
                </div>
            </div>

            <div class="flex items-center justify-center flex-1 mx-4">
                @yield('header-center')
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right hidden md:block">
                    <p class="text-xs font-black text-slate-800">{{ strtoupper(substr($cashier->name ?? 'Kasir', 0, 2)) }}</p>
                    <p class="text-[9px] font-bold text-emerald-600 uppercase tracking-widest flex items-center justify-end gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block animate-pulse"></span> Kasir Aktif
                    </p>
                </div>
                <div class="w-10 h-10 rounded-full bg-violet-100 border border-violet-200 flex items-center justify-center text-violet-700 font-black text-sm">
                    {{ substr($cashier->name ?? 'KA', 0, 2) }}
                </div>
            </div>
        </header>

        <main class="flex-1 flex overflow-hidden relative">
            @yield('content')
        </main>

    </div>

    <!-- jQuery & Toastr JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    @stack('scripts')

    <script>
        function desktopApp() {
            return {
                currentTime: '',
                isFullScreen: false,
                
                init() {
                    this.updateTime();
                    setInterval(() => this.updateTime(), 1000);
                    
                    // Deteksi perubahan fullscreen dari tombol keyboard ESC/F11
                    document.addEventListener('fullscreenchange', () => {
                        this.isFullScreen = !!document.fullscreenElement;
                    });
                },
                
                updateTime() {
                    const now = new Date();
                    this.currentTime = now.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short' }) + ' ' + 
                                       now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                },
                
                toggleFullScreen() {
                    if (!document.fullscreenElement) {
                        document.documentElement.requestFullscreen().catch(err => console.log(err));
                    } else {
                        if (document.exitFullscreen) document.exitFullscreen();
                    }
                }
            }
        }
    </script>
</body>
</html>
