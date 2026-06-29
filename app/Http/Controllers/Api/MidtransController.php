<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    //
    public function callback(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('Midtrans Callback Menerima Data: ', $request->all());

        $serverKey = env('MIDTRANS_SERVER_KEY');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed !== $request->signature_key) {
            \Illuminate\Support\Facades\Log::error('Keamanan Bobol: Signature Key Midtrans Tidak Valid!', ['order_id' => $request->order_id]);
            return response()->json(['message' => 'Invalid signature key'], 403);
        }

        // TAMBAHKAN with('items') agar kita bisa mengakses detail produk untuk restore stock / sold count
        $order = \App\Models\Order::with('items')->where('invoice_number', $request->order_id)->first();

        if (!$order) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        // SIMPAN PAYLOAD TERENKRIPSI KE DATABASE TERPISAH
        try {
            \App\Models\PaymentLog::create([
                'invoice_number' => $request->order_id,
                'transaction_id' => $request->transaction_id,
                'payload_encrypted' => \Illuminate\Support\Facades\Crypt::encryptString(json_encode($request->all())),
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal menyimpan Payment Log: ' . $e->getMessage());
        }

        // CEGAH PROSES GANDA
        if (in_array($order->status, ['Dikemas', 'Dikirim', 'Selesai'])) {
            return response()->json(['message' => 'Pesanan sudah diproses sebelumnya'], 200);
        }

        $tagihanMidtrans = (int) $request->gross_amount;
        $tagihanDatabase = (int) $order->grand_total;

        if ($tagihanMidtrans !== $tagihanDatabase) {
            \Illuminate\Support\Facades\Log::error('Fraud Detected: Nominal pembayaran tidak sesuai tagihan!', [
                'invoice' => $order->invoice_number,
                'dibayar' => $tagihanMidtrans,
                'seharusnya' => $tagihanDatabase
            ]);
            return response()->json(['message' => 'Fraud Detected: Nominal pembayaran tidak cocok'], 403);
        }

        // PROSES STATUS PEMBAYARAN
        $transactionStatus = $request->transaction_status;
        $type = $request->payment_type;
        $fraudStatus = $request->fraud_status;

        // Tentukan Status Sukses (Kasir Offline langsung Selesai, Online E-commerce masuk Dikemas)
        $successStatus = ($order->sales_channel === 'offline') ? 'Selesai' : 'Dikemas';

        // BUNGKUS DENGAN DB::TRANSACTION AGAR PENCATATAN SALDO DAN STATUS AMAN
        \Illuminate\Support\Facades\DB::beginTransaction();

        try {
            if ($transactionStatus == 'capture') {
                if ($type == 'credit_card') {
                    if ($fraudStatus == 'challenge') {
                        $order->update([
                            'status' => 'Pending',
                            'payment_status' => 'challenge'
                        ]);
                    } else {
                        $this->processSuccessfulPayment($order, $successStatus);
                    }
                }
            } elseif ($transactionStatus == 'settlement') {

                $this->processSuccessfulPayment($order, $successStatus);
            } elseif ($transactionStatus == 'pending') {
                $order->update([
                    'status' => 'Pending',
                    'payment_status' => 'belum bayar'
                ]);
            } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                $order->update([
                    'status' => 'Dibatalkan',
                    'payment_status' => 'gagal',
                    'canceled_at' => now(),
                ]);

                // ========================================================
                // KEMBALIKAN STOK JIKA PESANAN EXPIRED / DIBATALKAN
                // ========================================================
                foreach ($order->items as $item) {
                    \App\Models\Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                    if ($item->product_variation_id) {
                        \App\Models\ProductVariation::where('id', $item->product_variation_id)->increment('stock', $item->quantity);
                    }
                }
            }

            \Illuminate\Support\Facades\DB::commit();
            \Illuminate\Support\Facades\Log::info('Status Pesanan ' . $order->invoice_number . ' berhasil diupdate menjadi: ' . $order->status);

            return response()->json(['message' => 'Notifikasi berhasil diproses'], 200);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Sistem Gagal Memproses Transaksi Webhook: ' . $e->getMessage());
            return response()->json(['message' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Fungsi Helper Khusus Pembayaran Sukses
     * Mencegah kode duplikat di block `capture` dan `settlement`
     */
    private function processSuccessfulPayment($order, $successStatus)
    {
        // 1. Update Status Pesanan
        $order->update([
            'status' => $successStatus,
            'payment_status' => 'sudah bayar',
            'paid_at' => now(),
        ]);

        // 2. Tambah Jumlah Terjual (Sold Count) pada Produk
        foreach ($order->items as $item) {
            \App\Models\Product::where('id', $item->product_id)->increment('sold_count', $item->quantity);
        }

        // ============================================================
        // 3. PENCATATAN SALDO DIGITAL KAS UNIT & KAS INDUK PUSAT
        // ============================================================
        $unit = \App\Models\BusinessUnit::find($order->business_unit_id);

        if ($unit) {
            // A. Unit Usaha mencatat Piutang / Uang Digital
            $unit->addIncome(
                $order->grand_total,
                'Penjualan (DIGITAL) INV: ' . $order->invoice_number,
                'digital',
                'order',
                $order->id
            );

            // B. Gugus Pusat menerima uang aslinya ke Rekening Bank
            $gugus = \App\Models\GugusAccount::firstOrCreate(
                ['id' => 1],
                ['name' => 'Kas Induk Gugus Pengelola Usaha FTK', 'cash_balance' => 0, 'digital_balance' => 0]
            );

            $gugus->addIncome(
                $order->grand_total,
                'Pemasukan Gateway (Unit: ' . $unit->name . ') INV: ' . $order->invoice_number,
                'digital',
                'order',
                $order->id
            );
        }
    }
}
