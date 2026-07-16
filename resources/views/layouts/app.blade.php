<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'GPU Undiksha | Admin' }}</title>
    @vite('resources/css/app.css')
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        [x-cloak] {
            display: none !important;
        }

        ::-webkit-scrollbar {
            width: 5px;
        }

        ::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }
    </style>


</head>

<body class="bg-slate-50 font-sans text-slate-800 antialiased" x-data="{ sidebarExpanded: true }">

    <div class="flex h-screen overflow-hidden">

        <aside
            class="bg-white border-r border-slate-200 flex-shrink-0 flex flex-col transition-all duration-300 ease-in-out relative z-20"
            :class="sidebarExpanded ? 'w-72' : 'w-20'">

            <div class="h-20 flex items-center border-b border-slate-100 overflow-hidden"
                :class="sidebarExpanded ? 'px-6' : 'justify-center px-0'">
                <div
                    class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-indigo-100">
                    <i class="ph-bold ph-rocket-launch text-white text-2xl"></i>
                </div>
                <span x-show="sidebarExpanded" x-transition.opacity
                    class="ml-3 text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-700 to-indigo-500 whitespace-nowrap">
                    GPU Undiksha
                </span>
            </div>

            <nav class="flex-1 p-4 space-y-2" :class="sidebarExpanded ? 'overflow-y-auto' : 'overflow-visible'">

                <a href="/dashboard"
                    class="flex items-center p-3 text-slate-600 rounded-xl hover:bg-slate-50 hover:text-indigo-600 transition-all group"
                    :class="!sidebarExpanded && 'justify-center'">
                    <i class="ph ph-squares-four text-2xl" :class="sidebarExpanded && 'mr-3'"></i>
                    <span x-show="sidebarExpanded" class="font-medium">Dashboard</span>
                </a>

                <!-- Menu Ketua (Hanya muncul jika Ketua Aktif) -->
                @if (auth()->user()->isGugusChairman())
                    <div class="mt-8 mb-2 px-3">
                        <span x-show="sidebarExpanded"
                            class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Menu Ketua</span>
                    </div>

                    <div x-data="{ open: false }" class="relative group">
                        <button @click="open = !open"
                            class="w-full flex items-center p-3 text-slate-600 rounded-xl hover:bg-violet-50 hover:text-violet-600 transition-all group"
                            :class="!sidebarExpanded && 'justify-center'">
                            <i class="ph ph-bank text-2xl" :class="sidebarExpanded && 'mr-3'"></i>
                            <span x-show="sidebarExpanded" class="font-medium flex-1 text-left">Manajemen Kas</span>
                            <i x-show="sidebarExpanded"
                                class="ph ph-caret-down text-xs transition-transform duration-200"
                                :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" @click.outside="open = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                            :class="sidebarExpanded
                                ?
                                'mt-1 ml-11 space-y-1 relative' :
                                'absolute left-full top-0 ml-3 w-48 bg-white border border-slate-200 rounded-xl shadow-xl z-50 py-2'"
                            class="origin-top-left" x-cloak>

                            <div x-show="!sidebarExpanded"
                                class="px-4 py-2 text-xs font-bold text-slate-400 uppercase tracking-wider border-b border-slate-50 mb-1">
                                Kas Induk
                            </div>

                            <a href="{{ route('ketua.gugus-finance.index') }}"
                                class="block text-sm text-slate-500 hover:text-violet-600 rounded-lg transition-colors"
                                :class="sidebarExpanded ? 'py-2 px-3' : 'py-2.5 px-4 hover:bg-slate-50'">
                                Arus Kas Induk
                            </a>
                            <a href="{{ route('ketua.material-requests.index') }}"
                                class="block text-sm text-slate-500 hover:text-violet-600 rounded-lg transition-colors"
                                :class="sidebarExpanded ? 'py-2 px-3' : 'py-2.5 px-4 hover:bg-slate-50'">
                                Validasi Pengajuan
                            </a>

                            <a href="{{ route('ketua.unit-finance.index') }}"
                                class="block text-sm text-slate-500 hover:text-violet-600 rounded-lg transition-colors"
                                :class="sidebarExpanded ? 'py-2 px-3' : 'py-2.5 px-4 hover:bg-slate-50'">
                                Kas Unit Usaha
                            </a>


                        </div>
                    </div>
                @endif

                @if (auth()->user()->cashiers()->where('is_active', 1)->exists())
                    <a href="{{ route('dashboard.kasir') }}"
                        class="flex items-center p-3 text-slate-600 rounded-xl hover:bg-slate-50 hover:text-indigo-600 transition-all group"
                        :class="!sidebarExpanded && 'justify-center'">
                        <i class="ph ph-calculator text-2xl" :class="sidebarExpanded && 'mr-3'"></i>
                        <span x-show="sidebarExpanded" class="font-medium">Dashboard Kasir</span>
                    </a>
                @endif

                @if (auth()->user()->isAdmin())
                    <a href="{{ route('business-units.index') }}"
                        class="flex items-center p-3 text-slate-600 rounded-xl hover:bg-slate-50 hover:text-indigo-600 transition-all group"
                        :class="!sidebarExpanded && 'justify-center'">
                        <i class="ph ph-storefront text-2xl" :class="sidebarExpanded && 'mr-3'"></i>
                        <span x-show="sidebarExpanded" class="font-medium">Unit Usaha</span>
                    </a>

                    <div x-data="{ open: false }" class="relative group">
                        <button @click="open = !open"
                            class="w-full flex items-center p-3 text-slate-600 rounded-xl hover:bg-slate-50 hover:text-indigo-600 transition-all group"
                            :class="!sidebarExpanded && 'justify-center'">
                            <i class="ph ph-users text-2xl" :class="sidebarExpanded && 'mr-3'"></i>
                            <span x-show="sidebarExpanded" class="font-medium flex-1 text-left">Manajemen User</span>
                            <i x-show="sidebarExpanded"
                                class="ph ph-caret-down text-xs transition-transform duration-200"
                                :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" @click.outside="open = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                            :class="sidebarExpanded
                                ?
                                'mt-1 ml-11 space-y-1 relative' :
                                'absolute left-full top-0 ml-3 w-48 bg-white border border-slate-200 rounded-xl shadow-xl z-50 py-2'"
                            class="origin-top-left" x-cloak>

                            <div x-show="!sidebarExpanded"
                                class="px-4 py-2 text-xs font-bold text-slate-400 uppercase tracking-wider border-b border-slate-50 mb-1">
                                Manajemen User
                            </div>

                            <a href="/users/create"
                                class="block text-sm text-slate-500 hover:text-indigo-600 rounded-lg transition-colors"
                                :class="sidebarExpanded ? 'py-2 px-3' : 'py-2.5 px-4 hover:bg-slate-50'">
                                Tambah Baru
                            </a>
                            <a href="/users"
                                class="block text-sm text-slate-500 hover:text-indigo-600 rounded-lg transition-colors"
                                :class="sidebarExpanded ? 'py-2 px-3' : 'py-2.5 px-4 hover:bg-slate-50'">
                                Daftar Pengguna
                            </a>
                        </div>
                    </div>

                    <div x-data="{ open: false }" class="relative group">
                        <button @click="open = !open"
                            class="w-full flex items-center p-3 text-slate-600 rounded-xl hover:bg-slate-50 hover:text-indigo-600 transition-all group"
                            :class="!sidebarExpanded && 'justify-center'">
                            <i class="ph ph-database text-2xl" :class="sidebarExpanded && 'mr-3'"></i>
                            <span x-show="sidebarExpanded" class="font-medium flex-1 text-left">Data Master</span>
                            <i x-show="sidebarExpanded"
                                class="ph ph-caret-down text-xs transition-transform duration-200"
                                :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" @click.outside="open = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            :class="sidebarExpanded
                                ?
                                'mt-1 ml-11 space-y-1 relative' :
                                'absolute left-full top-0 ml-3 w-48 bg-white border border-slate-200 rounded-xl shadow-xl z-50 py-2'"
                            class="origin-top-left" x-cloak>

                            <div x-show="!sidebarExpanded"
                                class="px-4 py-2 text-xs font-bold text-slate-400 uppercase tracking-wider border-b border-slate-50 mb-1">
                                Data Master
                            </div>

                            <a href="{{ route('admin.categories.index') }}"
                                class="block text-sm text-slate-500 hover:text-indigo-600 rounded-lg transition-colors"
                                :class="sidebarExpanded ? 'py-2 px-3' : 'py-2.5 px-4 hover:bg-slate-50'">
                                Kategori Produk
                            </a>
                            <a href="{{ route('admin.business-fields.index') }}"
                                class="block text-sm text-slate-500 hover:text-indigo-600 rounded-lg transition-colors"
                                :class="sidebarExpanded ? 'py-2 px-3' : 'py-2.5 px-4 hover:bg-slate-50'">
                                Bidang Usaha
                            </a>
                            <a href="#"
                                class="block text-sm text-slate-500 hover:text-indigo-600 rounded-lg transition-colors"
                                :class="sidebarExpanded ? 'py-2 px-3' : 'py-2.5 px-4 hover:bg-slate-50'">
                                Lokasi Usaha
                            </a>
                            <a href="{{ route('admin.business-unit-types.index') }}"
                                class="block text-sm text-slate-500 hover:text-indigo-600 rounded-lg transition-colors"
                                :class="sidebarExpanded ? 'py-2 px-3' : 'py-2.5 px-4 hover:bg-slate-50'">
                                Master Jenis Usaha
                            </a>
                            <a href="{{ route('admin.payment-methods.index') }}"
                                class="block text-sm text-slate-500 hover:text-indigo-600 rounded-lg transition-colors"
                                :class="sidebarExpanded ? 'py-2 px-3' : 'py-2.5 px-4 hover:bg-slate-50'">
                                Metode Pembayaran
                            </a>
                        </div>
                    </div>


                    <div x-data="{ open: false }" class="relative group">
                        <button @click="open = !open"
                            class="w-full flex items-center p-3 text-slate-600 rounded-xl hover:bg-slate-50 hover:text-indigo-600 transition-all group"
                            :class="!sidebarExpanded && 'justify-center'">
                            <i class="ph ph-globe text-2xl" :class="sidebarExpanded && 'mr-3'"></i>
                            <span x-show="sidebarExpanded" class="font-medium flex-1 text-left">Pengaturan
                                Website</span>
                            <i x-show="sidebarExpanded"
                                class="ph ph-caret-down text-xs transition-transform duration-200"
                                :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" @click.outside="open = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            :class="sidebarExpanded
                                ?
                                'mt-1 ml-11 space-y-1 relative' :
                                'absolute left-full top-0 ml-3 w-48 bg-white border border-slate-200 rounded-xl shadow-xl z-50 py-2'"
                            class="origin-top-left" x-cloak>

                            <div x-show="!sidebarExpanded"
                                class="px-4 py-2 text-xs font-bold text-slate-400 uppercase tracking-wider border-b border-slate-50 mb-1">
                                Website
                            </div>

                            <a href="{{ route('main-banners.index') }}"
                                class="block text-sm text-slate-500 hover:text-indigo-600 rounded-lg transition-colors"
                                :class="sidebarExpanded ? 'py-2 px-3' : 'py-2.5 px-4 hover:bg-slate-50'">
                                Slider Banner
                            </a>
                        </div>
                    </div>
                @endif


                @if (auth()->user()->isOperator())
                    <a href="{{ route('operator.dashboard') }}"
                        class="flex items-center p-3 text-slate-600 rounded-xl hover:bg-slate-50 hover:text-indigo-600 transition-all group"
                        :class="!sidebarExpanded && 'justify-center'">
                        <i class="ph ph-squares-four text-2xl" :class="sidebarExpanded && 'mr-3'"></i>
                        <span x-show="sidebarExpanded" class="font-medium">Unit Saya</span>
                    </a>
                @endif


                <a href="{{ route('settings.edit') }}"
                    class="flex items-center p-3 text-slate-600 rounded-xl hover:bg-slate-50 hover:text-indigo-600 transition-all group"
                    :class="!sidebarExpanded && 'justify-center'">
                    <i class="ph ph-gear text-2xl" :class="sidebarExpanded && 'mr-3'"></i>
                    <span x-show="sidebarExpanded" class="font-medium">Pengaturan</span>
                </a>
            </nav>

            <div class="p-4 border-t border-slate-100">
                <div class="flex items-center p-2 bg-slate-50 rounded-xl border border-slate-200/60"
                    :class="!sidebarExpanded && 'justify-center'">
                    <img src="https://ui-avatars.com/api/?name=Admin+GPU&background=e0e7ff&color=4338ca"
                        class="w-9 h-9 rounded-full">
                    <div x-show="sidebarExpanded" class="ml-3 overflow-hidden">
                        <p class="text-xs font-bold text-slate-700 truncate">Admin GPU</p>
                        <p class="text-[10px] text-slate-500 truncate">Gugus Pengelola Usaha</p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">

            <header class="h-20 flex items-center justify-between px-8 bg-white border-b border-slate-200">
                <div class="flex items-center space-x-4">
                    <button @click="sidebarExpanded = !sidebarExpanded"
                        class="p-2 rounded-lg bg-slate-100 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 transition-colors">
                        <i class="ph-bold ph-list text-xl"></i>
                    </button>
                    <div>
                        <h1 class="text-xl font-bold text-slate-800">@yield('header')</h1>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="relative hidden sm:block">
                        <i class="ph ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="text" placeholder="Cari..."
                            class="pl-10 pr-4 py-2 bg-slate-100 border-none rounded-full text-sm w-48 focus:w-64 transition-all focus:ring-2 focus:ring-indigo-100">
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-8 bg-slate-50">
                @yield('content')
            </main>
        </div>
    </div>
    @yield('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</body>

</html>
