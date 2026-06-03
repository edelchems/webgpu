@extends('layouts.app') {{-- Sesuaikan dengan layout utama admin Anda --}}

@section('content')
    <div class="p-6 md:p-8 bg-slate-50 min-h-screen" x-data="dashboardController()">

        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">Dashboard VioletMart</h1>
                <p class="text-sm font-bold text-slate-500 mt-1 uppercase tracking-widest">Ringkasan Performa Bisnis Anda</p>
            </div>
            <div
                class="text-sm font-black text-slate-400 bg-white px-4 py-2 rounded-xl shadow-sm border border-slate-100 flex items-center gap-2">
                <i class="ph-bold ph-calendar-blank text-indigo-500"></i>
                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div
                class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-all">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-50 rounded-full group-hover:scale-150 transition-all duration-500">
                </div>
                <div class="relative">
                    <div
                        class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mb-4">
                        <i class="ph-bold ph-wallet text-2xl"></i>
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Pendapatan Hari Ini</p>
                    <h3 class="text-2xl font-black text-slate-800">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}
                    </h3>
                </div>
            </div>

            <div
                class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-all">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-50 rounded-full group-hover:scale-150 transition-all duration-500">
                </div>
                <div class="relative">
                    <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mb-4">
                        <i class="ph-bold ph-shopping-bag text-2xl"></i>
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Pesanan Hari Ini</p>
                    <h3 class="text-2xl font-black text-slate-800">{{ $pesananHariIni }} Transaksi</h3>
                </div>
            </div>

            <div
                class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-all">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-amber-50 rounded-full group-hover:scale-150 transition-all duration-500">
                </div>
                <div class="relative">
                    <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-4">
                        <i class="ph-bold ph-chart-line-up text-2xl"></i>
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Bulan Ini</p>
                    <h3 class="text-2xl font-black text-slate-800">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                    </h3>
                </div>
            </div>

            <div
                class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-all">
                <div
                    class="absolute -right-6 -top-6 w-24 h-24 bg-sky-50 rounded-full group-hover:scale-150 transition-all duration-500">
                </div>
                <div class="relative">
                    <div class="w-12 h-12 bg-sky-100 text-sky-600 rounded-2xl flex items-center justify-center mb-4">
                        <i class="ph-bold ph-users text-2xl"></i>
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Member</p>
                    <h3 class="text-2xl font-black text-slate-800">{{ $totalPelanggan }} Pelanggan</h3>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-black text-slate-800 flex items-center gap-2"><i
                            class="ph-fill ph-star text-amber-400 text-xl"></i> Produk Terlaris</h3>
                </div>
                <div class="space-y-4">
                    @forelse($produkTerlaris as $produk)
                        <div
                            class="flex items-center justify-between p-3 hover:bg-slate-50 rounded-2xl transition-all border border-transparent hover:border-slate-100">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 bg-slate-100 rounded-xl overflow-hidden flex items-center justify-center">
                                    @if ($produk->image_path)
                                        <img src="{{ asset('storage/' . $produk->image_path) }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <i class="ph-bold ph-package text-slate-400 text-xl"></i>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 text-sm line-clamp-1">{{ $produk->name }}</p>
                                    <p class="text-xs font-bold text-slate-500">Rp
                                        {{ number_format($produk->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span
                                    class="px-3 py-1 bg-emerald-50 text-emerald-600 font-black text-[10px] rounded-lg uppercase"
                                    x-text="formatRupiahJs({{ $produk->sold_count }}) + ' Terjual'">
                                    {{ $produk->sold_count }} Terjual
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-slate-400 font-bold text-sm">Belum ada data penjualan.</div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-black text-slate-800 flex items-center gap-2"><i
                            class="ph-fill ph-warning-circle text-rose-500 text-xl"></i> Peringatan Stok Tipis</h3>
                </div>
                <div class="space-y-4">
                    @forelse($stokTipis as $produk)
                        <div
                            class="flex items-center justify-between p-3 hover:bg-rose-50 rounded-2xl transition-all border border-transparent hover:border-rose-100 group">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 bg-slate-100 group-hover:bg-white rounded-xl overflow-hidden flex items-center justify-center transition-all">
                                    @if ($produk->image_path)
                                        <img src="{{ asset('storage/' . $produk->image_path) }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <i class="ph-bold ph-package text-slate-400 text-xl"></i>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 text-sm line-clamp-1">{{ $produk->name }}</p>
                                </div>
                            </div>
                            <div class="text-right flex items-center gap-3">
                                <span
                                    class="px-3 py-1 {{ $produk->stock == 0 ? 'bg-rose-500 text-white' : 'bg-rose-100 text-rose-600' }} font-black text-[10px] rounded-lg uppercase">
                                    Sisa {{ $produk->stock }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-slate-400 font-bold text-sm">Semua stok produk dalam kondisi aman.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Helper kecil untuk format terjual ala shopee (jika dibutuhkan langsung di blade)
        function formatRupiahJs(angka) {
            if (!angka || angka === 0) return '0';
            return new Intl.NumberFormat('id-ID', {
                notation: "compact",
                maximumFractionDigits: 1
            }).format(angka);
        }

        function dashboardController() {
            return {
                // Tempat Anda meletakkan logika interaktif khusus dashboard nantinya
                init() {
                    console.log("Dashboard Loaded");
                }
            }
        }
    </script>
@endpush
