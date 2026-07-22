@extends('layouts.public')

@section('content')

    @php
        // KITA SIAPKAN DATA SECARA BERSIH DI SINI AGAR TIDAK ERROR DI JAVASCRIPT
        $checkoutConfig = [
            'subtotal' => $subtotal ?? 0,
            'shipping' => $shippingCost ?? 0,
            'adminFee' => $adminFee ?? 0,
            'ppnRate' => $ppnPercent ?? 12,
            'methods' => $paymentMethods ?? [],
            'isCodAvailable' => isset($isCodAvailable) && $isCodAvailable ? true : false,
            'initialAddressId' => $primaryAddress ? $primaryAddress->id : '',
            // --- KOORDINAT ALAMAT PEMBELI ---
            'destLat' => $primaryAddress ? ($primaryAddress->latitude ?? null) : null,
            'destLng' => $primaryAddress ? ($primaryAddress->longitude ?? null) : null,
            // --- TAMBAHAN UNTUK PENGIRIMAN ---
            'weight' => $totalWeight ?? 1000,
            'unitUsahaId' => $businessUnitId ?? null,
        ];

        $primaryAddrData = $primaryAddress
            ? [
                'id' => $primaryAddress->id,
                'receiver' => $primaryAddress->receiver_name,
                'phone' => $primaryAddress->phone_number,
                'label' => $primaryAddress->label,
                'fullAddress' => $primaryAddress->full_address . ', ' . $primaryAddress->city,
                'lat' => $primaryAddress->latitude ?? null,
                'lng' => $primaryAddress->longitude ?? null,
            ]
            : null;

        $hasPhysicalProduct = $carts->contains(function ($cart) {
            return !($cart->product->is_service ?? false);
        });
    @endphp

    <!-- DATA DARI PHP DIKIRIM KE ALPINE.JS SECARA AMAN LEWAT ATRIBUT INI -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-8" x-data="checkoutData({{ json_encode($checkoutConfig) }})">

        <h1 class="text-2xl font-black text-slate-800 mb-6 flex items-center gap-2">
            <i class="ph-bold ph-bag-check text-indigo-600"></i> Checkout Pesanan
        </h1>

        <form id="checkout-form" action="{{ route('checkout.process') }}" method="POST">
            @csrf

            <!-- ========================================== -->
            <!-- BAGIAN 1: ALAMAT PENGIRIMAN -->
            <!-- ========================================== -->
            <div class="bg-white rounded-xl shadow-sm mb-6 overflow-hidden relative">
                <div
                    class="h-1.5 w-full bg-[repeating-linear-gradient(45deg,#ef4444_0,#ef4444_10px,transparent_10px,transparent_20px,#3b82f6_20px,#3b82f6_30px,transparent_30px,transparent_40px)]">
                </div>

                @if ($hasPhysicalProduct)
                    <!-- ALPINE COMPONENT UNTUK LOKASI -->
                    <div class="p-6" x-data="locationTracker({{ json_encode($primaryAddrData) }})" x-init="initTracker()">

                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center text-indigo-600 font-bold gap-2 text-lg">
                                <i class="ph-fill ph-map-pin"></i> Alamat Pengiriman
                            </div>
                            <button type="button" @click="showAddressModal = true"
                                class="text-indigo-600 font-bold text-sm hover:text-indigo-800 transition-colors whitespace-nowrap bg-indigo-50 px-3 py-1 rounded-lg">
                                UBAH ALAMAT
                            </button>
                        </div>

                        <!-- STATE DETECTING -->
                        <div x-show="state === 'detecting'"
                            class="flex items-center justify-center p-6 bg-slate-50 rounded-xl border border-slate-100 border-dashed">
                            <div class="animate-pulse flex items-center gap-3 text-indigo-600 font-bold">
                                <i class="ph-bold ph-spinner animate-spin text-2xl"></i> Mendeteksi lokasi Anda saat ini...
                            </div>
                        </div>

                        <!-- STATE LOKASI COCOK -->
                        <div x-show="state === 'near_saved'" style="display: none;">
                            <div
                                class="flex flex-col md:flex-row md:items-center justify-between gap-4 p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                                <div class="flex items-start gap-3">
                                    <i class="ph-fill ph-check-circle text-emerald-500 text-2xl mt-1"></i>
                                    <div>
                                        <p class="font-black text-emerald-900">Menggunakan Alamat Tersimpan</p>
                                        <p class="text-emerald-700 text-sm mt-1" x-text="savedAddressText"></p>
                                        <p class="text-xs font-bold text-emerald-600 mt-2">Jarak dari Anda: <span
                                                x-text="distance"></span> meter</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- STATE LOKASI JAUH -->
                        <div x-show="state === 'far_from_saved'" style="display: none;">
                            <div class="p-5 bg-sky-50 border border-sky-200 rounded-xl">
                                <div class="flex gap-3 mb-4">
                                    <i class="ph-fill ph-navigation-arrow text-sky-500 text-2xl mt-0.5"></i>
                                    <div>
                                        <p class="font-black text-sky-900 mb-1">Sepertinya Anda di lokasi baru?</p>
                                        <p class="text-sm text-sky-800" x-text="currentLocationName">Mencari nama jalan...
                                        </p>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-4">
                                    <a :href="'/settings/address/create?from_checkout=1' + (lat && lng ? '&lat=' + lat + '&lng=' + lng : '') + '&' + Array.from(document.querySelectorAll('input[name=\'selected_items[]\']')).map(input => 'selected_items[]=' + input.value).join('&')"
                                        class="w-full text-center px-4 py-3 bg-sky-600 text-white font-bold rounded-lg shadow hover:bg-sky-700 transition">
                                        <i class="ph-bold ph-plus mr-1"></i> Simpan Lokasi Ini
                                    </a>
                                    <button type="button" @click="showAddressModal = true"
                                        class="w-full text-center px-4 py-3 bg-white text-sky-700 font-bold border border-sky-200 rounded-lg hover:bg-sky-100 transition">
                                        Pilih Alamat Tersimpan
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- STATE TAMPILAN ALAMAT TERPILIH/UTAMA -->
                        <div x-show="state === 'manual_selection' || state === 'error'" style="display: none;">
                            <template x-if="selectedAddress">
                                <div
                                    class="flex flex-col md:flex-row md:items-center justify-between gap-4 p-4 border border-slate-200 rounded-xl">
                                    <div>
                                        <p class="font-black text-slate-800"><span x-text="selectedAddress.receiver"></span>
                                            <span class="font-normal text-slate-500"
                                                x-text="'(' + selectedAddress.phone + ')'"></span></p>
                                        <p class="text-slate-600 text-sm mt-1">
                                            <span
                                                class="px-2 py-0.5 bg-indigo-50 text-indigo-600 text-[10px] font-bold uppercase rounded border border-indigo-100 mr-2"
                                                x-text="selectedAddress.label"></span>
                                            <span x-text="selectedAddress.fullAddress"></span>
                                        </p>
                                    </div>
                                </div>
                            </template>
                            <template x-if="!selectedAddress">
                                <div
                                    class="bg-rose-50 text-rose-600 p-4 rounded-xl border border-rose-200 font-medium text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <span>Anda belum mengatur alamat pengiriman.</span>
                                    <a :href="'/settings/address/create?from_checkout=1' + (lat && lng ? '&lat=' + lat + '&lng=' + lng : '') + '&' + Array.from(document.querySelectorAll('input[name=\'selected_items[]\']')).map(input => 'selected_items[]=' + input.value).join('&')"
                                        class="px-4 py-2 bg-rose-600 text-white rounded-lg font-bold text-center whitespace-nowrap hover:bg-rose-700 transition">
                                        Atur Alamat Sekarang
                                    </a>
                                </div>
                            </template>
                        </div>

                        <!-- Input Hidden ID Alamat Terpilih -->
                        <input type="hidden" name="address_id" :value="finalAddressId">

                        <!-- MODAL ALAMAT -->
                        <div x-show="showAddressModal" style="display: none;"
                            class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                            <div x-show="showAddressModal" x-transition.opacity
                                class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" @click="showAddressModal = false">
                            </div>
                            <div x-show="showAddressModal" x-transition
                                class="relative bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden flex flex-col max-h-[85vh]">
                                <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                                    <h3 class="font-black text-slate-800 text-lg">Pilih Alamat Pengiriman</h3>
                                    <button type="button" @click="showAddressModal = false"
                                        class="text-slate-400 hover:text-rose-500 transition-colors"><i
                                            class="ph-bold ph-x text-xl"></i></button>
                                </div>
                                <div class="p-6 overflow-y-auto flex-1 space-y-4">
                                    @forelse($addresses as $addr)
                                        <!-- MENGIRIM DATA MODAL SECARA AMAN MENGGUNAKAN JSON -->
                                        <div class="border border-slate-200 rounded-xl p-4 hover:border-indigo-500 hover:bg-indigo-50/30 transition-all cursor-pointer flex gap-4 items-start"
                                            @click="selectAddress({{ json_encode([
                                                'id' => $addr->id,
                                                'receiver' => $addr->receiver_name,
                                                'phone' => $addr->phone_number,
                                                'label' => $addr->label,
                                                'fullAddress' => $addr->full_address . ', ' . $addr->city,
                                                'lat' => $addr->latitude ?? null,
                                                'lng' => $addr->longitude ?? null,
                                            ]) }})">
                                            <div class="w-6 h-6 rounded-full border-2 mt-1 shrink-0 flex items-center justify-center"
                                                :class="finalAddressId == '{{ $addr->id }}' ? 'border-indigo-600' :
                                                    'border-slate-300'">
                                                <div class="w-3 h-3 bg-indigo-600 rounded-full"
                                                    x-show="finalAddressId == '{{ $addr->id }}'"></div>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-black text-slate-800">{{ $addr->receiver_name }} <span
                                                        class="font-normal text-slate-500 text-sm">({{ $addr->phone_number }})</span>
                                                </p>
                                                <p class="text-slate-600 text-sm mt-1">
                                                    <span
                                                        class="px-2 py-0.5 bg-slate-100 text-slate-600 text-[10px] font-bold uppercase rounded border border-slate-200 mr-2">{{ $addr->label }}</span>
                                                    {{ $addr->full_address }}, {{ $addr->city }}
                                                </p>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-8">
                                            <p class="text-slate-500 text-sm mb-4">Anda belum memiliki alamat tersimpan.</p>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="p-6 border-t border-slate-100 bg-slate-50">
                                    <a :href="'/settings/address/create?from_checkout=1' + (lat && lng ? '&lat=' + lat + '&lng=' + lng : '') + '&' + Array.from(document.querySelectorAll('input[name=\'selected_items[]\']')).map(input => 'selected_items[]=' + input.value).join('&')"
                                        class="w-full block text-center py-3 bg-white border-2 border-slate-200 text-slate-700 font-bold rounded-xl hover:border-indigo-600 hover:text-indigo-600 transition-all">
                                        + Tambah Alamat Baru
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- JIKA HANYA JASA -->
                    <div class="p-6 bg-slate-50 flex items-center gap-3 text-slate-500 italic">
                        <i class="ph-bold ph-info text-xl"></i>
                        <span class="text-sm">Tidak ada barang/jasa yang memerlukan alamat pengiriman.</span>
                    </div>
                    <input type="hidden" name="address_id" value="">
                @endif
            </div>

            <!-- ========================================== -->
            <!-- BAGIAN 2: DAFTAR PRODUK -->
            <!-- ========================================== -->
            <div class="bg-white rounded-xl shadow-sm mb-6 border border-slate-100">
                <div class="p-6 border-b border-slate-100 flex items-center gap-2">
                    <i class="ph-bold ph-storefront text-slate-500"></i>
                    <h3 class="font-bold text-slate-800">Produk & Layanan Dipesan</h3>
                </div>

                <div class="p-6 space-y-6">
                    @foreach ($carts as $cart)
                        <input type="hidden" name="selected_items[]" value="{{ $cart->id }}">
                        @php
                            $imagePath = $cart->product_data['image_path'] ?? null;
                            if (empty($imagePath) && $cart->product) {
                                $primaryImg = $cart->product->images()->where('is_primary', true)->first();
                                $imagePath = $primaryImg
                                    ? $primaryImg->image_path
                                    : $cart->product->images()->first()->image_path ?? null;
                            }
                            $isService = $cart->product->is_service ?? false;
                        @endphp

                        <div class="flex flex-col gap-3 pb-6 border-b border-slate-50 last:border-0 last:pb-0">
                            <div class="flex flex-col sm:flex-row gap-4 items-start w-full">
                                <div class="flex gap-4 flex-1 min-w-0 w-full sm:w-auto">
                                    <div
                                        class="w-20 h-20 bg-slate-100 rounded-lg overflow-hidden border border-slate-200 shrink-0 relative">
                                        @if ($isService)
                                            <div
                                                class="absolute top-0 left-0 bg-amber-500 text-white text-[8px] font-black px-1.5 py-0.5 rounded-br z-10 uppercase tracking-widest shadow-sm">
                                                Jasa</div>
                                        @endif

                                        @if (!empty($imagePath))
                                            <img src="{{ Storage::url($imagePath) }}" class="w-full h-full object-cover">
                                        @else
                                            <div
                                                class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-300">
                                                <i class="ph-bold ph-image text-2xl"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex-1 min-w-0 pt-1">
                                        <h4 class="font-bold text-slate-800 leading-tight mb-1 truncate">
                                            {{ $cart->product_data['name'] }}</h4>
                                        @if (!empty($cart->product_data['variation_name']))
                                            <p class="text-xs text-slate-500 font-medium mb-1.5">Variasi: <span
                                                    class="bg-slate-100 px-1.5 py-0.5 rounded">{{ $cart->product_data['variation_name'] }}</span>
                                            </p>
                                        @endif
                                        <p
                                            class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded inline-block">
                                            {{ $cart->product_data['business_unit_name'] }}</p>

                                        <div class="sm:hidden mt-3 flex items-center justify-between">
                                            <p class="font-black text-slate-800 text-sm">Rp
                                                {{ number_format($cart->product_data['price'], 0, ',', '.') }}</p>
                                            <p class="text-xs text-slate-500 font-bold px-2 py-1 bg-slate-100 rounded-lg">
                                                x{{ $cart->quantity }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="hidden sm:block text-right shrink-0 pt-1">
                                    <p class="font-black text-slate-800 text-base">Rp
                                        {{ number_format($cart->product_data['price'], 0, ',', '.') }}</p>
                                    <p class="text-sm text-slate-500 font-medium mt-1">x{{ $cart->quantity }}</p>
                                </div>
                            </div>

                            @if ($isService || !empty($cart->note))
                                <div class="w-full sm:pl-24 flex flex-col gap-2 mt-1">
                                    @if ($isService)
                                        <div
                                            class="flex items-center gap-3 bg-amber-50 border border-amber-100 p-3 rounded-xl w-full sm:w-fit text-amber-900 shadow-sm">
                                            <i class="ph-bold ph-calendar-plus text-amber-500 text-lg"></i>
                                            <div class="text-xs">
                                                <span
                                                    class="font-bold opacity-80 uppercase tracking-widest text-[9px] block mb-0.5">Jadwal
                                                    Kedatangan:</span>
                                                @if ($cart->reservation_date && $cart->reservation_time)
                                                    <span
                                                        class="font-bold text-sm">{{ \Carbon\Carbon::parse($cart->reservation_date)->translatedFormat('d M Y') }}</span>
                                                    <span class="mx-1.5 text-amber-300">|</span>
                                                    <span
                                                        class="font-bold text-sm">{{ \Carbon\Carbon::parse($cart->reservation_time)->format('H:i') }}
                                                        WITA</span>
                                                @else
                                                    <span class="text-rose-500 font-bold">Jadwal belum ditentukan</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if (!empty($cart->note))
                                        <div
                                            class="flex items-start gap-2.5 bg-slate-50 border border-slate-100 p-3 rounded-xl w-full text-xs text-slate-600 shadow-sm">
                                            <i class="ph-bold ph-pencil-simple mt-0.5 text-slate-400 text-base"></i>
                                            <div>
                                                <span
                                                    class="font-bold opacity-80 uppercase tracking-widest text-[9px] block mb-0.5">Catatan
                                                    Pesanan:</span>
                                                <span
                                                    class="italic font-medium leading-relaxed">"{{ $cart->note }}"</span>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="p-6 border-t border-slate-100 bg-slate-50 flex items-center gap-4">
                    <label class="text-sm font-bold text-slate-700 whitespace-nowrap">Pesan Global:</label>
                    <input type="text" name="notes" placeholder="(Opsional) Tinggalkan pesan khusus..."
                        class="w-full bg-transparent border-b border-slate-300 focus:border-indigo-600 outline-none px-2 py-1 text-sm transition-colors">
                </div>
            </div>

            <!-- ========================================== -->
            <!-- BAGIAN TAMBAHAN: OPSI PENGIRIMAN -->
            <!-- ========================================== -->
            @if ($hasPhysicalProduct)
                <div class="bg-white rounded-xl shadow-sm mb-6 border border-slate-100 overflow-hidden"
                    x-show="finalAddressId" style="display: none;">
                    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-indigo-50/50">
                        <div class="flex items-center gap-2">
                            <i class="ph-bold ph-truck text-indigo-600 text-xl"></i>
                            <h3 class="font-bold text-slate-800">Opsi Pengiriman</h3>
                        </div>
                        <button type="button" @click="fetchRates()"
                            class="text-xs font-bold text-indigo-600 bg-indigo-100 px-3 py-1.5 rounded-lg hover:bg-indigo-200 transition">
                            <i class="ph-bold ph-arrows-clockwise mr-1"></i> Cek Ulang Ongkir
                        </button>
                    </div>

                    <div class="p-6">
                        <!-- Loading State -->
                        <div x-show="isLoadingRates" class="flex flex-col items-center justify-center py-6">
                            <i class="ph-bold ph-spinner animate-spin text-3xl text-indigo-500 mb-2"></i>
                            <p class="text-sm text-slate-500 font-medium">Mencari kurir terbaik untuk Anda...</p>
                        </div>

                        <!-- Jika Gagal / Kosong -->
                        <div x-show="!isLoadingRates && rates.length === 0"
                            class="bg-rose-50 p-4 rounded-xl border border-rose-100 text-center" style="display: none;">
                            <p class="text-rose-600 text-sm font-medium">Pilih alamat pengiriman terlebih dahulu atau kurir
                                tidak tersedia ke lokasi ini.</p>
                        </div>

                        <!-- Daftar Kurir -->
                        <div x-show="!isLoadingRates && rates.length > 0" class="space-y-3" style="display: none;">
                            <template x-for="(rate, index) in rates" :key="index">
                                <label class="cursor-pointer block relative">
                                    <input type="radio" name="selected_courier" :value="JSON.stringify(rate)"
                                        x-model="selectedCourierStr" @change="updateCourier()" class="peer sr-only"
                                        required>

                                    <div
                                        class="p-4 border-2 rounded-xl transition-all peer-checked:border-indigo-600 peer-checked:bg-indigo-50 border-slate-100 hover:border-indigo-300 flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-12 h-12 bg-white border border-slate-200 rounded-lg flex items-center justify-center overflow-hidden p-1 shadow-sm">
                                                <i class="ph-fill ph-package text-2xl text-slate-400"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-black text-slate-800 uppercase"
                                                    x-text="rate.courier_name + ' - ' + rate.courier_service_name"></h4>
                                                <p class="text-xs text-slate-500 font-medium mt-0.5"
                                                    x-text="'Estimasi Tiba: ' + rate.duration"></p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="block font-black text-slate-800"
                                                x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(rate.price)"></span>
                                        </div>
                                    </div>
                                </label>
                            </template>
                        </div>
                    </div>
                </div>
            @endif

            <!-- ========================================== -->
            <!-- BAGIAN 3: METODE PEMBAYARAN & TOTAL -->
            <!-- ========================================== -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h3 class="font-bold text-slate-800 mb-4">Metode Pembayaran</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        <template x-for="method in methods" :key="method.id">
                            <label class="cursor-pointer">
                                <input type="radio" name="payment_method" :value="method.name"
                                    x-model="paymentMethod" @change="updatePayment(method)" class="peer sr-only">
                                <div
                                    class="p-4 border-2 rounded-xl transition-all peer-checked:border-indigo-600 peer-checked:bg-indigo-50 border-slate-100 hover:border-indigo-300 flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 bg-slate-50 rounded-lg flex items-center justify-center text-slate-600 peer-checked:text-indigo-600">
                                        <i class="ph-bold ph-credit-card text-xl"></i>
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="font-bold text-slate-800 text-sm truncate"
                                            x-text="method.name"></span>
                                        <span class="text-[10px] text-slate-500 font-medium"
                                            x-text="method.fee_type === 'percent' ? 'Biaya Layanan ' + method.fee_amount + '%' : 'Biaya Layanan Rp' + new Intl.NumberFormat('id-ID').format(method.fee_amount)"></span>
                                    </div>
                                </div>
                            </label>
                        </template>

                        <!-- Pilihan COD -->
                        <label class="cursor-pointer" x-show="isCodAvailable" style="display: none;">
                            <input type="radio" name="payment_method" value="COD" x-model="paymentMethod"
                                @change="setCod()" class="peer sr-only">
                            <div
                                class="p-4 border-2 rounded-xl transition-all peer-checked:border-indigo-600 peer-checked:bg-indigo-50 border-slate-100 hover:border-indigo-300 flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-slate-50 rounded-lg flex items-center justify-center text-slate-600 peer-checked:text-indigo-600">
                                    <i class="ph-bold ph-hand-coins text-xl"></i>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span class="font-bold text-slate-800 text-sm truncate">Bayar di Tempat (COD)</span>
                                    <span class="text-[10px] text-slate-500 font-medium">Bebas Biaya Layanan</span>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- RINCIAN TAGIHAN -->
                <div class="p-6 bg-slate-50 border-b border-slate-100">
                    <div class="max-w-xs ml-auto space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Subtotal</span>
                            <span class="font-bold text-slate-800">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-slate-500">Biaya Admin</span>
                            <span class="font-bold text-slate-800">Rp
                                {{ number_format($adminFee ?? 0, 0, ',', '.') }}</span>
                        </div>

                        @if ($hasPhysicalProduct)
                            <div class="flex justify-between">
                                <span class="text-slate-500">Ongkos Kirim</span>
                                <span class="font-bold text-slate-800"
                                    x-text="shipping > 0 ? 'Rp ' + new Intl.NumberFormat('id-ID').format(shipping) : 'Rp 0'"></span>
                            </div>
                        @endif

                        <!-- Biaya Transaksi & PPN -->
                        <div class="flex justify-between text-indigo-600" x-show="paymentFee > 0" x-transition
                            style="display: none;">
                            <span x-text="'Biaya Layanan '"></span>
                            <span class="font-bold"
                                x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(paymentFee)"></span>
                        </div>

                        <div class="flex justify-between text-rose-500" x-show="ppnFee > 0" x-transition
                            style="display: none;">
                            <span x-text="'PPN Layanan'"></span>
                            <span class="font-bold" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(ppnFee)"></span>
                        </div>
                    </div>
                </div>

                <!-- TOMBOL FINAL -->
                <div class="p-6 flex flex-col md:flex-row justify-end items-end md:items-center gap-6 bg-white">
                    <div class="text-right">
                        <span class="text-slate-500 text-sm mr-4">Total Pembayaran:</span>
                        <span class="text-2xl font-black text-indigo-600"
                            x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(getTotal())"></span>
                    </div>
                    <button type="submit"
                        :disabled="!paymentMethod || ({{ $hasPhysicalProduct ? 'true' : 'false' }} && (!finalAddressId || !
                            selectedCourierStr))"
                        class="px-10 py-4 bg-indigo-600 text-white font-black text-lg rounded-xl shadow-lg hover:bg-indigo-700 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        Buat Pesanan <i class="ph-bold ph-arrow-right"></i>
                    </button>
                </div>
            </div>

        </form>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('alpine:init', () => {

            // DATA UTAMA UNTUK KESELURUHAN HALAMAN
            Alpine.data('checkoutData', (config) => ({
                paymentMethod: '',
                paymentFee: 0,
                ppnFee: 0,
                subtotal: Number(config.subtotal) || 0,
                shipping: Number(config.shipping) || 0,
                adminFee: Number(config.adminFee) || 0,
                ppnRate: Number(config.ppnRate) || 12,
                methods: config.methods,
                isCodAvailable: config.isCodAvailable,
                finalAddressId: config.initialAddressId || '',

                // --- TAMBAHAN STATE UNTUK PENGIRIMAN ---
                destLat: config.destLat || null,
                destLng: config.destLng || null,
                weight: config.weight || 1000,
                unitUsahaId: config.unitUsahaId,
                rates: [],
                isLoadingRates: false,
                selectedCourierStr: '',
                selectedCourierData: null,
                // ---------------------------------------

                init() {
                    this.autoSelectCheapest();

                    // Watcher: Jika user ganti alamat, langsung fetch ongkir ulang
                    this.$watch('finalAddressId', (value) => {
                        if (value) {
                            this.fetchRates();
                        }
                    });

                    // Fetch ongkir di awal jika sudah punya alamat utama
                    if (this.finalAddressId) {
                        this.fetchRates();
                    }
                },

                // --- FUNGSI MENGAMBIL ONGKIR DARI BACKEND ---
                async fetchRates() {
                    // Hanya cek ongkir jika keranjang berisi produk fisik (bukan murni jasa)
                    if (!{{ $hasPhysicalProduct ? 'true' : 'false' }}) return;

                    if (!this.finalAddressId) return;

                    this.isLoadingRates = true;
                    this.rates = [];
                    this.shipping = 0;
                    this.selectedCourierStr = '';
                    this.selectedCourierData = null;

                    // Reset ulang perhitungan Payment Fee karena totalnya berubah
                    const currMethod = this.methods.find(m => m.name === this.paymentMethod);
                    if (currMethod) {
                        this.updatePayment(currMethod);
                    }

                    try {
                       const response = await fetch('{{ route("shipment.checkRates", [], false) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? 
                                                document.querySelector('meta[name="csrf-token"]').content : 
                                                '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                unit_usaha_id: this.unitUsahaId,
                                address_id: this.finalAddressId,
                                destination_latitude: this.destLat,  // <--- Perbaikan di sini
                                destination_longitude: this.destLng, // <--- Perbaikan di sini
                                weight: this.weight
                            })
                        });

                        const result = await response.json();
                        
                        // DEBUG KE CONSOLE BROWSER UNTUK MELIHAT RESPON BACKEND
                        console.log("DEBUG RESPONS ONGKIR DARI BACKEND:", result);

                        if (result.success && result.rates && result.rates.length > 0) {
                            this.rates = result.rates;
                        } else {
                            console.warn("Alasan Kurir Kosong:", result.message || "Array rates kosong.");
                            this.rates = [];
                        }
                    } catch (error) {
                        console.error("Gagal mengambil daftar ongkir:", error);
                        this.rates = [];
                    } finally {
                        this.isLoadingRates = false;
                    }
                },

                // --- FUNGSI KETIKA USER MEMILIH KURIR ---
                updateCourier() {
                    if (this.selectedCourierStr) {
                        this.selectedCourierData = JSON.parse(this.selectedCourierStr);
                        this.shipping = Number(this.selectedCourierData.price);

                        // Hitung ulang biaya layanan bank/payment jika ada (karena bergantung dari subtotal + ongkir)
                        if (this.paymentMethod !== 'COD') {
                            const methodData = this.methods.find(m => m.name === this.paymentMethod);
                            if (methodData) this.updatePayment(methodData);
                        }
                    }
                },

                autoSelectCheapest() {
                    let cheapestMethod = null;
                    let lowestTotalFee = Infinity;
                    let selectedMethodData = null;

                    if (this.isCodAvailable) {
                        cheapestMethod = 'COD';
                        lowestTotalFee = 0;
                    }

                    if (this.methods.length > 0) {
                        this.methods.forEach(method => {
                            let fee = this.calculateFee(method);
                            let ppn = Math.round(fee * (this.ppnRate / 100));
                            let totalFee = fee + ppn;

                            if (totalFee < lowestTotalFee) {
                                lowestTotalFee = totalFee;
                                cheapestMethod = method.name;
                                selectedMethodData = method;
                            }
                        });
                    }

                    if (cheapestMethod === 'COD') {
                        this.setCod();
                    } else if (selectedMethodData) {
                        this.updatePayment(selectedMethodData);
                    }
                },

                calculateFee(method) {
                    let amount = Number(method.fee_amount);
                    if (method.fee_type === 'percent') {
                        return Math.ceil((this.subtotal + this.shipping + this.adminFee) * (amount /
                            100));
                    }
                    return Math.ceil(amount);
                },

                updatePayment(method) {
                    this.paymentMethod = method.name;
                    this.paymentFee = this.calculateFee(method);
                    this.ppnFee = Math.ceil(this.paymentFee * (this.ppnRate / 100));
                },

                setCod() {
                    this.paymentMethod = 'COD';
                    this.paymentFee = 0;
                    this.ppnFee = 0;
                },

                getTotal() {
                    let totalTagihan = this.subtotal + this.adminFee + this.shipping + this.paymentFee +
                        this.ppnFee;
                    return Math.ceil(totalTagihan);
                }
            }));

            // KOMPONEN PELACAKAN LOKASI DAN MODAL ALAMAT
            Alpine.data('locationTracker', (initialAddr) => ({
                state: 'detecting',
                lat: null,
                lng: null,
                distance: 0,
                savedAddressText: '',
                currentLocationName: 'Sedang mencari jalan...',
                showAddressModal: false,

                selectedAddress: initialAddr || null,

                initTracker() {
                    if (this.selectedAddress) {
                        this.state = 'manual_selection';
                    }

                    if (!navigator.geolocation) {
                        this.state = 'error';
                        return;
                    }

                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            this.lat = position.coords.latitude;
                            this.lng = position.coords.longitude;
                            this.checkBackend();
                        }, (error) => {
                            this.state = 'error';
                        }, {
                            enableHighAccuracy: true,
                            timeout: 5000
                        }
                    );
                },

                selectAddress(addrData) {
                    // Set inside this component
                    this.selectedAddress = addrData;
                    this.state = 'manual_selection';
                    this.showAddressModal = false;

                    // Update parent component's finalAddressId safely
                    const parentComponent = Alpine.$data(document.getElementById('checkout-form')
                        .parentElement);
                    parentComponent.finalAddressId = addrData.id;
                    
                    // --- UPDATE KOORDINAT KE PARENT COMPONENT ---
                    parentComponent.destLat = addrData.lat;
                    parentComponent.destLng = addrData.lng;
                },

                async checkBackend() {
                    try {
                        const response = await fetch('{{ route("checkout.check-location") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                lat: this.lat,
                                lng: this.lng
                            })
                        });
                        const result = await response.json();
                        this.distance = result.distance_meters;

                        if (result.status === 'near_saved') {
                            this.state = 'near_saved';
                            this.savedAddressText =
                                `${result.address.full_address}, ${result.address.city}`;

                            const parentComponent = Alpine.$data(document.getElementById(
                                'checkout-form').parentElement);
                            parentComponent.finalAddressId = result.address.id;
                            
                            // --- UPDATE KOORDINAT KE PARENT COMPONENT ---
                            parentComponent.destLat = result.address.latitude;
                            parentComponent.destLng = result.address.longitude;
                        } else {
                            if (!this.selectedAddress) {
                                this.state = 'far_from_saved';
                                this.getStreetName();
                            }
                        }
                    } catch (error) {
                        this.state = 'error';
                    }
                },

                async getStreetName() {
                    try {
                        const mapRes = await fetch(
                            `https://nominatim.openstreetmap.org/reverse?format=json&lat=${this.lat}&lon=${this.lng}`
                            );
                        const mapData = await mapRes.json();
                        if (mapData && mapData.display_name) {
                            let addressParts = mapData.display_name.split(',');
                            this.currentLocationName = addressParts.slice(0, 3).join(', ');
                        } else {
                            this.currentLocationName = "Titik lokasi Anda saat ini";
                        }
                    } catch (e) {
                        this.currentLocationName = "Titik lokasi Anda saat ini";
                    }
                }
            }));
        });
    </script>
@endsection