<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Violet Store By Gugus Pengelola Usaha FTK Undiksha</title>
    @vite('resources/css/app.css')
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <meta name="description"
        content="Violet Store - Katalog penjualan produk dan jasa unggulan dari berbagai unit pengelola usaha di lingkungan Undiksha dan UMKM yang telah bekerja sama dengan Gugus Pengelola Usaha FTK Undiksha. Temukan produk inovasi terbaru dan jasa unggulan, dukung karya anak bangsa, dan nikmati pengalaman berbelanja yang mudah dan aman.">
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-slate-50 font-sans text-slate-800 antialiased" x-data="{
    loginModalOpen: {{ $errors->has('email') ? 'true' : 'false' }},
    logoutModalOpen: false
}">

    <!-- NAVBAR NUANSA UNGU GELAP -->
    <nav class="sticky top-0 z-50 bg-violet-900 border-b border-violet-950 shadow-lg">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">

            <!-- Logo & Judul -->
            <a href="/" class="flex items-center">
                <div class="w-10 h-10 bg-amber-400 rounded-xl flex items-center justify-center shadow-inner">
                    <i class="ph-bold ph-shopping-bag-open text-violet-950 text-2xl"></i>
                </div>
                <div class="ml-3">
                    <span class="block font-normal text-3xl leading-none text-white tracking-tight">Violet Store</span>
                </div>
            </a>

            <!-- Pencarian -->
            <div class="hidden md:flex flex-1 max-w-md mx-8">
                <form action="{{ route('products.search') }}" method="GET"
                    class="relative w-full shadow-inner rounded-2xl">
                    <i class="ph-bold ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" name="q" value="{{ request('q') }}"
                        placeholder="Cari produk unggulan..."
                        class="w-full pl-12 pr-4 py-2 bg-white border-none rounded-xl text-sm focus:ring-4 focus:ring-violet-400/30 transition-all outline-none text-slate-800 font-medium placeholder:text-slate-400">
                </form>
            </div>

            <!-- Menu Kanan -->
            <div class="flex items-center space-x-4">
                <!-- Ikon Keranjang -->
                <a href="{{ route('cart.index') }}"
                    class="p-2 text-violet-100 hover:text-amber-400 transition-colors relative block">
                    <i class="ph-bold ph-shopping-cart text-2xl"></i>
                    @auth
                        @php
                            $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
                        @endphp
                        @if ($cartCount > 0)
                            <!-- Badge Keranjang Warna Emas -->
                            <span
                                class="absolute -top-1 -right-1 w-5 h-5 bg-amber-400 text-[10px] font-black text-violet-950 flex items-center justify-center rounded-full shadow-sm">{{ $cartCount }}</span>
                        @endif
                    @endauth
                </a>

                @auth
                    <!-- User Dropdown -->
                    <div class="relative" x-data="{ userMenuOpen: false }" @click.away="userMenuOpen = false">
                        <button @click="userMenuOpen = !userMenuOpen"
                            class="flex items-center justify-center p-2 sm:px-4 sm:py-2 sm:space-x-2 bg-violet-800 border border-violet-700 text-white rounded-xl text-sm font-medium hover:bg-violet-700 transition cursor-pointer">
                            <i class="ph-bold ph-user text-lg"></i>
                            <span class="hidden sm:block">{{ Auth::user()->name }}</span>
                            <i class="hidden sm:block ph-bold ph-caret-down text-xs transition-transform duration-200"
                                :class="{ 'rotate-180': userMenuOpen }"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="userMenuOpen" x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-2"
                            class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50"
                            style="display: none;">

                            <a href="{{ route('settings.edit') }}"
                                class="flex items-center px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-violet-50 hover:text-violet-700 transition-colors">
                                <i class="ph-bold ph-gear text-lg mr-3"></i> Pengaturan
                            </a>

                            <a href="{{ route('orders.index') }}"
                                class="flex items-center px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-violet-50 hover:text-violet-700 transition-colors">
                                <i class="ph-bold ph-package text-lg mr-3"></i> Pesanan Saya
                            </a>

                            <a href="{{ route('cart.index') }}"
                                class="flex items-center px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-violet-50 hover:text-violet-700 transition-colors">
                                <i class="ph-bold ph-shopping-cart text-lg mr-3"></i> Keranjang Belanja
                            </a>

                            @if (Auth::user()->isAdmin() || Auth::user()->isOperator())
                                <div class="h-px bg-slate-100 my-1"></div>
                                <a href="/dashboard"
                                    class="flex items-center px-4 py-2.5 text-sm font-bold text-violet-700 hover:bg-violet-50 transition-colors">
                                    <i class="ph-bold ph-squares-four text-lg mr-3"></i>
                                    Dashboard {{ Auth::user()->isAdmin() ? 'Admin' : 'Operator' }}
                                </a>
                            @endif

                            <div class="h-px bg-slate-100 my-1"></div>

                            <form x-ref="logoutForm" method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button @click.prevent="logoutModalOpen = true; userMenuOpen = false" type="button"
                                    class="w-full flex items-center px-4 py-2.5 text-sm font-medium text-rose-600 hover:bg-rose-50 transition-colors text-left">
                                    <i class="ph-bold ph-sign-out text-lg mr-3"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <button @click="loginModalOpen = true"
                        class="flex items-center justify-center p-2.5 sm:px-5 sm:py-2.5 sm:space-x-2 bg-amber-400 text-violet-950 rounded-xl text-sm font-bold hover:bg-amber-300 transition-colors cursor-pointer shadow-sm">
                        <i class="ph-bold ph-user text-lg"></i>
                        <span class="hidden sm:block">Masuk</span>

                    </button>
                @endauth
            </div>
        </div>
    </nav>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- FOOTER NUANSA UNGU EKSTRA GELAP -->
    <footer class="bg-violet-950 text-violet-50 py-16 mt-20 border-t border-violet-900">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-12 text-center md:text-left">
            <div>
                <h3 class="text-md font-black mb-4 text-amber-400 tracking-tight">Lisensi Gugus Pengelola Usaha FTK
                    Undiksha @2026.V.1.0.0</h3>
                <p class="text-violet-200 text-sm leading-relaxed font-medium">Produk pada katalog ini merupakn Pusat
                    inovasi dan karya terbaik mahasiswa, dosen dan Pegawai Undiksha Serta produk hasil kerja sama dengan
                    UMKM dan Mitra eksternal. </p>
            </div>
            <!--
            <div>
                <h4 class="font-bold mb-4 text-white uppercase tracking-wider text-sm">Kategori</h4>
                <ul class="text-violet-200 text-sm space-y-3 font-medium">
                    <li><a href="#" class="hover:text-amber-400 transition-colors flex items-center justify-center md:justify-start gap-2"><i class="ph-bold ph-caret-right text-xs"></i> Teknologi Tepat Guna</a></li>
                    <li><a href="#" class="hover:text-amber-400 transition-colors flex items-center justify-center md:justify-start gap-2"><i class="ph-bold ph-caret-right text-xs"></i> Kerajinan & Seni</a></li>
                    <li><a href="#" class="hover:text-amber-400 transition-colors flex items-center justify-center md:justify-start gap-2"><i class="ph-bold ph-caret-right text-xs"></i> Olahan Pangan</a></li>
                </ul>
            </div>
            -->
            <div>
                <h4 class="font-bold mb-4 text-white uppercase tracking-wider text-sm">Kontak</h4>
                <p class="text-violet-200 text-sm font-medium flex items-center justify-center md:justify-start gap-2">
                    <i class="ph-fill ph-map-pin text-amber-400 text-lg"></i> Singaraja, Bali - Indonesia
                </p>
            </div>
        </div>
    </footer>

    <!-- MODAL LOGIN -->
    <div x-show="loginModalOpen" style="display: none;" class="fixed inset-0 z-[100] overflow-y-auto"
        aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div x-show="loginModalOpen" x-transition.opacity
            class="fixed inset-0 bg-violet-950/60 backdrop-blur-sm transition-opacity"
            @click="loginModalOpen = false">
        </div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div x-show="loginModalOpen" x-transition
                class="relative transform overflow-hidden rounded-[2rem] bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">
                <button @click="loginModalOpen = false"
                    class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 bg-slate-50 hover:bg-slate-100 rounded-full p-2.5 transition-colors">
                    <i class="ph-bold ph-x text-lg"></i>
                </button>

                <div class="px-8 py-10">
                    <div class="text-center mb-8">
                        <div
                            class="w-16 h-16 bg-violet-50 text-violet-600 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-inner">
                            <i class="ph-fill ph-user-circle text-4xl"></i>
                        </div>
                        <h3 class="text-2xl font-black text-slate-800 tracking-tight" id="modal-title">Selamat Datang
                        </h3>
                        <p class="text-sm font-medium text-slate-500 mt-2">Masuk untuk berbelanja dan mengelola produk
                            Anda</p>
                    </div>

                    <div class="space-y-3">
                        <a href="/auth/google/redirect"
                            class="w-full flex items-center justify-center px-4 py-3.5 border border-slate-200 rounded-xl bg-white hover:bg-slate-50 transition-colors shadow-sm text-slate-700 font-bold text-sm">
                            <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5 mr-3"
                                alt="Google">
                            Lanjutkan dengan Google
                        </a>

                        <!--
                        <a href="/login/facebook"
                            class="w-full flex items-center justify-center px-4 py-3.5 border border-transparent rounded-xl bg-[#1877F2] hover:bg-[#166FE5] transition-colors shadow-sm text-white font-bold text-sm">
                            <img src="https://www.svgrepo.com/show/475647/facebook-color.svg"
                                class="w-5 h-5 mr-3 filter brightness-0 invert" alt="Facebook">
                            Lanjutkan dengan Facebook
                        </a>
                        -->
                    </div>

                    <div class="mt-8 flex items-center justify-between">
                        <span class="border-b border-slate-200 w-1/5 lg:w-1/4"></span>
                        <span class="text-[10px] text-center text-slate-400 uppercase font-bold tracking-widest">Atau
                            gunakan email</span>
                        <span class="border-b border-slate-200 w-1/5 lg:w-1/4"></span>
                    </div>

                    <!-- Form Login Email -->
                    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <input type="email" name="email" placeholder="Alamat Email"
                                value="{{ old('email') }}" required
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-violet-500 outline-none text-sm font-bold text-slate-700 transition-all">
                            @error('email')
                                <p class="text-rose-500 text-xs font-bold mt-1.5"><i
                                        class="ph-fill ph-warning-circle"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <input type="password" name="password" placeholder="Password" required
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-violet-500 outline-none text-sm font-bold text-slate-700 transition-all">
                            @error('password')
                                <p class="text-rose-500 text-xs font-bold mt-1.5"><i
                                        class="ph-fill ph-warning-circle"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between mt-2">
                            <label class="flex items-center text-sm font-medium text-slate-600 cursor-pointer">
                                <input type="checkbox" name="remember"
                                    class="rounded border-slate-300 text-violet-600 focus:ring-violet-500 mr-2 w-4 h-4">
                                Ingat saya
                            </label>
                        </div>
                        <button type="submit"
                            class="w-full py-3.5 bg-violet-900 hover:bg-violet-800 text-white rounded-xl font-bold transition-all shadow-md hover:shadow-lg mt-4 text-sm">
                            Masuk Sekarang
                        </button>
                    </form>
                </div>

                <div class="bg-slate-50 px-8 py-5 text-center border-t border-slate-100">
                    <p class="text-sm font-medium text-slate-500">Belum punya akun? <a href="#"
                            class="text-violet-600 font-bold hover:text-violet-800 transition-colors">Daftar
                            sekarang</a></p>
                </div>
            </div>
        </div>
    </div>

    <div x-show="logoutModalOpen" style="display: none;" class="fixed inset-0 z-[100] overflow-y-auto"
        aria-labelledby="modal-title-logout" role="dialog" aria-modal="true">
        <div x-show="logoutModalOpen" x-transition.opacity
            class="fixed inset-0 bg-violet-950/60 backdrop-blur-sm transition-opacity"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div @click.outside="logoutModalOpen = false" x-show="logoutModalOpen" x-transition
                class="relative transform overflow-hidden rounded-[2rem] bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-sm border border-slate-100">
                <div class="px-8 py-10">
                    <div class="text-center">
                        <div
                            class="w-16 h-16 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-inner">
                            <i class="ph-bold ph-warning-circle text-4xl"></i>
                        </div>
                        <h3 class="text-2xl font-black text-slate-800 tracking-tight" id="modal-title-logout">
                            Konfirmasi Logout</h3>
                        <p class="text-sm font-medium text-slate-500 mt-2">Apakah Anda yakin ingin keluar dari sesi
                            Anda?</p>
                    </div>
                </div>

                <div class="bg-slate-50 px-6 py-5 grid grid-cols-2 gap-4 border-t border-slate-100">
                    <button @click="logoutModalOpen = false" type="button"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl bg-white hover:bg-slate-50 transition-colors shadow-sm text-slate-700 font-bold text-sm">
                        Batal
                    </button>
                    <button @click="$refs.logoutForm.submit()" type="button"
                        class="w-full px-4 py-3 border border-transparent rounded-xl bg-rose-600 hover:bg-rose-700 transition-colors shadow-sm text-white font-bold text-sm">
                        Ya, Keluar
                    </button>

                    <form x-ref="logoutForm" method="POST" action="{{ route('logout') }}" class="hidden">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
    @yield('scripts')
</body>

</html>
