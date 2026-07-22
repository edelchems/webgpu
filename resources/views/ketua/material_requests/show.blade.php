@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-8">

        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-6">
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Otorisasi Dokumen</h1>
                <p class="text-xs font-bold text-slate-500 mt-1 uppercase tracking-wider">Nomor Referensi: <span
                        class="text-violet-700">REQ-{{ str_pad($materialRequest->id, 5, '0', STR_PAD_LEFT) }}</span></p>
            </div>
            <a href="{{ route('ketua.material-requests.index') }}"
                class="inline-flex items-center justify-center px-6 py-3 bg-white border border-slate-200 text-slate-600 text-xs font-black uppercase tracking-widest rounded-xl shadow-sm hover:bg-slate-50">
                <i class="ph-bold ph-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        @if (session('error'))
            <div
                class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-xs font-bold uppercase tracking-wider flex items-center">
                <i class="ph-fill ph-warning-circle text-lg mr-3"></i> {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm mb-6 overflow-hidden">
            <div class="p-6 bg-slate-50/50 border-b border-slate-100 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Unit
                        Pengaju</span>
                    <span
                        class="text-sm font-black text-slate-800 uppercase">{{ $materialRequest->businessUnit->name }}</span>
                </div>
                <div>
                    <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Dana
                        Dibutuhkan</span>
                    <span class="text-lg font-black text-violet-700">Rp
                        {{ number_format($materialRequest->items->sum('total_price'), 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Status Saat
                        Ini</span>
                    @if ($materialRequest->status === 'pending')
                        <span
                            class="inline-block px-3 py-1 bg-amber-100 text-amber-700 text-xs font-black uppercase tracking-widest rounded-md">Menunggu</span>
                    @elseif($materialRequest->status === 'approved')
                        <span
                            class="inline-block px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-black uppercase tracking-widest rounded-md">Disetujui</span>
                    @elseif($materialRequest->status === 'draft')
                        <span
                            class="inline-block px-3 py-1 bg-orange-100 text-orange-700 text-xs font-black uppercase tracking-widest rounded-md">Draft</span>
                    @else
                        <span
                            class="inline-block px-3 py-1 bg-rose-100 text-rose-700 text-xs font-black uppercase tracking-widest rounded-md">Ditolak</span>
                    @endif
                </div>
            </div>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="bg-white border-b border-slate-100 text-slate-400 text-[10px] uppercase tracking-[0.2em] font-black">
                        <th class="px-6 py-4">Barang & Spesifikasi</th>
                        <th class="px-6 py-4 text-center">Qty</th>
                        <th class="px-6 py-4 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-50">
                    @foreach ($materialRequest->items as $item)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-black text-slate-800">{{ $item->item_name }}</div>
                                <div class="text-[10px] font-bold text-slate-500 uppercase mt-0.5">
                                    {{ $item->specification ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 text-center font-black text-slate-700">{{ $item->qty }}
                                {{ $item->unit }}</td>
                            <td class="px-6 py-4 text-right font-black text-violet-900">Rp
                                {{ number_format($item->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($materialRequest->status === 'pending')
            <div class="bg-slate-800 rounded-[2rem] p-6 shadow-xl relative overflow-hidden text-white">
                <div class="absolute -right-4 -top-4 opacity-5 pointer-events-none">
                    <i class="ph-fill ph-stamp text-[10rem]"></i>
                </div>

                <h3 class="text-lg font-black tracking-tight mb-1">Panel Validasi Pimpinan</h3>
                <p class="text-xs text-slate-400 font-medium mb-6">Persetujuan akan langsung memotong saldo Kas Induk.
                    Tindakan ini tidak dapat dibatalkan.</p>

                <form action="{{ route('ketua.material-requests.approve', $materialRequest->id) }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-[10px] font-black text-slate-300 uppercase tracking-widest mb-2">Catatan /
                            Instruksi (Opsional)</label>
                        <input type="text" name="admin_notes" placeholder="Berikan pesan kepada unit usaha..."
                            class="w-full bg-slate-900/50 border-slate-700 text-white rounded-xl text-sm focus:border-violet-500 focus:ring-violet-500 p-3 placeholder-slate-600">
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <button type="submit" name="action" value="approve"
                            onclick="return confirm('Anda yakin ingin MENYETUJUI dan mencairkan dana ini?')"
                            class="flex-1 py-4 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-black uppercase tracking-widest rounded-xl transition-all shadow-md flex items-center justify-center">
                            <i class="ph-bold ph-check-circle text-lg mr-2"></i> Setujui & Cairkan Dana
                        </button>
                        <button type="submit" name="action" value="reject"
                            onclick="return confirm('Anda yakin ingin MENOLAK pengajuan ini?')"
                            class="flex-1 py-4 bg-rose-500 hover:bg-rose-600 text-white text-xs font-black uppercase tracking-widest rounded-xl transition-all shadow-md flex items-center justify-center">
                            <i class="ph-bold ph-x-circle text-lg mr-2"></i> Tolak Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        @endif

    </div>
@endsection
