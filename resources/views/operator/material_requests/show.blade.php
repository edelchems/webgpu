@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-8">

        <div
            class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-6 print:hidden">
            <div>
                <div class="flex items-center text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">
                    <a href="{{ route('operator.material-requests.index', $materialRequest->business_unit_id) }}"
                        class="hover:text-violet-600 transition-colors">Belanja Bahan</a>
                    <i class="ph-bold ph-caret-right mx-2 text-[8px]"></i>
                    <span class="text-violet-600">Detail Pengajuan</span>
                </div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Dokumen Pengajuan</h1>
                <p class="text-xs font-bold text-slate-500 mt-1 uppercase tracking-wider">Nomor Referensi: <span
                        class="text-violet-700">REQ-{{ str_pad($materialRequest->id, 5, '0', STR_PAD_LEFT) }}</span></p>
            </div>

            <div class="flex space-x-3">
                <button onclick="window.print()"
                    class="inline-flex items-center justify-center px-5 py-3.5 bg-slate-100 text-slate-700 text-sm uppercase tracking-widest font-black rounded-2xl shadow-sm hover:bg-slate-200 transition-all hidden md:inline-flex">
                    <i class="ph-bold ph-printer text-lg mr-2"></i> Cetak Dokumen
                </button>
                <a href="{{ route('operator.material-requests.index', $materialRequest->business_unit_id) }}"
                    class="inline-flex items-center justify-center px-6 py-3.5 bg-white border border-slate-200 text-slate-600 text-sm uppercase tracking-widest font-black rounded-2xl shadow-sm hover:bg-slate-50 transition-all">
                    <i class="ph-bold ph-arrow-left text-lg mr-2"></i> Kembali
                </a>
            </div>
        </div>

        <div class="print:hidden">
            @if ($materialRequest->status === 'pending')
                <div class="mb-6 p-5 bg-amber-50 border border-amber-200 rounded-[1.5rem] shadow-sm flex items-start">
                    <div
                        class="w-10 h-10 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center flex-shrink-0 mr-4">
                        <i class="ph-fill ph-clock text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-amber-800 uppercase tracking-widest mb-1">Status: Menunggu
                            Persetujuan</h3>
                        <p class="text-xs font-medium text-amber-700">Pengajuan ini sedang dalam antrean dan menunggu proses
                            validasi oleh Ketua Gugus Pengelola Usaha FTK.</p>
                    </div>
                </div>
            @elseif($materialRequest->status === 'approved')
                <div class="mb-6 p-5 bg-emerald-50 border border-emerald-200 rounded-[1.5rem] shadow-sm flex items-start">
                    <div
                        class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0 mr-4">
                        <i class="ph-fill ph-check-circle text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-emerald-800 uppercase tracking-widest mb-1">Status: Disetujui
                        </h3>
                        <p class="text-xs font-medium text-emerald-700">Pengajuan telah disetujui. Silakan lanjutkan proses
                            pencairan dana atau pembelian material.</p>
                    </div>
                </div>
            @elseif($materialRequest->status === 'rejected')
                <div class="mb-6 p-5 bg-rose-50 border border-rose-200 rounded-[1.5rem] shadow-sm flex items-start">
                    <div
                        class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0 mr-4">
                        <i class="ph-fill ph-x-circle text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-rose-800 uppercase tracking-widest mb-1">Status: Ditolak /
                            Direvisi</h3>
                        <p class="text-xs font-medium text-rose-700">Pengajuan ini tidak disetujui. Perhatikan catatan untuk
                            instruksi lebih lanjut.</p>
                    </div>
                </div>
            @endif
        </div>

        <div id="printable-area"
            class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden print:rounded-none print:border-none print:shadow-none">

            <div class="hidden print:block text-center border-b-2 border-slate-800 pb-4 mb-6 pt-4 px-8">
                <h2 class="text-xl font-black uppercase tracking-widest text-slate-900 mb-1">Gugus Pengelola Usaha FTK
                    Undiksha</h2>
                <p class="text-sm font-bold text-slate-600 uppercase tracking-widest">Formulir Pengajuan Belanja Bahan &
                    Logistik</p>
                <p class="text-xs font-semibold text-slate-500 mt-2">Nomor Dokumen:
                    REQ-{{ str_pad($materialRequest->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>

            <div class="p-6 md:p-8 border-b border-slate-100 bg-slate-50/50 print:bg-white print:border-b-0 print:pb-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <span
                            class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 print:text-slate-500">Unit
                            Usaha (Target)</span>
                        <span
                            class="text-sm font-black text-slate-800 uppercase">{{ $materialRequest->businessUnit->name }}</span>
                    </div>
                    <div>
                        <span
                            class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 print:text-slate-500">Tanggal
                            Diajukan</span>
                        <span
                            class="text-sm font-black text-slate-800 uppercase">{{ $materialRequest->created_at->format('d M Y - H:i') }}
                            WITA</span>
                    </div>
                    <div>
                        <span
                            class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 print:text-slate-500">Diajukan
                            Oleh</span>
                        <span
                            class="text-sm font-black text-slate-800 uppercase">{{ $materialRequest->creator->name ?? 'Operator' }}</span>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto print:overflow-visible">
                <table class="w-full text-left border-collapse print:border print:border-slate-300">
                    <thead>
                        <tr
                            class="bg-white border-b border-slate-100 text-slate-400 text-[10px] uppercase tracking-[0.2em] font-black print:bg-slate-100 print:text-slate-700 print:border-b-2 print:border-slate-800">
                            <th class="px-6 py-4 print:py-2 print:border-r print:border-slate-300">No</th>
                            <th class="px-6 py-4 print:py-2 print:border-r print:border-slate-300">Deskripsi Barang</th>
                            <th class="px-6 py-4 text-center print:py-2 print:border-r print:border-slate-300">Qty</th>
                            <th class="px-6 py-4 text-right print:py-2 print:border-r print:border-slate-300">Harga Satuan
                            </th>
                            <th class="px-6 py-4 text-right print:py-2">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-50 print:divide-slate-300">
                        @foreach ($materialRequest->items as $index => $item)
                            <tr class="hover:bg-slate-50/50 transition-colors print:hover:bg-white">
                                <td
                                    class="px-6 py-4 text-slate-400 font-black print:text-slate-800 print:py-2 print:border-r print:border-slate-300">
                                    {{ $index + 1 }}</td>
                                <td class="px-6 py-4 print:py-2 print:border-r print:border-slate-300">
                                    <div class="font-black text-slate-800 mb-0.5">{{ $item->item_name }}</div>
                                    <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">
                                        {{ $item->specification ?? 'Tanpa Spesifikasi Khusus' }}</div>

                                    @if ($item->reference_link)
                                        <a href="{{ $item->reference_link }}" target="_blank"
                                            class="inline-flex items-center mt-2 text-[10px] font-bold text-violet-600 hover:text-violet-800 bg-violet-50 px-2 py-1 rounded-md transition-colors print:hidden">
                                            <i class="ph-bold ph-link mr-1.5"></i> Lihat Referensi Toko
                                        </a>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center print:py-2 print:border-r print:border-slate-300">
                                    <span class="font-black text-slate-800">{{ $item->qty }}</span>
                                    <span
                                        class="text-[10px] font-bold text-slate-400 uppercase ml-1 print:text-slate-800">{{ $item->unit }}</span>
                                </td>
                                <td
                                    class="px-6 py-4 text-right font-semibold text-slate-600 print:py-2 print:text-slate-800 print:border-r print:border-slate-300">
                                    Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right font-black text-violet-900 print:py-2 print:text-slate-900">
                                    Rp {{ number_format($item->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div
                class="bg-violet-900 p-6 md:p-8 flex flex-col md:flex-row justify-end items-center gap-4 text-white print:bg-white print:text-slate-900 print:border-t-2 print:border-slate-800 print:p-4">
                <span class="text-xs font-black uppercase tracking-[0.2em] text-violet-300 print:text-slate-600">Total
                    Anggaran Diajukan :</span>
                <span class="text-3xl font-black tracking-tight print:text-xl">Rp
                    {{ number_format($materialRequest->items->sum('total_price'), 0, ',', '.') }}</span>
            </div>

            <div class="hidden print:flex justify-between items-end mt-16 px-10">
                <div class="text-center">
                    <p class="text-xs font-bold uppercase tracking-widest text-slate-600 mb-20">Ketua Gugus Pengelola Usaha
                    </p>
                    <p class="font-black text-slate-800 border-b border-slate-400 pb-1 uppercase">Edi Elisa, S.Pd., M.Pd.
                    </p>
                </div>
                <div class="text-center">
                    <p class="text-xs font-bold uppercase tracking-widest text-slate-600 mb-20">Operator / Pemohon</p>
                    <p class="font-black text-slate-800 border-b border-slate-400 pb-1 uppercase">
                        {{ $materialRequest->creator->name ?? '.....................................' }}</p>
                </div>
            </div>

        </div>
    </div>

    <style>
        @media print {

            /* 1. Sembunyikan semua elemen di layar secara default */
            body * {
                visibility: hidden;
            }

            /* 2. Tampilkan HANYA area yang dibungkus ID printable-area */
            #printable-area,
            #printable-area * {
                visibility: visible;
            }

            /* 3. Posisikan area cetak ke ujung kiri atas kertas agar tidak ada ruang kosong dari layout web */
            #printable-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            /* 4. Paksa warna background dan garis tabel agar tetap tajam di kertas */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
@endsection
