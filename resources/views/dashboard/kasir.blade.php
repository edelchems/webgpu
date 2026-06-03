@extends('layouts.app')

@section('content')
    <div class="p-6 md:p-12 bg-slate-50 min-h-screen flex flex-col items-center">

        <div class="text-center mb-10 w-full max-w-4xl">
            <div
                class="w-20 h-20 bg-indigo-100 text-indigo-500 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                <i class="ph-bold ph-user-circle text-4xl"></i>
            </div>
            <h1 class="text-3xl md:text-4xl font-black text-slate-800 tracking-tight">Selamat Datang,
                {{ auth()->user()->name }}!</h1>
            <p class="text-slate-500 font-bold mt-2 uppercase tracking-widest text-sm">Silakan pilih unit usaha untuk memulai
                shift Anda hari ini.</p>
        </div>

        <div class="w-full max-w-5xl mb-12">
            <h3 class="font-black text-slate-700 mb-4 flex items-center gap-2 text-lg">
                <i class="ph-fill ph-storefront text-indigo-500"></i> Buka Layar Kasir (POS)
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @foreach ($units as $unit)
                    <a href="{{ route('pos.index', ['unit' => $unit->id]) }}"
                        class="group bg-white p-6 rounded-[2rem] border-2 border-slate-100 hover:border-amber-400 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden flex flex-col items-center text-center">

                        <div
                            class="absolute -right-8 -top-8 w-32 h-32 bg-amber-50 rounded-full group-hover:scale-150 transition-all duration-700 -z-10">
                        </div>

                        <div
                            class="w-16 h-16 bg-amber-100 text-amber-500 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-amber-500 group-hover:text-white transition-all shadow-sm">
                            <i class="ph-bold ph-calculator text-3xl"></i>
                        </div>

                        <h4 class="font-black text-slate-800 text-lg mb-1 group-hover:text-amber-600 transition-colors">
                            {{ $unit->name }}</h4>
                        <p
                            class="text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center justify-center gap-1">
                            Masuk POS <i class="ph-bold ph-arrow-right"></i>
                        </p>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="mb-8 border-t-2 border-slate-50 flex justify-end w-full max-w-5xl">
            <a href="{{ route('kasir.transactions', ['unit_id' => $activeUnit->id]) }}"
                class="px-6 py-3 bg-white border-2 border-indigo-100 text-indigo-600 font-black rounded-xl hover:bg-indigo-50 hover:border-indigo-200 transition-all flex items-center gap-2 shadow-sm">
                <i class="ph-bold ph-list-numbers text-lg"></i> Lihat Detail Riwayat Penjualan
            </a>
        </div>

        <div class="w-full max-w-5xl bg-white rounded-[2rem] p-8 border-2 border-indigo-50 shadow-sm relative">
            <div
                class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8 pb-6 border-b-2 border-slate-50">
                <div>
                    <h3 class="font-black text-slate-800 text-xl flex items-center gap-2">
                        <i class="ph-fill ph-wallet text-emerald-500"></i> Ringkasan Setoran Anda Hari Ini
                    </h3>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Hanya menampilkan transaksi
                        yang Anda tangani</p>
                </div>

                <select onchange="window.location.href = '?unit_id=' + this.value"
                    class="bg-slate-50 border-2 border-slate-100 rounded-xl px-4 py-2 font-bold text-sm text-slate-700 outline-none cursor-pointer hover:border-indigo-200 transition-all">
                    @foreach ($units as $unit)
                        <option value="{{ $unit->id }}" {{ $activeUnit->id == $unit->id ? 'selected' : '' }}>
                            Data: {{ $unit->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-indigo-50 p-6 rounded-3xl flex items-center gap-5">
                    <div
                        class="w-14 h-14 bg-indigo-500 text-white rounded-2xl flex items-center justify-center shrink-0 shadow-md shadow-indigo-200">
                        <i class="ph-bold ph-receipt text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-1">Total Melayani</p>
                        <h3 class="text-3xl font-black text-indigo-950">{{ $transaksiKasirHariIni }} <span
                                class="text-sm text-indigo-400 font-bold">Pelanggan</span></h3>
                    </div>
                </div>

                <div class="bg-emerald-50 p-6 rounded-3xl flex items-center gap-5">
                    <div
                        class="w-14 h-14 bg-emerald-500 text-white rounded-2xl flex items-center justify-center shrink-0 shadow-md shadow-emerald-200">
                        <i class="ph-bold ph-money text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-emerald-500 uppercase tracking-widest mb-1">Uang Tunai di Laci
                        </p>
                        <h3 class="text-3xl font-black text-emerald-950">Rp
                            {{ number_format($setoranHariIni, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
