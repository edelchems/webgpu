@extends('layouts.app')

@section('content')
    <div class="p-6 md:p-8 bg-slate-50 min-h-screen">

        <div class="mb-8 flex items-center justify-between">
            <div>
                <a href="{{ route('dashboard.kasir') }}"
                    class="text-indigo-500 font-bold text-sm flex items-center gap-1 hover:text-indigo-600 mb-2">
                    <i class="ph-bold ph-arrow-left"></i> Kembali ke Dashboard
                </a>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">Riwayat Penjualan Anda</h1>
                <p class="text-sm font-bold text-slate-500 mt-1 uppercase tracking-widest">Daftar transaksi hari ini</p>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-widest border-b border-slate-100">
                            <th class="p-4 font-black">Waktu</th>
                            <th class="p-4 font-black">No. Invoice</th>
                            <th class="p-4 font-black">Pelanggan</th>
                            <th class="p-4 font-black">Metode</th>
                            <th class="p-4 font-black">Status</th>
                            <th class="p-4 font-black text-right">Total Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm font-bold text-slate-600">
                        @forelse($transactions as $trx)
                            <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-all">
                                <td class="p-4">{{ $trx->created_at->format('H:i') }}</td>
                                <td class="p-4 text-indigo-600 font-black">{{ $trx->invoice_number }}</td>
                                <td class="p-4">{{ $trx->order_identity ?? 'Walk-in' }}</td>
                                <td class="p-4 uppercase text-[11px]">{{ $trx->payment_method }}</td>
                                <td class="p-4">
                                    <span
                                        class="px-3 py-1 rounded-lg text-[10px] uppercase font-black {{ $trx->status == 'Selesai' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' }}">
                                        {{ $trx->status }}
                                    </span>
                                </td>
                                <td class="p-4 text-right text-slate-800 font-black">Rp
                                    {{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-slate-400">
                                    <i class="ph-fill ph-receipt text-4xl mb-2"></i>
                                    <p>Belum ada transaksi hari ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
