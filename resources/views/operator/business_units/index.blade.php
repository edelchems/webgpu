@extends('layouts.app')

@section('header', 'Unit Usaha Saya')
@section('subheader', 'Daftar unit usaha yang menjadi tanggung jawab Anda.')

@section('content')
    <div class="space-y-4">
        @forelse($units as $unit)
            <div
                class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden hover:shadow-md transition-all group p-4 md:p-6">
                <div class="flex flex-col lg:flex-row lg:items-center gap-6">
                    <!-- Informasi Unit (Sisi Kiri) -->
                    <div class="flex items-center gap-4 w-[300px]">
                        <div
                            class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-black text-2xl border border-indigo-100 flex-shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition-colors overflow-hidden">
                            @if ($unit->logo_path)
                                <img src="{{ asset('storage/' . $unit->logo_path) }}" alt="{{ $unit->name }}"
                                    class="w-full h-full object-cover">
                            @else
                                {{ substr($unit->abbreviation, 0, 2) }}
                            @endif
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-800 leading-tight">{{ $unit->name }}</h3>
                            <div class="flex items-center gap-2 mt-1">
                                <span
                                    class="px-2 py-0.5 bg-slate-100 text-slate-600 rounded-md font-bold text-[10px] uppercase tracking-wider">
                                    {{ $unit->business_field }}
                                </span>
                                <span class="text-xs text-slate-400 font-medium tracking-tight">
                                    <i class="ph ph-users-three mr-1"></i> {{ $unit->operators_count }} Operator
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Menu Manajemen (Sisi Kanan / Memanjang) -->
                    <div
                        class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3 flex-1 border-t lg:border-t-0 lg:border-l border-slate-100 pt-6 lg:pt-0 lg:pl-6">

                        <a href="#"
                            class="flex flex-col items-center justify-center p-3 rounded-2xl bg-slate-50 border border-transparent hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 transition-all text-slate-600 group/item">
                            <i class="ph-bold ph-chart-pie-slice text-xl mb-1"></i>
                            <span class="text-[10px] font-bold uppercase tracking-tighter text-center">Dashboard Unit
                                Usaha</span>
                        </a>

                        <a href="{{ route('operator.business-units.website', $unit->id) }}"
                            class="flex flex-col items-center justify-center p-3 rounded-2xl bg-slate-50 border border-transparent hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 transition-all text-slate-600 group/item">
                            <i class="ph-bold ph-browser text-xl mb-1"></i>
                            <span class="text-[10px] font-bold uppercase tracking-tighter text-center">Kelola Website</span>
                        </a>

                        <a href="{{ route('operator.units.products.index', $unit->id) }}"
                            class="flex flex-col items-center justify-center p-3 rounded-2xl bg-slate-50 border border-transparent hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 transition-all text-slate-600 group/item">
                            <i class="ph-bold ph-package text-xl mb-1"></i>
                            <span class="text-[10px] font-bold uppercase tracking-tighter text-center">Katalog Produk</span>
                        </a>

                        <a href="{{ route('operator.shop.settings', $unit->id) }}"
                            class="flex flex-col items-center justify-center p-3 rounded-2xl bg-slate-50 border border-transparent hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 transition-all text-slate-600 group/item">
                            <i class="ph-bold ph-storefront text-xl mb-1"></i>
                            <span class="text-[10px] font-bold uppercase tracking-tighter text-center">Pengaturan
                                Toko</span>
                        </a>

                        <a href="{{ route('operator.units.cashiers.index', $unit->id) }}"
                            class="flex flex-col items-center justify-center p-3 rounded-2xl bg-slate-50 border border-transparent hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 transition-all text-slate-600 group/item">
                            <i class="ph-bold ph-users text-xl mb-1"></i>
                            <span class="text-[10px] font-bold uppercase tracking-tighter text-center">Pengaturan
                                Kasir</span>
                        </a>

                        <a href="{{ route('operator.units.staff.index', $unit->id) }}"
                            class="flex flex-col items-center justify-center p-3 rounded-2xl bg-slate-50 border border-transparent hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 transition-all text-slate-600 group/item">
                            <i class="ph-bold ph-identification-card text-xl mb-1"></i>
                            <span class="text-[10px] font-bold uppercase tracking-tighter text-center">Pengaturan
                                Staff</span>
                        </a>

                        <a href="{{ route('operator.units.quotations.index', $unit->id) }}"
                            class="relative flex flex-col items-center justify-center p-3 rounded-2xl bg-slate-50 border border-transparent hover:border-amber-200 hover:bg-amber-50 hover:text-amber-600 transition-all text-slate-600 group/item">

                            <!-- UBAH VARIABELNYA MENJADI $unit->pendingQuotations -->
                            @if ($unit->pendingQuotations > 0)
                                <!-- Badge Notifikasi Merah -->
                                <div
                                    class="absolute -top-1 -right-1 w-5 h-5 bg-rose-500 text-white flex items-center justify-center rounded-full text-[9px] font-black shadow-md ring-2 ring-white animate-pulse">
                                    {{ $unit->pendingQuotations > 99 ? '99+' : $unit->pendingQuotations }}
                                </div>
                            @endif

                            <i class="ph-bold ph-calculator text-xl mb-1 group-hover/item:text-amber-500"></i>
                            <span class="text-[10px] font-bold uppercase tracking-tighter text-center">Permintaan
                                Harga</span>
                        </a>

                        <a href="{{ route('operator.units.orders.index', $unit->id) }}"
                            class="relative flex flex-col items-center justify-center p-3 rounded-2xl bg-slate-50 border border-transparent hover:border-violet-200 hover:bg-violet-50 hover:text-violet-600 transition-all text-slate-600 group/item">

                            @if ($unit->pendingOrders > 0)
                                <div
                                    class="absolute -top-1 -right-1 w-5 h-5 bg-rose-500 text-white flex items-center justify-center rounded-full text-[9px] font-black shadow-md ring-2 ring-white animate-pulse">
                                    {{ $unit->pendingOrders > 99 ? '99+' : $unit->pendingOrders }}
                                </div>
                            @endif

                            <i class="ph-bold ph-shopping-cart-simple text-xl mb-1 group-hover/item:text-violet-500"></i>
                            <span class="text-[10px] font-bold uppercase tracking-tighter text-center">Pesanan Masuk</span>
                        </a>

                        <a href="#"
                            class="flex flex-col items-center justify-center p-3 rounded-2xl bg-slate-50 border border-transparent hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 transition-all text-slate-600 group/item">
                            <i class="ph-bold ph-clock-counter-clockwise text-xl mb-1"></i>
                            <span class="text-[10px] font-bold uppercase tracking-tighter text-center">Diproses</span>
                        </a>

                        <a href="{{ route('operator.material-requests.index', $unit->id) }}"
                            class="flex flex-col items-center justify-center p-3 rounded-2xl bg-slate-50 border border-transparent hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 transition-all text-slate-600 group/item">
                            <i class="ph-bold ph-shopping-cart text-xl mb-1"></i>
                            <span class="text-[10px] font-bold uppercase tracking-tighter text-center">Belanja Bahan</span>
                        </a>

                        <a href="{{ route('operator.finance.index', $unit->id) }}"
                            class="flex flex-col items-center justify-center p-3 rounded-2xl bg-slate-50 border border-transparent hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 transition-all text-slate-600 group/item">
                            <i class="ph-bold ph-wallet text-xl mb-1"></i>
                            <span class="text-[10px] font-bold uppercase tracking-tighter text-center">Kas Unit Usaha</span>
                        </a>

                        <a href="#"
                            class="flex flex-col items-center justify-center p-3 rounded-2xl bg-slate-50 border border-transparent hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 transition-all text-slate-600 group/item">
                            <i class="ph-bold ph-chat-centered-dots text-xl mb-1"></i>
                            <span class="text-[10px] font-bold uppercase tracking-tighter text-center">Konsultasi</span>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-12 rounded-3xl border border-dashed border-slate-300 text-center">
                <div
                    class="w-20 h-20 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="ph ph-info text-4xl"></i>
                </div>
                <h4 class="text-xl font-bold text-slate-700">Belum Ada Penugasan</h4>
                <p class="text-slate-500">Anda belum ditugaskan ke unit usaha manapun. Silakan hubungi Admin GPU.</p>
            </div>
        @endforelse
    </div>
@endsection
