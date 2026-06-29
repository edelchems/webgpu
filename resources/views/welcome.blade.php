@extends('layouts.public')

@section('content')
    <div class="min-h-screen bg-slate-50 pb-24">

        <div class="pt-6 px-4 sm:px-6 lg:px-8 max-w-[90rem] mx-auto">
            @if (isset($banners) && $banners->count() > 0)
                @php
                    // Tema tombol tetap menggunakan Violet & Amber untuk identitas brand
                    $themes = [
                        ['btn' => 'bg-amber-400 text-violet-950 hover:bg-amber-300'],
                        ['btn' => 'bg-violet-900 text-white hover:bg-violet-800'],
                        ['btn' => 'bg-white text-violet-950 hover:bg-slate-100'],
                    ];
                @endphp

                <!-- Radius diubah ke rounded-2xl agar sudut tidak terlalu tumpul -->
                <div x-data="{ active: 1, play() { setInterval(() => { this.active = this.active === {{ $banners->count() }} ? 1 : this.active + 1; }, 6000); } }" x-init="play()"
                    class="relative w-full h-[35vh] min-h-[250px] max-h-[400px] rounded-2xl overflow-hidden shadow-lg bg-slate-100">

                    @foreach ($banners as $index => $banner)
                        @php $theme = $themes[$index % 3]; @endphp

                        <div x-show="active === {{ $index + 1 }}" {{ $index > 0 ? 'x-cloak' : '' }}
                            x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-500"
                            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                            class="absolute inset-0">

                            <!-- Gambar murni tanpa overlay gelap -->
                            <img src="{{ asset('storage/' . $banner->image_path) }}"
                                class="absolute inset-0 w-full h-full object-cover">

                            <!-- Konten Banner dengan ukuran teks yang lebih kecil dan proporsional -->
                            <div class="absolute inset-0 flex flex-col justify-center px-8 md:px-16 max-w-2xl z-10">
                                @if ($banner->subtitle)
                                    <p
                                        class="text-[9px] md:text-xs font-black text-violet-900 bg-white/80 backdrop-blur-sm px-3 py-1 rounded-sm w-fit uppercase tracking-[0.2em] mb-3 shadow-sm">
                                        {{ $banner->subtitle }}
                                    </p>
                                @endif

                                @if ($banner->title)
                                    <!-- Ukuran teks utama diperkecil ke text-xl sampai text-3xl -->
                                    <h2
                                        class="text-xl md:text-2xl lg:text-3xl font-black text-slate-900 bg-white/80 backdrop-blur-sm px-3 py-1 rounded-md w-fit leading-tight mb-5">
                                        {{ $banner->title }}
                                    </h2>
                                @endif

                                <div>
                                    <a href="#katalog"
                                        class="inline-flex items-center px-5 py-2.5 rounded-xl font-black text-xs transition-all transform hover:scale-105 shadow-md {{ $theme['btn'] }}">
                                        Lihat Katalog <i class="ph-bold ph-arrow-right ml-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Indikator Dots tetap di kiri bawah agar tidak menutupi gambar utama -->
                    <div class="absolute bottom-4 left-8 flex space-x-1.5 z-20">
                        @foreach ($banners as $index => $banner)
                            <button @click="active = {{ $index + 1 }}"
                                class="h-1 rounded-full transition-all duration-300"
                                :class="active === {{ $index + 1 }} ? 'w-8 bg-violet-600' : 'w-2 bg-slate-300'"></button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- KATEGORI PRODUK DENGAN IKON DINAMIS -->
        <div class="relative w-full bg-white py-8 mt-4 mb-4 border-b-4 border-violet-100" x-data="{
            scrollNext() { $refs.scrollContainer.scrollBy({ left: 300, behavior: 'smooth' }) },
                scrollPrev() { $refs.scrollContainer.scrollBy({ left: -300, behavior: 'smooth' }) }
        }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative group">

                <!-- Header Section -->
                <div class="flex items-center justify-between mb-6 px-2">
                    <h2 class="text-base font-black text-violet-900 uppercase tracking-tighter flex items-center gap-2">
                        <span class="w-2 h-6 bg-amber-400 rounded-full"></span>
                        Kategori Terpopuler
                    </h2>
                    <a href="#" class="text-xs font-bold text-violet-600 hover:text-amber-500 transition-colors">Lihat
                        Semua</a>
                </div>

                <!-- Tombol Navigasi Shopee Style -->
                <button @click="scrollPrev()"
                    class="absolute left-2 top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-white shadow-xl border border-slate-100 rounded-full flex items-center justify-center text-violet-900 opacity-0 group-hover:opacity-100 transition-opacity duration-300 hover:bg-violet-50">
                    <i class="ph-bold ph-caret-left text-xl"></i>
                </button>

                <button @click="scrollNext()"
                    class="absolute right-2 top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-white shadow-xl border border-slate-100 rounded-full flex items-center justify-center text-violet-900 opacity-0 group-hover:opacity-100 transition-opacity duration-300 hover:bg-violet-50">
                    <i class="ph-bold ph-caret-right text-xl"></i>
                </button>

                <!-- Scrollable Container -->
                <div x-ref="scrollContainer"
                    class="flex items-start space-x-2 md:space-x-1 overflow-x-auto snap-x snap-mandatory scrollbar-hide py-2 px-2">

                    @foreach ($categories as $category)
                        <a href="#kategori-{{ $category->id }}"
                            class="shrink-0 snap-start flex flex-col items-center justify-start w-20 md:w-28 group">

                            <!-- Box Thumbnail Kategori -->
                            <div
                                class="w-16 h-16 md:w-20 md:h-20 mb-3 bg-violet-100 border-2 border-transparent rounded-sm flex items-center justify-center transition-all duration-300 group-hover:bg-violet-400 hover:bg-violet-700 group-hover:shadow-2xl group-hover:shadow-violet-200 group-hover:-translate-y-2 group-hover:border-amber-400 overflow-hidden relative">

                                @if ($category->icon && str_contains($category->icon, 'ph-'))
                                    <!-- SKENARIO A: Jika Anda menyimpan nama class Phosphor Icon -->
                                    <i
                                        class="ph {{ $category->icon }} text-3xl text-violet-600 group-hover:text-amber-400  transition-all duration-300 group-hover:scale-110"></i>
                                @elseif($category->icon)
                                    <!-- SKENARIO B: Jika Anda menyimpan file gambar/SVG -->
                                    <img src="{{ asset('storage/' . $category->icon) }}" alt="{{ $category->name }}"
                                        class="w-10 h-10 md:w-12 md:h-12 object-contain group-hover:scale-110 transition-transform duration-300">
                                @else
                                    <!-- SKENARIO C: Fallback jika data ikon kosong -->
                                    <i
                                        class="ph-fill ph-package text-3xl text-violet-600 group-hover:text-amber-400 transition-all duration-300"></i>
                                @endif

                                <!-- Dekorasi Cahaya -->
                                <div
                                    class="absolute inset-0 bg-gradient-to-tr from-amber-400/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                </div>
                            </div>

                            <!-- Nama Kategori -->
                            <span
                                class="text-[11px] md:text-sm font-black text-slate-700 text-center leading-tight group-hover:text-violet-900 transition-colors line-clamp-2 px-1">
                                {{ $category->name }}
                            </span>

                        </a>
                    @endforeach

                </div>
            </div>
        </div>


        <div id="katalog" class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 mt-12 mb-24" x-data="catalogManager()">

            <!-- Header Katalog -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-8 gap-4">
                <div>
                    <h3 class="text-2xl font-black text-violet-950 flex items-center gap-2">
                        <span class="w-1.5 h-7 bg-amber-400 rounded-full"></span>
                        Telusuri Produk dan Jasa
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">Menampilkan inovasi terbaru dari seluruh unit pengelola usaha.
                    </p>
                </div>

                <!-- Filter Sortir (Sesuai Tema Violet) -->
                <div class="relative w-full sm:w-auto">
                    <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                        <i class="ph-bold ph-sort-ascending text-violet-400"></i>
                    </div>
                    <select @change="changeSort($event.target.value)" :disabled="isSorting"
                        class="w-full sm:w-auto appearance-none bg-white border border-slate-200 text-sm font-bold text-slate-700 py-3 pl-12 pr-10 rounded-xl outline-none focus:ring-2 focus:ring-violet-500/20 cursor-pointer shadow-sm transition-all hover:border-violet-300 disabled:opacity-50 disabled:cursor-not-allowed">
                        <option value="newest">Paling Baru</option>
                        <option value="price_asc">Harga: Rendah ke Tinggi</option>
                        <option value="price_desc">Harga: Tinggi ke Rendah</option>
                        <option value="name_asc">Nama: A - Z</option>
                        <option value="name_desc">Nama: Z - A</option>
                    </select>
                    <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                        <i class="ph-bold ph-caret-down text-violet-400"></i>
                    </div>
                </div>
            </div>

            <div class="relative min-h-[400px]">

                <!-- Loading Overlay (Violet Spin) -->
                <div x-show="isSorting" x-cloak x-transition.opacity
                    class="absolute inset-0 z-20 bg-white/70 backdrop-blur-[2px] rounded-2xl flex flex-col items-center justify-center">
                    <div
                        class="w-16 h-16 bg-white rounded-2xl shadow-xl flex items-center justify-center mb-4 border border-violet-100">
                        <i class="ph-bold ph-circle-notch text-3xl text-violet-600 animate-spin"></i>
                    </div>
                    <p class="font-bold text-violet-900 text-sm">Menyusun Produk...</p>
                </div>

                <!-- Product Grid -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 sm:gap-6 transition-opacity duration-300"
                    :class="isSorting ? 'opacity-30 pointer-events-none' : 'opacity-100'">

                    <template x-for="prod in items" :key="prod.id">
                        <a :href="`/product/${prod.slug}/${prod.name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '')}`"
                            class="group bg-white rounded-md border border-slate-200 overflow-hidden hover:shadow-2xl hover:shadow-violet-200/50 hover:-translate-y-1.5 transition-all duration-300 flex flex-col">

                            <!-- Image Section (Multi Image Ready) -->
                            <div
                                class="relative w-full aspect-[4/5] bg-slate-50 overflow-hidden flex items-center justify-center">

                                <!-- Penggunaan Helper getCoverImage -->
                                <img :src="getCoverImage(prod)"
                                    class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">

                                <!-- Badge Unit -->
                                <div class="absolute top-3 left-3">
                                    <span
                                        class="px-2.5 py-1.5 bg-violet-100 backdrop-blur-md shadow-sm rounded-lg text-[9px] font-black text-violet-950 uppercase tracking-widest border border-violet-100 flex items-center gap-1.5"
                                        x-text="prod.business_unit ? (prod.business_unit.abbreviation || prod.business_unit.name) : 'UNIT'">
                                    </span>
                                </div>

                                <!-- Status Badge: Sold Out -->
                                <template x-if="prod.status === 'Habis'">
                                    <div
                                        class="absolute inset-0 bg-violet-950/40 backdrop-blur-[2px] flex items-center justify-center z-10">
                                        <span
                                            class="bg-rose-500 text-white font-black px-4 py-1.5 rounded-xl shadow-xl transform -rotate-3 text-xs tracking-widest border-2 border-white/30">STOK
                                            HABIS</span>
                                    </div>
                                </template>

                                <!-- Status Badge: PO / Coming Soon (Menggunakan is_preorder) -->
                                <template x-if="prod.status === 'Coming Soon' || prod.is_preorder">
                                    <div class="absolute top-3 right-3 bg-amber-400 text-violet-950 text-[9px] font-black uppercase px-2.5 py-1 rounded-lg shadow-sm border border-amber-500/20"
                                        x-text="prod.is_preorder ? 'Pre-Order' : 'Coming Soon'"></div>
                                </template>
                            </div>

                            <!-- Info Section -->
                            <div class="p-4 flex flex-col flex-1">
                                <!-- Category (Violet Color) -->
                                <p class="text-[10px] font-black text-violet-600 mb-1.5 tracking-[0.1em] uppercase"
                                    x-text="prod.category ? prod.category.name : 'Umum'"></p>

                                <!-- Name -->
                                <h4 class="font-bold text-slate-800 text-sm mb-2 line-clamp-2 leading-snug group-hover:text-violet-700 transition-colors"
                                    x-text="prod.name"></h4>

                                <!-- Price Section -->
                                <div class="mt-auto pt-3 flex items-center justify-between border-t border-slate-50">
                                    <div class="flex-1 pr-2 overflow-hidden">

                                        <!-- SKENARIO 1: Produk Punya Variasi -->
                                        <template x-if="prod.variations && prod.variations.length > 0">
                                            <div>
                                                <p class="text-[9px] text-slate-400 font-bold mb-0.5 leading-none">Mulai
                                                    dari</p>
                                                <span class="text-violet-900 font-black text-base line-clamp-1"
                                                    x-text="formatRupiah(prod.price)"></span>
                                            </div>
                                        </template>

                                        <!-- SKENARIO 2: Produk Tunggal (Rentang Harga) -->
                                        <template
                                            x-if="(!prod.variations || prod.variations.length === 0) && prod.is_price_range">
                                            <div>
                                                <p
                                                    class="text-[8px] text-amber-500 font-bold mb-0.5 leading-none uppercase tracking-widest">
                                                    Rentang Harga</p>
                                                <div class="text-violet-900 font-black text-xs tracking-tight line-clamp-1 mt-0.5"
                                                    :title="formatRupiah(prod.min_price) + ' - ' + formatRupiah(prod.max_price)">
                                                    <span x-text="formatRupiah(prod.min_price)"></span>
                                                    <span class="text-slate-300 font-normal mx-0.5">-</span>
                                                    <span x-text="formatRupiah(prod.max_price)"></span>
                                                </div>
                                            </div>
                                        </template>

                                        <!-- SKENARIO 3: Produk Tunggal (Harga Tetap) -->
                                        <template
                                            x-if="(!prod.variations || prod.variations.length === 0) && !prod.is_price_range">
                                            <div class="pt-1.5">
                                                <span class="text-violet-900 font-black text-base line-clamp-1"
                                                    x-text="formatRupiah(prod.price)"></span>
                                            </div>
                                        </template>

                                    </div>
                                    

                                    <!-- Plus Button (Violet) -->
                                    <button
                                        class="w-8 h-8 shrink-0 bg-violet-50 text-violet-600 rounded-xl flex items-center justify-center hover:bg-violet-900 hover:text-white transition-all duration-300">
                                        <i class="ph-bold ph-plus text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </a>
                    </template>
                </div>

                <!-- Empty State -->
                <div x-show="items.length === 0 && !isSorting" x-cloak class="py-24 text-center">
                    <div
                        class="w-20 h-20 mx-auto bg-violet-50 rounded-full flex items-center justify-center mb-4 border-2 border-dashed border-violet-200">
                        <i class="ph-fill ph-magnifying-glass text-4xl text-violet-300"></i>
                    </div>
                    <h3 class="text-lg font-black text-violet-900 mb-1">Produk Tidak Ditemukan</h3>
                    <p class="text-slate-500 text-sm">Maaf, kami tidak menemukan karya yang sesuai dengan kriteria Anda.
                    </p>
                </div>
            </div>

            <!-- Load More Button -->
            <div class="mt-16 flex flex-col items-center justify-center">
                <button x-show="nextPageUrl && !isSorting" @click="loadMore()" :disabled="isLoadingMore"
                    class="group px-8 py-3.5 bg-white border-2 border-violet-100 text-violet-900 rounded-full font-black text-sm hover:bg-violet-900 hover:text-white hover:border-violet-900 transition-all duration-300 disabled:opacity-50 flex items-center shadow-md">
                    <template x-if="isLoadingMore">
                        <i class="ph-bold ph-circle-notch animate-spin text-xl mr-3"></i>
                    </template>
                    <span x-text="isLoadingMore ? 'Sedang Menjangkau Data...' : 'Muat Lebih Banyak Karya'"></span>
                </button>

                <div x-show="!nextPageUrl && items.length > 0" x-cloak class="flex flex-col items-center">
                    <div class="h-1.5 w-12 bg-amber-400 rounded-full mb-4"></div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Produk dan Jasa telah habis ditampilkan
                    </p>
                </div>
            </div>
        </div>
    </div>

    <style>
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endsection

@section('scripts')
    <script>
        // Suntikkan data dari Laravel langsung ke Javascript
        const initialProductsData = @json($products->items());
        const initialNextPageUrl = @json($products->nextPageUrl());

        function catalogManager() {
            return {
                items: initialProductsData,
                nextPageUrl: initialNextPageUrl,
                isLoadingMore: false,
                isSorting: false,
                currentSort: 'newest',

                // HELPER: Cerdas mencari foto utama dari array tabel product_images
                getCoverImage(prod) {
                    if (prod.images && prod.images.length > 0) {
                        // Cari yang is_primary = 1
                        let primary = prod.images.find(img => img.is_primary);
                        if (primary) return '/storage/' + primary.image_path;

                        // Fallback jika tidak sengaja tidak ada yang primary
                        return '/storage/' + prod.images[0].image_path;
                    }

                    // Fallback sistem lama
                    if (prod.image_path) return '/storage/' + prod.image_path;

                    // Avatar default
                    return 'https://ui-avatars.com/api/?name=' + encodeURIComponent(prod.name) +
                        '&color=4c1d95&background=f5f3ff';
                },

                async changeSort(newSort) {
                    if (this.currentSort === newSort) return;
                    this.currentSort = newSort;
                    this.isSorting = true;

                    await new Promise(r => setTimeout(r, 400));

                    try {
                        const response = await fetch(`/?sort=${newSort}`, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });
                        if (!response.ok) throw new Error('Network response was not ok');
                        const data = await response.json();

                        this.items = data.data;
                        this.nextPageUrl = data.next_page_url;

                    } catch (error) {
                        console.error("Gagal menyortir produk:", error);
                        alert("Gagal memuat produk. Periksa koneksi internet Anda.");
                    } finally {
                        this.isSorting = false;
                    }
                },

                async loadMore() {
                    if (this.isLoadingMore || !this.nextPageUrl) return;
                    this.isLoadingMore = true;

                    try {
                        const response = await fetch(this.nextPageUrl + '&sort=' + this.currentSort, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });
                        const data = await response.json();

                        this.items = [...this.items, ...data.data];
                        this.nextPageUrl = data.next_page_url;
                    } catch (error) {
                        console.error("Gagal memuat produk:", error);
                    } finally {
                        this.isLoadingMore = false;
                    }
                },

                formatRupiah(number) {
                    return new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                    }).format(number);
                },
                formatTerjual(angka) {
                    if (!angka || angka === 0) return '';
                    return new Intl.NumberFormat('id-ID', {
                        notation: "compact",
                        maximumFractionDigits: 1
                    }).format(angka) + ' Terjual';
                },
            }
        }
    </script>
@endsection
