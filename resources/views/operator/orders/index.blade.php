@extends('layouts.app') @section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Manajemen Pesanan</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola pesanan masuk untuk <span class="font-bold text-violet-600">{{ $unit->name }}</span></p>
        </div>
    </div>

    <div class="flex items-center bg-white shadow-sm rounded-xl mb-6 overflow-x-auto scrollbar-hide border border-slate-100 p-1">
        @php
        $tabs = ['Semua', 'Belum Bayar', 'Dikemas', 'Dikirim', 'Selesai', 'Dibatalkan'];
        @endphp
        @foreach($tabs as $tab)
        <a href="{{ route('operator.units.orders.index', [$unit->id, 'status' => $tab]) }}" 
           class="flex-1 min-w-[120px] text-center py-3 text-sm font-bold transition-all rounded-lg {{ ($status ?? 'Semua') === $tab ? 'bg-violet-50 text-violet-700 shadow-sm' : 'text-slate-500 hover:text-violet-600 hover:bg-slate-50' }}">
            {{ $tab }}
        </a>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-[10px] uppercase tracking-widest text-slate-400 font-black">
                        <th class="p-5">Pelanggan & Invoice</th>
                        <th class="p-5 text-center">Tanggal</th>
                        <th class="p-5 text-right">Total Tagihan</th>
                        <th class="p-5 text-center">Status</th>
                        <th class="p-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="p-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-violet-100 text-violet-700 flex items-center justify-center font-black text-sm shrink-0">
                                    {{ substr($order->user->name ?? 'U', 0, 2) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 text-sm">{{ $order->user->name ?? 'Pengguna Dihapus' }}</p>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-0.5">{{ $order->invoice_number }}</p>
                                </div>
                            </div>
                        </td>
                        
                        <td class="p-5 text-center">
                            <p class="text-xs font-bold text-slate-700">{{ $order->created_at->format('d M Y') }}</p>
                            <p class="text-[10px] text-slate-400">{{ $order->created_at->format('H:i') }} WITA</p>
                        </td>

                        <td class="p-5 text-right">
                            <p class="text-sm font-black text-violet-700">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</p>
                            <p class="text-[10px] font-bold text-slate-400 mt-0.5">{{ $order->payment_method }}</p>
                        </td>

                        <td class="p-5 text-center">
                            <span class="text-[10px] font-black px-3 py-1.5 rounded-lg tracking-widest uppercase border 
                                {{ $order->status === 'Dikemas' ? 'bg-amber-50 text-amber-600 border-amber-200 animate-pulse' : 
                                   ($order->status === 'Selesai' ? 'bg-emerald-50 text-emerald-600 border-emerald-200' : 
                                   ($order->status === 'Dibatalkan' ? 'bg-rose-50 text-rose-600 border-rose-200' : 
                                   'bg-slate-50 text-slate-600 border-slate-200')) }}">
                                {{ $order->status }}
                            </span>
                        </td>

                        <td class="p-5 text-center">
                            <a href="{{ route('operator.units.orders.show', [$unit->id, $order->id]) }}" class="inline-flex items-center justify-center w-8 h-8 bg-white border border-slate-200 rounded-lg text-slate-600 hover:text-violet-600 hover:border-violet-300 hover:bg-violet-50 transition-all shadow-sm">
                                <i class="ph-bold ph-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-16 text-center">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3 border-2 border-dashed border-slate-200">
                                <i class="ph-fill ph-package text-3xl text-slate-300"></i>
                            </div>
                            <h3 class="text-sm font-black text-slate-700">Tidak ada pesanan</h3>
                            <p class="text-xs text-slate-400 mt-1">Belum ada data pesanan pada status ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>
@endsection