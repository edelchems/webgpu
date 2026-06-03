@extends('layouts.app')
<!-- Sesuaikan dengan layout dashboard operator Anda -->

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">

    <!-- Header Halaman -->
    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-800">Pengaturan Profil Toko</h1>
        <p class="text-slate-500 text-sm mt-1">Kelola jam operasional, status toko, dan lokasi unit usaha Anda.</p>
    </div>

    <!-- Tampilkan Alert Sukses -->
    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-xl border border-emerald-200 font-bold flex items-center gap-2">
        <i class="ph-fill ph-check-circle text-xl"></i> {{ session('success') }}
    </div>
    @endif

    <!-- TAMPILKAN ALERT ERROR (Sangat Penting Agar Tahu Jika Gagal) -->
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

        <!-- INPUT TERSEMBUNYI: Untuk memenuhi syarat validasi Controller -->
        <input type="hidden" name="is_manual_open" value="{{ $unit->is_manual_open ?? 0 }}">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Kolom Kiri: Penjelasan Singkat -->
            <div class="lg:col-span-1 space-y-6">
                <div class="p-6 bg-indigo-50 border border-indigo-100 rounded-2xl">
                    <h3 class="font-black text-indigo-800 flex items-center gap-2 mb-2">
                        <i class="ph-bold ph-lightbulb text-xl"></i> Tips Operasional
                    </h3>
                    <p class="text-sm text-indigo-600/80 leading-relaxed">
                        Pastikan jam operasional dan titik lokasi (Google Maps) selalu diperbarui. Jika toko sedang libur, pastikan status hari tersebut tidak dicentang agar pesanan dapat dikelola dengan baik.
                    </p>
                </div>
            </div>

            <!-- Kolom Kanan: Form Input -->
            <div class="lg:col-span-2 space-y-6">

                <!-- BLOK PENGATURAN JAM OPERASIONAL HARIAN -->
                <div class="mb-8 p-6 bg-white border border-slate-200 rounded-2xl shadow-sm">
                    <h3 class="text-lg font-black text-slate-800 mb-1">Jam Operasional (Per Hari)</h3>
                    <p class="text-xs text-slate-500 mb-6">Atur jadwal buka dan tutup unit usaha Anda dalam sepekan.</p>

                    @php
                    $days = [
                    'senin' => 'Senin',
                    'selasa' => 'Selasa',
                    'rabu' => 'Rabu',
                    'kamis' => 'Kamis',
                    'jumat' => 'Jumat',
                    'sabtu' => 'Sabtu',
                    'minggu' => 'Minggu'
                    ];

                    // Ambil data jadwal saat ini (jika ada)
                    $currentSchedule = is_array($unit->operating_hours) ? $unit->operating_hours : [];
                    @endphp

                    <div class="space-y-3">
                        @foreach($days as $key => $label)
                        @php
                        $dayData = $currentSchedule[$key] ?? ['is_open' => false, 'open' => '', 'close' => ''];
                        @endphp

                        <div x-data="{ isOpen: {{ $dayData['is_open'] ? 'true' : 'false' }} }" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-xl border transition-colors" :class="isOpen ? 'bg-indigo-50/50 border-indigo-100' : 'bg-slate-50 border-slate-200 opacity-75'">

                            <!-- Checkbox Buka/Tutup -->
                            <div class="flex items-center gap-3 w-32">
                                <input type="checkbox" id="day_{{ $key }}" name="operating_hours[{{ $key }}][is_open]" value="1" x-model="isOpen" class="w-5 h-5 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500 cursor-pointer">
                                <label for="day_{{ $key }}" class="font-bold text-sm cursor-pointer" :class="isOpen ? 'text-indigo-900' : 'text-slate-500'">
                                    {{ $label }}
                                </label>
                            </div>

                            <!-- Input Jam Buka & Tutup -->
                            <!-- PERHATIKAN: type="text" dan tambahan class "time-picker" agar terhubung dengan Flatpickr -->
                            <div class="flex items-center gap-2 flex-1 sm:justify-end">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-slate-400 uppercase">Buka:</span>
                                    <input type="text" name="operating_hours[{{ $key }}][open]" value="{{ $dayData['open'] ? \Carbon\Carbon::parse($dayData['open'])->format('H:i') : '' }}" :required="isOpen" :disabled="!isOpen" class="time-picker bg-white border text-sm font-bold text-slate-700 py-2 px-3 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500 disabled:bg-slate-100 disabled:text-slate-400 transition-colors cursor-pointer" :class="isOpen ? 'border-indigo-200' : 'border-slate-200'">
                                </div>

                                <span class="text-slate-300 font-bold">-</span>

                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-slate-400 uppercase">Tutup:</span>
                                    <input type="text" name="operating_hours[{{ $key }}][close]" value="{{ $dayData['close'] ? \Carbon\Carbon::parse($dayData['close'])->format('H:i') : '' }}" :required="isOpen" :disabled="!isOpen" class="time-picker bg-white border text-sm font-bold text-slate-700 py-2 px-3 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500 disabled:bg-slate-100 disabled:text-slate-400 transition-colors cursor-pointer" :class="isOpen ? 'border-indigo-200' : 'border-slate-200'">
                                </div>
                            </div>

                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Card 2: Lokasi & Kontak -->
                <div class="bg-white border border-slate-200 rounded-[2rem] p-8 shadow-sm">
                    <h2 class="text-lg font-black text-slate-800 mb-6 flex items-center gap-2">
                        <i class="ph-bold ph-map-pin text-indigo-600"></i> Lokasi & Kontak
                    </h2>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Nomor Telepon / WhatsApp</label>
                            <input type="text" name="store_phone" value="{{ old('store_phone', $unit->store_phone) }}" placeholder="Contoh: 08123456789" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none font-bold text-slate-800">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Jalan / Banjar / Detail Bangunan</label>
                            <textarea name="store_address" rows="2" placeholder="Contoh: Jl. Udayana Kampus Tengah No. 11, Gedung Fakultas Teknik..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm text-slate-800">{{ old('store_address', $unit->store_address) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Provinsi</label>
                                <input type="text" name="store_province" value="{{ old('store_province', $unit->store_province) }}" placeholder="Contoh: Bali" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm text-slate-800">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Kota / Kabupaten</label>
                                <input type="text" name="store_city" value="{{ old('store_city', $unit->store_city) }}" placeholder="Contoh: Kabupaten Buleleng" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm text-slate-800">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Kecamatan</label>
                                <input type="text" name="store_district" value="{{ old('store_district', $unit->store_district) }}" placeholder="Contoh: Buleleng" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm text-slate-800">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Kode Pos</label>
                                <input type="text" name="store_postal_code" value="{{ old('store_postal_code', $unit->store_postal_code) }}" placeholder="Contoh: 81116" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm text-slate-800">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Link Titik Google Maps</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="ph-bold ph-map-trifold text-slate-400 text-lg"></i>
                                </div>
                                <input type="url" name="store_map_link" value="{{ old('store_map_link', $unit->store_map_link) }}" placeholder="Paste link dari Google Maps (https://maps.app.goo.gl/...)" class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none font-medium text-sm text-slate-800 transition-all">
                            </div>
                            <p class="text-xs text-slate-500 mt-2 font-medium">Buka Google Maps > Cari lokasi Anda > Klik Bagikan (Share) > Salin Link.</p>
                            @error('store_map_link') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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
                            <p class="text-sm text-slate-500 mb-4">Aktifkan fitur ini jika unit usaha Anda bersedia melayani pembayaran tunai di tempat (Cash on Delivery) saat barang/jasa diserahkan kepada pelanggan.</p>

                            <label class="relative inline-flex items-center cursor-pointer">
                                <!-- Input hidden ini memastikan nilai 0 terkirim jika checkbox dimatikan -->
                                <input type="hidden" name="is_cod_enabled" value="0">
                                <input type="checkbox" name="is_cod_enabled" value="1" class="sr-only peer" {{ (old('is_cod_enabled', $unit->is_cod_enabled ?? true)) ? 'checked' : '' }}>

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
@endsection

@section('scripts')
<!-- Pastikan CDN CSS & JS Flatpickr dipanggil di Layout utama Anda jika belum ada -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Aktifkan Flatpickr pada class .time-picker
        flatpickr(".time-picker", {
            enableTime: true
            , noCalendar: true
            , dateFormat: "H:i"
            , time_24hr: true
            , minuteIncrement: 30
        , });
    });

</script>
@endsection
