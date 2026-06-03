@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('operator.units.orders.index', $unit->id) }}" class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:text-violet-600 hover:border-violet-200 transition-all shadow-sm">
                <i class="ph-bold ph-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-xl font-black text-slate-800">Detail Pesanan</h1>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ $order->invoice_number }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-[10px] font-black px-4 py-2 rounded-xl tracking-widest uppercase border 
                {{ $order->status === 'Dikemas' ? 'bg-amber-50 text-amber-600 border-amber-200' : 
                   ($order->status === 'Selesai' ? 'bg-emerald-50 text-emerald-600 border-emerald-200' : 
                   ($order->status === 'Dibatalkan' ? 'bg-rose-50 text-rose-600 border-rose-200' : 
                   'bg-slate-50 text-slate-600 border-slate-200')) }}">
                Status: {{ $order->status }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-50 flex items-center justify-between">
                    <h3 class="font-black text-slate-800 flex items-center gap-2">
                        <i class="ph-fill ph-package text-violet-600"></i> Barang Harus Disiapkan
                    </h3>
                    <span class="text-[10px] font-bold text-slate-400 uppercase">{{ $orderItems->count() }} Item</span>
                </div>
                <div class="p-6">
                    <div class="space-y-6">
                        @foreach($orderItems as $item)
                        <div class="flex gap-4">
                            <div class="w-20 h-20 bg-slate-50 rounded-2xl border border-slate-100 overflow-hidden shrink-0">
                                <img src="{{ $item->product_data['image_path'] ? Storage::url($item->product_data['image_path']) : 'https://ui-avatars.com/api/?name='.urlencode($item->product_data['name']) }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-slate-800 text-sm leading-tight">{{ $item->product_data['name'] }}</h4>
                                <p class="text-[10px] text-slate-400 font-bold uppercase mt-1">Variasi: <span class="text-slate-600">{{ $item->product_data['variation_name'] ?? 'Default' }}</span></p>
                                
                                @if(isset($item->reservation_date))
                                <div class="mt-2 flex items-center gap-2 bg-amber-50 text-amber-700 px-2 py-1 rounded-md w-fit text-[9px] font-black uppercase">
                                    <i class="ph-bold ph-calendar"></i> {{ \Carbon\Carbon::parse($item->reservation_date)->format('d M Y') }} | {{ $item->reservation_time }}
                                </div>
                                @endif

                                @if($item->note)
                                <p class="mt-2 text-xs text-slate-500 italic bg-slate-50 p-2 rounded-lg border border-slate-100">
                                    "{{ $item->note }}"
                                </p>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-slate-400 font-bold">x{{ $item->quantity }}</p>
                                <p class="font-black text-slate-800 text-sm mt-1">Rp{{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="bg-slate-900 rounded-3xl p-6 text-slate-400">
                <div class="flex items-center gap-2 mb-4">
                    <i class="ph-bold ph-shield-check text-emerald-400"></i>
                    <h3 class="text-xs font-black uppercase tracking-widest text-white">Data Verifikasi Midtrans</h3>
                </div>
                <div class="grid grid-cols-2 gap-4 text-[10px] font-medium">
                    <div>
                        <p class="text-slate-500 uppercase tracking-tighter">Metode Pembayaran</p>
                        <p class="text-slate-200">{{ $order->payment_method }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500 uppercase tracking-tighter">Waktu Pelunasan</p>
                        <p class="text-slate-200">{{ $order->paid_at ? $order->paid_at->format('d M Y H:i') : 'Belum Lunas' }}</p>
                    </div>
                </div>
            </div>

        </div>

        <div class="space-y-6">
            
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                <h3 class="font-black text-slate-800 flex items-center gap-2 mb-4 text-sm">
                    <i class="ph-fill ph-user-circle text-violet-600"></i> Informasi Pengiriman
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-slate-50 border border-slate-100 flex items-center justify-center font-bold text-slate-600">
                            {{ substr($order->user->name ?? 'U', 0, 1) }}
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-800">{{ $order->user->name ?? 'User' }}</p>
                            <p class="text-xs text-slate-400">{{ $order->user->email ?? '-' }}</p>
                        </div>
                    </div>

                    @if($order->address)
                    <div class="bg-violet-50/50 border border-violet-100 p-4 rounded-2xl">
                        <p class="text-xs font-black text-violet-800 uppercase tracking-widest mb-2">Alamat Tujuan</p>
                        <p class="text-sm font-bold text-slate-700 leading-tight">{{ $order->address->receiver_name }}</p>
                        <p class="text-xs text-slate-500 mt-1">{{ $order->address->phone_number }}</p>
                        <p class="text-xs text-slate-600 mt-3 leading-relaxed">
                            {{ $order->address->full_address }}, {{ $order->address->district }}, {{ $order->address->city }}, {{ $order->address->postal_code }}
                        </p>
                    </div>
                    @else
                    <div class="bg-amber-50 border border-amber-100 p-4 rounded-2xl">
                        <p class="text-xs font-bold text-amber-800 italic">Pesanan Jasa/Layanan - Tanpa Pengiriman Fisik.</p>
                    </div>
                    @endif
                </div>
            </div>

            @if($order->status !== 'Selesai')
            <div class="bg-white rounded-3xl shadow-lg border-2 border-violet-100 overflow-hidden">
                <div class="p-6 bg-violet-600 text-white">
                    <h3 class="font-black text-sm uppercase tracking-widest flex items-center gap-2">
                        <i class="ph-bold ph-pencil-line"></i> Update Status
                    </h3>
                </div>
                <div class="p-6">
                    <form action="{{ route('operator.units.orders.status', [$unit->id, $order->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="space-y-4">
                            <div>
                                <label class="text-[10px] font-black uppercase text-slate-400 block mb-2">Pilih Tahapan Selanjutnya</label>
                                <select name="status" class="w-full bg-slate-50 border-slate-200 rounded-xl text-sm py-2 px-3  font-bold focus:ring-violet-500 focus:border-violet-500">
                                    <option value="Dikirim" {{ $order->status == 'Dikirim' ? 'selected' : '' }}>Kirim Sekarang</option>
                                    <option value="Selesai" {{ $order->status == 'Selesai' ? 'selected' : '' }}disabled>Tandai Selesai</option>
                                    <option value="Dibatalkan" {{ $order->status == 'Dibatalkan' ? 'selected' : '' }}>Batalkan Pesanan</option>
                                </select>
                            </div>

                            <div x-data="{ isShipping: {{ $order->status == 'Dikirim' ? 'true' : 'false' }} }" 
                                 x-init="$watch('status', value => isShipping = (value === 'Dikirim'))">
                                <label class="text-[10px] font-black uppercase text-slate-400 block mb-2">Nomor Resi / Info Pengiriman</label>
                                <input type="text" name="tracking_number" placeholder="Contoh: JNE1234567..." 
                                       class="w-full bg-slate-50 border-slate-200 rounded-sm py-1 px-2 text-sm font-medium focus:ring-violet-500 focus:border-violet-500">
                            </div>

                            <button type="submit" class="w-full py-4 bg-violet-600 text-white font-black rounded-sm shadow-lg shadow-violet-200 hover:bg-violet-700 hover:-translate-y-0.5 transition-all uppercase tracking-widest text-xs">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection