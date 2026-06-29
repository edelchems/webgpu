<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\BusinessUnit;
use App\Models\GugusAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UnitFinanceController extends Controller
{
    // Menampilkan Dasbor Keuangan Unit
    public function index($unitId)
    {
        $unit = BusinessUnit::findOrFail($unitId);

        // Ambil riwayat mutasi unit
        $transactions = $unit->transactions()->with('updater')->orderBy('created_at', 'desc')->get();

        return view('operator.unit_finance.index', compact('unit', 'transactions'));
    }

    // Mencatat Pemasukan (Contoh: Hasil Penjualan)
    public function storeIncome(Request $request, $unitId)
    {
        $request->validate([
            'amount' => 'required|integer|min:1',
            'description' => 'required|string|max:255',
        ]);

        $unit = BusinessUnit::findOrFail($unitId);

        $unit->addIncome(
            $request->amount,
            'Pemasukan Unit: ' . $request->description,
            'income',
            null,
            Auth::id()
        );

        return back()->with('success', 'Pemasukan berhasil dicatat ke Kas Unit.');
    }

    // Mencatat Pengeluaran Lokal (Contoh: Beli sapu, ATK ringan, dll)
    public function storeExpense(Request $request, $unitId)
    {
        $request->validate([
            'amount' => 'required|integer|min:1',
            'description' => 'required|string|max:255',
        ]);

        $unit = BusinessUnit::findOrFail($unitId);

        if ($unit->cash_balance < $request->amount) {
            return back()->with('error', 'Saldo KAS TUNAI unit tidak mencukupi untuk pengeluaran ini.');
        }

        $unit->addExpense(
            $request->amount,
            'Pengeluaran Operasional: ' . $request->description,
            'cash',
            null,
            null,
            Auth::id()
        );

        return back()->with('success', 'Pengeluaran berhasil dicatat dan saldo telah dipotong.');
    }

    // Alur Setor / Pengembalian Dana ke Kas Induk Pusat
    public function repayInduk(Request $request, $unitId)
    {
        $request->validate([
            'amount' => 'required|integer|min:1',
            'repayment_type' => 'required|in:debt_payment,profit_sharing', // Jenis setoran
            'description' => 'required|string|max:255',
        ]);

        $unit = BusinessUnit::findOrFail($unitId);
        $amount = $request->amount;
        $type = $request->repayment_type;

        if ($unit->balance < $amount) {
            return back()->with('error', 'Saldo unit tidak mencukupi untuk melakukan setoran ini.');
        }

        // Jika niatnya bayar hutang, pastikan nominalnya tidak melebihi total hutang
        if ($type === 'debt_payment' && $amount > $unit->debt_balance) {
            return back()->with('error', 'Nominal bayar hutang (Rp ' . number_format($amount, 0, ',', '.') . ') melebihi total sisa hutang Anda (Rp ' . number_format($unit->debt_balance, 0, ',', '.') . ').');
        }

        try {
            DB::transaction(function () use ($unit, $amount, $type, $request) {
                // 1. Kurangi uang di Kas Unit
                $unit->addExpense(
                    $amount,
                    ($type === 'debt_payment' ? 'Bayar Hutang Belanja: ' : 'Setor Laba: ') . $request->description,
                    'repayment_to_induk',
                    null,
                    Auth::id()
                );

                // 2. Jika ini bayar hutang, potong angka hutangnya
                if ($type === 'debt_payment') {
                    $unit->decrement('debt_balance', $amount);
                }

                // 3. Tambahkan ke Kas Induk
                $gugus = GugusAccount::firstOrCreate(['id' => 1], ['name' => 'Kas Induk Gugus', 'balance' => 0]);
                $gugus->addIncome(
                    $amount,
                    'Setoran dari ' . $unit->name . ' (' . ($type === 'debt_payment' ? 'Pelunasan Hutang' : 'Bagi Hasil') . '): ' . $request->description,
                    'repayment_from_unit',
                    $unit->id,
                    Auth::id()
                );
            });

            return back()->with('success', 'Dana berhasil disetorkan ke Kas Pusat.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses setoran: ' . $e->getMessage());
        }
    }
}
