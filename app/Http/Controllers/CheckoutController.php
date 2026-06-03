<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\PaymentMethod;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    // 1. MENAMPILKAN HALAMAN CHECKOUT
    public function index(Request $request)
    {
        $user = auth()->user();

        // 1. Tangkap item yang dipilih dari URL
        $selectedItems = $request->query('selected_items');

        // 2. Validasi: Jika tidak ada yang dipilih atau array kosong, kembalikan ke keranjang
        if (!$selectedItems || !is_array($selectedItems) || count($selectedItems) === 0) {
            return redirect()->back()->with('error', 'Silakan pilih minimal satu produk untuk di-checkout.');
        }

        // 3. Ambil isi keranjang user (Eager Loading businessUnit untuk cek COD)
        $carts = Cart::where('user_id', $user->id)
            ->whereIn('id', $selectedItems)
            ->with(['product.businessUnit']) // Penting untuk performa pengecekan COD
            ->get();

        if ($carts->isEmpty()) {
            return redirect('/')->with('error', 'Keranjang tidak valid.');
        }

        // --- LOGIKA BARU: CEK KETERSEDIAAN COD ---
        // COD hanya muncul jika SEMUA unit bisnis dalam pesanan mendukung COD
        $isCodAvailable = $carts->every(function ($cart) {
            // Asumsi kolom di tabel unit bisnis adalah 'accept_cod'
            return optional($cart->product->businessUnit)->accept_cod == true;
        });

        // --- LOGIKA BARU: CEK KEBERADAAN PRODUK FISIK ---
        // Jika hanya berisi jasa, alamat pengiriman tidak perlu ditampilkan
        $hasPhysicalProduct = $carts->contains(function ($cart) {
            return !($cart->product->is_service ?? false);
        });

        // AMBIL SEMUA ALAMAT USER
        $addresses = $user->addresses;

        // Cari alamat utama, jika tidak ada, ambil yang pertama kali didaftarkan
        $primaryAddress = $addresses->where('is_primary', true)->first() ?? $addresses->first();


        $subtotal = $carts->sum(function ($cart) {
            return $cart->product_data['price'] * $cart->quantity;
        });

        // 1. AMBIL VARIABEL DARI .ENV
        $shippingDefault = env('SHIPPING_COST_DEFAULT', 1000);
        $adminFeePercent = env('ADMIN_FEE_PERCENTAGE', 5);
        $adminFeeMax = env('ADMIN_FEE_MAX', 5000);
        $ppnPercent = env('PPN_PERCENTAGE', 12);

        // 2. HITUNG ONGKOS KIRIM
        $shippingCost = ($primaryAddress && $hasPhysicalProduct) ? $shippingDefault : 0;

        // 3. HITUNG BIAYA ADMIN APLIKASI (5% dari harga barang, maksimal 5000)
        $calculatedAdminFee = ($subtotal * $adminFeePercent) / 100;
        // Gunakan fungsi min() untuk mengambil angka terkecil (agar tidak tembus dari max 5000)
        $adminFee = min($calculatedAdminFee, $adminFeeMax);

        $grandTotal = $subtotal + $shippingCost;

        $paymentMethods = PaymentMethod::where('is_active', true)->get();

        // 4. Kirim variabel baru ($isCodAvailable & $hasPhysicalProduct) ke view[cite: 1]
        return view('checkout.index', compact(
            'carts',
            'primaryAddress',
            'subtotal',
            'shippingCost',
            'grandTotal',
            'selectedItems',
            'addresses',
            'isCodAvailable',    // Variabel baru
            'hasPhysicalProduct', // Variabel baru
            'paymentMethods',     // Variabel baru
            'adminFee',
            'adminFeePercent',
            'ppnPercent'
        ));
    }



    // 2. MEMPROSES PESANAN

    public function process(Request $request)
    {
        $user = auth()->user();

        // 1. Validasi Input Dasar
        $request->validate([
            'selected_items' => 'required|array',
            'payment_method' => 'required|string',
            'address_id' => 'nullable|exists:addresses,id'
        ]);

        // 2. Tarik Data Keranjang yang Valid (Hanya yang sudah Fix Harganya)
        $carts = \App\Models\Cart::where('user_id', $user->id)
            ->whereIn('id', $request->selected_items)
            ->where('is_confirmed', true) // Perlindungan agar harga rentang tidak tembus
            ->with('product')
            ->get();

        if ($carts->isEmpty()) {
            return redirect()->back()->with('error', 'Item yang dipilih tidak valid atau belum memiliki harga pasti.');
        }

        // --- TAMBAHKAN INI ---
        $businessUnitId = $carts->first()->product->business_unit_id ?? null;
        // ---------------------

        // Cek apakah ada barang fisik (bukan jasa) untuk menentukan ongkir
        $hasPhysicalProduct = $carts->contains(function ($cart) {
            return !($cart->product->is_service ?? false);
        });

        // Hitung Subtotal Harga Barang
        $subtotal = $carts->sum(function ($cart) {
            return $cart->product_data['price'] * $cart->quantity;
        });

        $shippingCost = ($hasPhysicalProduct && $request->address_id) ? env('SHIPPING_COST_DEFAULT', 1000) : 0;

        // Hitung Admin Fee
        $adminFeePercent = env('ADMIN_FEE_PERCENTAGE', 5);
        $adminFeeMax = env('ADMIN_FEE_MAX', 5000);
        $adminFee = min(ceil(($subtotal * $adminFeePercent) / 100), $adminFeeMax);

        // Ambil detail metode pembayaran dari DB
        $paymentMethodDb = \App\Models\PaymentMethod::where('name', $request->payment_method)->first();
        $paymentFee = 0;
        $ppnFee = 0;

        if ($paymentMethodDb && $request->payment_method !== 'COD') {
            $amount = (float) $paymentMethodDb->fee_amount;
            if ($paymentMethodDb->fee_type === 'percent') {
                $paymentFee = ceil(($subtotal + $shippingCost + $adminFee) * ($amount / 100));
            } else {
                $paymentFee = ceil($amount);
            }
            $ppnRate = env('PPN_PERCENTAGE', 12);
            $ppnFee = ceil($paymentFee * ($ppnRate / 100));
        }

        // Total Akhir Wajib Integer untuk Midtrans
        $grandTotal = (int) ceil($subtotal + $adminFee + $shippingCost + $paymentFee + $ppnFee);

        // === PERSIAPAN DATA SNAPSHOT (REKAMAN MATI) ===

        // A. Snapshot Data Pembeli (Device, IP, Identitas)
        $userSnapshot = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'checkout_time' => now()->translatedFormat('l, d F Y H:i:s'),
        ];

        // B. Snapshot Rincian Barang di Keranjang
        $itemsSnapshot = $carts->map(function ($cart) {
            return [
                'product_id' => $cart->product_id,
                'variation_id' => $cart->product_variation_id,
                'quantity' => $cart->quantity,
                'final_price' => $cart->product_data['price'],
                'subtotal' => $cart->product_data['price'] * $cart->quantity,
                'product_data' => $cart->product_data,
                'note' => $cart->note,
                'reservation_date' => $cart->reservation_date,
                'reservation_time' => $cart->reservation_time,
            ];
        })->toArray();

        // MENGGUNAKAN TRANSACTION AGAR AMAN JIKA API MIDTRANS ERROR
        \Illuminate\Support\Facades\DB::beginTransaction();

        try {
            // 3. SIMPAN ORDER KE DATABASE
            $order = \App\Models\Order::create([
                'user_id' => $user->id,

                // --- TAMBAHKAN INI ---
                'business_unit_id' => $businessUnitId,
                'sales_channel' => 'online',
                // ---------------------

                'order_number' => 'ORD-' . time() . '-' . mt_rand(100, 999),
                'address_id' => $request->address_id,
                'payment_method' => $request->payment_method,
                'invoice_number' => 'INV-' . date('Ymd') . '-' . mt_rand(1000, 9999),

                // Rincian Biaya
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'admin_fee' => $adminFee,
                'payment_fee' => $paymentFee,
                'ppn_fee' => $ppnFee,
                'grand_total' => $grandTotal,
                'notes' => $request->notes,
                'status' => 'Belum Bayar',

                // Simpan Snapshot JSON
                'user_snapshot' => $userSnapshot,
                'items_snapshot' => $itemsSnapshot,

            ]);

            // 4. PINDAHKAN KE TABEL ORDER_ITEMS UNTUK RELASI
            foreach ($carts as $cart) {
                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cart->product_id,
                    'product_variation_id' => $cart->product_variation_id,
                    'quantity' => $cart->quantity,
                    'price' => $cart->product_data['price'],
                    'product_data' => $cart->product_data,
                    'note' => $cart->note,
                    'reservation_date' => $cart->reservation_date,
                    'reservation_time' => $cart->reservation_time,
                ]);
            }

            // Hapus barang dari keranjang
            \App\Models\Cart::whereIn('id', $request->selected_items)->delete();

            \Illuminate\Support\Facades\DB::commit();

            // 5. JIKA COD -> LANGSUNG SELESAI
            if ($request->payment_method === 'COD') {
                return redirect()->route('order.success', $order->order_number)
                    ->with('success', 'Pesanan COD berhasil dibuat!');
            }

            // 6. PROSES MIDTRANS
            \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
            \Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            $methodName = strtolower($request->payment_method);
            $enabledPayments = [];

            if (str_contains($methodName, 'qris')) {
                $enabledPayments = ['other_qris'];
            } elseif (str_contains($methodName, 'bca')) {
                $enabledPayments = ['bca_va'];
            } elseif (str_contains($methodName, 'bri')) {
                $enabledPayments = ['bri_va'];
            } elseif (str_contains($methodName, 'bni')) {
                $enabledPayments = ['bni_va'];
            } elseif (str_contains($methodName, 'mandiri')) {
                $enabledPayments = ['echannel'];
            } elseif (str_contains($methodName, 'permata')) {
                $enabledPayments = ['permata_va'];
            } elseif (str_contains($methodName, 'gopay')) {
                $enabledPayments = ['gopay'];
            } elseif (str_contains($methodName, 'shopeepay')) {
                $enabledPayments = ['shopeepay'];
            } elseif (str_contains($methodName, 'kredit') || str_contains($methodName, 'credit')) {
                $enabledPayments = ['credit_card'];
            } else {
                $enabledPayments = ['bank_transfer'];
            }

            $namaUnitUsaha = $carts->pluck('product_data.business_unit_name')->filter()->unique()->implode(', ');
            $namaUnitUsaha = empty($namaUnitUsaha) ? 'Gugus Pengelola Usaha FTK' : $namaUnitUsaha;

            // === 7. PERSIAPAN DATA ITEM UNTUK MIDTRANS ===
            $itemDetails = [];

            // A. Masukkan barang dari keranjang
            foreach ($carts as $cart) {
                $itemDetails[] = [
                    'id' => (string) $cart->product_id,
                    'price' => (int) $cart->product_data['price'],
                    'quantity' => (int) $cart->quantity,
                    // Potong nama agar max 50 karakter (Syarat Wajib Midtrans)
                    'name' => substr($cart->product_data['name'], 0, 50),
                    'merchant_name' => substr($cart->product_data['business_unit_name'] ?? 'Unit Usaha', 0, 50)
                ];
            }

            // B. Masukkan Biaya-biaya sebagai "Item" agar Total Gross pas
            if ($shippingCost > 0) {
                $itemDetails[] = [
                    'id' => 'FEE-SHIP',
                    'price' => (int) $shippingCost,
                    'quantity' => 1,
                    'name' => 'Ongkos Kirim'
                ];
            }
            if ($adminFee > 0) {
                $itemDetails[] = [
                    'id' => 'FEE-ADMIN',
                    'price' => (int) $adminFee,
                    'quantity' => 1,
                    'name' => 'Biaya Admin'
                ];
            }
            if ($paymentFee > 0) {
                $itemDetails[] = [
                    'id' => 'FEE-PAY',
                    'price' => (int) $paymentFee,
                    'quantity' => 1,
                    'name' => 'Biaya Layanan'
                ];
            }
            if ($ppnFee > 0) {
                $itemDetails[] = [
                    'id' => 'FEE-PPN',
                    'price' => (int) $ppnFee,
                    'quantity' => 1,
                    'name' => 'PPN Layanan'
                ];
            }

            // Gabungkan param final
            $params = [
                'transaction_details' => [
                    'order_id' => $order->invoice_number,
                    'gross_amount' => $grandTotal,
                ],
                'item_details' => $itemDetails, // Rincian Barang Muncul di Midtrans
                'customer_details' => [
                    'first_name' => substr($user->name, 0, 50),
                    'email' => $user->email,
                    'phone' => $user->phone ?? '',
                ],
                'custom_field1' => 'Unit: ' . substr($namaUnitUsaha, 0, 255),
                'enabled_payments' => $enabledPayments,
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);

            // Simpan snap token ke tabel
            $order->update(['snap_token' => $snapToken]);

            // Tampilkan halaman bayar
            return view('checkout.pay', compact('order', 'snapToken'));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Checkout Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memproses pembayaran. Silakan coba beberapa saat lagi.');
        }
    }

    // Fungsi untuk menghitung jarak akurat (Rumus Haversine) dalam satuan Meter
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Radius bumi dalam meter
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c; // Hasil dalam meter
    }

    // Endpoint untuk diakses oleh AJAX/Alpine.js
    public function checkLocation(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $userLat = $request->lat;
        $userLng = $request->lng;
        $addresses = auth()->user()->addresses;

        $closestAddress = null;
        $minDistance = PHP_INT_MAX;

        // Cari alamat tersimpan yang paling dekat
        foreach ($addresses as $address) {
            if (!$address->latitude || !$address->longitude) continue;

            $distance = $this->calculateDistance($userLat, $userLng, $address->latitude, $address->longitude);

            if ($distance < $minDistance) {
                $minDistance = $distance;
                $closestAddress = $address;
            }
        }

        // Cek apakah jaraknya di bawah 50 meter
        if ($closestAddress && $minDistance <= 50) {
            return response()->json([
                'status' => 'near_saved',
                'distance_meters' => round($minDistance),
                'address' => $closestAddress
            ]);
        }

        // Jika lebih dari 50 meter atau belum punya alamat
        return response()->json([
            'status' => 'far_from_saved',
            'distance_meters' => round($minDistance),
        ]);
    }
}
