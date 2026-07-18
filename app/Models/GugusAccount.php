<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class GugusAccount extends Model
{
    use HasFactory;

    // UPDATE: Sesuaikan dengan kolom database terbaru
    protected $fillable = ['name', 'cash_balance', 'digital_balance', 'debt_balance'];

    public function transactions()
    {
        return $this->hasMany(GugusTransaction::class);
    }

    /**
     * Mencatat Pemasukan Induk (Contoh: Pengembalian dana, suntikan dana, pinjaman)
     */
    public function addIncome($amount, $description, $walletType = 'cash', $referenceType = null, $referenceId = null, $userId = null, $fundingType = 'modal')
    {
        // Definisikan target kolom berdasarkan dompet
        $targetColumn = $walletType === 'digital' ? 'digital_balance' : 'cash_balance';

        return DB::transaction(function () use ($amount, $description, $walletType, $referenceType, $referenceId, $userId, $fundingType, $targetColumn) {

            // 1. Tambah saldo kas atau digital
            $this->increment($targetColumn, $amount);

            // 2. Jika jenis pendanaan adalah pinjaman, tambah beban hutang
            if ($fundingType === 'pinjaman') {
                $this->increment('debt_balance', $amount);
            }

            // 3. Catat ke transaksi log
            return $this->transactions()->create([
                'type' => 'income',
                'wallet_type' => $walletType,
                'funding_type' => $fundingType, // <-- Simpan jenis pendanaan
                'amount' => $amount,
                'description' => $description,
                'balance_after' => $this->{$targetColumn},
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'created_by' => $userId,
            ]);
        });
    }

    /**
     * Mencatat Pengeluaran Kas Induk (Cash / Digital)
     */
    public function addExpense($amount, $description, $walletType = 'cash', $referenceType = null, $referenceId = null, $userId = null)
    {
        $targetColumn = $walletType === 'digital' ? 'digital_balance' : 'cash_balance';

        if ($this->{$targetColumn} < $amount) {
            throw new \Exception("Saldo {$walletType} Kas Induk tidak mencukupi.");
        }

        return DB::transaction(function () use ($amount, $description, $walletType, $referenceType, $referenceId, $userId, $targetColumn) {

            // 1. Kurangi saldo
            $this->decrement($targetColumn, $amount);

            $type = ($referenceType === 'repayment_to_induk') ? 'repayment_to_induk' : 'expense';

            // 2. Catat log pengeluaran
            return $this->transactions()->create([
                'type' => $type,
                'wallet_type' => $walletType,
                'amount' => $amount,
                'description' => $description,
                'balance_after' => $this->{$targetColumn},
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'created_by' => $userId,
            ]);
        });
    }
}
