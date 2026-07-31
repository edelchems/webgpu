<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BusinessUnit;
use App\Models\Order;
use App\Models\Cashier;
use Midtrans\Config;
use Midtrans\Snap;
use Illuminate\Support\Facades\DB;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Staff;
use Illuminate\Support\Str;
use App\Models\ProductVariation;
use App\Services\PaymentService;


class PosController extends Controller
{
    public function index(Request $request, BusinessUnit $unit)
    {
        $userId = auth()->id();

        // 1. Pastikan user adalah kasir aktif di unit yang sedang dibuka
        $cashier = Cashier::where('user_id', $userId)
            ->where('business_unit_id', $unit->id)
            ->where('is_active', true)
            ->first();

        abort_unless($cashier, 403, 'Akses ditolak. Anda bukan kasir aktif di unit ini.');

        // 2. FITUR SWITCH: Cari SEMUA unit di mana user ini menjadi kasir aktif
        $availableUnits = BusinessUnit::whereHas('cashiers', function ($query) use ($userId) {
            $query->where('user_id', $userId)->where('is_active', true);
        })->get();

        // 3. Ambil antrean pesanan online
        $onlineOrders = Order::with(['items.product', 'user'])
            ->where('business_unit_id', $unit->id)
            ->where('sales_channel', 'online')
            ->whereIn('status', ['Menunggu Pembayaran', 'Menunggu Konfirmasi', 'Diproses'])
            ->orderBy('created_at', 'asc')
            ->get();

        $staffs = $unit->staff()->where('is_active', true)->get();

        // Ambil konfigurasi waktu dari .env (dengan fallback default jika kosong)
        $pollOnline = env('POS_POLLING_ONLINE_MS', 5000);
        $pollOffline = env('POS_POLLING_OFFLINE_MS', 180000);

        // Tambahan data pendukung
        $paymentMethods = \App\Models\PaymentMethod::where('is_active', true)->get();
        $ppnPercent = env('PPN_PERCENTAGE', 12);

        // =========================================================
        // 4. DETEKSI PERANGKAT (MOBILE vs DESKTOP)
        // =========================================================
        $userAgent = $request->header('User-Agent');
        $isMobile = preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i', $userAgent);

        $data = compact(
            'unit',
            'cashier',
            'onlineOrders',
            'staffs',
            'availableUnits',
            'pollOnline',
            'pollOffline',
            'paymentMethods',
            'ppnPercent'
        );

        // 5. RENDER TAMPILAN SESUAI PERANGKAT
        if ($isMobile) {
            // Arahkan ke file resources/views/kasir/pos/mobile.blade.php
            return view('kasir.pos.mobile', $data);
        }

        // Arahkan ke file resources/views/kasir/pos/desktop.blade.php
        return view('kasir.pos.desktop', $data);
    }

    /**
     * API Endpoint untuk Alpine.js Polling (Mengambil data pesanan realtime)
     */
    public function apiOrders(\App\Models\BusinessUnit $unit)
    {
        $userId = auth()->id();

        // 1. Keamanan: Pastikan hanya kasir aktif di unit ini yang bisa menarik data API
        $cashier = \App\Models\Cashier::where('user_id', $userId)
            ->where('business_unit_id', $unit->id)
            ->where('is_active', true)
            ->first();

        if (!$cashier) {
            return response()->json(['error' => 'Akses ditolak. Anda bukan kasir aktif.'], 403);
        }

        // 2. Ambil data pesanan terbaru beserta relasinya
        // Pastikan relasi 'items.product' dan 'items.variation' sesuai dengan nama relasi di model OrderItem Anda
        $onlineOrders = \App\Models\Order::with(['items.product', 'items.variation', 'user', 'items.product.images'])
            ->where('business_unit_id', $unit->id)
            ->where('sales_channel', 'online')
            ->whereIn('status', ['Belum Bayar', 'Dikemas', 'Dikirim'])
            ->orderBy('created_at', 'asc')
            ->get();

        // 3. Kembalikan dalam bentuk JSON agar dibaca oleh Alpine.js
        return response()->json($onlineOrders);
    }

    public function apiProducts(\App\Models\BusinessUnit $unit)
    {
        // 1. Keamanan: Pastikan hanya kasir yang bisa akses (Opsional, sesuaikan sistem Anda)
        $userId = auth()->id();
        $cashier = \App\Models\Cashier::where('user_id', $userId)
            ->where('business_unit_id', $unit->id)
            ->where('is_active', true)
            ->first();

        if (!$cashier) {
            return response()->json(['error' => 'Akses ditolak.'], 403);
        }

        // 2. Ambil data produk yang direlasikan dengan GAMBAR dan VARIASI
        $products = \App\Models\Product::with(['variations', 'images'])
            ->where('business_unit_id', $unit->id)
            ->where('status', '!=', 'Habis')  // Sembunyikan yang habis
            ->where('status', '!=', 'Draft')  // Sembunyikan yang draft
            ->where('is_active', true)        // Sembunyikan yang tidak aktif
            ->orderBy('name', 'asc')          // Urutkan abjad agar kasir mudah mencari
            ->get();

        return response()->json($products);
    }


    public function checkoutProcess(Request $request, Order $order)
    {
        // 1. Inisiasi Database Transaction (Keamanan Data)
        DB::beginTransaction();

        try {
            $cashier = auth()->user();
            $addedItemsNames = [];

            // 2. CEK APAKAH ADA PERUBAHAN DATA (EDITED) DARI KASIR
            if ($request->has('edited_items') && !empty($request->edited_items)) {
                $editedItems = is_string($request->edited_items) ? json_decode($request->edited_items, true) : $request->edited_items;

                // Sinkronisasi Tabel Order Items
                $oldItemIds = $order->items->pluck('id')->toArray();
                $newItemIds = [];

                foreach ($editedItems as $item) {
                    if (isset($item['id']) && !str_starts_with($item['id'], 'new_')) {
                        // A. UPDATE ITEM LAMA
                        $orderItem = OrderItem::find($item['id']);
                        if ($orderItem) {
                            $orderItem->update([
                                'quantity' => $item['quantity'],
                                'price'    => $item['price'],
                            ]);

                            // SINKRONISASI DATA STAFF UNTUK ITEM LAMA
                            if (isset($item['assigned_staff']) && is_array($item['assigned_staff'])) {
                                $orderItem->staff()->detach(); // Hapus staff lama agar tidak duplikat
                                $basePoint = $item['product_data']['base_point'] ?? 0;
                                foreach ($item['assigned_staff'] as $staff) {
                                    if (!empty($staff['staff_id'])) {
                                        $percentage = $staff['percentage'] ?? 100;
                                        $points = ($percentage / 100) * $basePoint;
                                        $orderItem->staff()->attach($staff['staff_id'], [
                                            'percentage'    => $percentage,
                                            'points_earned' => $points
                                        ]);
                                    }
                                }
                            }
                        }
                        $newItemIds[] = $item['id'];
                    } else {
                        // B. TAMBAH ITEM BARU (Kasir menambah dari katalog)
                        $newOrderItem = OrderItem::create([
                            'order_id'             => $order->id,
                            'product_id'           => $item['product_id'],
                            'product_variation_id' => $item['product_variation_id'] ?? null,
                            'quantity'             => $item['quantity'],
                            'price'                => $item['price'],
                            'product_data'         => $item['product_data'] ?? null
                        ]);
                        $newItemIds[] = $newOrderItem->id;

                        // SIMPAN DATA STAFF UNTUK ITEM BARU
                        if (isset($item['assigned_staff']) && is_array($item['assigned_staff'])) {
                            $basePoint = $item['product_data']['base_point'] ?? 0;
                            foreach ($item['assigned_staff'] as $staff) {
                                if (!empty($staff['staff_id'])) {
                                    $percentage = $staff['percentage'] ?? 100;
                                    $points = ($percentage / 100) * $basePoint;
                                    $newOrderItem->staff()->attach($staff['staff_id'], [
                                        'percentage'    => $percentage,
                                        'points_earned' => $points
                                    ]);
                                }
                            }
                        }

                        $productName = $item['product_data']['name'] ?? 'Produk';
                        $variationName = $item['product_data']['variation_name'] ?? '';
                        $addedItemsNames[] = $productName . ($variationName ? " ($variationName)" : "") . " x" . $item['quantity'];
                    }
                }

                // C. HAPUS ITEM YANG DIBUANG OLEH KASIR
                $itemsToDelete = array_diff($oldItemIds, $newItemIds);
                if (!empty($itemsToDelete)) {
                    OrderItem::whereIn('id', $itemsToDelete)->delete();
                }
            }

            // =======================================================
            // 3. LOGIKA KETERANGAN TRANSAKSI
            // =======================================================
            $keterangan = "Pesanan diselesaikan melalui kasir oleh " . $cashier->name . " pada tanggal " . now()->format('d-m-Y H:i') . ".";
            if (!empty($addedItemsNames)) {
                $keterangan .= " Kasir menambah barang: " . implode(', ', $addedItemsNames) . ".";
            } else {
                $keterangan .= " Tidak ada penambahan barang.";
            }

            // =======================================================
            // 4. LOGIKA PEMBAYARAN DAN STATUS
            // =======================================================
            $methodStr = strtolower($request->payment_method);
            $isCash = str_contains($methodStr, 'tunai') || str_contains($methodStr, 'cash');
            $isCod  = str_contains($methodStr, 'cod');
            $processType = $request->process_type;
            $newStatus = ($processType === 'shipping') ? 'Diproses' : 'Selesai';

            $orderData = [
                'payment_method'       => $request->payment_method,
                'subtotal'             => $request->subtotal,
                'admin_fee'            => $request->admin_fee,
                'payment_fee'          => $request->payment_fee,
                'ppn_fee'              => $request->ppn_fee,
                'grand_total'          => $request->grand_total,
                'cashier_id'           => $cashier->id,
                'keterangan_transaksi' => $keterangan,
                'tendered_amount'      => $request->tendered_amount,
                'return_amount'        => $request->return_amount,
            ];

            if ($isCash) {
                $orderData['payment_status'] = 'sudah bayar';
                $orderData['paid_at']        = now();
                $orderData['status']         = $newStatus;
                $orderData['snap_token']     = null;

                $order->update($orderData);

                if (!$request->filled('business_unit_id')) {
                    throw new \Exception("ID Unit Usaha tidak ditemukan dalam request.");
                }
                $unit = \App\Models\BusinessUnit::findOrFail($request->business_unit_id);
                $unit->addIncome(
                    $request->grand_total,
                    'Penjualan Kasir (CASH-online) INV: ' . $order->invoice_number,
                    'cash',
                    'order',
                    $order->id,
                    $cashier->id
                );

                DB::commit();
                return response()->json(['status' => 'success', 'message' => 'Pesanan Tunai Berhasil Diselesaikan.']);
            } elseif ($isCod) {
                $orderData['payment_status'] = 'belum bayar';
                $orderData['status']         = $newStatus;
                $orderData['snap_token']     = null;

                $order->update($orderData);

                if (!$request->filled('business_unit_id')) {
                    throw new \Exception("ID Unit Usaha tidak ditemukan dalam request.");
                }
                $unit = \App\Models\BusinessUnit::findOrFail($request->business_unit_id);
                $unit->addIncome(
                    $request->grand_total,
                    'Penjualan Kasir (COD-online) INV: ' . $order->invoice_number,
                    'cash',
                    'order',
                    $order->id,
                    $cashier->id
                );

                DB::commit();
                return response()->json(['status' => 'success', 'message' => 'Pesanan COD diproses.']);
            } else {
                // JIKA MENGGUNAKAN GATEWAY (MIDTRANS)
                if (!empty($order->snap_token) && $order->grand_total == $request->grand_total) {
                    $snapToken = $order->snap_token;
                    $order->update($orderData);
                } else {
                    Config::$serverKey = env('MIDTRANS_SERVER_KEY');
                    Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
                    Config::$isSanitized = env('MIDTRANS_IS_SANITIZED', true);
                    Config::$is3ds = env('MIDTRANS_IS_3DS', true);

                    $baseInvoice = preg_replace('/-\d{2}$/', '', $order->invoice_number);
                    $newAttempt = (int)$order->checkout_attempts + 1;
                    $suffix = '-' . str_pad($newAttempt, 2, '0', STR_PAD_LEFT);
                    $midtransOrderId = substr($baseInvoice, 0, 47) . $suffix;

                    $params = [
                        'transaction_details' => ['order_id' => $midtransOrderId, 'gross_amount' => (int) $request->grand_total],
                        'customer_details'    => [
                            'first_name' => $order->user ? $order->user->name : 'Pelanggan Kasir',
                            'email'      => $order->user ? $order->user->email : 'guest@example.com',
                        ]
                    ];

                    $enabledPayments = PaymentService::getMidtransEnabledPayments($request->payment_method);
                    if (!empty($enabledPayments)) {
                        $params['enabled_payments'] = $enabledPayments;
                    }

                    $snapToken = Snap::getSnapToken($params);

                    $orderData['invoice_number']    = $midtransOrderId;
                    $orderData['snap_token']        = $snapToken;
                    $orderData['checkout_attempts'] = $newAttempt;
                    $order->update($orderData);
                }

                DB::commit();
                return response()->json(['status' => 'success', 'snap_token' => $snapToken]);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }

    public function storeOfflineOrder(Request $request)
    {
        // Mulai transaksi database
        DB::beginTransaction();

        try {
            $cashier = auth()->user();

            // TANGKAP ACTION TYPE DARI ALPINE (hold / complete)
            $actionType = $request->action_type ?? 'complete';

            // 1. GENERATE INVOICE NUMBER BARU
            $date = now()->format('Y-m-d');
            $randomString = strtoupper(Str::random(4));
            $invoiceNumber = "INV-{$date}-OFF-{$randomString}";

            // 2. CEK METODE PEMBAYARAN & TENTUKAN STATUS
            $methodStr = strtolower($request->payment_method);
            $isCash = str_contains($methodStr, 'tunai') || str_contains($methodStr, 'cash');

            if ($actionType === 'hold') {
                $paymentStatus = 'belum bayar';
                $orderStatus = 'Draft';
                $paidAt = null;
                $keterangan = "Pesanan Draf dibuat oleh Kasir: " . $cashier->name . " pada " . now()->format('d-m-Y H:i');
            } else {
                // JIKA BUKAN CASH, statusnya harus 'belum bayar' meskipun action-nya 'complete'
                $paymentStatus = $isCash ? 'sudah bayar' : 'belum bayar';
                $orderStatus = $isCash ? 'Selesai' : 'belum bayar'; // Menunggu Midtrans
                $paidAt = $isCash ? now() : null;
                $keterangan = "Pesanan Walk-in dibuat oleh Kasir: " . $cashier->name . " pada " . now()->format('d-m-Y H:i');
            }

            // --- SUSUN USER SNAPSHOT ---
            $userSnapshot = [
                'id'            => $cashier->id,
                'name'          => $cashier->name,
                'email'         => $cashier->email,
                'phone'         => $cashier->phone ?? null,
                'ip_address'    => $request->ip(),
                'user_agent'    => $request->userAgent(),
                'checkout_time' => now()->translatedFormat('l, d F Y H:i:s'),
            ];

            // --- SUSUN ITEM SNAPSHOTS ---
            $allItemSnapshots = [];
            foreach ($request->items as $item) {
                $allItemSnapshots[] = [
                    'product_id'       => $item['product_id'] ?? null,
                    'variation_id'     => $item['product_variation_id'] ?? null,
                    'quantity'         => $item['quantity'] ?? 0,
                    'final_price'      => $item['price'] ?? 0,
                    'subtotal'         => ($item['price'] ?? 0) * ($item['quantity'] ?? 0),
                    'product_data'     => $item['product_data'] ?? [],
                    'assigned_staff'   => $item['assigned_staff'] ?? [],
                    'note'             => null,
                    'reservation_date' => null,
                    'reservation_time' => null,
                ];
            }

            // 3. SIMPAN KE TABEL ORDERS
            $order = Order::create([
                'user_id'              => $request->user_id ?? null,
                'business_unit_id'     => $request->business_unit_id,
                'order_identity'       => $request->order_identity,
                'sales_channel'        => 'offline',
                'invoice_number'       => $invoiceNumber,
                'payment_method'       => $request->payment_method,
                'payment_status'       => $paymentStatus,
                'status'               => $orderStatus,
                'subtotal'             => $request->subtotal,
                'shipping_cost'        => 0,
                'admin_fee'            => 0,
                'payment_fee'          => $request->payment_fee,
                'ppn_fee'              => $request->ppn_fee,
                'grand_total'          => $request->grand_total,
                'notes'                => 'Pelanggan: ' . ($request->customer_name ?? 'Umum'),
                'cashier_id'           => $cashier->id,
                'paid_at'              => $paidAt,
                'keterangan_transaksi' => $keterangan,
                'checkout_attempts'    => 1,
                'user_snapshot'        => $userSnapshot,
                'items_snapshot'       => $allItemSnapshots,
                'tendered_amount'      => $request->tendered_amount ?? 0,
                'return_amount'        => $request->return_amount ?? 0,
            ]);

            // 4. SIMPAN ORDER ITEMS, PEGAWAI JASA, & KURANGI STOK
            foreach ($request->items as $item) {
                $orderItem = OrderItem::create([
                    'order_id'             => $order->id,
                    'product_id'           => $item['product_id'],
                    'product_variation_id' => $item['product_variation_id'] ?? null,
                    'quantity'             => $item['quantity'],
                    'price'                => $item['price'],
                    'product_data'         => $item['product_data']
                ]);

                if (isset($item['assigned_staff']) && is_array($item['assigned_staff'])) {
                    $basePoint = $item['product_data']['base_point'] ?? 0;
                    foreach ($item['assigned_staff'] as $staff) {
                        if (!empty($staff['staff_id'])) {
                            $percentage = $staff['percentage'] ?? 100;
                            $points = ($percentage / 100) * $basePoint;
                            $orderItem->staff()->attach($staff['staff_id'], [
                                'percentage'    => $percentage,
                                'points_earned' => $points
                            ]);
                        }
                    }
                }

                // Pengurangan stok (Booked)
                Product::where('id', $item['product_id'])->decrement('stock', $item['quantity']);
                if (isset($item['product_variation_id'])) {
                    ProductVariation::where('id', $item['product_variation_id'])->decrement('stock', $item['quantity']);
                }

                // Sold count hanya bertambah jika transaksi benar-benar selesai (Cash)
                if ($actionType === 'complete' && $isCash) {
                    Product::where('id', $item['product_id'])->increment('sold_count', $item['quantity']);
                }
            }

            // ====================================================================
            // 5. UPDATE SALDO KAS (HANYA UNTUK TRANSAKSI CASH / TUNAI)
            // ====================================================================
            // Jika Digital (Midtrans), lewati blok ini. Saldo akan diupdate via Webhook.
            if ($actionType === 'complete' && $isCash) {
                $unit = \App\Models\BusinessUnit::findOrFail($request->business_unit_id);

                $unit->addIncome(
                    $request->grand_total,
                    'Penjualan Kasir (CASH) INV: ' . $order->invoice_number,
                    'cash',
                    'order',
                    $order->id,
                    $cashier->id
                );
            }
            // ====================================================================

            // 6. JIKA PEMBAYARAN MENGGUNAKAN MIDTRANS (QRIS/TRANSFER)
            $snapToken = null;
            if ($actionType === 'complete' && !$isCash) {
                Config::$serverKey = env('MIDTRANS_SERVER_KEY');
                Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
                Config::$isSanitized = env('MIDTRANS_IS_SANITIZED', true);
                Config::$is3ds = env('MIDTRANS_IS_3DS', true);

                $midtransOrderId = $order->invoice_number . '-01';

                $params = [
                    'transaction_details' => [
                        'order_id'     => $midtransOrderId,
                        'gross_amount' => (int) $request->grand_total,
                    ],
                    'customer_details' => [
                        'first_name' => $request->customer_name ?? 'Pelanggan Toko',
                        'email'      => 'walkin@offline.com',
                    ]
                ];

                $enabledPayments = PaymentService::getMidtransEnabledPayments($request->payment_method);
                if (!empty($enabledPayments)) {
                    $params['enabled_payments'] = $enabledPayments;
                }

                $snapToken = Snap::getSnapToken($params);

                $order->update([
                    'invoice_number' => $midtransOrderId,
                    'snap_token'     => $snapToken
                ]);
            }

            DB::commit();

            return response()->json([
                'status'     => 'success',
                'message'    => $actionType === 'hold' ? 'Draf pesanan berhasil disimpan!' : 'Pesanan berhasil dibuat!',
                'order_id'   => $order->id,
                'snap_token' => $snapToken
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Gagal memproses pesanan offline: ' . $e->getMessage()], 500);
        }
    }



    public function printReceipt(Order $order)
    {
        // Load relasi yang dibutuhkan untuk struk
        $order->load(['items', 'cashier']);

        // Anda harus membuat file view ini (resources/views/kasir/pos/receipt.blade.php)
        // yang berisi desain struk kasir Thermal (kertas kecil)
        return view('kasir.pos.receipt', compact('order'));
    }

    // ===================================================================
    // FUNGSI UNTUK MENANGANI DRAF (HOLD ORDER) KASIR OFFLINE
    // ===================================================================

    /**
     * Mengambil daftar draf pesanan untuk unit bisnis tertentu
     */
    public function getDrafts($unitId)
    {
        // 1. Eager Loading: Ambil data draf beserta relasi items, product, dan staff
        $drafts = Order::with(['items.product', 'items.staff'])
            ->where('business_unit_id', $unitId)
            ->where('status', 'Draft')
            ->where('sales_channel', 'offline')
            ->orderBy('created_at', 'desc')
            ->get();

        // 2. Transformasi Data: Rekonstruksi items_snapshot agar selalu akurat
        $drafts->transform(function ($order) {
            $liveSnapshots = [];

            foreach ($order->items as $item) {
                // Pastikan format product_data adalah Array
                $productData = is_string($item->product_data) ? json_decode($item->product_data, true) : ($item->product_data ?? []);

                // Sisipkan penanda is_service langsung dari tabel master Product
                if ($item->product) {
                    $productData['is_service'] = (bool) $item->product->is_service;
                }

                // Ekstrak data pegawai dari tabel pivot relasi
                $assignedStaff = [];
                if ($item->staff) {
                    foreach ($item->staff as $staffMember) {
                        $assignedStaff[] = [
                            'staff_id'   => $staffMember->id,
                            'name'       => $staffMember->name,
                            'percentage' => $staffMember->pivot->percentage ?? 100,
                        ];
                    }
                }

                // Bangun ulang struktur snapshot per item
                $liveSnapshots[] = [
                    'product_id'   => $item->product_id,
                    'variation_id' => $item->product_variation_id,
                    'quantity'     => $item->quantity,
                    'final_price'  => $item->price,
                    'product_data' => $productData,
                    'assigned_staff' => $assignedStaff,
                ];
            }

            // Timpa items_snapshot statis dengan data live dari database
            $order->items_snapshot = $liveSnapshots;

            return $order;
        });

        return response()->json($drafts);
    }

    /**
     * Menghapus draf setelah berhasil dipulihkan ke keranjang kasir
     */
    public function deleteDraft(Order $order)
    {
        // Pastikan pesanan yang dihapus benar-benar berstatus Draft
        if ($order->status === 'Draft') {

            // 1. BERSIHKAN DATA PEGAWAI DI TABEL PIVOT
            // Kita harus mengambil data dari relasi database langsung (bukan dari JSON) untuk menghapus pivot
            foreach ($order->items as $item) {
                // Hapus relasi pekerja terkait item ini
                $item->staff()->detach();
            }

            // 2. KEMBALIKAN STOK KE ETALASE (RESTORE STOCK)
            // Catatan: Pastikan nama kolom Anda benar, di fungsi store Anda menggunakan 'items_snapshot'
            $itemsSnapshot = is_string($order->items_snapshot) ? json_decode($order->items_snapshot, true) : ($order->items_snapshot ?? []);

            foreach ($itemsSnapshot as $snapItem) {
                // Cek apakah item ini adalah jasa (jasa tidak perlu dikembalikan stoknya)
                $isService = $snapItem['product_data']['is_service'] ?? false;

                if (!$isService) {
                    // Tambahkan kembali stok produk utama
                    if (!empty($snapItem['product_id'])) {
                        Product::where('id', $snapItem['product_id'])->increment('stock', $snapItem['quantity']);
                    }

                    // Tambahkan kembali stok variasinya (jika ada)
                    if (!empty($snapItem['variation_id'])) {
                        ProductVariation::where('id', $snapItem['variation_id'])->increment('stock', $snapItem['quantity']);
                    }
                }
            }

            // 3. HAPUS DATA ORDER_ITEMS DAN ORDER (DRAF)
            $order->items()->delete();
            $order->delete();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Draf dihapus, pekerja dibersihkan, dan stok dikembalikan.'
        ]);
    }

    /**
     * Mencari data pelanggan/member untuk POS Offline
     */
    public function searchCustomers(Request $request)
    {
        $q = $request->get('q');

        // Pastikan Anda sudah use App\Models\User; di bagian atas Controller
        $users = \App\Models\User::where('name', 'like', "%{$q}%")
            ->orWhere('phone', 'like', "%{$q}%")
            ->orWhere('email', 'like', "%{$q}%")
            ->limit(10) // Batasi 10 hasil agar ringan
            ->get(['id', 'name', 'phone', 'email']);

        return response()->json($users);
    }

    /**
     * Membatalkan pesanan Midtrans yang belum dibayar dan mengembalikan stok
     */
    /**
     * Membatalkan pesanan Midtrans yang belum dibayar dan mengembalikan stok (Terproteksi)
     */
    public function rollbackOrder(Order $order)
    {
        // 1. PROTEKSI KEAMANAN: Kasir hanya bisa melakukan rollback pada transaksi miliknya sendiri
        if ($order->cashier_id !== auth()->id()) {
            return response()->json([
                'error' => 'Akses ditolak. Anda hanya memiliki izin untuk memproses transaksi Anda sendiri.'
            ], 403);
        }

        // 2. Pastikan hanya bisa membatalkan pesanan offline yang belum lunas
        if ($order->sales_channel === 'offline' && $order->payment_status === 'belum bayar') {
            DB::beginTransaction();
            try {
                // Kembalikan Stok Barang
                $items = is_array($order->items_snapshot) ? $order->items_snapshot : json_decode($order->items_snapshot, true);
                if ($items) {
                    foreach ($items as $item) {
                        \App\Models\Product::where('id', $item['product_id'])->increment('stock', $item['quantity']);
                        if (!empty($item['variation_id'])) {
                            \App\Models\ProductVariation::where('id', $item['variation_id'])->increment('stock', $item['quantity']);
                        }
                    }
                }

                // Tarik kembali angka "Terjual" jika status awalnya Selesai
                if ($order->status === 'Selesai') {
                    if ($items) {
                        foreach ($items as $item) {
                            \App\Models\Product::where('id', $item['product_id'])->decrement('sold_count', $item['quantity']);
                        }
                    }
                }

                // Hapus data pesanan dari database
                $order->items()->delete();
                $order->delete();

                DB::commit();
                return response()->json(['status' => 'success']);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }

        return response()->json(['error' => 'Pesanan tidak memenuhi syarat untuk dibatalkan'], 400);
    }

    /**
     * Mengambil daftar transaksi offline terbaru untuk modal riwayat kasir
     */
    public function getOfflineOrders($unitId)
    {
        $orders = Order::where('business_unit_id', $unitId)
            ->where('sales_channel', 'offline')
            ->where('cashier_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($orders);
    }


    /**
     * 1. Mengambil semua item JASA dari order yang Selesai / Draft
     */
    public function getServiceItems($unitId)
    {
        // Ambil OrderItem yang merupakan produk jasa, dari order milik unit usaha ini
        $items = \App\Models\OrderItem::with(['order', 'staff', 'product'])
            ->whereHas('order', function ($query) use ($unitId) {
                $query->where('business_unit_id', $unitId)
                    // Sesuaikan nama status di database Anda (Selesai, Draft, atau Belum Bayar)
                    ->whereIn('status', ['Selesai', 'Draft', 'Proses'])
                    ->orWhere('payment_status', 'belum bayar');
            })
            ->whereHas('product', function ($query) {
                // Pastikan produk tersebut adalah Jasa
                $query->where('is_service', true)->orWhere('is_service', 1);
            })
            ->orderBy('created_at', 'desc')
            ->take(50) // Ambil 50 data terbaru agar ringan
            ->get();

        return response()->json($items);
    }

    /**
     * 2. Menyimpan penugasan mekanik ke satu item jasa tertentu
     */
    public function assignStaffToItem(Request $request, $itemId)
    {
        // 1. Validasi jika Javascript mengirimkan data kosong / undefined
        if (!$itemId || $itemId === 'undefined' || $itemId === 'null' || $itemId == 0) {
            return response()->json(['error' => 'ID Item tidak valid dari sistem kasir.'], 400);
        }

        // 2. Cari item berdasarkan ID
        $orderItem = \App\Models\OrderItem::findOrFail($itemId);

        // Bersihkan data staff yang lama (jika sedang di-edit ulang)
        $orderItem->staff()->detach();

        if ($request->has('assigned_staff') && is_array($request->assigned_staff)) {
            // Asumsi base_point ada di JSON product_data
            $basePoint = $orderItem->product_data['base_point'] ?? 0;

            foreach ($request->assigned_staff as $staff) {
                $points = ($staff['percentage'] / 100) * $basePoint;

                $orderItem->staff()->attach($staff['staff_id'], [
                    'percentage'    => $staff['percentage'],
                    'points_earned' => $points
                ]);
            }
        }

        return response()->json(['status' => 'success']);
    }

    public function welcomepos()
    {
        // 1. Ambil unit bisnis yang aktif untuk kasir ini
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        $userId = auth()->id();
        $activeUnits = \App\Models\Cashier::where('user_id', $userId)
            ->where('is_active', true)
            ->with('businessUnit')
            ->get();

        // 2. Tampilkan halaman welcome POS dengan daftar unit bisnis
        return view('kasir.pos.welcome', compact('activeUnits'));
    }
}
