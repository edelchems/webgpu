@extends('layouts.app')
<!-- Sesuaikan dengan layout dashboard operator Anda -->

@section('content')
    <div x-data="shopMapForm({
        lat: '{{ $lat }}',
        lng: '{{ $lng }}',
        store_address: '{{ old('store_address', $unit->store_address) }}',
        store_province: '{{ old('store_province', $unit->store_province) }}',
        store_city: '{{ old('store_city', $unit->store_city) }}',
        store_district: '{{ old('store_district', $unit->store_district) }}',
        store_postal_code: '{{ old('store_postal_code', $unit->store_postal_code) }}',
        canUseMap: {{ $canUseMap ? 'true' : 'false' }},
        logRoute: '{{ route('addresses.log_map') ?? '#' }}',
        csrfToken: '{{ csrf_token() }}',
        apiKey: '{{ env('GOOGLE_MAPS_API_KEY') }}'
    })" x-init="initForm()">

        <!-- ========================================== -->
        <!-- TAMPILAN 1: FORM PENGATURAN TOKO -->
        <!-- ========================================== -->
        <div x-show="view === 'form'" x-transition.opacity class="max-w-6xl mx-auto px-4 py-8">

            <!-- Header Halaman -->
            <div class="mb-8">
                <h1 class="text-2xl font-black text-slate-800">Pengaturan Profil Toko</h1>
                <p class="text-slate-500 text-sm mt-1">Kelola jam operasional, status toko, dan lokasi unit usaha Anda.</p>
            </div>

            @if (session('success'))
                <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-xl border border-emerald-200 font-bold flex items-center gap-2">
                    <i class="ph-fill ph-check-circle text-xl"></i> {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-5 bg-rose-50 text-rose-700 rounded-xl border border-rose-200 shadow-sm">
                    <p class="font-black flex items-center gap-2 mb-2">
                        <i class="ph-bold ph-warning-circle text-xl"></i> Gagal Menyimpan Pengaturan!
                    </p>
                    <ul class="list-disc list-inside text-sm font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('operator.shop.settings.update', $unit->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- KORDINAT TERSEMBUNYI UNTUK SUBMIT FORM -->
                <input type="hidden" name="latitude" :value="lat">
                <input type="hidden" name="longitude" :value="lng">
                <input type="hidden" name="is_manual_open" value="{{ $unit->is_manual_open ?? 0 }}">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <!-- Kolom Kiri -->
                    <div class="lg:col-span-1 space-y-6">
                        <div class="p-6 bg-indigo-50 border border-indigo-100 rounded-2xl">
                            <h3 class="font-black text-indigo-800 flex items-center gap-2 mb-2">
                                <i class="ph-bold ph-lightbulb text-xl"></i> Tips Operasional
                            </h3>
                            <p class="text-sm text-indigo-600/80 leading-relaxed">
                                Pastikan jam operasional dan titik lokasi (Google Maps) selalu diperbarui. Koordinat peta
                                yang akurat wajib digunakan agar ongkos kirim otomatis (JNE, Grab, dll) dapat dihitung
                                dengan benar.
                            </p>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Form Input -->
                    <div class="lg:col-span-2 space-y-6">

                        <!-- BLOK JAM OPERASIONAL -->
                        <div class="mb-8 p-6 bg-white border border-slate-200 rounded-2xl shadow-sm">
                            <h3 class="text-lg font-black text-slate-800 mb-1">Jam Operasional (Per Hari)</h3>
                            <p class="text-xs text-slate-500 mb-6">Atur jadwal buka dan tutup unit usaha Anda dalam sepekan.</p>

                            @php
                                $days = [
                                    'senin' => 'Senin', 'selasa' => 'Selasa', 'rabu' => 'Rabu',
                                    'kamis' => 'Kamis', 'jumat' => 'Jumat', 'sabtu' => 'Sabtu', 'minggu' => 'Minggu',
                                ];
                                $currentSchedule = is_array($unit->operating_hours) ? $unit->operating_hours : [];
                            @endphp

                            <div class="space-y-3">
                                @foreach ($days as $key => $label)
                                    @php
                                        $dayData = $currentSchedule[$key] ?? ['is_open' => false, 'open' => '', 'close' => ''];
                                    @endphp
                                    <div x-data="{ isOpen: {{ $dayData['is_open'] ? 'true' : 'false' }} }"
                                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-xl border transition-colors"
                                        :class="isOpen ? 'bg-indigo-50/50 border-indigo-100' : 'bg-slate-50 border-slate-200 opacity-75'">
                                        <div class="flex items-center gap-3 w-32">
                                            <input type="checkbox" id="day_{{ $key }}"
                                                name="operating_hours[{{ $key }}][is_open]" value="1"
                                                x-model="isOpen"
                                                class="w-5 h-5 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500 cursor-pointer">
                                            <label for="day_{{ $key }}" class="font-bold text-sm cursor-pointer"
                                                :class="isOpen ? 'text-indigo-900' : 'text-slate-500'">{{ $label }}</label>
                                        </div>
                                        <div class="flex items-center gap-2 flex-1 sm:justify-end">
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs font-bold text-slate-400 uppercase">Buka:</span>
                                                <input type="text" name="operating_hours[{{ $key }}][open]"
                                                    value="{{ $dayData['open'] ? \Carbon\Carbon::parse($dayData['open'])->format('H:i') : '' }}"
                                                    :required="isOpen" :disabled="!isOpen"
                                                    class="time-picker bg-white border text-sm font-bold text-slate-700 py-2 px-3 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500 disabled:bg-slate-100 transition-colors cursor-pointer"
                                                    :class="isOpen ? 'border-indigo-200' : 'border-slate-200'">
                                            </div>
                                            <span class="text-slate-300 font-bold">-</span>
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs font-bold text-slate-400 uppercase">Tutup:</span>
                                                <input type="text" name="operating_hours[{{ $key }}][close]"
                                                    value="{{ $dayData['close'] ? \Carbon\Carbon::parse($dayData['close'])->format('H:i') : '' }}"
                                                    :required="isOpen" :disabled="!isOpen"
                                                    class="time-picker bg-white border text-sm font-bold text-slate-700 py-2 px-3 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500 disabled:bg-slate-100 transition-colors cursor-pointer"
                                                    :class="isOpen ? 'border-indigo-200' : 'border-slate-200'">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- BLOK LOKASI & KONTAK -->
                        <div class="bg-white border border-slate-200 rounded-[2rem] p-8 shadow-sm">
                            <h2 class="text-lg font-black text-slate-800 mb-6 flex items-center gap-2">
                                <i class="ph-bold ph-map-pin text-indigo-600"></i> Lokasi & Kontak
                            </h2>

                            <div class="space-y-6">

                                <!-- KORDINAT PETA (Input Tunggal Paste) -->
                                <div class="p-5 bg-indigo-50/50 border border-indigo-100 rounded-xl space-y-4">
                                    <div>
                                        <label class="block text-xs font-bold text-indigo-900 uppercase mb-2">Titik Koordinat Toko (Copy Paste dari Google Maps)</label>
                                        <input type="text" x-model="rawCoordinate" @input="extractCoordinates" placeholder="Paste koordinat di sini (Cth: -8.112034, 115.088912)" class="w-full px-4 py-3 bg-white border border-indigo-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm font-medium text-slate-800 transition-colors">
                                        <div class="flex justify-between items-start mt-2">
                                            <p class="text-[10px] font-bold text-slate-500"><i class="ph-bold ph-info"></i> Buka Google Maps > Cari lokasi > Klik Kanan pada map > Klik angka koordinat.</p>
                                            
                                            <!-- Preview Extracted Lat Lng -->
                                            <div class="flex gap-3 text-[10px] font-bold text-indigo-700 bg-indigo-100 px-2 py-1 rounded" x-show="lat && lng" style="display: none;">
                                                <span>Lat: <span x-text="lat"></span></span>
                                                <span>Lng: <span x-text="lng"></span></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2 border-t border-indigo-100">
                                        <div class="flex flex-col">
                                            <a x-show="lat && lng" :href="`https://www.google.com/maps?q=${lat},${lng}`" target="_blank" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 mb-1 flex items-center gap-1"><i class="ph-bold ph-map-trifold"></i> Tes Buka di Google Maps</a>
                                            <p class="text-[10px] font-bold text-slate-500">Sisa API Map Hari Ini: {{ 3 - $todayUsage }} | Bulan Ini: {{ 10 - $monthUsage }}</p>
                                        </div>
                                        
                                        <div class="flex items-center gap-2 w-full sm:w-auto">
                                            <button type="button" @click="fetchAddressFromCoordinates()" class="w-full sm:w-auto px-4 py-2.5 bg-white border border-indigo-200 text-indigo-700 hover:bg-indigo-50 text-sm font-bold rounded-lg shadow-sm transition flex items-center justify-center gap-2">
                                                <i class="ph-bold ph-magic-wand"></i> Tarik Alamat
                                            </button>
                                            <button type="button" @click="openMap()" {{ !$canUseMap ? 'disabled' : '' }} class="w-full sm:w-auto px-4 py-2.5 text-white text-sm font-bold rounded-lg shadow transition flex items-center justify-center gap-2 {{ $canUseMap ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-slate-400 cursor-not-allowed' }}">
                                                <i class="ph-fill ph-map-pin-line"></i> Buka Peta
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Indikator Loading -->
                                    <div x-show="isAutoDetecting" style="display: none;" class="flex gap-2 items-center text-sm font-bold text-indigo-600 mt-2">
                                        <i class="ph-bold ph-spinner animate-spin"></i> Mendeteksi alamat dari koordinat...
                                    </div>
                                </div>

                                <!-- Nomor Telepon -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Nomor Telepon / WhatsApp</label>
                                    <input type="text" name="store_phone" value="{{ old('store_phone', $unit->store_phone) }}" placeholder="Contoh: 08123456789" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none font-bold text-slate-800">
                                </div>

                                <!-- BLOK FORM ALAMAT (Dikunci Jika Belum Ada Koordinat) -->
                                <div class="relative mt-6">
                                    
                                    <!-- Overlay Kunci Form Alamat -->
                                    <div x-show="!addressUnlocked" style="display: none;" class="absolute inset-0 z-10 bg-slate-50/60 backdrop-blur-[1px] flex items-center justify-center rounded-xl border border-slate-200">
                                        <div class="bg-white px-5 py-3 rounded-xl shadow-lg border border-rose-100 flex flex-col items-center gap-1 text-rose-600">
                                            <i class="ph-fill ph-lock-key text-3xl"></i>
                                            <p class="font-bold text-sm">Paste Koordinat / Tarik Peta Terlebih Dahulu</p>
                                        </div>
                                    </div>

                                    <!-- Form Alamat -->
                                    <div class="space-y-6 p-5 border border-slate-100 rounded-xl bg-slate-50" :class="!addressUnlocked ? 'opacity-40 pointer-events-none' : ''">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Jalan / Banjar / Detail Bangunan</label>
                                            <textarea name="store_address" x-model="store_address" rows="2" placeholder="Contoh: Jl. Udayana Kampus Tengah No. 11..." class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm text-slate-800"></textarea>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Provinsi</label>
                                                <input type="text" name="store_province" x-model="store_province" placeholder="Contoh: Bali" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm text-slate-800">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Kota / Kabupaten</label>
                                                <input type="text" name="store_city" x-model="store_city" placeholder="Contoh: Kabupaten Buleleng" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm text-slate-800">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Kecamatan</label>
                                                <input type="text" name="store_district" x-model="store_district" placeholder="Contoh: Buleleng" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm text-slate-800">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Kode Pos</label>
                                                <input type="text" name="store_postal_code" x-model="store_postal_code" placeholder="Contoh: 81116" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm text-slate-800">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- BLOK PENGATURAN COD -->
                        <div class="col-span-1 md:col-span-2 bg-slate-50 border border-slate-200 rounded-2xl p-6 mt-4">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-white rounded-xl shadow-sm border border-slate-100 flex items-center justify-center text-indigo-500 shrink-0 text-2xl">
                                    <i class="ph-fill ph-hand-coins"></i>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-base font-bold text-slate-800 mb-1">Terima Pembayaran COD</h3>
                                    <p class="text-sm text-slate-500 mb-4">Aktifkan fitur ini jika unit usaha Anda bersedia melayani pembayaran tunai di tempat.</p>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="hidden" name="is_cod_enabled" value="0">
                                        <input type="checkbox" name="is_cod_enabled" value="1" class="sr-only peer" {{ old('is_cod_enabled', $unit->is_cod_enabled ?? true) ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-100 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                        <span class="ml-3 text-sm font-bold text-slate-700 peer-checked:text-indigo-600">Aktifkan COD</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Simpan -->
                        <div class="flex justify-end pt-4">
                            <button type="submit" class="px-10 py-4 bg-slate-900 text-white font-black rounded-xl hover:bg-indigo-600 shadow-lg shadow-slate-200 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                                <i class="ph-bold ph-floppy-disk text-lg"></i> Simpan Pengaturan
                            </button>
                        </div>

                    </div>
                </div>
            </form>
        </div>

        <!-- ========================================== -->
        <!-- TAMPILAN 2: GOOGLE MAPS FULL SCREEN -->
        <!-- ========================================== -->
        <div x-show="view === 'map'" style="display: none;" class="fixed inset-0 z-[9999] bg-white flex flex-col">
            <div class="p-4 bg-white border-b border-slate-100 flex items-center gap-4 shadow-sm z-10 shrink-0">
                <button type="button" @click="closeMap()" class="w-10 h-10 rounded-sm bg-slate-50 flex items-center justify-center text-slate-600 hover:bg-slate-100 border border-slate-200">
                    <i class="ph-bold ph-arrow-left text-lg"></i>
                </button>
                <div>
                    <h3 class="font-black text-slate-800 text-lg leading-tight">Tentukan Titik Unit Usaha</h3>
                    <p class="text-xs text-slate-500">Geser pin merah ke lokasi gudang/toko Anda.</p>
                </div>
            </div>

            <div id="google-map" class="flex-1 w-full bg-slate-200 relative z-0"></div>

            <div class="p-5 bg-white border-t border-slate-100 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.05)] z-10 shrink-0">
                <button type="button" @click="confirmMapLocation()" class="w-full py-4 bg-indigo-600 text-white font-black rounded-lg shadow-lg hover:bg-indigo-700 transition-all text-lg flex items-center justify-center gap-2">
                    <i class="ph-bold ph-check-circle"></i> Gunakan Lokasi Ini
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- BAGIAN 2: PENGATURAN PENGIRIMAN TOKO       -->
    <!-- ========================================== -->
    <div class="max-w-6xl mx-auto px-4 pb-12">
        <hr class="border-slate-200 mb-8 mt-4">
        
        <div class="mb-6">
            <h2 class="text-2xl font-black text-slate-800">Pengaturan Pengiriman Toko</h2>
            <p class="text-slate-500 text-sm mt-1">Kelola jarak maksimal dan tarif per-kilometer jika Anda menggunakan kurir sendiri.</p>
        </div>

        <!-- Notifikasi Khusus Pengiriman -->
        @if (session('delivery_success'))
            <div class="bg-emerald-50 text-emerald-700 p-4 rounded-xl border border-emerald-200 font-bold mb-6 flex items-center gap-2">
                <i class="ph-fill ph-check-circle text-xl"></i> {{ session('delivery_success') }}
            </div>
        @endif

        <form action="{{ route('operator.business-unit.delivery.update', $unit->id) }}" method="POST"
            x-data="{
                isDeliveryActive: {{ $unit->is_store_delivery_active ? 'true' : 'false' }},
                rates: {{ $unit->deliveryRates && $unit->deliveryRates->count() > 0 ? json_encode($unit->deliveryRates) : '[{ min_distance: \'\', max_distance: \'\', price: \'\' }]' }},
            
                addRate() {
                    this.rates.push({ min_distance: '', max_distance: '', price: '' });
                },
                removeRate(index) {
                    this.rates.splice(index, 1);
                }
            }">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Kolom Kiri -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl">
                        <h3 class="font-black text-slate-800 flex items-center gap-2 mb-2">
                            <i class="ph-bold ph-moped text-xl"></i> Kurir Internal
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Aktifkan fitur ini jika Anda memiliki kurir toko sendiri. Sistem akan menghitung ongkos kirim secara otomatis berdasarkan jarak garis lurus (Haversine) dari titik koordinat toko ke lokasi pembeli.
                        </p>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Box Status Pengiriman -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="mb-4">
                            <label class="flex items-center space-x-3 cursor-pointer p-4 border border-slate-200 rounded-xl hover:bg-slate-50 transition" :class="isDeliveryActive ? 'bg-indigo-50/50 border-indigo-200' : ''">
                                <input type="checkbox" name="is_store_delivery_active" value="1" x-model="isDeliveryActive"
                                    class="w-5 h-5 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500">
                                <div>
                                    <span class="block text-slate-800 font-bold">Aktifkan Pengiriman Kurir Toko</span>
                                    <span class="block text-xs text-slate-500 mt-0.5">Toko melayani pengantaran pesanan secara mandiri.</span>
                                </div>
                            </label>
                        </div>

                        <div class="mt-4" x-show="isDeliveryActive" x-cloak>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Maksimal Jarak Pengiriman (Km)</label>
                            <input type="number" step="0.01" name="max_delivery_distance"
                                value="{{ old('max_delivery_distance', $unit->max_delivery_distance) }}"
                                class="w-full md:w-1/2 px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm font-bold text-slate-800" 
                                placeholder="Contoh: 15">
                            @error('max_delivery_distance')
                                <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Box Tarif -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm" x-show="isDeliveryActive" x-cloak>
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                            <div>
                                <h3 class="text-lg font-black text-slate-800">Tarif Berdasarkan Jarak</h3>
                                <p class="text-xs text-slate-500 mt-1">Pastikan Jarak Maksimal lebih besar dari Jarak Minimal.</p>
                            </div>
                            <button type="button" @click="addRate"
                                class="bg-indigo-100 text-indigo-700 font-bold px-4 py-2 rounded-lg text-sm hover:bg-indigo-200 transition-colors flex items-center gap-2">
                                <i class="ph-bold ph-plus"></i> Tambah Tarif
                            </button>
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-slate-200">
                            <table class="w-full text-left border-collapse min-w-[500px]">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200">
                                        <th class="p-3 text-xs font-bold text-slate-500 uppercase">Jarak Minimal (Km)</th>
                                        <th class="p-3 text-xs font-bold text-slate-500 uppercase">Jarak Maksimal (Km)</th>
                                        <th class="p-3 text-xs font-bold text-slate-500 uppercase">Tarif (Rp)</th>
                                        <th class="p-3 text-xs font-bold text-slate-500 uppercase text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(rate, index) in rates" :key="index">
                                        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50">
                                            <td class="p-3">
                                                <input type="number" step="0.01" required
                                                    x-bind:name="'rates[' + index + '][min_distance]'" x-model="rate.min_distance"
                                                    class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm font-medium" placeholder="0">
                                            </td>
                                            <td class="p-3">
                                                <input type="number" step="0.01" required
                                                    x-bind:name="'rates[' + index + '][max_distance]'" x-model="rate.max_distance"
                                                    class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm font-medium" placeholder="1.5">
                                            </td>
                                            <td class="p-3">
                                                <input type="number" required x-bind:name="'rates[' + index + '][price]'"
                                                    x-model="rate.price" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm font-medium"
                                                    placeholder="5000">
                                            </td>
                                            <td class="p-3 text-center">
                                                <button type="button" @click="removeRate(index)"
                                                    class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-rose-500 hover:bg-rose-50 transition-colors">
                                                    <i class="ph-bold ph-trash text-lg"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        @if ($errors->has('rates.*'))
                            <div class="mt-4 p-3 bg-rose-50 text-rose-700 text-sm font-bold rounded-lg border border-rose-200">
                                Terdapat kesalahan pada input tarif (Cek kembali jarak min & max).
                            </div>
                        @endif
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit" class="px-10 py-4 bg-indigo-600 text-white font-black rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                            <i class="ph-bold ph-moped text-lg"></i> Simpan Tarif Pengiriman
                        </button>
                    </div>

                </div>
            </div>
        </form>
    </div>

@endsection

@section('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('shopMapForm', (config) => ({
                view: 'form',
                lat: config.lat || '',
                lng: config.lng || '',
                rawCoordinate: (config.lat && config.lng) ? `${config.lat}, ${config.lng}` : '',
                
                // Jika koordinat sudah ada dari awal (edit), form alamat langsung dibuka
                addressUnlocked: (config.lat && config.lng) ? true : false,

                // Variabel Data Toko
                store_address: config.store_address || '',
                store_district: config.store_district || '',
                store_city: config.store_city || '',
                store_province: config.store_province || '',
                store_postal_code: config.store_postal_code || '',

                isAutoDetecting: false,
                mapLoaded: false,
                map: null,
                marker: null,
                geocoder: null,

                initForm() {
                    // Kosong
                },

                // Fungsi otomatis memisahkan koma saat user melakukan paste
                extractCoordinates() {
                    let val = this.rawCoordinate.trim();
                    if (!val) {
                        this.lat = '';
                        this.lng = '';
                        return;
                    }

                    // Deteksi angka desimal dipisah koma atau spasi
                    let match = val.match(/(-?\d+\.\d+)[,\s]+(-?\d+\.\d+)/);
                    if (match) {
                        this.lat = parseFloat(match[1]).toFixed(6);
                        this.lng = parseFloat(match[2]).toFixed(6);
                    } else {
                        // Deteksi dari link URL panjang google map yang berisi @-8.123,115.123
                        let urlMatch = val.match(/@(-?\d+\.\d+),(-?\d+\.\d+)/);
                        if (urlMatch) {
                            this.lat = parseFloat(urlMatch[1]).toFixed(6);
                            this.lng = parseFloat(urlMatch[2]).toFixed(6);
                        }
                    }
                },

                // Fungsi jika user klik Tarik Alamat
                async fetchAddressFromCoordinates() {
                    if (!this.lat || !this.lng) {
                        alert('Silakan paste koordinat yang valid terlebih dahulu.');
                        return;
                    }
                    this.isAutoDetecting = true;
                    try {
                        const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${this.lat}&lon=${this.lng}&addressdetails=1`);
                        const data = await response.json();
                        if (data && data.address) {
                            this.bindAddressData(data.address, 'osm');
                            this.addressUnlocked = true; // Buka kunci form alamat
                        } else {
                            alert('Data alamat tidak ditemukan di koordinat ini.');
                        }
                    } catch (error) {
                        console.error("Gagal menarik data manual", error);
                        alert('Gagal mengambil alamat dari server.');
                    } finally {
                        this.isAutoDetecting = false;
                    }
                },

                async openMap() {
                    if (!config.canUseMap) return;
                    this.view = 'map';
                    if (this.mapLoaded) return;

                    try {
                        await fetch(config.logRoute, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': config.csrfToken
                            }
                        });
                    } catch (e) {
                        console.error('Gagal mencatat log');
                    }

                    const script = document.createElement('script');
                    script.src = `https://maps.googleapis.com/maps/api/js?key=${config.apiKey}&callback=initGoogleMap`;
                    script.async = true;
                    document.head.appendChild(script);

                    window.initGoogleMap = () => {
                        this.mapLoaded = true;
                        let startLat = this.lat ? parseFloat(this.lat) : -8.1120; // Default Buleleng
                        let startLng = this.lng ? parseFloat(this.lng) : 115.0889;
                        const center = { lat: startLat, lng: startLng };

                        this.map = new google.maps.Map(document.getElementById("google-map"), {
                            zoom: 16,
                            center: center,
                            disableDefaultUI: true,
                            zoomControl: true
                        });

                        this.marker = new google.maps.Marker({
                            position: center,
                            map: this.map,
                            draggable: true,
                            animation: google.maps.Animation.DROP
                        });

                        this.geocoder = new google.maps.Geocoder();

                        this.map.addListener('click', (e) => {
                            this.marker.setPosition(e.latLng);
                        });
                    };
                },

                closeMap() {
                    this.view = 'form';
                },

                confirmMapLocation() {
                    let position = this.marker.getPosition();
                    this.lat = position.lat().toFixed(6);
                    this.lng = position.lng().toFixed(6);
                    
                    // Update input kotak teks secara otomatis
                    this.rawCoordinate = `${this.lat}, ${this.lng}`;
                    
                    this.view = 'form';
                    this.performGoogleGeocode(position);
                },

                performGoogleGeocode(latLng) {
                    this.isAutoDetecting = true;
                    this.geocoder.geocode({ location: latLng }, (results, status) => {
                        this.isAutoDetecting = false;
                        if (status === "OK" && results[0]) {
                            this.store_address = results[0].formatted_address.split(',').slice(0, 2).join(',');
                            
                            let addrComps = results[0].address_components;
                            addrComps.forEach(comp => {
                                let types = comp.types;
                                if (types.includes('administrative_area_level_3') || types.includes('locality')) {
                                    this.store_district = comp.long_name;
                                }
                                if (types.includes('administrative_area_level_2')) {
                                    this.store_city = comp.long_name;
                                }
                                if (types.includes('administrative_area_level_1')) {
                                    this.store_province = comp.long_name;
                                }
                                if (types.includes('postal_code')) {
                                    this.store_postal_code = comp.long_name;
                                }
                            });
                            
                            // Buka form alamat untuk diubah
                            this.addressUnlocked = true;
                        } else {
                            alert("Gagal membaca alamat dari titik yang dipilih.");
                        }
                    });
                },
                
                // Helper parsing openstreetmap
                bindAddressData(address, source) {
                    if (source === 'osm') {
                        let road = address.road || address.pedestrian || '';
                        let village = address.village || address.suburb || '';
                        this.store_address = [road, village].filter(Boolean).join(', ');
                        this.store_district = address.county || address.city_district || '';
                        this.store_city = address.city || address.town || '';
                        this.store_province = address.state || address.region || '';
                        this.store_postal_code = address.postcode || '';
                    }
                }
            }));
        });

        document.addEventListener('DOMContentLoaded', function() {
            if (typeof flatpickr !== 'undefined') {
                flatpickr(".time-picker", {
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true,
                    minuteIncrement: 30,
                });
            }
        });
    </script>
@endsection