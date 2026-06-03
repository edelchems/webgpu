<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessUnit;
use App\Models\Order;

class OrderController extends Controller
{
    // 1. Menampilkan Daftar Pesanan Masuk
    public function index(Request $request, BusinessUnit $unit)
    {
        // Keamanan: Pastikan operator ini terdaftar di unit usaha terkait
        abort_unless(auth()->user()->businessUnits->contains($unit->id), 403, 'Akses ditolak.');

        $status = $request->query('status');

        // Tarik pesanan yang HANYA memiliki produk dari unit usaha ini
        $query = Order::whereHas('items.product', function ($q) use ($unit) {
            $q->where('business_unit_id', $unit->id);
        })->with('user'); // Load data pembeli

        // Filter status jika tab diklik
        if ($status && $status !== 'Semua') {
            $query->where('status', $status);
        }

        // Urutkan dari yang terbaru (yang butuh diproses secepatnya)
        $orders = $query->latest()->paginate(10)->appends(['status' => $status]);

        return view('operator.orders.index', compact('unit', 'orders', 'status'));
    }

    // 2. Menampilkan Detail Pesanan (Akan kita buat view-nya nanti)
    public function show(BusinessUnit $unit, Order $order)
    {
        abort_unless(auth()->user()->businessUnits->contains($unit->id), 403);

        // Filter item di dalam order ini agar operator hanya melihat barang milik unitnya
        // (Berjaga-jaga jika 1 order berisi campuran barang dari unit A dan unit B)
        $orderItems = $order->items()->whereHas('product', function ($q) use ($unit) {
            $q->where('business_unit_id', $unit->id);
        })->get();

        return view('operator.orders.show', compact('unit', 'order', 'orderItems'));
    }

    // 3. Mengupdate Status Pesanan (Misal: Input Resi / Klik Kirim)
    public function updateStatus(Request $request, BusinessUnit $unit, Order $order)
    {
        abort_unless(auth()->user()->businessUnits->contains($unit->id), 403);

        $request->validate([
            'status' => 'required|in:Dikemas,Dikirim,Selesai,Dibatalkan',
            'tracking_number' => 'nullable|string|max:255' // Nomor Resi
        ]);

        $updateData = ['status' => $request->status];

        if ($request->status === 'Dikirim' && $request->tracking_number) {
            // Jika Anda punya kolom resi di tabel order, simpan di sini
            // $updateData['tracking_number'] = $request->tracking_number;
            $updateData['shipped_at'] = now();
        } elseif ($request->status === 'Selesai') {
            $updateData['completed_at'] = now();
        }

        $order->update($updateData);

        return back()->with('success', 'Status pesanan berhasil diperbarui menjadi ' . $request->status);
    }

}
