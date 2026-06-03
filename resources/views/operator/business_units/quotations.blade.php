@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-8 flex items-center justify-between">
        <div>
            <div class="flex items-center text-sm font-bold text-slate-400 mb-2">
                <a href="{{ route('operator.business-units.index', $unit->id) }}" class="hover:text-indigo-600 transition-colors">Dashboard Unit</a>
                <i class="ph-bold ph-caret-right mx-2 text-xs"></i>
                <span class="text-amber-600">Permintaan Harga</span>
            </div>
            <h1 class="text-3xl font-black text-slate-800 flex items-center gap-3">
                <i class="ph-fill ph-calculator text-amber-500"></i> Permintaan Penawaran Harga
            </h1>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl font-bold flex items-center gap-3">
        <i class="ph-fill ph-check-circle text-xl"></i>
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-slate-400 text-[10px] uppercase tracking-[0.2em] font-black">
                        <th class="px-6 py-5">Pemohon & Catatan</th>
                        <th class="px-6 py-5">Detail Produk</th>
                        <th class="px-6 py-5 text-center">Estimasi Sistem</th>
                        <th class="px-6 py-5">Tentukan Harga Fix</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-50">
                    @forelse($pendingQuotations as $cart)
                    <tr class="hover:bg-slate-50/50 transition-colors">

                        <td class="px-6 py-5 align-top w-1/4">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-black text-xs shrink-0">
                                    {{ substr($cart->user->name, 0, 2) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">{{ $cart->user->name }}</p>
                                    <p class="text-[10px] font-bold text-slate-400">Pemesan</p>
                                </div>
                            </div>

                            @if($cart->note)
                            <div class="bg-amber-50 border border-amber-100 p-2.5 rounded-xl">
                                <p class="text-[9px] font-black text-amber-600 uppercase tracking-widest mb-1">Catatan:</p>
                                <p class="text-xs text-amber-900 font-medium italic">"{{ $cart->note }}"</p>
                            </div>
                            @endif
                        </td>

                        <td class="px-6 py-5 align-top w-1/3">
                            <div class="flex gap-4">
                                <a href="{{ route('product.show', $cart->product->slug) }}" target="_blank" class="w-16 h-16 rounded-xl overflow-hidden border border-slate-200 bg-slate-50 shrink-0 group/img block shadow-sm hover:border-indigo-300 transition-all" title="Klik untuk lihat detail produk">
                                    @php
                                    $imgPath = $cart->product_data['image_path'] ?? null;
                                    @endphp
                                    <img src="{{ $imgPath ? Storage::url($imgPath) : 'https://ui-avatars.com/api/?name=P' }}" class="w-full h-full object-cover group-hover/img:scale-110 transition-transform duration-500">
                                </a>

                                <div>
                                    <p class="font-bold text-slate-800 text-sm mb-1 leading-tight">
                                        <a href="{{ route('product.show', $cart->product->slug) }}" target="_blank" class="hover:text-indigo-600 transition-colors italic">
                                            {{ $cart->product_data['name'] }}
                                        </a>
                                    </p>

                                    <div class="flex flex-col gap-1">
                                        @if($cart->product_data['variation_name'])
                                        <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider bg-slate-50 px-1.5 py-0.5 rounded w-fit">
                                            Varian: {{ $cart->product_data['variation_name'] }}
                                        </span>
                                        @endif
                                        <span class="text-[10px] text-indigo-600 font-black uppercase flex items-center gap-1">
                                            <i class="ph-bold ph-stack"></i> Qty: {{ $cart->quantity }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-5 align-top text-center">
                            @php
                            $minPrice = $cart->variation ? $cart->variation->min_price : $cart->product->min_price;
                            $maxPrice = $cart->variation ? $cart->variation->max_price : $cart->product->max_price;
                            @endphp
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Batas Penawaran</p>
                            <div class="font-black text-slate-700 text-xs leading-relaxed">
                                <span class="text-emerald-600">Min: Rp {{ number_format($minPrice, 0, ',', '.') }}</span><br>
                                <span class="text-rose-600">Max: Rp {{ number_format($maxPrice, 0, ',', '.') }}</span>
                            </div>
                        </td>

                        <td class="px-6 py-5 align-top">
                            <form action="{{ route('operator.units.quotations.confirm', [$unit->id, $cart->id]) }}" method="POST" class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm">
                                @csrf
                                @method('PUT')

                                <div class="relative mb-2">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 font-black text-slate-400 text-xs">Rp</span>
                                    <input type="number" name="fixed_price" required min="{{ $minPrice }}" max="{{ $maxPrice }}" placeholder="Masukkan harga..." class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-black text-slate-800 outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                </div>

                                <button type="submit" class="w-full py-2 bg-slate-900 hover:bg-indigo-600 text-white text-[10px] font-black uppercase tracking-widest rounded-lg transition-all flex items-center justify-center gap-2">
                                    Konfirmasi
                                </button>
                            </form>
                            @error('fixed_price')
                            <p class="text-[9px] font-bold text-rose-500 mt-2 ml-1">{{ $message }}</p>
                            @enderror
                        </td>
                    </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
