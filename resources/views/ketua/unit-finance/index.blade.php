@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Rekapitulasi Kas Unit Usaha</h1>
                <p class="text-sm text-gray-500">Pantau detail saldo kas, dana mengendap, digital, dan pinjaman dari setiap
                    unit.</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-300 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-indigo-100 text-indigo-900 text-sm">
                            <th class="px-4 py-2 border border-gray-300 font-semibold whitespace-nowrap">Nama Unit Usaha</th>
                            <th class="px-4 py-2 border border-gray-300 font-semibold text-right whitespace-nowrap">Total Kas
                            </th>
                            <th class="px-4 py-2 border border-gray-300 font-semibold text-right whitespace-nowrap">Kas
                                Belum Disetor</th>
                            <th class="px-4 py-2 border border-gray-300 font-semibold text-right whitespace-nowrap">Kas
                                Digital</th>
                            <th class="px-4 py-2 border border-gray-300 font-semibold text-right whitespace-nowrap">Jumlah
                                Pinjaman</th>
                            <th class="px-4 py-2 border border-gray-300 font-semibold text-center whitespace-nowrap">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($units as $unit)
                            <tr class="odd:bg-white even:bg-slate-50 hover:bg-indigo-50 transition">
                                <td class="px-4 py-2 border border-gray-300">
                                    <div class="flex items-center space-x-3">
                                        <div
                                            class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-sm">
                                            {{ substr($unit->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-800">{{ $unit->name }}</p>
                                            <span
                                                class="text-[10px] px-2 py-0.5 bg-green-100 text-green-700 rounded-full">Aktif</span>
                                        </div>
                                    </div>
                                </td>

                                <td
                                    class="px-4 py-2 border border-gray-300 text-sm font-bold text-gray-900 text-right whitespace-nowrap">
                                    Rp
                                    {{ number_format(($unit->cash_balance ?? 0) + ($unit->digital_balance ?? 0), 0, ',', '.') }}
                                </td>

                                <td
                                    class="px-4 py-2 border border-gray-300 text-sm font-medium text-amber-600 text-right whitespace-nowrap">
                                    Rp {{ number_format($unit->cash_balance ?? 0, 0, ',', '.') }}
                                </td>

                                <td
                                    class="px-4 py-2 border border-gray-300 text-sm font-medium text-emerald-600 text-right whitespace-nowrap">
                                    Rp {{ number_format($unit->digital_balance ?? 0, 0, ',', '.') }}
                                </td>

                                <td
                                    class="px-4 py-2 border border-gray-300 text-sm font-medium text-rose-600 text-right whitespace-nowrap">
                                    Rp {{ number_format($unit->debt_balance ?? 0, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-2 border border-gray-300 text-center whitespace-nowrap">
                                    <a href="{{ route('ketua.unit-finance.show', $unit->id) }}"
                                        class="inline-flex items-center justify-center px-3 py-1.5 bg-white border border-gray-300 rounded-md text-xs font-medium text-gray-700 hover:bg-gray-100 hover:text-indigo-600 transition shadow-sm">
                                        <i class="ph ph-list-magnifying-glass mr-1.5 text-lg"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 border border-gray-300 text-center text-gray-500">
                                    Belum ada data unit usaha yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    <tfoot class="bg-gray-200">
                        <tr class="font-bold text-gray-800">
                            <td class="px-4 py-3 border border-gray-300 text-sm text-right uppercase">Total Keseluruhan:
                            </td>
                            <td class="px-4 py-3 border border-gray-300 text-sm text-gray-900 text-right whitespace-nowrap">
                                Rp
                                {{ number_format($units->sum('cash_balance') + $units->sum('digital_balance'), 0, ',', '.') }}
                            </td>
                            <td
                                class="px-4 py-3 border border-gray-300 text-sm text-amber-700 text-right whitespace-nowrap">
                                Rp {{ number_format($units->sum('cash_balance'), 0, ',', '.') }}
                            </td>
                            <td
                                class="px-4 py-3 border border-gray-300 text-sm text-emerald-700 text-right whitespace-nowrap">
                                Rp {{ number_format($units->sum('digital_balance'), 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 border border-gray-300 text-sm text-rose-700 text-right whitespace-nowrap">
                                Rp {{ number_format($units->sum('debt_balance'), 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 border border-gray-300"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
