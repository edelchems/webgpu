@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-8" x-data="{ addModalOpen: false, adjustModalOpen: false }" x-cloak>

        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-6">
            <div>
                <div class="flex items-center text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">
                    <span class="text-violet-600">Gugus Pengelola Usaha FTK</span>
                    <i class="ph-bold ph-caret-right mx-2 text-[8px]"></i>
                    <span>Keuangan Pusat</span>
                </div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Manajemen Kas Induk</h1>
                <p class="text-xs font-bold text-slate-500 mt-1 uppercase tracking-wider">Pusat pendanaan dan riwayat
                    transaksi modal.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-xs font-bold uppercase tracking-wider flex items-center shadow-sm">
                <i class="ph-fill ph-check-circle text-lg mr-3"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-xs font-bold uppercase tracking-wider flex items-center shadow-sm">
                <i class="ph-fill ph-warning-circle text-lg mr-3"></i> {{ session('error') }}
            </div>
        @endif

        {{-- UPDATE: Ubah grid dari 3 kolom menjadi 4 kolom agar memuat Saldo Pinjaman --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            
            {{-- Kartu 1: Kas Induk Tersedia --}}
            <div class="md:col-span-2 bg-violet-900 rounded-[2rem] p-8 shadow-xl shadow-violet-200/50 flex flex-col justify-center relative overflow-hidden">
                <i class="ph-fill ph-wallet absolute -right-10 -bottom-10 text-[12rem] text-white opacity-5"></i>
                <p class="text-xs font-black uppercase tracking-[0.2em] text-violet-300 mb-2">Total Saldo Kas Tersedia</p>
                <h2 class="text-4xl md:text-5xl font-black tracking-tight text-white mb-2">
                    {{-- UPDATE: balance menjadi cash_balance --}}
                    Rp {{ number_format($account->cash_balance, 0, ',', '.') }}
                </h2>
                <p class="text-xs font-medium text-violet-400">Rekening Induk: {{ $account->name }}</p>
            </div>

            {{-- Kartu 2 (BARU): Total Beban Pinjaman --}}
            <div class="md:col-span-1 bg-amber-600 rounded-[2rem] p-6 shadow-xl shadow-amber-200/50 flex flex-col justify-center relative overflow-hidden">
                <i class="ph-fill ph-bank absolute -right-6 -bottom-6 text-[8rem] text-white opacity-10"></i>
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-amber-200 mb-2">Total Pinjaman / Hutang</p>
                <h2 class="text-2xl md:text-3xl font-black tracking-tight text-white mb-1">
                    Rp {{ number_format($account->debt_balance, 0, ',', '.') }}
                </h2>
                <p class="text-[10px] font-medium text-amber-100 mt-2">Kewajiban pengembalian</p>
            </div>

            {{-- Kartu 3: Tombol Aksi --}}
            <div class="md:col-span-1 bg-white border border-slate-100 rounded-[2rem] p-6 shadow-sm flex flex-col justify-center space-y-3">
                <button @click="addModalOpen = true"
                    class="w-full flex items-center justify-between p-4 bg-emerald-50 text-emerald-700 rounded-2xl hover:bg-emerald-100 transition-colors group">
                    <div class="flex items-center text-xs font-black uppercase tracking-widest">
                        <i class="ph-bold ph-plus-circle text-xl mr-3 text-emerald-500 group-hover:scale-110 transition-transform"></i> Pemasukan
                    </div>
                    <i class="ph-bold ph-caret-right text-emerald-300"></i>
                </button>

                <button @click="adjustModalOpen = true"
                    class="w-full flex items-center justify-between p-4 bg-rose-50 text-rose-700 rounded-2xl hover:bg-rose-100 transition-colors group">
                    <div class="flex items-center text-xs font-black uppercase tracking-widest">
                        <i class="ph-bold ph-pencil-simple text-xl mr-3 text-rose-500 group-hover:scale-110 transition-transform"></i> Koreksi
                    </div>
                    <i class="ph-bold ph-caret-right text-rose-300"></i>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm shadow-slate-200/50 overflow-hidden">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                <h3 class="font-black text-slate-800 tracking-tight">System Log: Riwayat Mutasi</h3>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest border border-slate-200 px-3 py-1 rounded-full bg-white">Read Only (Auto-generated)</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white border-b border-slate-100 text-slate-400 text-[10px] uppercase tracking-[0.2em] font-black">
                            <th class="px-6 py-4">Waktu Transaksi</th>
                            <th class="px-6 py-4">Deskripsi Mutasi</th>
                            <th class="px-6 py-4 text-right">Mutasi (Rp)</th>
                            <th class="px-6 py-4 text-right">Kas Akhir (Rp)</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-50">
                        @forelse($transactions as $trx)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800 text-xs">{{ $trx->created_at->format('d M Y') }}</div>
                                    <div class="text-[10px] font-mono text-slate-400 mt-0.5">{{ $trx->created_at->format('H:i:s') }}</div>
                                </td>
                                <td class="px-6 py-4 w-[40%]">
                                    <div class="font-bold text-slate-700 mb-1 flex items-center flex-wrap gap-2">
                                        <div class="flex items-center">
                                            @if ($trx->reference_type === 'balance_adjustment')
                                                <span class="inline-block w-2 h-2 rounded-full bg-rose-500 mr-2" title="Koreksi Manual"></span>
                                            @elseif($trx->type === 'income')
                                                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
                                            @else
                                                <span class="inline-block w-2 h-2 rounded-full bg-amber-500 mr-2"></span>
                                            @endif
                                            {{ $trx->description }}
                                        </div>
                                        
                                        {{-- Tampilkan Label Pinjaman Jika Ada --}}
                                        @if($trx->funding_type === 'pinjaman')
                                            <span class="text-[8px] bg-amber-100 text-amber-700 px-2 py-0.5 rounded border border-amber-200 uppercase font-black tracking-widest">Pinjaman</span>
                                        @endif
                                    </div>
                                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-1">Oleh: {{ $trx->updater->name ?? 'Sistem' }}</div>
                                </td>
                                <td class="px-6 py-4 text-right font-black">
                                    @if ($trx->type === 'income')
                                        <span class="text-emerald-600">+ {{ number_format($trx->amount, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-rose-600">- {{ number_format($trx->amount, 0, ',', '.') }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right font-black text-slate-900">
                                    {{ number_format($trx->balance_after, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400 font-bold uppercase tracking-wider text-xs">
                                    <i class="ph-bold ph-receipt text-3xl block mb-2 text-slate-200"></i>
                                    Belum ada riwayat mutasi kas induk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modal Tambah Pemasukan --}}
        <div x-show="addModalOpen"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm"
            x-transition.opacity>
            <div @click.away="addModalOpen = false"
                class="bg-white w-full max-w-md rounded-[2rem] shadow-2xl overflow-hidden transform transition-all"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
                <div class="p-6 bg-emerald-50 border-b border-emerald-100 flex items-center justify-between">
                    <h3 class="font-black text-emerald-800 text-lg flex items-center"><i class="ph-bold ph-plus-circle mr-2"></i> Tambah Pemasukan</h3>
                    <button @click="addModalOpen = false" class="text-emerald-600 hover:text-emerald-900"><i class="ph-bold ph-x text-xl"></i></button>
                </div>
                <form action="{{ route('ketua.gugus-finance.add') }}" method="POST" class="p-6">
                    @csrf
                    
                    {{-- UPDATE: Tambahan Input Select Funding Type (Modal / Pinjaman) --}}
                    <div class="mb-4">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Jenis Pendanaan</label>
                        <select name="funding_type" required class="w-full bg-slate-50 border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:border-emerald-500 focus:ring-emerald-500 p-3">
                            <option value="modal">Modal Murni / Bebas Pinjaman</option>
                            <option value="pinjaman">Pinjaman (Menambah Kewajiban Hutang)</option>
                        </select>
                    </div>

                    <div class="mb-4" x-data="{
                        displayAmount: '',
                        formatCurrency(value) {
                            if (!value) return '';
                            let val = value.toString().replace(/[^0-9]/g, '');
                            return val.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        }
                    }">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Nominal Dana Masuk (Rp)</label>
                        <input type="text" x-model="displayAmount" @input="displayAmount = formatCurrency(displayAmount)" required placeholder="5.000.000" class="w-full bg-slate-50 border-slate-200 rounded-xl text-lg font-bold focus:border-emerald-500 focus:ring-emerald-500 p-3">
                        <input type="hidden" name="amount" :value="displayAmount.replace(/\./g, '')">
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Sumber / Keterangan</label>
                        <input type="text" name="description" required placeholder="Contoh: Suntikan Dana Rektorat..." class="w-full bg-slate-50 border-slate-200 rounded-xl text-sm focus:border-emerald-500 focus:ring-emerald-500 p-3">
                    </div>
                    
                    <button type="submit" class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-widest rounded-xl transition-all shadow-md">Simpan Pemasukan</button>
                </form>
            </div>
        </div>

        {{-- Modal Koreksi Saldo --}}
        <div x-show="adjustModalOpen"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm"
            x-transition.opacity>
            <div @click.away="adjustModalOpen = false"
                class="bg-white w-full max-w-md rounded-[2rem] shadow-2xl overflow-hidden transform transition-all"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
                <div class="p-6 bg-rose-50 border-b border-rose-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-black text-rose-800 text-lg flex items-center"><i class="ph-bold ph-warning mr-2"></i> Koreksi Saldo Kas</h3>
                        <p class="text-[10px] font-bold text-rose-600 mt-1 uppercase tracking-wider">Warning: Tindakan ini terekam audit.</p>
                    </div>
                    <button @click="adjustModalOpen = false" class="text-rose-600 hover:text-rose-900"><i class="ph-bold ph-x text-xl"></i></button>
                </div>
                <form action="{{ route('ketua.gugus-finance.adjust') }}" method="POST" class="p-6">
                    @csrf
                    <div class="mb-4" x-data="{
                        {{-- UPDATE: balance menjadi cash_balance --}}
                        displayAmount: '{{ number_format($account->cash_balance, 0, ',', '.') }}',
                        formatCurrency(value) {
                            if (!value) return '';
                            let val = value.toString().replace(/[^0-9]/g, '');
                            return val.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        }
                    }">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Saldo Aktual Kas Induk (Rp)</label>
                        <input type="text" x-model="displayAmount" @input="displayAmount = formatCurrency(displayAmount)" class="w-full bg-slate-50 border-rose-200 rounded-xl text-lg font-bold focus:border-rose-500 focus:ring-rose-500 p-3 text-rose-900">
                        <input type="hidden" name="actual_balance" :value="displayAmount.replace(/\./g, '')">
                        <p class="text-xs text-slate-400 mt-2">
                            {{-- UPDATE: balance menjadi cash_balance --}}
                            Saldo kas tercatat saat ini: Rp {{ number_format($account->cash_balance, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="mb-6">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Alasan Penyesuaian Audit</label>
                        <textarea name="reason" required rows="2" placeholder="Jelaskan kenapa saldo kas diubah manual..." class="w-full bg-slate-50 border-slate-200 rounded-xl text-sm focus:border-rose-500 focus:ring-rose-500 p-3"></textarea>
                    </div>
                    <button type="submit" onclick="return confirm('Anda yakin ingin mengubah saldo utama secara paksa? Tindakan ini akan tercatat selamanya di log mutasi.')" class="w-full py-4 bg-rose-600 hover:bg-rose-700 text-white text-xs font-black uppercase tracking-widest rounded-xl transition-all shadow-md">Eksekusi Koreksi Kas</button>
                </form>
            </div>
        </div>

    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('gugusFinance', () => ({
                addModalOpen: false,
                adjustModalOpen: false,
                init() {
                    @if (!auth()->user()->isGugusChairman())
                        alert('Akses ditolak: Anda tidak memiliki izin untuk mengelola keuangan karena status Ketua Anda tidak aktif.');
                        this.addModalOpen = false; 
                        this.adjustModalOpen = false;
                    @endif
                }
            }));
        });
    </script>
@endsection