@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-8" x-data="materialRequestManager()">

        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-6">
            <div>
                <div class="flex items-center text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">
                    <a href="#" class="hover:text-violet-600 transition-colors">Gugus Pengelola Usaha FTK</a>
                    <i class="ph-bold ph-caret-right mx-2 text-[8px]"></i>
                    <span class="text-violet-600">Belanja Bahan</span>
                </div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Riwayat Logistik & Bahan</h1>
                <p class="text-xs font-bold text-slate-500 mt-1 uppercase tracking-wider">Pantau dan kelola pengajuan
                    pengadaan bahan baku unit usaha.</p>
            </div>

            <a href="{{ route('operator.material-requests.create', $unit->id) }}"
                class="inline-flex items-center justify-center px-6 py-3.5 bg-violet-900 text-white text-sm uppercase tracking-widest font-black rounded-2xl shadow-xl shadow-violet-200/50 hover:bg-violet-950 transform hover:-translate-y-1 transition-all">
                <i class="ph-bold ph-plus-circle text-lg mr-2"></i> Buat Pengajuan
            </a>
        </div>

        @if (session('success'))
            <div
                class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-xs font-bold uppercase tracking-wider flex items-center shadow-sm">
                <i class="ph-fill ph-check-circle text-lg mr-3"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm shadow-slate-200/50 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-50/50 border-b border-slate-100 text-slate-400 text-[10px] uppercase tracking-[0.2em] font-black">
                            <th class="px-6 py-5">Kode & Tanggal</th>
                            <th class="px-6 py-5">Unit Usaha Target</th>
                            <th class="px-6 py-5">Alokasi Logistik</th>
                            <th class="px-6 py-5">Total Anggaran</th>
                            <th class="px-6 py-5">Status Pengajuan</th>
                            <th class="px-6 py-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-50">
                        @forelse($requests as $request)
                            <tr class="hover:bg-violet-50/30 transition-colors group">

                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div
                                            class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center border border-slate-100 text-slate-400 group-hover:bg-violet-100 group-hover:text-violet-600 transition-colors">
                                            <i class="ph-bold ph-receipt text-lg"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-black text-slate-800 text-sm leading-tight mb-1">
                                                REQ-{{ str_pad($request->id, 8, '0', STR_PAD_LEFT) }}
                                            </h3>
                                            <p class="text-[10px] font-bold text-slate-400 font-mono">
                                                {{ $request->created_at->format('d M Y · H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-black text-slate-700 text-xs uppercase tracking-wider">
                                        {{ $request->businessUnit->name ?? 'Unit Tidak Terdeteksi' }}
                                    </div>
                                    <div class="text-[10px] font-bold text-slate-400 mt-0.5 uppercase tracking-tight">
                                        Pengaju: {{ $request->creator->name ?? 'Operator' }}
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-black text-slate-800 text-xs flex items-center">
                                        <i class="ph-bold ph-package mr-1.5 text-slate-400"></i>
                                        {{ $request->items->count() }} Jenis Material
                                    </div>
                                    <p class="text-[10px] font-bold text-slate-400 mt-1 max-w-xs truncate">
                                        {{ $request->items->pluck('item_name')->implode(', ') }}
                                    </p>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-black text-violet-950 text-base tracking-tight">
                                        Rp {{ number_format($request->items->sum('total_price'), 0, ',', '.') }}
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    @if ($request->status === 'pending')
                                        <span
                                            class="inline-flex items-center px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-amber-50 border border-amber-200 text-amber-700 shadow-sm">
                                            <i class="ph-fill ph-clock mr-1.5 text-xs"></i> Menunggu
                                        </span>
                                    @elseif($request->status === 'draft')
                                        <span
                                            class="inline-flex items-center px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-red-50 border border-red-200 text-red-700 shadow-sm">
                                            <i class="ph-fill ph-check-circle mr-1.5 text-xs"></i> Draft
                                        </span>
                                    @elseif($request->status === 'approved')
                                        <span
                                            class="inline-flex items-center px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-emerald-50 border border-emerald-200 text-emerald-700 shadow-sm">
                                            <i class="ph-fill ph-check-circle mr-1.5 text-xs"></i> Disetujui
                                        </span>
                                    @elseif($request->status === 'rejected')
                                        <span
                                            class="inline-flex items-center px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-rose-50 border border-rose-200 text-rose-700 shadow-sm">
                                            <i class="ph-fill ph-x-circle mr-1.5 text-xs"></i> Ditolak
                                        </span>
                                    @endif

                                    @if ($request->notes)
                                        <p class="text-[10px] font-bold text-rose-500 mt-1 max-w-xs italic">
                                            * Keterangan: "{{ Str::limit($request->notes, 40) }}"
                                        </p>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('operator.material-requests.show', [$unit->id, $request->id]) }}"
                                            class="w-9 h-9 inline-flex items-center justify-center rounded-xl bg-violet-50 border border-violet-100 text-violet-600 hover:bg-violet-600 hover:text-white hover:shadow-md hover:shadow-violet-200 transition-all"
                                            title="Lihat Rincian Item">
                                            <i class="ph-bold ph-eye text-base"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-20 text-center">
                                    <div
                                        class="w-24 h-24 mx-auto bg-violet-50/50 rounded-full flex items-center justify-center mb-5 border-2 border-dashed border-violet-100">
                                        <i class="ph-fill ph-shopping-cart text-5xl text-violet-200"></i>
                                    </div>
                                    <h3 class="text-xl font-black text-slate-800 mb-2 tracking-tight">Belum Ada Pengajuan
                                    </h3>
                                    <p class="text-slate-500 font-medium text-sm max-w-sm mx-auto mb-6">Anda belum
                                        mendaftarkan dokumen permintaan belanja bahan baku komersial ke rektorat/gugus.</p>
                                    <a href="{{ route('operator.material-requests.create', $unit->id) }}"
                                        class="inline-flex items-center justify-center px-6 py-3 bg-white border border-violet-200 text-violet-700 text-xs font-black uppercase tracking-widest rounded-xl shadow-sm hover:bg-violet-50 transition-colors">
                                        <i class="ph-bold ph-plus mr-2"></i> Ajukan Sekarang
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="toast.show" x-cloak x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-4"
            class="fixed bottom-8 right-8 flex items-center p-4 bg-violet-950 text-white rounded-2xl shadow-2xl shadow-violet-900/20 z-50 border border-violet-800">
            <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center mr-3">
                <i class="ph-fill ph-check-circle text-lg"></i>
            </div>
            <span class="font-bold text-sm tracking-wide" x-text="toast.message"></span>
        </div>

    </div>
@endsection

@section('scripts')
    <style>
        /* Mencegah UI Alpine berkedip saat pertama kali dimuat */
        [x-cloak] {
            display: none !important;
        }
    </style>

    <script>
        function materialRequestManager() {
            return {
                toast: {
                    show: false,
                    message: ''
                },
                init() {
                    // Skrip tambahan jika Anda membutuhkan penanganan websocket/realtime status update di masa mendatang
                }
            }
        }

        // Tambahkan fungsi ini ke dalam script Alpine Anda
        function formatCurrency(value) {
            if (!value) return '';
            // Hapus semua karakter non-angka
            let numberString = value.toString().replace(/[^,\d]/g, '').toString();
            // Format ke IDR
            let split = numberString.split(',');
            let sisa = split[0].length % 3;
            let rupiah = split[0].substr(0, sisa);
            let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            return rupiah;
        }
    </script>
@endsection
