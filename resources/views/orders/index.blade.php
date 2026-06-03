@extends('layouts.public')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">

    <div class="flex items-center bg-white shadow-sm rounded-xl mb-6 overflow-x-auto scrollbar-hide border border-slate-100">
        @php
        $tabs = ['Semua', 'Belum Bayar', 'Dikemas', 'Dikirim', 'Selesai', 'Dibatalkan'];
        @endphp
        @foreach($tabs as $tab)
        <a href="{{ route('orders.index', ['status' => $tab]) }}" class="flex-1 min-w-[120px] text-center py-4 text-sm font-bold transition-all border-b-2 {{ ($status ?? 'Semua') === $tab ? 'border-violet-600 text-violet-700 bg-violet-50/50' : 'border-transparent text-slate-500 hover:text-violet-600 hover:bg-slate-50' }}">
            {{ $tab }}
        </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse($orders as $order)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-md transition-shadow duration-300">

            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <div class="flex items-center gap-2">
                    <i class="ph-fill ph-storefront text-violet-500 text-lg"></i>
                    <span class="font-black text-slate-800 text-sm uppercase tracking-wider">
                        {{ $order->items->first()->product_data['business_unit_name'] ?? 'Unit Usaha' }}
                    </span>
                </div>
                
                <div class="text-[10px] font-black px-3 py-1.5 rounded-lg tracking-widest uppercase border 
                    {{ $order->status === 'Selesai' ? 'bg-emerald-50 text-emerald-600 border-emerald-200' : 
                       ($order->status === 'Dibatalkan' ? 'bg-rose-50 text-rose-600 border-rose-200' : 
                       ($order->status === 'Belum Bayar' ? 'bg-amber-50 text-amber-600 border-amber-200' : 'bg-sky-50 text-sky-600 border-sky-200')) }}">
                    {{ $order->status }}
                </div>
            </div>

            <a href="{{ route('orders.show', $order->id) }}" class="block p-4 space-y-6 hover:bg-violet-50/20 transition-colors">
                @foreach($order->items as $item)
                @php
                    $productData = $item->product_data ?? [];

                    // 1. LOGIKA PENARIKAN GAMBAR MULTI-IMAGE
                    $imagePath = $productData['image_path'] ?? null;
                    if (empty($imagePath) && $item->product) {
                        $primaryImg = $item->product->images()->where('is_primary', true)->first();
                        if ($primaryImg) {
                            $imagePath = $primaryImg->image_path;
                        } else {
                            $firstImg = $item->product->images()->first();
                            $imagePath = $firstImg ? $firstImg->image_path : null;
                        }
                    }

                    // 2. LOGIKA PENARIKAN DATA RESERVASI & CATATAN
                    $resDate = $item->reservation_date ?? ($productData['reservation_date'] ?? null);
                    $resTime = $item->reservation_time ?? ($productData['reservation_time'] ?? null);
                    $itemNote = $item->note ?? ($productData['note'] ?? null);
                    $isService = isset($item->product) ? $item->product->is_service : false;
                    
                    // 3. AMBIL HARGA (Prioritaskan harga dari tabel order_items, fallback ke JSON)
                    $finalPrice = $item->price ?? ($productData['price'] ?? 0);
                @endphp

                <div class="flex gap-4 items-start">

                    <div class="w-20 h-20 bg-slate-100 rounded-xl overflow-hidden shrink-0 border border-slate-200 relative shadow-sm">
                        @if($isService)
                        <div class="absolute top-0 left-0 bg-amber-500 text-white text-[8px] font-black px-1.5 py-0.5 rounded-br-lg z-10 uppercase tracking-widest shadow-sm">Jasa</div>
                        @endif

                        @if(!empty($imagePath))
                        <img src="{{ Storage::url($imagePath) }}" class="w-full h-full object-cover">
                        @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($productData['name'] ?? 'Produk') }}&color=4c1d95&background=ede9fe" class="w-full h-full object-cover">
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <h4 class="font-bold text-slate-800 text-sm line-clamp-1 mb-1">{{ $productData['name'] ?? 'Produk Tidak Diketahui' }}</h4>

                        @if(!empty($productData['variation_name']))
                        <p class="text-[10px] text-slate-500 mb-1 font-bold uppercase tracking-wider">
                            Varian: <span class="font-black text-slate-700">{{ $productData['variation_name'] }}</span>
                        </p>
                        @endif

                        <p class="text-[11px] text-violet-600 font-black mb-2 uppercase tracking-widest flex items-center gap-1">
                            <i class="ph-bold ph-x"></i> {{ $item->quantity }}
                        </p>

                        @if($resDate || $itemNote)
                        <div class="flex flex-col gap-1.5 mt-2">
                            @if($resDate && $resTime)
                            <div class="flex items-center gap-1.5 bg-amber-50 border border-amber-100 px-2.5 py-1.5 rounded-lg w-fit text-amber-800">
                                <i class="ph-bold ph-calendar-plus text-amber-500 text-xs"></i>
                                <span class="text-[9px] font-black tracking-widest uppercase">
                                    {{ \Carbon\Carbon::parse($resDate)->translatedFormat('d M Y') }} | {{ \Carbon\Carbon::parse($resTime)->format('H:i') }} WITA
                                </span>
                            </div>
                            @endif

                            @if($itemNote)
                            <div class="flex items-start gap-1.5 bg-slate-50 border border-slate-100 px-2.5 py-1.5 rounded-lg w-fit text-slate-600">
                                <i class="ph-bold ph-pencil-simple text-slate-400 mt-0.5 text-xs"></i>
                                <span class="text-[10px] font-medium italic line-clamp-2">"{{ $itemNote }}"</span>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>

                    <div class="text-right shrink-0">
                        <p class="text-sm font-black text-slate-800">Rp {{ number_format($finalPrice, 0, ',', '.') }}</p>
                    </div>
                </div>
                @endforeach
            </a>

            <div class="p-5 border-t border-slate-100 bg-white">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    
                    <div class="text-xs text-slate-400 font-medium flex items-center gap-2">
                        <i class="ph-fill ph-receipt text-slate-300 text-lg"></i>
                        <div>
                            No. Pesanan<br>
                            <span class="text-slate-700 font-black uppercase tracking-wider">{{ $order->invoice_number }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row items-end md:items-center gap-4 md:gap-6 w-full md:w-auto justify-end">
                        <div class="text-right">
                            <span class="text-[10px] uppercase tracking-widest font-bold text-slate-400">Total Pesanan</span>
                            <span class="block font-black text-violet-700 text-lg md:text-xl tracking-tight">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                        </div>

                        @if($order->status === 'Belum Bayar')
                        <a href="{{ route('orders.show', $order->id) }}" class="w-full md:w-auto px-8 py-3 bg-violet-600 text-white font-black rounded-xl text-xs uppercase tracking-widest shadow-lg shadow-violet-200 hover:bg-violet-700 transition-all text-center flex items-center justify-center gap-2 animate-pulse">
                            <i class="ph-bold ph-credit-card text-base"></i> Bayar Sekarang
                        </a>
                        @elseif($order->status === 'Selesai')
                        <a href="{{ route('orders.show', $order->id) }}" class="w-full md:w-auto px-6 py-2.5 bg-white border-2 border-slate-200 text-slate-700 font-black rounded-xl text-xs uppercase tracking-widest hover:border-violet-300 hover:text-violet-700 hover:bg-violet-50 transition-all text-center">
                            Beli Lagi
                        </a>
                        @else
                        <a href="{{ route('orders.show', $order->id) }}" class="w-full md:w-auto px-6 py-2.5 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl text-xs uppercase tracking-widest hover:bg-slate-50 transition-all text-center">
                            Detail Pesanan
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        
        <div class="py-20 text-center bg-white rounded-[2rem] border border-slate-100 shadow-sm">
            <div class="w-24 h-24 bg-violet-50 rounded-full flex items-center justify-center mx-auto mb-5 border-2 border-dashed border-violet-200">
                <i class="ph-fill ph-receipt text-5xl text-violet-300"></i>
            </div>
            <h3 class="text-xl font-black text-violet-950 mb-1">Belum Ada Pesanan</h3>
            <p class="text-slate-500 text-sm mt-1 max-w-sm mx-auto">Riwayat pesanan Anda yang berhasil di-checkout akan muncul di sini.</p>
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 mt-6 px-8 py-3.5 bg-violet-600 text-white font-black uppercase tracking-widest text-xs rounded-xl shadow-lg shadow-violet-200 hover:bg-violet-700 transition-all">
                <i class="ph-bold ph-shopping-cart-simple text-lg"></i> Mulai Belanja
            </a>
        </div>
        @endforelse

        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection