@extends('layouts.public')

@section('content')
    <div class="min-h-screen bg-slate-50 pb-24">
        <div id="katalog" class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 pt-12 mb-24" x-data="catalogManager()">

            <!-- Header Hasil Pencarian -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-8 gap-4">
                <div>
                    <h3 class="text-2xl font-black text-violet-950 flex items-center gap-2">
                        <span class="w-1.5 h-7 bg-amber-400 rounded-full"></span>
                        Hasil Pencarian
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Menampilkan hasil untuk kata kunci: <span class="font-bold text-violet-700">"{{ $querySearch }}"</span>
                    </p>
                </div>

                <!-- Filter Sortir (Sesuai Tema Violet) -->
                <div class="relative w-full sm:w-auto">
                    <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                        <i class="ph-bold ph-sort-ascending text-violet-400"></i>
                    </div>
                    <select @change="changeSort($event.target.value)" x-model="currentSort" :disabled="isSorting"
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
                    <div class="w-16 h-16 bg-white rounded-2xl shadow-xl flex items-center justify-center mb-4 border border-violet-100">
                        <i class="ph-bold ph-circle-notch text-3xl text-violet-600 animate-spin"></i>
                    </div>
                    <p class="font-bold text-violet-900 text-sm">Menyusun Produk...</p>
                </div>

                <!-- Product Grid (Menggunakan Template Alpine yang sama persis dengan Welcome) -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 sm:gap-6 transition-opacity duration-300"
                    :class="isSorting ? 'opacity-30 pointer-events-none' : 'opacity-100'">

                    <template x-for="prod in items" :key="prod.id">
                        <a :href="`/product/${prod.slug}/${encodeURIComponent(prod.name.toLowerCase().replace(/\s+/g, '-'))}`"
                            class="group bg-white rounded-md border border-slate-200 overflow-hidden hover:shadow-2xl hover:shadow-violet-200/50 hover:-translate-y-1.5 transition-all duration-300 flex flex-col">

                            <!-- Image Section -->
                            <div class="relative w-full aspect-[4/5] bg-slate-50 overflow-hidden flex items-center justify-center">
                                <img :src="getCoverImage(prod)"
                                    class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">

                                <!-- Badge Unit -->
                                <div class="absolute top-3 left-3">
                                    <span class="px-2.5 py-1.5 bg-violet-100 backdrop-blur-md shadow-sm rounded-lg text-[9px] font-black text-violet-950 uppercase tracking-widest border border-violet-100 flex items-center gap-1.5"
                                        x-text="prod.business_unit ? (prod.business_unit.abbreviation || prod.business_unit.name) : 'UNIT'">
                                    </span>
                                </div>

                                <!-- Status Badge: PO / Coming Soon -->
                                <template x-if="prod.status === 'Coming Soon' || prod.is_preorder">
                                    <div class="absolute top-3 right-3 bg-amber-400 text-violet-950 text-[9px] font-black uppercase px-2.5 py-1 rounded-lg shadow-sm border border-amber-500/20"
                                        x-text="prod.is_preorder ? 'Pre-Order' : 'Coming Soon'"></div>
                                </template>
                            </div>

                            <!-- Info Section -->
                            <div class="p-4 flex flex-col flex-1">
                                <!-- Category -->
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
                                                <p class="text-[9px] text-slate-400 font-bold mb-0.5 leading-none">Mulai dari</p>
                                                <span class="text-violet-900 font-black text-base line-clamp-1"
                                                    x-text="formatRupiah(prod.price)"></span>
                                            </div>
                                        </template>

                                        <!-- SKENARIO 2: Produk Tunggal (Rentang Harga) -->
                                        <template x-if="(!prod.variations || prod.variations.length === 0) && prod.is_price_range">
                                            <div>
                                                <p class="text-[8px] text-amber-500 font-bold mb-0.5 leading-none uppercase tracking-widest">Rentang Harga</p>
                                                <div class="text-violet-900 font-black text-xs tracking-tight line-clamp-1 mt-0.5"
                                                    :title="formatRupiah(prod.min_price) + ' - ' + formatRupiah(prod.max_price)">
                                                    <span x-text="formatRupiah(prod.min_price)"></span>
                                                    <span class="text-slate-300 font-normal mx-0.5">-</span>
                                                    <span x-text="formatRupiah(prod.max_price)"></span>
                                                </div>
                                            </div>
                                        </template>

                                        <!-- SKENARIO 3: Produk Tunggal (Harga Tetap) -->
                                        <template x-if="(!prod.variations || prod.variations.length === 0) && !prod.is_price_range">
                                            <div class="pt-1.5">
                                                <span class="text-violet-900 font-black text-base line-clamp-1"
                                                    x-text="formatRupiah(prod.price)"></span>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- Plus Button -->
                                    <button class="w-8 h-8 shrink-0 bg-violet-50 text-violet-600 rounded-xl flex items-center justify-center hover:bg-violet-900 hover:text-white transition-all duration-300">
                                        <i class="ph-bold ph-plus text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </a>
                    </template>
                </div>

                <!-- Empty State -->
                <div x-show="items.length === 0 && !isSorting" x-cloak class="py-24 text-center">
                    <div class="w-20 h-20 mx-auto bg-violet-50 rounded-full flex items-center justify-center mb-4 border-2 border-dashed border-violet-200">
                        <i class="ph-fill ph-magnifying-glass-minus text-4xl text-violet-300"></i>
                    </div>
                    <h3 class="text-lg font-black text-violet-900 mb-1">Pencarian Tidak Ditemukan</h3>
                    <p class="text-slate-500 text-sm">Maaf, kami tidak menemukan karya yang sesuai dengan kriteria "{{ $querySearch }}".</p>
                    <a href="/" class="mt-6 inline-block px-6 py-2.5 bg-violet-100 text-violet-700 font-bold rounded-xl hover:bg-violet-200 transition-colors">
                        Kembali ke Beranda
                    </a>
                </div>

            </div>

            <!-- Load More Button -->
            <div class="mt-16 flex flex-col items-center justify-center">
                <button x-show="nextPageUrl && !isSorting" @click="loadMore()" :disabled="isLoadingMore"
                    class="group px-8 py-3.5 bg-white border-2 border-violet-100 text-violet-900 rounded-full font-black text-sm hover:bg-violet-900 hover:text-white hover:border-violet-900 transition-all duration-300 disabled:opacity-50 flex items-center shadow-md">
                    <template x-if="isLoadingMore">
                        <i class="ph-bold ph-circle-notch animate-spin text-xl mr-3"></i>
                    </template>
                    <span x-text="isLoadingMore ? 'Sedang Menjangkau Data...' : 'Muat Lebih Banyak Hasil'"></span>
                </button>

                <div x-show="!nextPageUrl && items.length > 0" x-cloak class="flex flex-col items-center">
                    <div class="h-1.5 w-12 bg-amber-400 rounded-full mb-4"></div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Semua hasil telah ditampilkan</p>
                </div>
            </div>
        </div>
    </div>

    <style>
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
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
        // Suntikkan data awal pencarian dari Laravel
        const initialProductsData = @json($products->items());
        const initialNextPageUrl = @json($products->nextPageUrl());
        const searchQueryParam = @json($querySearch);
        const currentSortParam = @json($sort);

        function catalogManager() {
            return {
                items: initialProductsData,
                nextPageUrl: initialNextPageUrl,
                isLoadingMore: false,
                isSorting: false,
                currentSort: currentSortParam || 'newest',

                getCoverImage(prod) {
                    if (prod.images && prod.images.length > 0) {
                        let primary = prod.images.find(img => img.is_primary);
                        if (primary) return '/storage/' + primary.image_path;
                        return '/storage/' + prod.images[0].image_path;
                    }
                    if (prod.image_path) return '/storage/' + prod.image_path;
                    return 'https://ui-avatars.com/api/?name=' + encodeURIComponent(prod.name) + '&color=4c1d95&background=f5f3ff';
                },

                async changeSort(newSort) {
                    if (this.currentSort === newSort) return;
                    this.currentSort = newSort;
                    this.isSorting = true;

                    await new Promise(r => setTimeout(r, 400));

                    try {
                        // Perhatikan URL endpoint sekarang mengarah ke route pencarian Anda beserta keyword-nya
                        const response = await fetch(`/search?q=${encodeURIComponent(searchQueryParam)}&sort=${newSort}`, {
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
                        // nextPageUrl dari Laravel biasanya sudah menyertakan param `?q=keyword&page=2`
                        // Jadi kita tinggal menambahkan (append) parameter sort-nya saja
                        const urlToFetch = this.nextPageUrl.includes('?') 
                            ? `${this.nextPageUrl}&sort=${this.currentSort}` 
                            : `${this.nextPageUrl}?sort=${this.currentSort}`;

                        const response = await fetch(urlToFetch, {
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
                }
            }
        }
    </script>
@endsection