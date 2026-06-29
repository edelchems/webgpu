<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class GugusAccount extends Model
{
    //
    use HasFactory;

    protected $fillable = ['name', 'balance'];

    public function transactions()
    {
        return $this->hasMany(GugusTransaction::class);
    }

    /**
     * Mencatat Pemasukan Induk (Contoh: Pengembalian dana dari unit usaha, atau suntikan dana rektorat)
     */
    public function addIncome($amount, $description, $walletType = 'cash', $referenceType = null, $referenceId = null, $userId = null)
    {
        // Definisikan target kolom berdasarkan dompet
        $targetColumn = $walletType === 'digital' ? 'digital_balance' : 'cash_balance';

        return DB::transaction(function () use ($amount, $description, $walletType, $referenceType, $referenceId, $userId, $targetColumn) {

            $this->increment($targetColumn, $amount);

            return $this->transactions()->create([
                'type' => 'income',
                'wallet_type' => $walletType, // Menyimpan jenis uang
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

            $this->decrement($targetColumn, $amount);

            $type = ($referenceType === 'repayment_to_induk') ? 'repayment_to_induk' : 'expense';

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
