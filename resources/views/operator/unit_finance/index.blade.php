@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-8" x-data="{ incomeModal: false, expenseModal: false, repayModal: false }" x-cloak>

        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-6">
            <div>
                <div class="flex items-center text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">
                    <span class="hover:text-violet-600 transition-colors">Unit Usaha Saya</span>
                    <i class="ph-bold ph-caret-right mx-2 text-[8px]"></i>
                    <span class="text-violet-600">{{ $unit->name }}</span>
                </div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Kas & Pembukuan Unit</h1>
                <p class="text-xs font-bold text-slate-500 mt-1 uppercase tracking-wider">Catat penjualan, biaya operasional,
                    dan setoran ke pusat.</p>
            </div>
        </div>

        @if (session('success'))
            <div
                class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-xs font-bold uppercase tracking-wider flex items-center shadow-sm">
                <i class="ph-fill ph-check-circle text-lg mr-3"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div
                class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-xs font-bold uppercase tracking-wider flex items-center shadow-sm">
                <i class="ph-fill ph-warning-circle text-lg mr-3"></i> {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div
                class="bg-violet-900 rounded-2xl p-6 md:p-4 shadow-xl shadow-violet-200/50 flex flex-col justify-center relative overflow-hidden text-white">
                <i
                    class="ph-fill ph-wallet absolute -right-6 -bottom-6 text-[10rem] text-white opacity-10 pointer-events-none"></i>

                <div class="mb-6 relative z-10">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-violet-300 mb-2">Total Aset Keseluruhan
                    </p>
                    <h2 class="text-4xl md:text-5xl font-black tracking-tight text-white">
                        Rp {{ number_format($unit->cash_balance + $unit->digital_balance, 0, ',', '.') }}
                    </h2>
                </div>

                <div class="grid grid-cols-2 gap-4 pt-5 border-t border-violet-700/50 relative z-10">
                    <div>
                        <p class="text-[10px] font-bold text-violet-400 uppercase tracking-widest mb-1 flex items-center">
                            <i class="ph-fill ph-money mr-1.5"></i> Kas Tunai & COD
                        </p>
                        <h3 class="text-xl md:text-2xl font-black tracking-tight">
                            Rp {{ number_format($unit->cash_balance, 0, ',', '.') }}
                        </h3>
                    </div>

                    <div class="border-l border-violet-700/50 pl-4 md:pl-6">
                        <p class="text-[10px] font-bold text-violet-400 uppercase tracking-widest mb-1 flex items-center">
                            <i class="ph-fill ph-credit-card mr-1.5"></i> Digital (Gateway)
                        </p>
                        <h3 class="text-xl md:text-2xl font-black tracking-tight text-emerald-300">
                            Rp {{ number_format($unit->digital_balance, 0, ',', '.') }}
                        </h3>
                    </div>
                </div>
            </div>

            @if ($unit->debt_balance > 0)
                <div
                    class="h-full bg-rose-50 border border-rose-200 rounded-2xl p-5 mb-6 items-center justify-between shadow-sm grid grid-cols-1 md:grid-cols-2 gap-4 flex">
                    <div class="flex">
                        <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mr-4">
                            <i class="ph-bold ph-warning-circle text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-rose-800 text-sm uppercase tracking-widest">Kewajiban Belum Terbayar
                            </h3>
                            <p class="text-xs font-medium text-rose-600 mt-0.5">Unit usaha ini memiliki hutang modal belanja
                                bahan kepada gugus pengelola usaha yang harus segera dilunasi dari hasil penjualan.</p>
                        </div>
                    </div>
                    <div class="text-center">
                        <span class="block text-[10px] font-black text-rose-400 uppercase tracking-widest mb-1">Total</span>
                        <span class="text-2xl font-black text-rose-700 tracking-tight">Rp
                            {{ number_format($unit->debt_balance, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endif
        </div>


        <div
            class="md:col-span-2 bg-white border border-slate-100 rounded-[2rem] p-6 shadow-sm grid grid-cols-1 md:grid-cols-3 gap-4">

            <button @click="incomeModal = true"
                class="flex flex-col items-center justify-center p-4 bg-emerald-50 text-emerald-700 rounded-2xl hover:bg-emerald-100 transition-colors group">
                <div
                    class="w-12 h-12 bg-white rounded-full flex items-center justify-center mb-3 shadow-sm group-hover:scale-110 transition-transform">
                    <i class="ph-bold ph-trend-up text-xl text-emerald-500"></i>
                </div>
                <span class="text-[10px] font-black uppercase tracking-widest text-center">Catat Pemasukan (Melalui Metode
                    Pembayaran Cash/COD)</span>
            </button>

            <button @click="expenseModal = true"
                class="flex flex-col items-center justify-center p-4 bg-amber-50 text-amber-700 rounded-2xl hover:bg-amber-100 transition-colors group">
                <div
                    class="w-12 h-12 bg-white rounded-full flex items-center justify-center mb-3 shadow-sm group-hover:scale-110 transition-transform">
                    <i class="ph-bold ph-trend-down text-xl text-amber-500"></i>
                </div>
                <span class="text-[10px] font-black uppercase tracking-widest text-center">Catat Pengeluaran
                    (Lokal)</span>
            </button>

            <button @click="repayModal = true"
                class="flex flex-col items-center justify-center p-4 bg-slate-800 text-white rounded-2xl hover:bg-slate-900 transition-colors shadow-md group relative overflow-hidden">
                <div
                    class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                    <i class="ph-bold ph-bank text-xl text-white"></i>
                </div>
                <span class="text-[10px] font-black uppercase tracking-widest text-center">Setor ke Kas Induk
                    (Pusat)</span>
            </button>

        </div>

        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm shadow-slate-200/50 overflow-hidden mt-4">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                <h3 class="font-black text-slate-800 tracking-tight">Riwayat Mutasi Unit</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-white border-b border-slate-100 text-slate-400 text-[10px] uppercase tracking-[0.2em] font-black">
                            <th class="px-6 py-4">Waktu</th>
                            <th class="px-6 py-4">Deskripsi Mutasi</th>
                            <th class="px-6 py-4 text-right">Mutasi (Rp)</th>
                            <th class="px-6 py-4 text-right">Saldo (Rp)</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-50">
                        @forelse($transactions as $trx)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800 text-xs">{{ $trx->created_at->format('d M Y') }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">{{ $trx->created_at->format('H:i') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-700 mb-1 flex items-center">
                                        @if ($trx->reference_type === 'repayment_to_induk')
                                            <span class="inline-block w-2 h-2 rounded-full bg-slate-800 mr-2"
                                                title="Setor Pusat"></span>
                                        @elseif($trx->type === 'income')
                                            <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
                                        @else
                                            <span class="inline-block w-2 h-2 rounded-full bg-amber-500 mr-2"></span>
                                        @endif
                                        {{ $trx->description }}
                                    </div>
                                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Oleh:
                                        {{ $trx->updater->name ?? 'Sistem' }}</div>
                                </td>
                                <td class="px-6 py-4 text-right font-black">
                                    @if ($trx->type === 'income')
                                        <span class="text-emerald-600">+
                                            {{ number_format($trx->amount, 0, ',', '.') }}</span>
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
                                <td colspan="4"
                                    class="px-6 py-12 text-center text-slate-400 font-bold uppercase tracking-wider text-xs">
                                    <i class="ph-bold ph-wallet text-3xl block mb-2 text-slate-200"></i>
                                    Belum ada riwayat transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <script>
            function formatCurrencyInput(value) {
                if (!value) return '';
                let val = value.toString().replace(/[^0-9]/g, '');
                return val.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }
        </script>

        <div x-show="incomeModal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm"
            x-transition.opacity>
            <div @click.away="incomeModal = false"
                class="bg-white w-full max-w-md rounded-[2rem] shadow-2xl overflow-hidden transform transition-all"
                x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
                <div class="p-6 bg-emerald-50 flex items-center justify-between">
                    <h3 class="font-black text-emerald-800"><i class="ph-bold ph-trend-up mr-2"></i> Pemasukan Unit</h3>
                    <button @click="incomeModal = false" class="text-emerald-600"><i
                            class="ph-bold ph-x text-xl"></i></button>
                </div>
                <form action="{{ route('operator.finance.income', $unit->id) }}" method="POST" class="p-6"
                    x-data="{ displayAmount: '' }">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Nominal
                            Pemasukan (Rp)</label>
                        <input type="text" x-model="displayAmount"
                            @input="displayAmount = formatCurrencyInput(displayAmount)" required
                            placeholder="Contoh: 1.500.000"
                            class="w-full bg-slate-50 border-slate-200 rounded-xl text-lg font-bold focus:border-emerald-500 focus:ring-emerald-500 p-3">
                        <input type="hidden" name="amount" :value="displayAmount.replace(/\./g, '')">
                    </div>
                    <div class="mb-6">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Sumber
                            Penjualan / Keterangan</label>
                        <input type="text" name="description" required
                            placeholder="Hasil penjualan produk X tanggal 10-15..."
                            class="w-full bg-slate-50 border-slate-200 rounded-xl text-sm focus:border-emerald-500 focus:ring-emerald-500 p-3">
                    </div>
                    <button type="submit"
                        class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-widest rounded-xl transition-all shadow-md">Simpan
                        Pemasukan</button>
                </form>
            </div>
        </div>

        <div x-show="expenseModal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm"
            x-transition.opacity>
            <div @click.away="expenseModal = false"
                class="bg-white w-full max-w-md rounded-[2rem] shadow-2xl overflow-hidden transform transition-all"
                x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
                <div class="p-6 bg-amber-50 flex items-center justify-between">
                    <h3 class="font-black text-amber-800"><i class="ph-bold ph-trend-down mr-2"></i> Pengeluaran
                        Operasional</h3>
                    <button @click="expenseModal = false" class="text-amber-600"><i
                            class="ph-bold ph-x text-xl"></i></button>
                </div>
                <form action="{{ route('operator.finance.expense', $unit->id) }}" method="POST" class="p-6"
                    x-data="{ displayAmount: '' }">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Nominal
                            Keluar (Rp)</label>
                        <input type="text" x-model="displayAmount"
                            @input="displayAmount = formatCurrencyInput(displayAmount)" required
                            placeholder="Contoh: 150.000"
                            class="w-full bg-slate-50 border-slate-200 rounded-xl text-lg font-bold focus:border-amber-500 focus:ring-amber-500 p-3">
                        <input type="hidden" name="amount" :value="displayAmount.replace(/\./g, '')">
                    </div>
                    <div class="mb-6">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Untuk
                            Kebutuhan Apa?</label>
                        <input type="text" name="description" required
                            placeholder="Beli galon air, sapu, plastk packing..."
                            class="w-full bg-slate-50 border-slate-200 rounded-xl text-sm focus:border-amber-500 focus:ring-amber-500 p-3">
                    </div>
                    <button type="submit"
                        class="w-full py-4 bg-amber-500 hover:bg-amber-600 text-white text-xs font-black uppercase tracking-widest rounded-xl transition-all shadow-md">Potong
                        Saldo</button>
                </form>
            </div>
        </div>

        <div x-show="repayModal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm"
            x-transition.opacity>
            <div @click.away="repayModal = false"
                class="bg-white w-full max-w-md rounded-[2rem] shadow-2xl overflow-hidden transform transition-all"
                x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
                <div class="p-6 bg-slate-800 flex items-center justify-between text-white">
                    <h3 class="font-black flex items-center"><i class="ph-bold ph-bank mr-2"></i> Setor Kas ke Pusat</h3>
                    <button @click="repayModal = false" class="text-slate-400 hover:text-white"><i
                            class="ph-bold ph-x text-xl"></i></button>
                </div>
                <form action="{{ route('operator.finance.repay', $unit->id) }}" method="POST" class="p-6"
                    x-data="{ displayAmount: '' }">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Nominal
                            Disetor (Rp)</label>
                        <input type="text" x-model="displayAmount"
                            @input="displayAmount = formatCurrencyInput(displayAmount)" required
                            placeholder="Contoh: 3.000.000"
                            class="w-full bg-slate-50 border-slate-200 rounded-xl text-lg font-bold focus:border-slate-800 focus:ring-slate-800 p-3">
                        <input type="hidden" name="amount" :value="displayAmount.replace(/\./g, '')">
                        <p class="text-[10px] font-bold text-slate-400 mt-2">Saldo maksimal yang bisa disetor: Rp
                            {{ number_format($unit->balance, 0, ',', '.') }}</p>
                    </div>
                    <div class="mb-6">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Periode /
                            Keterangan</label>
                        <input type="text" name="description" required
                            placeholder="Pengembalian modal belanja bulan Juni..."
                            class="w-full bg-slate-50 border-slate-200 rounded-xl text-sm focus:border-slate-800 focus:ring-slate-800 p-3">
                    </div>
                    <button type="submit"
                        onclick="return confirm('Anda yakin ingin menyetorkan dana ini ke Kas Induk Gugus?')"
                        class="w-full py-4 bg-slate-800 hover:bg-slate-900 text-white text-xs font-black uppercase tracking-widest rounded-xl transition-all shadow-md">Transfer
                        ke Pusat</button>
                </form>
            </div>
        </div>

    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
@endsection
