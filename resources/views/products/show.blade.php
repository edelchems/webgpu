@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-slate-50 py-8 md:py-12" x-data="productDetail()">
    <div class="max-w-[75rem] mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb -->
        <nav class="flex mb-6 text-[10px] md:text-xs font-bold uppercase tracking-widest whitespace-nowrap overflow-x-auto pb-2 scrollbar-hide">
            <a href="{{ route('home') }}" class="text-slate-400 hover:text-violet-700 transition-colors">Beranda</a>
            <span class="mx-3 text-slate-300">/</span>
            <span class="text-slate-400">{{ $product->category->name ?? 'Umum' }}</span>
            <span class="mx-3 text-slate-300">/</span>
            <span class="text-violet-900 truncate">{{ $product->name }}</span>
        </nav>

        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="flex flex-col md:flex-row">

                <!-- Bagian Kiri: Galeri Gambar Produk -->
                <div class="w-full md:w-5/12 lg:w-2/5 p-4 sm:p-6 flex flex-col gap-4">

                    <!-- Gambar Utama -->
                    <div class="relative w-full aspect-square bg-slate-50 rounded-2xl overflow-hidden border border-slate-100 flex items-center justify-center">
                        <div x-show="!isImageLoaded" class="absolute inset-0 flex flex-col items-center justify-center bg-white z-20">
                            <i class="ph-bold ph-circle-notch text-2xl text-violet-600 animate-spin mb-2"></i>
                        </div>

                        <img :src="mainImage" @load="isImageLoaded = true" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">

                        <template x-if="currentStock < 1">
                            <div class="absolute inset-0 bg-white/80 backdrop-blur-[2px] flex items-center justify-center z-10">
                                <span class="bg-rose-100 text-rose-700 border border-rose-200 font-black px-6 py-2 rounded-xl shadow-sm text-sm tracking-widest uppercase transform -rotate-6">Stok Habis</span>
                            </div>
                        </template>
                    </div>

                    <!-- Thumbnails Galeri (Multi-Image) -->
                    <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-hide snap-x">
                        <template x-for="(img, index) in galleryImages" :key="index">
                            <button @click="changeMainImage(img)" class="relative w-16 h-16 md:w-20 md:h-20 shrink-0 snap-start rounded-xl overflow-hidden border-2 transition-all" :class="mainImage === img ? 'border-violet-600 ring-2 ring-violet-200 opacity-100' : 'border-transparent opacity-60 hover:opacity-100'">
                                <img :src="img" class="w-full h-full object-cover">
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Bagian Kanan: Info & Transaksi -->
                <div class="w-full md:w-7/12 lg:w-3/5 p-4 sm:p-8 md:pl-2 flex flex-col">

                    <!-- Badge Unit & Status -->
                    <div class="mb-4 flex flex-wrap gap-2 items-center">
                        <span class="px-3 py-1.5 bg-violet-100 text-violet-900 text-[10px] font-black uppercase tracking-wider rounded-lg border border-violet-200">
                            {{ $product->businessUnit->abbreviation ?? $product->businessUnit->name }}
                        </span>
                        @if($product->is_preorder)
                        <span class="px-3 py-1.5 bg-amber-100 text-amber-800 text-[10px] font-black uppercase tracking-wider rounded-lg border border-amber-200">
                            Pre-Order
                        </span>
                        @elseif($product->status === 'Coming Soon')
                        <span class="px-3 py-1.5 bg-sky-100 text-sky-800 text-[10px] font-black uppercase tracking-wider rounded-lg border border-sky-200">
                            Coming Soon
                        </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 leading-tight mb-4 tracking-tight">
                        {{ $product->name }}
                    </h1>

                    <!-- BOX HARGA SUPER DINAMIS -->
                    <div class="bg-violet-50 px-6 py-6 rounded-2xl border border-violet-100 mb-6 min-h-[100px] flex flex-col justify-center">

                        <!-- SKENARIO 1: Punya Variasi & Belum Pilih -->
                        <template x-if="product.variations && product.variations.length > 0 && !selectedVariation">
                            <div class="flex items-baseline space-x-3">
                                <span class="text-violet-400 text-xs font-black uppercase tracking-widest">Mulai dari</span>
                                <span class="text-3xl sm:text-4xl font-black text-violet-900 tracking-tighter" x-text="formatRupiah(product.price)"></span>
                            </div>
                        </template>

                        <!-- SKENARIO 2: Punya Variasi & SUDAH Pilih -->
                        <template x-if="selectedVariation">
                            <div>
                                <!-- Jika Varian = Rentang Harga -->
                                <template x-if="selectedVariation.is_price_range || selectedVariation.isRange">
                                    <div class="flex flex-col">
                                        <span class="text-amber-500 text-[10px] font-black uppercase tracking-widest block mb-1.5">Estimasi Harga Varian</span>
                                        <div class="flex items-center flex-wrap gap-2 text-2xl sm:text-3xl font-black text-violet-900 tracking-tighter">
                                            <span x-text="formatRupiah(selectedVariation.min_price)"></span>
                                            <span class="text-violet-300 font-medium">-</span>
                                            <span x-text="formatRupiah(selectedVariation.max_price)"></span>
                                        </div>
                                        
                                        <!-- Pesan Khusus Rentang Harga -->
                                        <div class="mt-4 p-3 bg-amber-100/50 border border-amber-200/60 rounded-xl flex items-start gap-2.5">
                                            <i class="ph-fill ph-info text-amber-600 text-lg mt-0.5 shrink-0"></i>
                                            <p class="text-xs font-bold text-amber-800 leading-relaxed">
                                                Harga produk ini memiliki rentang tertentu. Silakan masukkan ke keranjang dan hubungi bagian penjualan kami untuk berdiskusi dan mendapatkan harga terbaik. Gunakan Fitur Catatan untuk memberikan info tambahan terkait kebutuhan Anda agar kami bisa memberikan penawaran yang paling sesuai atau Anda dapat langsung menghubungi admin melalui tombol "Tanya Admin" untuk komunikasi lebih cepat.
                                            </p>
                                        </div>
                                    </div>
                                </template>
                                
                                <!-- Jika Varian = Harga Tetap -->
                                <template x-if="!selectedVariation.is_price_range && !selectedVariation.isRange">
                                    <span class="text-3xl sm:text-4xl font-black text-violet-900 tracking-tighter" x-text="formatRupiah(selectedVariation.price)"></span>
                                </template>
                            </div>
                        </template>

                        <!-- SKENARIO 3: Produk Tunggal (Tanpa Variasi) -->
                        <template x-if="!product.variations || product.variations.length === 0">
                            <div>
                                <!-- Jika Produk Tunggal = Rentang Harga -->
                                <template x-if="product.is_price_range">
                                    <div class="flex flex-col">
                                        <span class="text-amber-500 text-[10px] font-black uppercase tracking-widest block mb-1.5">Rentang Harga (Butuh Konfirmasi)</span>
                                        <div class="flex items-center flex-wrap gap-2 text-2xl sm:text-3xl font-black text-violet-900 tracking-tighter">
                                            <span x-text="formatRupiah(product.min_price)"></span>
                                            <span class="text-violet-300 font-medium">-</span>
                                            <span x-text="formatRupiah(product.max_price)"></span>
                                        </div>

                                        <!-- Pesan Khusus Rentang Harga -->
                                        <div class="mt-4 p-3 bg-amber-100/50 border border-amber-200/60 rounded-xl flex items-start gap-2.5">
                                            <i class="ph-fill ph-info text-amber-600 text-lg mt-0.5 shrink-0"></i>
                                            <p class="text-xs font-bold text-amber-800 leading-relaxed">
                                                Harga produk ini memiliki rentang tertentu. Silakan masukkan ke keranjang dan hubungi bagian penjualan kami untuk berdiskusi dan mendapatkan harga terbaik. Gunakan Fitur Catatan untuk memberikan info tambahan terkait kebutuhan Anda agar kami bisa memberikan penawaran yang paling sesuai atau Anda dapat langsung menghubungi admin melalui tombol "Tanya Admin" untuk komunikasi lebih cepat.
                                            </p>
                                        </div>
                                    </div>
                                </template>
                                
                                <!-- Jika Produk Tunggal = Harga Tetap -->
                                <template x-if="!product.is_price_range">
                                    <span class="text-3xl sm:text-4xl font-black text-violet-900 tracking-tighter" x-text="formatRupiah(product.price)"></span>
                                </template>
                            </div>
                        </template>

                    </div>

                    <!-- BADGE JANGKAUAN PENJUALAN -->
                    <div class="mb-6 flex flex-wrap gap-2">
                        <template x-if="product.can_be_ordered_online == 1">
                            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg text-[10px] font-black uppercase tracking-widest shadow-sm">
                                <i class="ph-bold ph-globe text-sm"></i> Mendukung Kirim Online
                            </div>
                        </template>

                        <template x-if="product.can_be_ordered_online == 0">
                            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 text-rose-700 border border-rose-200 rounded-lg text-[10px] font-black uppercase tracking-widest shadow-sm">
                                <i class="ph-bold ph-storefront text-sm"></i> Hanya Layanan di Tempat
                            </div>
                        </template>

                        <template x-if="product.can_be_ordered_online == 2">
                            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-sky-50 text-sky-700 border border-sky-200 rounded-lg text-[10px] font-black uppercase tracking-widest shadow-sm">
                                <i class="ph-bold ph-map-pin-line text-sm"></i> Area Terbatas: <span x-text="product.limited_area_description"></span>
                            </div>
                        </template>

                        <template x-if="product.delivery_method === 'pickup' && product.can_be_ordered_online != 0">
                            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-lg text-[10px] font-black uppercase tracking-widest shadow-sm">
                                <i class="ph-bold ph-hand-grabbing text-sm"></i> Tersedia Opsi Ambil Sendiri
                            </div>
                        </template>
                    </div>

                    <!-- Panel Layanan Logistik (Detail Teknis) -->
                    <div class="mb-6 bg-slate-50 border border-slate-100 rounded-2xl p-5 space-y-4">
                        <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-2">
                            <i class="ph-bold ph-info text-violet-600 text-lg"></i> Informasi Layanan
                        </h3>

                        <!-- Jika Pengiriman Kurir -->
                        <template x-if="product.delivery_method === 'shipping'">
                            <div class="flex items-start gap-3">
                                <i class="ph-fill ph-package text-violet-500 text-xl mt-0.5"></i>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">Dikirim via Ekspedisi/Kurir</p>
                                    <p class="text-xs text-slate-500 font-medium mt-0.5" x-text="product.can_be_ordered_online == 2 ? 'Pengiriman hanya tersedia untuk area jangkauan terbatas.' : 'Mendukung pengiriman reguler ke alamat Anda.'"></p>
                                </div>
                            </div>
                        </template>

                        <!-- Jika Ambil di Tempat -->
                        <template x-if="product.delivery_method === 'pickup' || product.can_be_ordered_online == 0">
                            <div class="flex items-start gap-3">
                                <i class="ph-fill ph-storefront text-violet-500 text-xl mt-0.5"></i>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">Layanan di Tempat (Pickup/On-Site)</p>
                                    <p class="text-xs text-slate-600 font-medium mt-1">
                                        <span class="font-bold text-violet-900">Waktu Pelayanan:</span>
                                        @if($product->businessUnit->open_time && $product->businessUnit->close_time)
                                        {{ \Carbon\Carbon::parse($product->businessUnit->open_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($product->businessUnit->close_time)->format('H:i') }} WITA
                                        @else
                                        <span x-text="product.pickup_time_info || 'Sesuai jam operasional toko'"></span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-slate-600 font-medium mt-0.5">
                                        <span class="font-bold text-violet-900">Lokasi:</span>
                                        @if($product->businessUnit->store_district && $product->businessUnit->store_city)
                                        {{ $product->businessUnit->store_district }}, {{ $product->businessUnit->store_city }}
                                        (<span x-text="product.pickup_location || 'Area Kampus Undiksha'"></span>)
                                        @else
                                        <span x-text="product.pickup_location || 'Hubungi admin untuk lokasi pasti'"></span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </template>

                        <!-- Info Pre-Order -->
                        @if($product->is_preorder)
                        <div class="pt-3 border-t border-slate-200/60 flex items-start gap-3">
                            <i class="ph-fill ph-clock-countdown text-amber-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-bold text-amber-900">Sistem Pre-Order</p>
                                <p class="text-xs text-amber-700 font-medium mt-0.5">
                                    @if($product->preorder_type === 'days')
                                    Estimasi penyelesaian: <span class="font-bold">{{ $product->preorder_days }} hari</span>
                                    @else
                                    Tersedia mulai: <span class="font-bold">{{ $product->preorder_date ? \Carbon\Carbon::parse($product->preorder_date)->translatedFormat('d F Y') : '-' }}</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Pilihan Variasi -->
                    <template x-if="product.variations.length > 0">
                        <div class="mb-6">
                            <h3 class="text-[10px] font-black text-slate-400 mb-3 uppercase tracking-[0.2em]">Pilih Konfigurasi</h3>
                            <div class="flex flex-wrap gap-3">
                                <template x-for="variation in product.variations" :key="variation.id">
                                    <button @click="selectVariation(variation)" :class="{'border-violet-600 bg-violet-100 text-violet-900 ring-1 ring-violet-200': selectedVariation?.id === variation.id, 'border-slate-200 text-slate-600 bg-white hover:border-violet-300': selectedVariation?.id !== variation.id, 'opacity-40 grayscale': variation.stock < 1}" :disabled="variation.stock < 1" class="p-1.5 pr-5 border rounded-2xl font-bold text-sm transition-all flex items-center space-x-3 group">
                                        <div class="w-10 h-10 rounded-xl overflow-hidden shrink-0 border border-slate-100 bg-slate-50 flex items-center justify-center">
                                            <template x-if="variation.image_path">
                                                <img :src="'{{ asset('storage') }}/' + variation.image_path" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!variation.image_path">
                                                <i class="ph-fill ph-image text-slate-300"></i>
                                            </template>
                                        </div>
                                        <span x-text="variation.name"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- FITUR BARU: BLOK RESERVASI (JASA) -->
                    @if($product->need_reservation)
                    <div class="mb-8 p-5 md:p-6 bg-amber-50/70 border border-amber-200 rounded-2xl shadow-sm">
                        <h3 class="text-[11px] font-black text-amber-800 mb-4 uppercase tracking-[0.15em] flex items-center gap-2 pb-3 border-b border-amber-200/50">
                            <i class="ph-bold ph-calendar-plus text-lg"></i> Tentukan Jadwal Kedatangan
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <!-- Input Tanggal -->
                            <div>
                                <label class="block text-[10px] font-black text-amber-900 uppercase tracking-widest mb-2">Tanggal</label>
                                <div class="relative">
                                    <i class="ph-bold ph-calendar-blank absolute left-4 top-1/2 -translate-y-1/2 text-amber-500 text-lg pointer-events-none"></i>
                                    <input type="date" 
                                           x-model="reservationDate" 
                                           @change="onDateChange()"
                                           :min="minDate"
                                           class="w-full pl-11 pr-4 py-3 bg-white border border-amber-200 rounded-xl text-sm font-bold text-slate-800 outline-none focus:ring-2 focus:ring-amber-400 cursor-pointer shadow-sm transition-all">
                                </div>
                            </div>

                            <!-- Dropdown Waktu / Slot -->
                            <div>
                                <label class="block text-[10px] font-black text-amber-900 uppercase tracking-widest mb-2">Pilih Slot Waktu</label>
                                <div class="relative">
                                    <i class="ph-bold ph-clock absolute left-4 top-1/2 -translate-y-1/2 text-amber-500 text-lg pointer-events-none"></i>
                                    <select x-model="reservationTime" 
                                            :disabled="!reservationDate || availableSlots.length === 0"
                                            class="w-full pl-11 pr-10 py-3 bg-white border border-amber-200 rounded-xl text-sm font-bold outline-none focus:ring-2 focus:ring-amber-400 cursor-pointer shadow-sm transition-all disabled:opacity-50 disabled:bg-slate-50 disabled:cursor-not-allowed appearance-none"
                                            :class="reservationTime ? 'text-slate-800' : 'text-slate-400'">

                                        <option value="" disabled selected x-text="getSlotPlaceholder()"></option>
                                        <template x-for="slot in availableSlots" :key="slot">
                                            <option :value="slot" x-text="slot + ' WITA'"></option>
                                        </template>
                                    </select>
                                    <i class="ph-bold ph-caret-down absolute right-4 top-1/2 -translate-y-1/2 text-amber-400 pointer-events-none"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Pesan Error/Info Jika Tutup -->
                        <div x-show="reservationDate && availableSlots.length === 0" x-cloak class="mt-4 p-3 bg-rose-50 border border-rose-200 rounded-xl flex items-start gap-2 text-rose-600 text-xs font-bold shadow-sm">
                            <i class="ph-fill ph-storefront text-base mt-0.5"></i>
                            <p>Maaf, layanan tutup pada hari yang Anda pilih. Silakan pilih tanggal lain.</p>
                        </div>

                        <div x-show="reservationDate && availableSlots.length > 0" x-cloak class="mt-4 flex items-start gap-2 text-amber-700 text-[10px] font-bold">
                            <i class="ph-fill ph-info text-sm"></i>
                            <p>Satu sesi diperkirakan memakan waktu {{ $product->duration_minutes ?? 30 }} menit. Harap datang tepat waktu.</p>
                        </div>
                    </div>
                    @endif

                    <!-- Kuantitas -->
                    <div class="mb-8">
                        <h3 class="text-[10px] font-black text-slate-400 mb-3 uppercase tracking-[0.2em]">{{ $product->is_service ? 'Jumlah Sesi/Unit' : 'Jumlah' }}</h3>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center bg-slate-100 p-1 rounded-2xl border border-slate-200/50 shadow-inner w-fit">
                                <button @click="decreaseQty()" class="w-10 h-10 flex items-center justify-center text-slate-500 hover:text-violet-700 transition-colors" :disabled="quantity <= 1">
                                    <i class="ph-bold ph-minus"></i>
                                </button>
                                <input type="number" x-model.number="quantity" class="w-12 text-center font-black text-violet-950 bg-transparent" @change="validateQty()">
                                <button @click="increaseQty()" class="w-10 h-10 flex items-center justify-center text-slate-500 hover:text-violet-700 transition-colors" :disabled="quantity >= currentStock">
                                    <i class="ph-bold ph-plus"></i>
                                </button>
                            </div>
                            <p class="text-xs font-bold text-slate-500">Tersedia: <span class="text-violet-700" x-text="currentStock"></span></p>
                        </div>
                    </div>

                    <!-- Catatan untuk Penjual -->
                    <div class="mb-8 border-b border-slate-100 pb-8">
                        <h3 class="text-[10px] font-black text-slate-400 mb-3 uppercase tracking-[0.2em]">Catatan (Opsional)</h3>
                        <div class="relative">
                            <i class="ph-bold ph-pencil-simple absolute left-4 top-3.5 text-slate-400"></i>
                            <textarea x-model="orderNote" rows="2" placeholder="Misal: Info tambahan untuk tim layanan atau instruksi packing..." class="w-full pl-11 pr-4 py-3 bg-white border border-slate-200 rounded-xl text-sm font-medium text-slate-700 outline-none focus:ring-2 focus:ring-violet-500 focus:border-violet-500 resize-none"></textarea>
                        </div>
                    </div>

                    <!-- TOMBOL AKSI UTAMA -->
                    <div class="mt-auto flex w-full">
                        <template x-if="currentStock >= 1">
                            <button @click="addToCart()" class="w-full py-4 px-6 bg-violet-600 text-white font-black hover:bg-violet-950 transition-all shadow-lg shadow-violet-200/50 flex items-center justify-center gap-3 group rounded-2xl">

                                <!-- JIKA PRODUK JASA / RESERVASI -->
                                @if($product->need_reservation)
                                    <div class="flex items-center gap-3">
                                        <i class="ph-bold ph-calendar-plus text-xl text-amber-400"></i>
                                        <span>Reservasi Jadwal</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-3">
                                        <i class="ph-bold ph-shopping-cart-simple text-xl text-amber-400 group-hover:scale-110 transition-transform"></i>
                                        <span>Masukkan Keranjang</span>
                                    </div>
                                @endif

                            </button>
                        </template>

                        <!-- Tombol Disabled Jika Stok Kosong -->
                        <template x-if="currentStock < 1">
                            <button disabled class="w-full py-4 bg-slate-100 border border-slate-200 text-slate-400 font-black rounded-2xl cursor-not-allowed flex items-center justify-center gap-2">
                                <i class="ph-bold ph-warning-circle text-lg"></i> Kuota / Stok Habis
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Toko (Data Unit Usaha) -->
        <div class="mt-8 bg-violet-50/30 rounded-3xl border border-violet-100 p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="flex items-start gap-6 w-full md:w-auto">
                <div class="w-20 h-20 bg-white rounded-2xl border border-violet-100 flex items-center justify-center p-2 shadow-sm shrink-0">
                    @if($product->businessUnit->logo_path)
                    <img src="{{ asset('storage/'.$product->businessUnit->logo_path) }}" class="w-full h-full object-contain">
                    @else
                    <i class="ph-fill ph-storefront text-4xl text-violet-200"></i>
                    @endif
                </div>

                <div class="flex-1">
                    <h3 class="text-lg font-black text-slate-900 mb-1 tracking-tight">{{ $product->businessUnit->name }}</h3>
                    <p class="text-[10px] font-black text-violet-600 uppercase tracking-widest flex items-center gap-2 mb-3">
                        <i class="ph-fill ph-seal-check"></i> {{ $product->businessUnit->type->name ?? 'Unit Usaha FTK Undiksha' }}
                    </p>

                    <!-- PERSIAPAN LOGIKA HARI INI -->
                    @php
                    // Map hari bahasa Inggris ke bahasa Indonesia agar cocok dengan key array database kita
                    $dayMapEnToId = [
                    'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
                    'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
                    ];

                    // Gunakan zona waktu Bali (WITA) untuk akurasi pengecekan hari ini
                    $todayEn = now()->timezone('Asia/Makassar')->format('l');
                    $todayId = $dayMapEnToId[$todayEn];
                    $todayKey = strtolower($todayId); // menjadi: 'senin', 'selasa', dst

                    // Ambil jadwal khusus untuk hari ini
                    $opHours = is_array($product->businessUnit->operating_hours) ? $product->businessUnit->operating_hours : [];
                    $todaySchedule = $opHours[$todayKey] ?? ['is_open' => false];

                    $isOpenToday = !empty($todaySchedule['is_open']);
                    $openTime = $todaySchedule['open'] ?? null;
                    $closeTime = $todaySchedule['close'] ?? null;
                    @endphp

                    <div class="flex flex-col sm:flex-row gap-4 sm:gap-6 mt-3 pt-3 border-t border-violet-200/50 w-full">

                        <!-- JAM OPERASIONAL DINAMIS -->
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 shadow-sm {{ $isOpenToday ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }}">
                                <i class="ph-bold {{ $isOpenToday ? 'ph-clock' : 'ph-storefront' }} text-sm"></i>
                            </div>
                            <div>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest leading-none mb-0.5">Operasional Hari Ini ({{ $todayId }})</p>

                                <p class="text-xs font-bold {{ $isOpenToday ? 'text-slate-700' : 'text-rose-600' }}">
                                    @if($isOpenToday && $openTime && $closeTime)
                                    {{ \Carbon\Carbon::parse($openTime)->format('H:i') }} - {{ \Carbon\Carbon::parse($closeTime)->format('H:i') }} WITA
                                    @else
                                    TUTUP
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-full bg-sky-100 flex items-center justify-center text-sky-600 shrink-0 shadow-sm">
                                <i class="ph-bold ph-map-pin text-sm"></i>
                            </div>
                            <div>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest leading-none mb-0.5">Lokasi Utama</p>
                                <p class="text-xs font-bold text-slate-700 line-clamp-1" title="{{ $product->businessUnit->store_address ?? '' }}">
                                    @if($product->businessUnit->store_city)
                                    {{ $product->businessUnit->store_district ?? 'Buleleng' }}, {{ $product->businessUnit->store_city }}
                                    @else
                                    Buleleng, Bali
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap md:flex-nowrap gap-3 w-full md:w-auto mt-2 md:mt-0 shrink-0">
                @if($product->businessUnit->store_map_link)
                <a href="{{ $product->businessUnit->store_map_link }}" target="_blank" class="flex-1 md:flex-none px-4 py-3 bg-white border border-sky-200 text-sky-600 text-xs font-black rounded-xl hover:bg-sky-50 transition-colors text-center shadow-sm" title="Buka di Google Maps">
                    <i class="ph-bold ph-map-trifold text-sm mr-1"></i> Maps
                </a>
                @endif

                <a href="https://wa.me/{{ $product->businessUnit->store_phone ?? $product->businessUnit->phone }}" target="_blank" class="flex-1 md:flex-none px-6 py-3 bg-white border border-violet-200 text-violet-700 text-xs font-black rounded-xl hover:bg-violet-50 transition-colors text-center shadow-sm">
                    Tanya Admin
                </a>

                <a href="{{ route('shop.show', ['unit' => $product->businessUnit->id, 'slug' => \Illuminate\Support\Str::slug($product->businessUnit->name)]) }}" class="flex-1 md:flex-none px-6 py-3 bg-violet-900 text-white text-xs font-black rounded-xl hover:bg-violet-950 transition-all text-center shadow-sm shadow-violet-200">
                    Lihat Toko
                </a>
            </div>
        </div>

        <!-- Deskripsi Produk -->
        <div class="mt-8 bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm shadow-slate-200/50">
            <div class="px-8 py-5 bg-slate-50/50 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Spesifikasi & Deskripsi</h2>
                <i class="ph-bold ph-article text-violet-200 text-xl"></i>
            </div>
            <div class="p-8 md:p-12 prose prose-violet max-w-none text-slate-600 font-medium leading-relaxed">
                {!! $product->description !!}
            </div>
        </div>

        <!-- Modals -->
        <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

            <div @click.away="showModal = false" class="relative bg-white rounded-2xl p-6 sm:p-8 max-w-sm w-full mx-4 shadow-2xl transform transition-all" x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                <div class="text-center">
                    <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-indigo-100 mb-4">
                        <i class="ph-fill ph-info text-3xl text-indigo-600"></i>
                    </div>
                    <h3 class="text-xl leading-6 font-black text-slate-900 mb-2">Pemberitahuan</h3>
                    <p class="text-sm text-slate-500 mb-6" x-text="modalMessage"></p>
                    <button @click="showModal = false" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-3 bg-indigo-600 text-base font-bold text-white hover:bg-indigo-700 transition-colors">
                        Mengerti
                    </button>
                </div>
            </div>
        </div>

        <div x-show="showLoginModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div x-show="showLoginModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

            <div @click.away="showLoginModal = false" class="relative bg-white rounded-2xl p-6 sm:p-8 max-w-sm w-full mx-4 shadow-2xl transform transition-all" x-show="showLoginModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                <div class="text-center">
                    <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-amber-100 mb-4">
                        <i class="ph-fill ph-user text-3xl text-amber-600"></i>
                    </div>
                    <h3 class="text-xl leading-6 font-black text-slate-900 mb-2">Harap Login</h3>
                    <p class="text-sm text-slate-500 mb-6">Anda harus login terlebih dahulu untuk melakukan transaksi ini.</p>
                    <div class="flex gap-3">
                        <button @click="showLoginModal = false" class="flex-1 inline-flex justify-center rounded-xl border border-slate-300 shadow-sm px-4 py-3 bg-white text-base font-bold text-slate-700 hover:bg-slate-50 transition-colors">Batal</button>
                        <button @click="showLoginModal = false; loginModalOpen = true" class="flex-1 inline-flex justify-center items-center rounded-xl border border-transparent shadow-sm px-4 py-3 bg-indigo-600 text-base font-bold text-white hover:bg-indigo-700 transition-colors">Login</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- TOAST NOTIFICATION (Alert Samping) -->
        <div x-show="showToast" 
             x-transition:enter="transform ease-out duration-300 transition"
             x-transition:enter-start="translate-y-4 opacity-0 sm:translate-y-0 sm:translate-x-10"
             x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 sm:translate-x-0"
             x-transition:leave-end="opacity-0 sm:translate-x-10"
             class="fixed bottom-5 right-5 sm:top-5 sm:bottom-auto z-[100] flex w-full max-w-[320px] bg-white shadow-[0_8px_30px_rgb(0,0,0,0.12)] border border-emerald-100 rounded-2xl p-4"
             style="display: none;" x-cloak>
             
            <div class="flex items-start gap-3 w-full">
                <!-- Icon Sukses -->
                <i class="ph-fill ph-check-circle text-2xl text-emerald-500 shrink-0"></i>
                
                <!-- Pesan -->
                <div class="flex-1 pt-0.5">
                    <p class="text-sm font-black text-slate-800 tracking-tight">Berhasil!</p>
                    <p class="text-xs font-medium text-slate-500 mt-0.5 leading-snug" x-text="toastMessage"></p>
                </div>
                
                <!-- Tombol Silang Manual -->
                <button @click="showToast = false" class="text-slate-400 hover:text-slate-700 transition-colors shrink-0">
                    <i class="ph-bold ph-x text-lg"></i>
                </button>
            </div>
        </div>
</div>

<style>
    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    input[type=number] { -moz-appearance: textfield; }
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    [x-cloak] { display: none !important; }
</style>
@endsection

@section('scripts')
<script>
    const productData = @json($product);
    const isAuthenticated = @json(auth()->check());
    const storageUrl = "{{ asset('storage') }}";

    // DATA RESERVASI DARI SERVER
    const storeOperatingHours = @json($product->businessUnit->operating_hours ?? []);
    const serviceDuration = {{ $product->duration_minutes ?? 30 }}; 
    const isServiceProduct = {{ $product->is_service ? 'true' : 'false' }};
    const isNeedReservation = {{ $product->need_reservation ? 'true' : 'false' }};
    const daysMap = ['minggu', 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];

    function compileImages(product) {
        let allImages = [];
        if (product.images && product.images.length > 0) {
            product.images.forEach(img => {
                allImages.push(`${storageUrl}/${img.image_path}`);
            });
        } else if (product.image_path) {
            allImages.push(`${storageUrl}/${product.image_path}`);
        } else {
            allImages.push(`https://ui-avatars.com/api/?name=${encodeURIComponent(product.name)}&color=4f46e5&background=e0e7ff&size=512`);
        }
        return allImages;
    }

    const compiledGallery = compileImages(productData);
    const defaultCover = compiledGallery[0];

    function productDetail() {
        return {
            product: productData,
            galleryImages: compiledGallery,
            mainImage: defaultCover,

            selectedVariation: null,
            quantity: 1,
            orderNote: '',

            isImageLoaded: false,
            showModal: false,
            showLoginModal: false,
            modalMessage: '',

            // 1. TAMBAHKAN STATE TOAST INI
            showToast: false,
            toastMessage: '',

            // 2. TAMBAHKAN METHOD TOAST INI
            triggerToast(message) {
                this.toastMessage = message;
                this.showToast = true;
                
                // Hilang otomatis setelah 3 detik (3000ms)
                setTimeout(() => {
                    this.showToast = false;
                }, 3000);
            },

            // STATE RESERVASI
            reservationDate: '',
            reservationTime: '',
            availableSlots: [],
            minDate: new Date().toLocaleDateString('en-CA'),

            openModal(message) {
                this.modalMessage = message;
                this.showModal = true;
            },

            changeMainImage(url) {
                if (this.mainImage !== url) {
                    this.isImageLoaded = false;
                    this.mainImage = url;
                }
            },

            get currentPrice() {
                if (this.selectedVariation) return this.selectedVariation.price;
                return this.product.price;
            },

            get currentStock() {
                if (this.selectedVariation) return this.selectedVariation.stock;
                return this.product.stock;
            },

            formatRupiah(number) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency', currency: 'IDR', minimumFractionDigits: 0
                }).format(number);
            },

            selectVariation(variation) {
                if (variation.stock < 1) return;

                if (this.selectedVariation && this.selectedVariation.id === variation.id) {
                    this.selectedVariation = null;
                    this.changeMainImage(defaultCover);
                } else {
                    this.selectedVariation = variation;
                    if (variation.image_path) {
                        this.changeMainImage(`${storageUrl}/${variation.image_path}`);
                    }
                }
                this.quantity = 1;
            },

            increaseQty() {
                if (this.quantity < this.currentStock) this.quantity++;
            },

            decreaseQty() {
                if (this.quantity > 1) this.quantity--;
            },

            validateQty() {
                if (this.quantity < 1 || isNaN(this.quantity)) this.quantity = 1;
                if (this.quantity > this.currentStock) this.quantity = this.currentStock;
            },

            // LOGIKA RESERVASI KALENDER
            onDateChange() {
                this.reservationTime = '';
                this.availableSlots = [];
                
                if (!this.reservationDate) return;

                const dateObj = new Date(this.reservationDate);
                const dayName = daysMap[dateObj.getDay()];
                const todaySchedule = storeOperatingHours[dayName];

                if (!todaySchedule || !todaySchedule.is_open || !todaySchedule.open || !todaySchedule.close) {
                    return; 
                }

                this.generateTimeSlots(todaySchedule.open, todaySchedule.close);
            },

            generateTimeSlots(openTime, closeTime) {
                let [openH, openM] = openTime.split(':').map(Number);
                let [closeH, closeM] = closeTime.split(':').map(Number);

                let currentMinutes = (openH * 60) + openM;
                let closeMinutes = (closeH * 60) + closeM;
                let slots = [];

                // Hitung ketersediaan slot
                while (currentMinutes + serviceDuration <= closeMinutes) {
                    let h = Math.floor(currentMinutes / 60).toString().padStart(2, '0');
                    let m = (currentMinutes % 60).toString().padStart(2, '0');
                    slots.push(`${h}:${m}`);
                    
                    currentMinutes += serviceDuration;
                }

                this.availableSlots = slots;
            },

            getSlotPlaceholder() {
                if (!this.reservationDate) return "Pilih tanggal dulu";
                if (this.availableSlots.length === 0) return "Tutup/Penuh";
                return "Pilih Jam Reservasi";
            },

            checkRequirements() {
                if (!isAuthenticated) {
                    this.showLoginModal = true;
                    return false;
                }
                if (this.product.variations.length > 0 && !this.selectedVariation) {
                    this.openModal('Silakan pilih konfigurasi produk terlebih dahulu.');
                    return false;
                }
                if (this.currentStock < 1 || this.product.status === 'Habis') {
                    this.openModal('Maaf, kuota/stok produk sedang kosong atau sudah habis.');
                    return false;
                }
                
                // Validasi Tambahan untuk Reservasi
                if (isNeedReservation) {
                    if (!this.reservationDate || !this.reservationTime) {
                        this.openModal('Silakan pilih Tanggal dan Jam Kedatangan Anda terlebih dahulu.');
                        return false;
                    }
                }
                
                return true;
            },

            addToCart() {
                if (!this.checkRequirements()) return;

                // Tambahkan data reservasi ke request API
                fetch('{{ route("cart.add") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: this.product.id,
                        variation_id: this.selectedVariation ? this.selectedVariation.id : null,
                        quantity: this.quantity,
                        note: this.orderNote,
                        // Payload Baru
                        reservation_date: this.reservationDate,
                        reservation_time: this.reservationTime
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                       this.triggerToast(data.message || 'Item berhasil ditambahkan ke keranjang!');
                    } else {
                        this.openModal(data.message || 'Gagal menyimpan ke keranjang.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    this.openModal('Terjadi kesalahan sistem saat menghubungi server.');
                });
            }
        };
    }
</script>
@endsection