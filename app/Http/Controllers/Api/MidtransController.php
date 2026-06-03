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

        $order = \App\Models\Order::where('invoice_number', $request->order_id)->first();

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

        // PROSES STATUS PEMBAYARAN DAN TIMESTAMPS
        $transactionStatus = $request->transaction_status;
        $type = $request->payment_type;
        $fraudStatus = $request->fraud_status;

        if ($transactionStatus == 'capture') {
            if ($type == 'credit_card') {
                if ($fraudStatus == 'challenge') {
                    $order->update(['status' => 'Belum Bayar']);
                } else {
                    $order->update([
                        'status' => 'Dikemas',
                        'paid_at' => now(),
                    ]);
                }
            }
        } elseif ($transactionStatus == 'settlement') {
            $order->update([
                'status' => 'Dikemas',
                'paid_at' => now(),
            ]);
        } elseif ($transactionStatus == 'pending') {
            $order->update(['status' => 'Belum Bayar']);
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
            $order->update([
                'status' => 'Dibatalkan',
                'canceled_at' => now(),
            ]);
        }

        \Illuminate\Support\Facades\Log::info('Status Pesanan ' . $order->invoice_number . ' berhasil diupdate menjadi: ' . $order->status);

        return response()->json(['message' => 'Notifikasi berhasil diproses'], 200);
    }
}
