@extends('layouts.app')

@section('content')
    <div class="p-6 md:p-8 bg-slate-50 min-h-screen">

        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">Halo, Operator {{ auth()->user()->name }}!</h1>
                <p class="text-sm font-bold text-slate-500 mt-1 uppercase tracking-widest">Pantauan Operasional VioletMart
                    Hari Ini</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center">

                <div class="relative bg-white rounded-xl shadow-sm border-2 border-indigo-100 flex items-center px-2 py-1">
                    <i class="ph-fill ph-storefront text-indigo-500 text-xl ml-2"></i>
                    <select onchange="window.location.href = '?unit_id=' + this.value"
                        class="appearance-none bg-transparent border-none text-sm font-black text-slate-700 py-2 pl-3 pr-8 focus:ring-0 cursor-pointer outline-none w-full sm:w-48">
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}" {{ $activeUnit->id == $unit->id ? 'selected' : '' }}>
                                {{ $unit->name }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ph-bold ph-caret-down text-slate-400 absolute right-3 pointer-events-none"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div
                class="bg-white p-6 rounded-[2rem] border-2 border-indigo-100 shadow-sm flex items-center gap-5 hover:shadow-md transition-all">
                <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center shrink-0">
                    <i class="ph-bold ph-clock-countdown text-2xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Menunggu Diproses</p>
                    <h3 class="text-2xl font-black text-slate-800">{{ $pesananPending->count() }} <span
                            class="text-sm text-slate-500 font-bold">Pesanan</span></h3>
                </div>
            </div>

            <div
                class="bg-white p-6 rounded-[2rem] border-2 border-rose-100 shadow-sm flex items-center gap-5 hover:shadow-md transition-all">
                <div class="w-14 h-14 bg-rose-100 text-rose-600 rounded-2xl flex items-center justify-center shrink-0">
                    <i class="ph-bold ph-warning-circle text-2xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Perlu Restock</p>
                    <h3 class="text-2xl font-black text-slate-800">{{ $stokMenipis->count() }} <span
                            class="text-sm text-slate-500 font-bold">Produk</span></h3>
                </div>
            </div>

            <div
                class="bg-white p-6 rounded-[2rem] border-2 border-amber-100 shadow-sm flex items-center gap-5 hover:shadow-md transition-all">
                <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center shrink-0">
                    <i class="ph-bold ph-archive text-2xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Draf Tersimpan</p>
                    <h3 class="text-2xl font-black text-slate-800">{{ $drafAktif }} <span
                            class="text-sm text-slate-500 font-bold">Transaksi</span></h3>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <div class="bg-white p-6 md:p-8 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col h-[600px]">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-black text-slate-800 flex items-center gap-2 text-lg">
                        <i class="ph-fill ph-receipt text-indigo-500"></i> Antrean Proses
                    </h3>
                </div>

                <div class="flex-1 overflow-y-auto pr-2 space-y-4 no-scrollbar">
                    @forelse($pesananPending as $order)
                        <div class="p-4 border-2 border-slate-100 rounded-2xl hover:border-indigo-300 transition-all group">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <p class="font-black text-slate-800 text-sm">{{ $order->invoice_number }}</p>
                                    <p class="text-xs font-bold text-slate-500 mt-0.5">
                                        <i class="ph-fill ph-user text-slate-400"></i>
                                        {{ $order->order_identity ?? ($order->user->name ?? 'Pelanggan Umum') }}
                                    </p>
                                </div>
                                <span
                                    class="px-3 py-1 text-[9px] font-black uppercase tracking-widest rounded-lg {{ $order->status == 'Pending' ? 'bg-amber-100 text-amber-600' : 'bg-sky-100 text-sky-600' }}">
                                    {{ $order->status }}
                                </span>
                            </div>

                            <div class="flex justify-between items-end pt-3 border-t border-dashed border-slate-200">
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase">Jalur Penjualan</p>
                                    <p class="text-xs font-black text-slate-600 uppercase">{{ $order->sales_channel }}</p>
                                </div>
                                <a href="{{ url('/pos/orders/' . $order->id) }}"
                                    class="px-4 py-2 bg-indigo-50 text-indigo-600 font-bold text-xs rounded-xl hover:bg-indigo-500 hover:text-white transition-all">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="h-full flex flex-col items-center justify-center text-slate-400">
                            <i class="ph-fill ph-check-circle text-6xl text-emerald-100 mb-4"></i>
                            <p class="font-bold text-sm uppercase tracking-widest">Semua pesanan sudah tertangani!</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white p-6 md:p-8 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col h-[600px]">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-black text-slate-800 flex items-center gap-2 text-lg">
                        <i class="ph-fill ph-package text-rose-500"></i> Peringatan Stok
                    </h3>
                </div>

                <div class="flex-1 overflow-y-auto pr-2 space-y-4 no-scrollbar">
                    @forelse($stokMenipis as $produk)
                        <div
                            class="flex items-center justify-between p-4 border-2 border-slate-100 hover:border-rose-200 rounded-2xl transition-all">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 bg-slate-100 rounded-xl overflow-hidden flex items-center justify-center shrink-0">
                                    @if ($produk->image_path)
                                        <img src="{{ asset('storage/' . $produk->image_path) }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <i class="ph-bold ph-package text-slate-400 text-xl"></i>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 text-sm line-clamp-1" title="{{ $produk->name }}">
                                        {{ $produk->name }}</p>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">SKU:
                                        {{ $produk->sku ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Sisa Stok</p>
                                <span
                                    class="px-3 py-1 font-black text-xs rounded-lg {{ $produk->stock <= 5 ? 'bg-rose-500 text-white shadow-md shadow-rose-200' : 'bg-rose-100 text-rose-600' }}">
                                    {{ $produk->stock }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="h-full flex flex-col items-center justify-center text-slate-400">
                            <i class="ph-fill ph-package text-6xl text-emerald-100 mb-4"></i>
                            <p class="font-bold text-sm uppercase tracking-widest">Stok gudang aman terkendali.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
@endsection
