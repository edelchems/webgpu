@extends('layouts.public')

@section('content')

@php
// Helper Cerdas: Ekstrak ID YouTube untuk dijadikan iFrame Embed
$youtubeUrl = $unit->youtube_video_url ?? $unit->youtube_url ?? null;
$embedUrl = null;
if($youtubeUrl) {
preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $youtubeUrl, $match);
$youtubeId = $match[1] ?? null;
if($youtubeId) {
$embedUrl = "https://www.youtube.com/embed/" . $youtubeId;
}
}

// LOGIKA HARI INI & JADWAL OPERASIONAL
$dayMapEnToId = [
'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
];

$todayEn = now()->timezone('Asia/Makassar')->format('l'); // Zona waktu Bali/WITA
$todayId = $dayMapEnToId[$todayEn];
$todayKey = strtolower($todayId); // 'senin', 'selasa', dst

$opHours = is_array($unit->operating_hours) ? $unit->operating_hours : [];
$todaySchedule = $opHours[$todayKey] ?? ['is_open' => false];

$isOpenToday = !empty($todaySchedule['is_open']);
$openTime = $todaySchedule['open'] ?? null;
$closeTime = $todaySchedule['close'] ?? null;
@endphp

<div class="min-h-screen bg-slate-50 pb-24" x-data="shopManager()">

    <!-- HEADER TOKO -->
    <div class="bg-white border-b border-slate-200">
        <div class="max-w-[90rem] mx-auto">

            <div class="h-48 md:h-72 w-full bg-slate-900 relative overflow-hidden flex items-center justify-center">
                <div class="absolute inset-0 bg-gradient-to-r from-violet-900/90 to-slate-900/90 z-10"></div>
                <i class="ph-bold ph-storefront text-[15rem] text-white/5 absolute -right-10 -bottom-20 transform -rotate-12"></i>

                <div class="relative z-20 px-6 md:px-12 w-full flex flex-col md:flex-row items-center md:items-end gap-6 pb-6 mt-16 md:mt-0">

                    <!-- Logo -->
                    <div class="w-24 h-24 md:w-36 md:h-36 bg-white rounded-[2rem] border-4 border-white shadow-2xl flex items-center justify-center text-5xl font-black text-violet-600 shrink-0 relative overflow-hidden">
                        @if($unit->logo_path)
                        <img src="{{ asset('storage/' . $unit->logo_path) }}" alt="Logo {{ $unit->name }}" class="w-full h-full object-cover">
                        @else
                        {{ substr($unit->name, 0, 1) }}
                        @endif
                    </div>

                    <!-- Informasi Toko -->
                    <div class="text-center md:text-left text-white flex-1 mb-2">
                        <h1 class="text-3xl md:text-5xl font-black mb-2 tracking-tight">{{ $unit->name }}</h1>
                        <div class="flex flex-wrap items-center justify-center md:justify-start gap-4">
                            <p class="text-violet-200 font-bold text-xs md:text-sm flex items-center gap-1.5 uppercase tracking-widest bg-white/10 px-3 py-1 rounded-lg backdrop-blur-sm">
                                <i class="ph-fill ph-seal-check text-amber-400 text-lg"></i> {{ $unit->type->name ?? 'Unit Usaha FTK Undiksha' }}
                            </p>
                            <p class="text-white/80 text-xs md:text-sm font-medium flex items-center gap-1.5">
                                <i class="ph-bold ph-calendar-blank text-violet-300"></i> Bergabung {{ $unit->created_at->format('M Y') }}
                            </p>
                        </div>
                    </div>

                    <!-- Box Kontak & Operasional Hari Ini -->
                    <div class="flex flex-col gap-3 w-full md:w-auto bg-black/30 backdrop-blur-md rounded-2xl px-6 py-5 border border-white/10 mt-4 md:mt-0 shadow-xl">

                        <!-- UPDATE: Operasional Hari Ini -->
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 {{ $isOpenToday ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' }}">
                                <i class="ph-bold {{ $isOpenToday ? 'ph-clock' : 'ph-storefront' }}"></i>
                            </div>
                            <div>
                                <p class="text-[9px] text-white/50 uppercase tracking-widest font-black leading-tight">Operasional Hari Ini ({{ $todayId }})</p>
                                <p class="text-xs font-bold {{ $isOpenToday ? 'text-white' : 'text-rose-400' }} leading-tight mt-0.5">
                                    @if($isOpenToday && $openTime && $closeTime)
                                    {{ \Carbon\Carbon::parse($openTime)->format('H:i') }} - {{ \Carbon\Carbon::parse($closeTime)->format('H:i') }} WITA
                                    @else
                                    TUTUP
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="w-full h-px bg-white/10"></div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-sky-400 shrink-0">
                                <i class="ph-bold ph-map-pin"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-[9px] text-white/50 uppercase tracking-widest font-black leading-tight">Lokasi</p>
                                <p class="text-xs font-bold text-white leading-tight mt-0.5 max-w-[200px] line-clamp-2">
                                    @if($unit->full_store_address)
                                    {{ $unit->full_store_address }}
                                    @elseif($unit->store_city)
                                    {{ $unit->store_district ?? 'Buleleng' }}, {{ $unit->store_city }}
                                    @else
                                    Buleleng, Bali
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-2 mt-2">
                            <a href="https://wa.me/{{ $unit->store_phone ?? $unit->phone }}" target="_blank" class="flex-1 py-2 bg-white text-violet-900 text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-violet-100 transition-colors text-center shadow-sm">
                                <i class="block ph-bold ph-whatsapp-logo mr-1"></i> Chat WA
                            </a>
                            @if($unit->store_map_link)
                            <a href="{{ $unit->store_map_link }}" target="_blank" class="flex-1 py-2 bg-white/10 border border-white/20 text-white hover:bg-white/20 text-[10px] font-black uppercase tracking-widest rounded-xl transition-colors text-center">
                                Peta Lokasi
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABS MENU (DIPERBARUI DENGAN TAB KE-4) -->
            <div class="px-4 sm:px-6 lg:px-8 border-t border-slate-200 bg-white sticky top-0 z-40 shadow-sm">
                <div class="flex gap-8 overflow-x-auto scrollbar-hide">
                    <button @click="activeTab = 'etalase'" class="py-4 text-xs font-black uppercase tracking-widest border-b-2 transition-all whitespace-nowrap flex items-center gap-2" :class="activeTab === 'etalase' ? 'border-violet-700 text-violet-900' : 'border-transparent text-slate-400 hover:text-violet-600'">
                        <i class="ph-fill ph-storefront text-lg"></i> Etalase
                    </button>
                    <button @click="activeTab = 'profil'" class="py-4 text-xs font-black uppercase tracking-widest border-b-2 transition-all whitespace-nowrap flex items-center gap-2" :class="activeTab === 'profil' ? 'border-violet-700 text-violet-900' : 'border-transparent text-slate-400 hover:text-violet-600'">
                        <i class="ph-fill ph-info text-lg"></i> Profil Toko
                    </button>
                    <!-- TAB BARU: JAM OPERASIONAL -->
                    <button @click="activeTab = 'jam'" class="py-4 text-xs font-black uppercase tracking-widest border-b-2 transition-all whitespace-nowrap flex items-center gap-2" :class="activeTab === 'jam' ? 'border-violet-700 text-violet-900' : 'border-transparent text-slate-400 hover:text-violet-600'">
                        <i class="ph-fill ph-clock text-lg"></i> Jam Operasional
                    </button>
                    <button @click="activeTab = 'faq'" class="py-4 text-xs font-black uppercase tracking-widest border-b-2 transition-all whitespace-nowrap flex items-center gap-2" :class="activeTab === 'faq' ? 'border-violet-700 text-violet-900' : 'border-transparent text-slate-400 hover:text-violet-600'">
                        <i class="ph-fill ph-question text-lg"></i> FAQ
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- TAB 1: ETALASE KARYA -->
    <div x-show="activeTab === 'etalase'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">

        <!-- Banners Toko -->
        @if(isset($unit->banners) && $unit->banners->count() > 0)
        <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <div x-data="{ slideIndex: 1, autoSlide() { setInterval(() => { this.slideIndex = this.slideIndex === {{ $unit->banners->count() }} ? 1 : this.slideIndex + 1; }, 5000); } }" x-init="autoSlide()" class="relative w-full h-[25vh] min-h-[200px] md:h-[35vh] rounded-3xl overflow-hidden shadow-md border border-slate-200">
                @foreach($unit->banners as $index => $banner)
                <div x-show="slideIndex === {{ $index + 1 }}" x-transition.opacity.duration.500ms class="absolute inset-0">
                    <img src="{{ asset('storage/' . $banner->image_path) }}" class="absolute inset-0 w-full h-full object-cover">
                    @if($banner->title)
                    <div class="absolute inset-0 bg-gradient-to-t from-violet-950/80 to-transparent flex flex-col justify-end p-8">
                        <h3 class="text-white font-black text-2xl drop-shadow-md">{{ $banner->title }}</h3>
                        @if($banner->subtitle) <p class="text-violet-200 font-bold text-sm">{{ $banner->subtitle }}</p> @endif
                    </div>
                    @endif
                </div>
                @endforeach
                <!-- Titik Indikator -->
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-2 z-20">
                    @foreach($unit->banners as $index => $banner)
                    <button @click="slideIndex = {{ $index + 1 }}" class="h-1.5 rounded-full transition-all duration-300 shadow-sm" :class="slideIndex === {{ $index + 1 }} ? 'w-6 bg-white' : 'w-2 bg-white/50'"></button>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Kategori Navigation -->
        <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 mt-8 mb-2">
            <div class="flex items-center gap-3 overflow-x-auto scrollbar-hide">
                <a href="{{ route('shop.show', ['unit' => $unit->id, 'slug' => \Illuminate\Support\Str::slug($unit->name)]) }}" class="px-6 py-2.5 rounded-full text-xs uppercase tracking-wider font-black whitespace-nowrap transition-all {{ !$categoryId ? 'bg-violet-900 text-white shadow-lg shadow-violet-200' : 'bg-white border border-slate-200 text-slate-500 hover:bg-slate-50' }}">
                    Semua Karya ({{ $totalProducts }})
                </a>
                @foreach($categories as $cat)
                <a href="{{ route('shop.show', ['unit' => $unit->id, 'slug' => \Illuminate\Support\Str::slug($unit->name), 'category' => $cat->id]) }}" class="px-6 py-2.5 rounded-full text-xs uppercase tracking-wider font-black whitespace-nowrap transition-all {{ $categoryId == $cat->id ? 'bg-violet-900 text-white shadow-lg shadow-violet-200' : 'bg-white border border-slate-200 text-slate-500 hover:bg-slate-50' }}">
                    {{ $cat->name }}
                </a>
                @endforeach
            </div>
        </div>

        <div id="katalog" class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                <h2 class="text-xl font-black text-slate-800 flex items-center gap-2">
                    <span class="w-1.5 h-6 bg-amber-400 rounded-full block"></span>
                    {{ $categoryId ? 'Kategori: ' . ($categories->firstWhere('id', $categoryId)->name ?? '') : 'Etalase Karya' }}
                </h2>

                <select @change="changeSort($event.target.value)" :disabled="isSorting" class="w-full sm:w-48 appearance-none bg-white border border-slate-200 text-sm font-bold text-slate-700 py-2.5 px-4 rounded-xl outline-none focus:ring-2 focus:ring-violet-500 cursor-pointer shadow-sm transition-all hover:border-violet-300 disabled:opacity-50">
                    <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="price_asc" {{ $sort == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="price_desc" {{ $sort == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                </select>
            </div>

            <div class="relative min-h-[400px]">
                <div x-show="isSorting" x-cloak class="absolute inset-0 z-20 bg-slate-50/70 backdrop-blur-[2px] rounded-2xl flex flex-col items-center justify-center">
                    <div class="w-16 h-16 bg-white rounded-2xl shadow-xl flex items-center justify-center mb-4 border border-violet-100">
                        <i class="ph-bold ph-circle-notch text-3xl text-violet-600 animate-spin"></i>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4 sm:gap-6 transition-opacity duration-300" :class="isSorting ? 'opacity-30 pointer-events-none' : 'opacity-100'">
                    <template x-for="prod in items" :key="prod.id">
                        <a :href="`/product/${prod.slug}/${encodeURIComponent(prod.name.toLowerCase().replace(/\s+/g, '-'))}`" class="group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-2xl hover:shadow-violet-200/50 hover:-translate-y-1.5 transition-all duration-300 flex flex-col">

                            <div class="relative w-full aspect-[4/5] bg-slate-50 overflow-hidden flex items-center justify-center">
                                <img :src="getCoverImage(prod)" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">

                                <template x-if="prod.status === 'Habis'">
                                    <div class="absolute inset-0 bg-violet-950/40 backdrop-blur-[2px] flex items-center justify-center z-10">
                                        <span class="bg-rose-500 text-white font-black px-4 py-1.5 rounded-xl shadow-xl transform -rotate-3 text-xs tracking-widest border-2 border-white/30">STOK HABIS</span>
                                    </div>
                                </template>

                                <template x-if="prod.status === 'Coming Soon' || prod.is_preorder">
                                    <div class="absolute top-3 right-3 bg-amber-400 text-violet-950 text-[9px] font-black uppercase px-2.5 py-1 rounded-lg shadow-sm border border-amber-500/20" x-text="prod.is_preorder ? 'Pre-Order' : 'Coming Soon'"></div>
                                </template>
                            </div>

                            <div class="p-4 flex flex-col flex-1">
                                <h4 class="font-bold text-slate-800 text-sm mb-2 line-clamp-2 leading-snug group-hover:text-violet-700 transition-colors" x-text="prod.name"></h4>

                                <div class="mt-auto pt-3 flex items-center justify-between border-t border-slate-50">
                                    <div>
                                        <template x-if="prod.variations && prod.variations.length > 0">
                                            <p class="text-[9px] text-slate-400 font-bold mb-0.5 leading-none">Mulai dari</p>
                                        </template>
                                        <span class="text-violet-900 font-black text-base tracking-tight" x-text="formatRupiah(prod.price)"></span>
                                    </div>
                                    <button class="w-8 h-8 bg-violet-50 text-violet-600 rounded-xl flex items-center justify-center hover:bg-violet-900 hover:text-white transition-all duration-300 shrink-0">
                                        <i class="ph-bold ph-arrow-right text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </a>
                    </template>
                </div>

                <div x-show="items.length === 0 && !isSorting" x-cloak class="py-24 text-center">
                    <div class="w-20 h-20 mx-auto bg-violet-50 rounded-full flex items-center justify-center mb-4 border-2 border-dashed border-violet-200">
                        <i class="ph-fill ph-storefront text-4xl text-violet-300"></i>
                    </div>
                    <h3 class="text-lg font-black text-violet-900 mb-1">Etalase Kosong</h3>
                    <p class="text-slate-500 text-sm">Unit usaha ini belum menambahkan produk di kategori yang Anda cari.</p>
                </div>
            </div>

            <div class="mt-16 flex flex-col items-center justify-center">
                <button x-show="nextPageUrl && !isSorting" @click="loadMore()" :disabled="isLoadingMore" class="group px-8 py-3.5 bg-white border-2 border-violet-100 text-violet-900 rounded-full font-black text-sm hover:bg-violet-900 hover:text-white hover:border-violet-900 transition-all duration-300 disabled:opacity-50 flex items-center shadow-md">
                    <template x-if="isLoadingMore"><i class="ph-bold ph-circle-notch animate-spin text-xl mr-3"></i></template>
                    <span x-text="isLoadingMore ? 'Menjangkau Data...' : 'Muat Etalase Berikutnya'"></span>
                </button>
                <div x-show="!nextPageUrl && items.length > 0" x-cloak class="flex flex-col items-center">
                    <div class="h-1.5 w-12 bg-amber-400 rounded-full mb-4"></div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Semua karya telah ditampilkan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 2: PROFIL TOKO (VIDEO & DESKRIPSI) -->
    <div x-show="activeTab === 'profil'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="max-w-[75rem] mx-auto px-4 sm:px-6 lg:px-8 mt-10">
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
            @if($embedUrl)
            <div class="w-full aspect-video md:aspect-[21/9] bg-slate-900 relative">
                <iframe src="{{ $embedUrl }}" class="absolute inset-0 w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            @endif

            <div class="p-8 md:p-12">
                <h3 class="text-xl font-black text-violet-950 flex items-center gap-2 mb-6 pb-4 border-b border-slate-100">
                    <i class="ph-fill ph-buildings text-amber-400 text-2xl"></i> Profil {{ $unit->name }}
                </h3>

                @if($unit->about_text)
                <div class="prose prose-violet max-w-none text-slate-600 font-medium leading-relaxed">
                    {!! $unit->about_text !!}
                </div>
                @else
                <div class="text-center py-10 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                    <i class="ph-fill ph-file-text text-4xl text-slate-300 mb-2"></i>
                    <p class="text-slate-500 font-bold">Deskripsi toko belum ditambahkan oleh pengelola.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- TAB 3: JAM OPERASIONAL (TAB BARU) -->
    <div x-show="activeTab === 'jam'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="max-w-[40rem] mx-auto px-4 sm:px-6 lg:px-8 mt-10">

        <div class="text-center mb-8">
            <h2 class="text-2xl md:text-3xl font-black text-slate-900 mb-2">Jadwal Operasional</h2>
            <p class="text-slate-500 font-medium">Informasi jam buka dan tutup {{ $unit->name }} selama sepekan.</p>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm p-2">
            @php
            $weekDays = [
            'senin' => 'Senin', 'selasa' => 'Selasa', 'rabu' => 'Rabu',
            'kamis' => 'Kamis', 'jumat' => 'Jumat', 'sabtu' => 'Sabtu', 'minggu' => 'Minggu'
            ];
            @endphp

            <div class="divide-y divide-slate-100">
                @foreach($weekDays as $key => $label)
                @php
                $dayData = $opHours[$key] ?? ['is_open' => false];
                $isDayOpen = !empty($dayData['is_open']);
                $isThisToday = ($key === $todayKey);
                @endphp

                <div class="flex items-center justify-between p-4 sm:p-5 {{ $isThisToday ? 'bg-violet-50/50 rounded-2xl' : '' }}">
                    <div class="flex items-center gap-3">
                        <!-- Icon disorot jika hari ini -->
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-sm shrink-0 {{ $isThisToday ? 'bg-violet-600 text-white' : 'bg-slate-100 text-slate-500' }}">
                            <i class="ph-bold {{ $isDayOpen ? 'ph-clock' : 'ph-storefront' }}"></i>
                        </div>
                        <div>
                            <p class="text-sm font-black {{ $isThisToday ? 'text-violet-900' : 'text-slate-800' }}">
                                {{ $label }}
                                @if($isThisToday)
                                <span class="ml-2 text-[9px] px-2 py-0.5 bg-violet-200 text-violet-800 rounded-md uppercase tracking-wider">Hari Ini</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        @if($isDayOpen && !empty($dayData['open']) && !empty($dayData['close']))
                        <p class="text-sm font-bold text-slate-700">
                            {{ \Carbon\Carbon::parse($dayData['open'])->format('H:i') }} - {{ \Carbon\Carbon::parse($dayData['close'])->format('H:i') }}
                        </p>
                        @else
                        <p class="text-xs font-black text-rose-500 uppercase tracking-widest bg-rose-50 px-3 py-1 rounded-lg">Tutup</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>

    <!-- TAB 4: FAQ -->
    <div x-show="activeTab === 'faq'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="max-w-[60rem] mx-auto px-4 sm:px-6 lg:px-8 mt-10">

        <div class="text-center mb-8">
            <h2 class="text-2xl md:text-3xl font-black text-slate-900 mb-2">Pertanyaan Populer</h2>
            <p class="text-slate-500 font-medium">Temukan jawaban cepat seputar layanan di {{ $unit->name }}.</p>
        </div>

        @if(!empty($unit->faqs) && is_array($unit->faqs))
        <div class="space-y-4">
            @foreach($unit->faqs as $faq)
            <div x-data="{ open: false }" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:border-violet-300 transition-colors">
                <button @click="open = !open" class="w-full px-6 py-5 flex items-center justify-between text-left focus:outline-none">
                    <span class="font-bold text-slate-800" :class="open ? 'text-violet-700' : ''">{{ $faq['question'] ?? '' }}</span>
                    <i class="ph-bold text-slate-400 transition-transform duration-300" :class="open ? 'ph-minus text-violet-600 rotate-180' : 'ph-plus'"></i>
                </button>
                <div x-show="open" x-collapse>
                    <div class="px-6 pb-6 pt-2 text-slate-600 font-medium leading-relaxed prose prose-sm prose-violet">
                        {!! $faq['answer'] ?? '' !!}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-16 bg-white rounded-3xl border border-dashed border-slate-200">
            <i class="ph-fill ph-chats text-5xl text-slate-300 mb-3"></i>
            <h3 class="text-lg font-black text-slate-700 mb-1">Belum Ada FAQ</h3>
            <p class="text-slate-500 font-medium text-sm">Unit usaha ini belum menambahkan daftar pertanyaan yang sering diajukan.</p>
        </div>
        @endif

    </div>

</div>

@endsection

@section('scripts')
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }

    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    [x-cloak] {
        display: none !important;
    }

</style>

<script>
    const initialItems = @json($products -> items());
    const initialNextPageUrl = @json($products -> nextPageUrl());
    const initialCategoryId = @json($categoryId);
    const initialSort = @json($sort);

    function shopManager() {
        return {
            activeTab: 'etalase', // Default tab

            items: initialItems
            , nextPageUrl: initialNextPageUrl
            , categoryId: initialCategoryId
            , isLoadingMore: false
            , isSorting: false
            , currentSort: initialSort,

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
                    const url = `{{ route('shop.show', ['unit' => $unit->id, 'slug' => \Illuminate\Support\Str::slug($unit->name)]) }}?sort=${newSort}` + (this.categoryId ? `&category=${this.categoryId}` : '');
                    const response = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                            , 'Accept': 'application/json'
                        }
                    });
                    const data = await response.json();
                    this.items = data.data;
                    this.nextPageUrl = data.next_page_url;
                } catch (e) {
                    console.error("Gagal memuat produk:", e);
                } finally {
                    this.isSorting = false;
                }
            },

            async loadMore() {
                if (this.isLoadingMore || !this.nextPageUrl) return;
                this.isLoadingMore = true;
                try {
                    const url = this.nextPageUrl + `&sort=${this.currentSort}` + (this.categoryId ? `&category=${this.categoryId}` : '');
                    const response = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                            , 'Accept': 'application/json'
                        }
                    });
                    const data = await response.json();
                    this.items = [...this.items, ...data.data];
                    this.nextPageUrl = data.next_page_url;
                } catch (e) {
                    console.error("Gagal memuat produk tambahan:", e);
                } finally {
                    this.isLoadingMore = false;
                }
            },

            formatRupiah(number) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency'
                    , currency: 'IDR'
                    , minimumFractionDigits: 0
                }).format(number);
            }
        }
    }

</script>

<script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
@endsection
