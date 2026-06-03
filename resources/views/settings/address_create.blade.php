@extends('layouts.public')

@section('content')
<div x-data="addressForm({
        lat: '{{ $lat }}',
        lng: '{{ $lng }}',
        canUseMap: {{ $canUseMap ? 'true' : 'false' }},
        logRoute: '{{ route('addresses.log_map') }}',
        csrfToken: '{{ csrf_token() }}',
        apiKey: '{{ env('GOOGLE_MAPS_API_KEY') }}'
    })" x-init="initForm()">

    <!-- ========================================== -->
    <!-- TAMPILAN 1: FORM ALAMAT -->
    <!-- ========================================== -->
    <div x-show="view === 'form'" x-transition.opacity>
        <div class="max-w-2xl mx-auto px-4 py-8">

            <div class="mb-6 flex items-center gap-3">
                @php
                // Bangun URL kembali ke checkout jika datang dari checkout
                $backUrl = route('checkout.index');
                if(request()->has('selected_items')) {
                $backUrl .= '?' . http_build_query(['selected_items' => request('selected_items')]);
                } else {
                $backUrl = url()->previous();
                }
                @endphp

                <a href="{{ $backUrl }}" class="w-10 h-10 bg-white border border-slate-200 shadow-sm rounded-sm flex items-center justify-center text-slate-500 hover:bg-slate-50 hover:text-indigo-600 transition-colors">
                    <i class="ph-bold ph-arrow-left text-lg"></i>
                </a>
                <h1 class="text-2xl font-black text-slate-800">Tambah Alamat Baru</h1>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm border border-slate-200">

                <div x-show="isAutoDetecting" style="display: none;" class="mb-6 bg-sky-50 border border-sky-200 rounded-sm p-3 flex gap-3 items-center">
                    <i class="ph-bold ph-spinner animate-spin text-sky-600 text-xl"></i>
                    <p class="text-sm font-bold text-sky-800">Menerjemahkan koordinat Google Maps...</p>
                </div>

                <form action="{{ route('addresses.store') }}" method="POST">
                    @csrf
                    <!-- Latitude & Longitude hanya terisi jika useCoordinates bernilai true -->
                    <input type="hidden" name="latitude" :value="useCoordinates ? lat : ''">
                    <input type="hidden" name="longitude" :value="useCoordinates ? lng : ''">
                    @if(isset($fromCheckout) && $fromCheckout == 1)
                    <input type="hidden" name="from_checkout" value="1">
                    @endif

                    <!-- Pastikan ini ada agar item tidak hilang saat submit form alamat -->

                    @if(request()->has('selected_items'))
                    @foreach(request('selected_items') as $item)
                    <input type="hidden" name="selected_items[]" value="{{ $item }}">
                    @endforeach
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-slate-700 mb-2">Simpan Sebagai</label>
                            <div class="flex flex-wrap gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="label" value="Rumah" class="peer sr-only" checked>
                                    <div class="px-4 py-2 border border-slate-300 shadow-sm rounded-sm font-bold text-sm transition-all peer-checked:border-indigo-600 peer-checked:text-indigo-600 peer-checked:bg-indigo-50 text-slate-500 flex items-center gap-2"><i class="ph-fill ph-house"></i> Rumah</div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="label" value="Kantor" class="peer sr-only">
                                    <div class="px-4 py-2 border border-slate-300 shadow-sm rounded-sm font-bold text-sm transition-all peer-checked:border-indigo-600 peer-checked:text-indigo-600 peer-checked:bg-indigo-50 text-slate-500 flex items-center gap-2"><i class="ph-fill ph-buildings"></i> Kantor</div>
                                </label>
                            </div>
                        </div>

                        <!-- BLOK TOMBOL PETA & LIMIT KUOTA -->
                        <div class="md:col-span-2 flex flex-col sm:flex-row sm:items-center justify-between p-4 bg-slate-50 border border-slate-200 rounded-sm gap-4">
                            <div class="flex flex-col gap-2">
                                <div class="flex items-center gap-2">
                                    <!-- Checkbox Gunakan Koordinat -->
                                    <input type="checkbox" x-model="useCoordinates" id="use_coords" class="w-4 h-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500">
                                    <label for="use_coords" class="text-sm font-bold text-slate-800 cursor-pointer italic">
                                        Gunakan koordinat ini
                                    </label>
                                </div>

                                <div class="flex items-center gap-2 ml-6">
                                    <p class="text-xs font-mono text-slate-500" x-text="lat && lng ? lat + ', ' + lng : 'Belum ditentukan'"></p>

                                    <a x-show="lat && lng" :href="`https://www.google.com/maps?q=${lat},${lng}`" target="_blank" class="text-[10px] font-bold bg-white text-slate-600 px-2 py-0.5 rounded shadow-sm border border-slate-300 hover:border-indigo-500 hover:text-indigo-600 transition-colors flex items-center gap-1">
                                        <i class="ph-bold ph-map-trifold"></i> Lihat
                                    </a>
                                </div>

                                <p class="text-[10px] font-bold mt-1 ml-6 {{ $canUseMap ? 'text-indigo-500' : 'text-rose-500' }}">
                                    Sisa Pin Mandiri Hari Ini: {{ 3 - $todayUsage }} | Bulan Ini: {{ 10 - $monthUsage }}
                                </p>
                            </div>

                            <button type="button" @click="openMap()" {{ !$canUseMap ? 'disabled' : '' }} class="px-4 py-2 text-white text-sm font-bold rounded-sm shadow transition flex items-center justify-center gap-2 shrink-0
        {{ $canUseMap ? 'bg-indigo-600 hover:bg-indigo-700 cursor-pointer' : 'bg-slate-400 cursor-not-allowed' }}">
                                <i class="ph-fill ph-map-pin-line"></i> Pilih di Peta
                            </button>
                        </div>

                        <!-- KUNCI PERBAIKAN: Penambahan class "border" dan "shadow-sm" pada semua input -->
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Nama Penerima</label>
                            <input type="text" name="receiver_name" value="{{ auth()->user()->name }}" required class="w-full rounded-sm py-2 px-3 border border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Nomor HP</label>
                            <input type="text" name="phone_number" required class="w-full rounded-sm py-2 px-3 border border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm outline-none transition-all">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-slate-700 mb-1">Alamat Lengkap</label>
                            <textarea name="full_address" x-model="fullAddress" rows="3" required placeholder="Nama jalan, gedung, no. rumah..." class="w-full rounded-sm py-2 px-3 border border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm outline-none transition-all"></textarea>
                        </div>

                        <!-- INPUT PATOKAN / LANDMARK (Baru) -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-slate-700 mb-1">Patokan (Opsional)</label>
                            <input type="text" name="landmark" x-model="landmark" placeholder="Cth: Pagar hitam sebelah warung bakso..." class="w-full rounded-sm py-2 px-3 border border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm outline-none transition-all">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Kecamatan/Kota</label>
                            <input type="text" name="district" x-model="district" required class="w-full rounded-sm py-2 px-3 border border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Kabupaten / Kota</label>
                            <input type="text" name="city" x-model="city" required class="w-full rounded-sm py-2 px-3 border border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm outline-none transition-all">
                        </div>

                        <!-- INPUT PROVINSI (Baru) -->
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Provinsi</label>
                            <input type="text" name="province" x-model="province" required class="w-full rounded-sm py-2 px-3 border border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm outline-none transition-all">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Kode Pos</label>
                            <input type="text" name="postal_code" x-model="postalCode" required class="w-full rounded-sm py-2 px-3 border border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm outline-none transition-all">
                        </div>

                    </div>

                    <button type="submit" class="w-full mt-8 py-3.5 bg-slate-800 text-white font-black text-sm rounded-sm shadow hover:bg-slate-900 transition-all uppercase tracking-widest">
                        Simpan Alamat Baru
                    </button>
                </form>
            </div>
        </div>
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
                <h3 class="font-black text-slate-800 text-lg leading-tight">Geser Pin Merah</h3>
                <p class="text-xs text-slate-500">Sesuaikan dengan lokasi pengiriman Anda.</p>
            </div>
        </div>

        <div id="google-map" class="flex-1 w-full bg-slate-200 relative z-0"></div>

        <div class="p-5 bg-white border-t border-slate-100 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.05)] z-10 shrink-0">
            <button type="button" @click="confirmMapLocation()" class="w-full py-4 bg-indigo-600 text-white font-black rounded-sm shadow-lg hover:bg-indigo-700 transition-all text-lg flex items-center justify-center gap-2">
                <i class="ph-bold ph-check-circle"></i> Gunakan Lokasi Ini
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('addressForm', (config) => ({
            view: 'form'
            , lat: config.lat || ''
            , lng: config.lng || ''
            , useCoordinates: config.lat ? true : false,

            // Variabel Form Baru
            fullAddress: ''
            , landmark: '', // <-- Variabel Patokan
            district: ''
            , city: ''
            , province: '', // <-- Variabel Provinsi
            postalCode: '',

            isAutoDetecting: false
            , mapLoaded: false
            , map: null
            , marker: null
            , geocoder: null,

            async initForm() {
                if (this.lat && this.lng) {
                    this.isAutoDetecting = true;
                    try {
                        const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${this.lat}&lon=${this.lng}&addressdetails=1`);
                        const data = await response.json();

                        if (data && data.address) {
                            let road = data.address.road || data.address.pedestrian || '';
                            let village = data.address.village || data.address.suburb || '';

                            this.fullAddress = [road, village].filter(Boolean).join(', ');
                            this.district = data.address.county || data.address.city_district || '';
                            this.city = data.address.city || data.address.town || '';
                            this.province = data.address.state || data.address.region || ''; // Ambil Provinsi dari OSM
                            this.postalCode = data.address.postcode || '';
                        }
                    } catch (error) {
                        console.error("Gagal mendapatkan alamat otomatis");
                    } finally {
                        this.isAutoDetecting = false;
                    }
                }
            },

            async openMap() {
                if (!config.canUseMap) return;
                this.view = 'map';
                if (this.mapLoaded) return;

                try {
                    await fetch(config.logRoute, {
                        method: 'POST'
                        , headers: {
                            'Content-Type': 'application/json'
                            , 'X-CSRF-TOKEN': config.csrfToken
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
                    let startLat = this.lat ? parseFloat(this.lat) : -8.1120;
                    let startLng = this.lng ? parseFloat(this.lng) : 115.0889;
                    const center = {
                        lat: startLat
                        , lng: startLng
                    };

                    this.map = new google.maps.Map(document.getElementById("google-map"), {
                        zoom: 16
                        , center: center
                        , disableDefaultUI: true
                        , zoomControl: true
                    });

                    this.marker = new google.maps.Marker({
                        position: center
                        , map: this.map
                        , draggable: true
                        , animation: google.maps.Animation.DROP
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
                this.lat = position.lat();
                this.lng = position.lng();
                this.useCoordinates = true;
                this.view = 'form';
                this.performGoogleGeocode(position);
            },

            performGoogleGeocode(latLng) {
                this.isAutoDetecting = true;
                this.geocoder.geocode({
                    location: latLng
                }, (results, status) => {
                    this.isAutoDetecting = false;
                    if (status === "OK" && results[0]) {
                        let addrComps = results[0].address_components;
                        this.fullAddress = results[0].formatted_address.split(',').slice(0, 2).join(',');

                        addrComps.forEach(comp => {
                            let types = comp.types;
                            if (types.includes('administrative_area_level_3') || types.includes('locality')) {
                                this.district = comp.long_name;
                            }
                            if (types.includes('administrative_area_level_2')) {
                                this.city = comp.long_name;
                            }
                            if (types.includes('administrative_area_level_1')) {
                                this.province = comp.long_name; // Ambil Provinsi dari Google Maps
                            }
                            if (types.includes('postal_code')) {
                                this.postalCode = comp.long_name;
                            }
                        });
                    } else {
                        console.error("Geocoding gagal: " + status);
                    }
                });
            }
        }));
    });

</script>
@endsection
