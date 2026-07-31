@extends('layouts.pos')
@section('title', 'POS Desktop')

@section('content')
    <div class="min-h-screen w-full bg-slate-50 py-12 px-4 sm:px-6 lg:px-8 flex flex-col items-center justify-center">

        <!-- Header Section -->
        <div class="text-center max-w-2xl mb-10">
            <div
                class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-violet-100 mb-6 shadow-sm border border-violet-200">
                <i class="ph-fill ph-monitor-play text-3xl text-violet-600"></i>
            </div>
            <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight mb-3">
                Sistem Point of Sale (POS)
            </h1>
            <p class="text-slate-500 font-medium text-sm sm:text-base">
                Selamat datang, <span class="font-bold text-violet-700">{{ auth()->user()->name }}</span>. Silakan pilih unit
                usaha untuk memulai sesi kasir Anda hari ini.
            </p>
        </div>

        <!-- Grid Unit Bisnis -->
        <div class="w-full max-w-5xl">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($activeUnits as $cashier)
                    @php
                        $unit = $cashier->businessUnit;
                    @endphp

                    <!-- Card Toko / Unit -->
                    <div
                        class="group relative bg-white rounded-3xl border border-slate-200 p-6 flex flex-col h-full hover:border-violet-400 hover:shadow-xl hover:shadow-violet-200/40 transition-all duration-300">

                        <!-- Badge Status -->
                        <div class="absolute top-5 right-5">
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg text-[10px] font-black uppercase tracking-widest shadow-sm">
                                <i class="ph-fill ph-check-circle"></i> Kasir Aktif
                            </span>
                        </div>

                        <!-- Logo Toko -->
                        <div
                            class="w-20 h-20 bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-center p-3 mb-5 shrink-0 group-hover:scale-105 group-hover:border-violet-200 transition-transform">
                            @if ($unit->logo_path)
                                <img src="{{ asset('storage/' . $unit->logo_path) }}" alt="{{ $unit->name }}"
                                    class="w-full h-full object-contain">
                            @else
                                <i
                                    class="ph-fill ph-storefront text-4xl text-slate-300 group-hover:text-violet-300 transition-colors"></i>
                            @endif
                        </div>

                        <!-- Info Toko -->
                        <div class="flex-1 mb-6">
                            <h3 class="text-xl font-black text-slate-900 mb-1 group-hover:text-violet-900 transition-colors line-clamp-1"
                                title="{{ $unit->name }}">
                                {{ $unit->name }}
                            </h3>
                            <p class="text-xs font-bold text-slate-400 flex items-center gap-1.5 line-clamp-1">
                                <i class="ph-fill ph-map-pin"></i>
                                {{ $unit->store_district ?? 'Buleleng' }}, {{ $unit->store_city ?? 'Bali' }}
                            </p>
                        </div>

                        <!-- Tombol Aksi -->
                        <!-- Catatan: Sesuaikan 'kasir.pos.main' dengan nama route halaman mesin kasir Anda -->
                        <a href="{{ route('pos.index', $unit->id) }}"
                            class="w-full py-3.5 px-4 bg-slate-50 text-slate-700 font-bold text-sm rounded-xl border border-slate-200 flex items-center justify-center gap-2 group-hover:bg-violet-600 group-hover:text-white group-hover:border-violet-600 transition-all shadow-sm">
                            <i class="ph-bold ph-door-open text-lg"></i>
                            Buka Mesin Kasir
                        </a>
                    </div>

                @empty
                    <!-- Empty State (Jika User Bukan Kasir di Unit Manapun) -->
                    <div class="col-span-full">
                        <div
                            class="bg-white rounded-3xl border border-slate-200 p-10 md:p-16 flex flex-col items-center text-center shadow-sm">
                            <div class="w-24 h-24 bg-rose-50 rounded-full flex items-center justify-center mb-6">
                                <i class="ph-fill ph-lock-key text-5xl text-rose-300"></i>
                            </div>
                            <h3 class="text-xl md:text-2xl font-black text-slate-900 mb-2">Akses Belum Diberikan</h3>
                            <p class="text-slate-500 font-medium max-w-md mb-8">
                                Akun Anda saat ini belum ditugaskan sebagai kasir aktif di unit usaha manapun. Silakan
                                hubungi Administrator/Manajer untuk meminta akses.
                            </p>
                            <a href="{{ route('home') }}"
                                class="py-3 px-6 bg-slate-900 text-white font-bold rounded-xl hover:bg-slate-800 transition-colors flex items-center gap-2">
                                <i class="ph-bold ph-arrow-left"></i> Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                @endforelse

            </div>
        </div>
    </div>
@endsection
