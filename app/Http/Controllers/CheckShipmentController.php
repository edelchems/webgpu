<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\Shipment;
use App\Models\Transaction;
// FIX 1: Gunakan model BusinessUnit yang benar
use App\Models\BusinessUnit; 

class CheckShipmentController extends Controller
{
    /**
     * 1. Cek Ongkir Dinamis (Multi-Vendor)
     */
    public function checkRates(Request $request)
    {
        // Validasi input dari frontend
        $request->validate([
            // FIX 2: Ubah target tabel validasi ke 'business_units'
            'unit_usaha_id' => 'required|exists:business_units,id', 
            'destination_latitude' => 'required',
            'destination_longitude' => 'required',
            'weight' => 'required|numeric' // Berat total keranjang
        ]);

        // FIX 3: Gunakan model BusinessUnit untuk mencari data
        // AMBIL TITIK ASAL (ORIGIN) SECARA DINAMIS DARI UNIT USAHA
        $unitUsaha = BusinessUnit::findOrFail($request->unit_usaha_id);

        // Pastikan Unit Usaha sudah melengkapi kordinat gudang/tokonya
        if (!$unitUsaha->latitude || !$unitUsaha->longitude) {
            return response()->json([
                'success' => false,
                'message' => 'Alamat Unit Usaha belum dilengkapi kordinat lokasi.'
            ], 400);
        }

        // AMBIL TITIK TUJUAN (DESTINATION) DARI PEMBELI
        $destLat = $request->destination_latitude;
        $destLng = $request->destination_longitude;

        // Request ke Biteship API
        $response = Http::withHeaders([
            'Authorization' => env('BITESHIP_API_KEY'),
            'Content-Type'  => 'application/json'
        ])->post(env('BITESHIP_BASE_URL') . '/rates/couriers', [
            'origin_latitude' => $unitUsaha->latitude,       // Dinamis dari penjual
            'origin_longitude' => $unitUsaha->longitude,     // Dinamis dari penjual
            'destination_latitude' => $destLat,              // Dinamis dari pembeli
            'destination_longitude' => $destLng,             // Dinamis dari pembeli
            'couriers' => 'grab,gojek,jne,jnt,sicepat',      // Kurir yang aktif di sistem
            'items' => [
                [
                    'name' => 'Pesanan dari ' . $unitUsaha->name,
                    'description' => 'Transaksi VioletStore',
                    'value' => $request->total_price ?? 0,
                    'weight' => $request->weight,
                    'quantity' => 1
                ]
            ]
        ]);

        if ($response->successful()) {
            return response()->json([
                'success' => true,
                'rates' => $response->json('pricing')
                
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal terhubung ke server logistik.',
            'biteship_status' => $response->status(),
            'biteship_error' => $response->json()
        ], 500);
    }

    /**
     * 2. Simpan Data Pengiriman ke Database (Setelah Checkout)
     */
    public function storeShipment(Request $request)
    {
        // Validasi data checkout
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'courier_name' => 'required|string',
            'courier_service' => 'required|string',
            'shipping_cost' => 'required|numeric',
            'recipient_name' => 'required|string',
            'recipient_phone' => 'required|string',
            'recipient_address' => 'required|string',
            'destination_latitude' => 'required',
            'destination_longitude' => 'required',
        ]);

        DB::beginTransaction();
        try {
            // 1. Update total pembayaran di transaksi utama (Harga Barang + Ongkir)
            $transaction = Transaction::findOrFail($request->transaction_id);
            $transaction->total_amount = $transaction->subtotal + $request->shipping_cost;
            $transaction->save();

            // 2. Simpan record pengiriman ke tabel shipments
            $shipment = Shipment::create([
                'transaction_id' => $transaction->id,
                'courier_name' => $request->courier_name,
                'courier_service' => $request->courier_service,
                'shipping_cost' => $request->shipping_cost,
                'status' => 'pending', // Menunggu penjual (unit usaha) menyiapkan barang
                'recipient_name' => $request->recipient_name,
                'recipient_phone' => $request->recipient_phone,
                'recipient_address' => $request->recipient_address,
                'destination_latitude' => $request->destination_latitude,
                'destination_longitude' => $request->destination_longitude,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pesanan dan pengiriman berhasil dibuat.',
                'shipment_id' => $shipment->id
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan pesanan: ' . $e->getMessage()
            ], 500);
        }
    }
}