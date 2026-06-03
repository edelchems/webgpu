<?php

namespace App\Services;

class PaymentService
{
    /**
     * Memetakan nama metode pembayaran dari database (lokal)
     * menjadi kode 'enabled_payments' yang dikenali oleh Midtrans.
     *
     * @param string $methodName Nama metode pembayaran (contoh: "QRIS", "Transfer BCA")
     * @return array Array berisi kode metode pembayaran Midtrans
     */
    public static function getMidtransEnabledPayments(string $methodName): array
    {
        if (empty($methodName)) {
            return [];
        }

        $methodName = strtolower($methodName);

        if (str_contains($methodName, 'qris')) {
            // Jika Anda ingin langsung menembak QRIS, Gopay, atau Shopeepay
            return ['qris', 'gopay', 'shopeepay'];
        }

        if (str_contains($methodName, 'bca')) {
            return ['bca_va'];
        }

        if (str_contains($methodName, 'bni')) {
            return ['bni_va'];
        }

        if (str_contains($methodName, 'bri')) {
            return ['bri_va'];
        }

        if (str_contains($methodName, 'mandiri')) {
            return ['echannel']; // Kode echannel adalah untuk Mandiri Bill
        }

        if (str_contains($methodName, 'permata')) {
            return ['permata_va'];
        }

        if (str_contains($methodName, 'transfer') || str_contains($methodName, 'virtual account') || str_contains($methodName, 'va')) {
            return ['bank_transfer', 'echannel'];
        }

        if (str_contains($methodName, 'alfamart') || str_contains($methodName, 'indomaret')) {
            return ['cstore'];
        }

        if (str_contains($methodName, 'kartu kredit') || str_contains($methodName, 'credit card')) {
            return ['credit_card'];
        }

        // Jika tidak ada yang cocok, kembalikan array kosong
        // (Midtrans akan menampilkan semua metode yang tersedia)
        return [];
    }
}
