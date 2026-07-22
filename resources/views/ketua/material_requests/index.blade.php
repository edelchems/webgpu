@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-8">

        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-6">
            <div>
                <div class="flex items-center text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">
                    <span class="text-violet-600">Gugus Pengelola Usaha FTK</span>
                    <i class="ph-bold ph-caret-right mx-2 text-[8px]"></i>
                    <span>Otorisasi Pimpinan</span>
                </div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Validasi Pengajuan Belanja</h1>
                <p class="text-xs font-bold text-slate-500 mt-1 uppercase tracking-wider">Tinjau dan setujui pencairan dana
                    untuk logistik unit usaha.</p>
            </div>
        </div>

        @if (session('success'))
            <div
                class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-xs font-bold uppercase tracking-wider flex items-center shadow-sm">
                <i class="ph-fill ph-check-circle text-lg mr-3"></i>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div
                class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-xs font-bold uppercase tracking-wider flex items-center shadow-sm">
                <i class="ph-fill ph-warning-circle text-lg mr-3"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm shadow-slate-200/50 overflow-hidden">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                <h3 class="font-black text-slate-800 tracking-tight">Daftar Dokumen Masuk</h3>
                <span
                    class="text-[10px] font-bold text-amber-600 uppercase tracking-widest bg-amber-100 px-3 py-1 rounded-md">
                    {{ $requests->where('status', 'pending')->count() }} Menunggu Validasi
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-white border-b border-slate-100 text-slate-400 text-[10px] uppercase tracking-[0.2em] font-black">
                            <th class="px-6 py-5">Kode & Tanggal</th>
                            <th class="px-6 py-5">Unit Usaha (Pengaju)</th>
                            <th class="px-6 py-5">Nominal Pencairan</th>
                            <th class="px-6 py-5 text-center">Status</th>
                            <th class="px-6 py-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-50">
                        @forelse($requests as $req)
                            <tr
                                class="transition-colors group {{ $req->status === 'pending' ? 'bg-amber-50/30 hover:bg-amber-50/70' : 'hover:bg-slate-50/50' }}">

                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div
                                            class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 border 
                                    {{ $req->status === 'pending' ? 'bg-amber-100 border-amber-200 text-amber-600' : 'bg-slate-50 border-slate-100 text-slate-400' }}">
                                            <i class="ph-bold ph-file-text text-lg"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-black text-slate-800 text-sm leading-tight mb-1">
                                                REQ-{{ str_pad($req->id, 5, '0', STR_PAD_LEFT) }}
                                            </h3>
                                            <p class="text-[10px] font-bold text-slate-400 font-mono">
                                                {{ $req->created_at->format('d M Y · H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-black text-slate-700 text-xs uppercase tracking-wider">
                                        {{ $req->businessUnit->name ?? 'Unit Terhapus' }}
                                    </div>
                                    <div
                                        class="text-[10px] font-bold text-slate-400 mt-0.5 uppercase tracking-tight flex items-center">
                                        <i class="ph-fill ph-user-circle mr-1"></i> {{ $req->creator->name ?? 'Operator' }}
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-black text-violet-950 text-sm tracking-tight">
                                        Rp {{ number_format($req->items->sum('total_price'), 0, ',', '.') }}
                                    </div>
                                    <div class="text-[10px] font-bold text-slate-400 mt-0.5 uppercase tracking-widest">
                                        {{ $req->items->count() }} Jenis Barang
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    @if ($req->status === 'pending')
                                        <span
                                            class="inline-flex items-center px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-amber-100 text-amber-700 shadow-sm animate-pulse">
                                            <i class="ph-fill ph-clock mr-1.5 text-xs"></i> Perlu Review
                                        </span>
                                    @elseif($req->status === 'approved')
                                        <span
                                            class="inline-flex items-center px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-emerald-50 border border-emerald-100 text-emerald-600">
                                            <i class="ph-fill ph-check-circle mr-1.5 text-xs"></i> Disetujui
                                        </span>
                                    @elseif($req->status === 'draft')
                                        <span
                                            class="inline-flex items-center px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-orange-50 border border-orange-100 text-orange-600">
                                            <i class="ph-fill ph-clipboard mr-1.5 text-xs"></i> Draft
                                        </span>
                                    @elseif($req->status === 'rejected')
                                        <span
                                            class="inline-flex items-center px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-rose-50 border border-rose-100 text-rose-600">
                                            <i class="ph-fill ph-x-circle mr-1.5 text-xs"></i> Ditolak
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('ketua.material-requests.show', $req->id) }}"
                                        class="inline-flex items-center justify-center px-4 py-2 text-xs font-black uppercase tracking-widest rounded-xl transition-all shadow-sm
                                {{ $req->status === 'pending'
                                    ? 'bg-violet-600 text-white hover:bg-violet-700 shadow-violet-200'
                                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-violet-600' }}">
                                        @if ($req->status === 'pending')
                                            Tinjau & Validasi <i class="ph-bold ph-arrow-right ml-2"></i>
                                        @else
                                            Lihat Detail <i class="ph-bold ph-eye ml-2 text-sm"></i>
                                        @endif
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-20 text-center">
                                    <div
                                        class="w-24 h-24 mx-auto bg-slate-50 rounded-full flex items-center justify-center mb-5 border-2 border-dashed border-slate-200">
                                        <i class="ph-fill ph-folder-open text-5xl text-slate-300"></i>
                                    </div>
                                    <h3 class="text-xl font-black text-slate-800 mb-2 tracking-tight">Tidak Ada Pengajuan
                                    </h3>
                                    <p class="text-slate-500 font-medium text-sm max-w-sm mx-auto mb-6">Belum ada dokumen
                                        permintaan pencairan dana belanja bahan baku dari unit usaha saat ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
