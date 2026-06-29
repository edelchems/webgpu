@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
                    <a href="{{ route('ketua.unit-finance.index') }}" class="hover:text-indigo-600 font-medium">Arus Kas</a>
                    <span>/</span>
                    <span class="text-gray-800 font-medium">{{ $unit->name }}</span>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Detail Arus Kas: {{ $unit->name }}</h1>
            </div>
            <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4 text-right min-w-[200px]">
                <p class="text-xs text-indigo-600 font-semibold uppercase tracking-wider mb-1">Saldo Kas Saat Ini</p>
                <p class="text-2xl font-bold text-indigo-900">Rp
                    {{ number_format(($unit->cash_balance ?? 0) + ($unit->digital_balance ?? 0), 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-300 mb-6">
            <form action="{{ route('ketua.unit-finance.show', $unit->id) }}" method="GET"
                class="flex flex-wrap items-end gap-4">
                <div class="w-full sm:w-48">
                    <label for="month" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Pilih
                        Bulan</label>
                    <select name="month" id="month"
                        class="w-full text-sm rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Semua Bulan --</option>
                        @foreach ([
            '1' => 'Januari',
            '2' => 'Februari',
            '3' => 'Maret',
            '4' => 'April',
            '5' => 'Mei',
            '6' => 'Juni',
            '7' => 'Juli',
            '8' => 'Agustus',
            '9' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ] as $num => $name)
                            <option value="{{ $num }}" {{ $month == $num ? 'selected' : '' }}>{{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full sm:w-36">
                    <label for="year" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Pilih
                        Tahun</label>
                    <select name="year" id="year"
                        class="w-full text-sm rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach ($yearOptions as $yr)
                            <option value="{{ $yr }}" {{ $year == $yr ? 'selected' : '' }}>{{ $yr }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700 transition shadow-sm flex items-center">
                        <i class="ph ph-funnel mr-1.5 text-base"></i> Filter
                    </button>
                    @if ($month)
                        <a href="{{ route('ketua.unit-finance.show', $unit->id) }}"
                            class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-semibold rounded-md border border-gray-300 hover:bg-gray-200 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-300 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-slate-100 text-gray-700 text-sm">
                            <th class="px-4 py-2 border border-gray-300 font-semibold whitespace-nowrap">Tanggal & Waktu
                            </th>
                            <th class="px-4 py-2 border border-gray-300 font-semibold">Keterangan Riwayat</th>
                            <th class="px-4 py-2 border border-gray-300 font-semibold text-center whitespace-nowrap">Jenis
                            </th>
                            <th class="px-4 py-2 border border-gray-300 font-semibold text-right whitespace-nowrap">Nominal
                                (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                            <tr class="odd:bg-white even:bg-slate-50 hover:bg-indigo-50 transition">
                                <td class="px-4 py-2 border border-gray-300 text-sm text-gray-600 whitespace-nowrap">
                                    {{ $trx->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-2 border border-gray-300 text-sm text-gray-800">
                                    {{ $trx->description }}
                                </td>
                                <td class="px-4 py-2 border border-gray-300 text-center whitespace-nowrap">
                                    @if ($trx->type === 'in' || $trx->type === 'income')
                                        <span
                                            class="px-2 py-0.5 bg-green-100 text-green-700 rounded text-[11px] font-semibold uppercase tracking-wider">Masuk</span>
                                    @else
                                        <span
                                            class="px-2 py-0.5 bg-red-100 text-red-700 rounded text-[11px] font-semibold uppercase tracking-wider">Keluar</span>
                                    @endif
                                </td>
                                <td
                                    class="px-4 py-2 border border-gray-300 text-sm font-bold text-right whitespace-nowrap {{ $trx->type === 'in' || $trx->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $trx->type === 'in' || $trx->type === 'income' ? '+' : '-' }}
                                    {{ number_format($trx->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 border border-gray-300 text-center text-gray-500">
                                    Tidak ditemukan riwayat mutasi kas pada periode bulan/tahun ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($transactions->hasPages())
                <div class="p-4 bg-gray-50 border-t border-gray-300">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
