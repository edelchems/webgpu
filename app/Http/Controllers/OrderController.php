<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $status = $request->query('status');

        // 1. Tambahkan Eager Loading bersarang (items.product.images)
        $query = \App\Models\Order::with(['items.product.images'])
            ->where('user_id', $user->id);

        // 2. Filter berdasarkan tab status jika ada
        if ($status && $status !== 'Semua') {
            $query->where('status', $status);
        }

        // 3. Paginasi dengan 'appends' agar tab filter tidak reset saat pindah halaman
        $orders = $query->latest()->paginate(10)->appends(['status' => $status]);

        return view('orders.index', compact('orders', 'status'));
    }

    public function show(Order $order)
    {
        // Keamanan: Hanya pemilik pesanan yang bisa melihat
        abort_unless($order->user_id === auth()->id(), 403);

        // Load relasi alamat dan item pesanan
        $order->load(['items', 'address']);

        return view('orders.show', compact('order'));
    }

    // PASTIKAN KODE INI ADA DI DALAM CLASS:
    public function markAsCompleted(Request $request, Order $order)
    {
        // Pastikan yang menekan tombol adalah pemilik asli pesanan ini
        abort_if($order->user_id !== auth()->id(), 403, 'Akses ditolak.');

        // Pastikan pesanan memang sedang dalam status 'Dikirim'
        if ($order->status === 'Dikirim') {
            $order->update([
                'status' => 'Selesai',
                'completed_at' => now() // Mencatat waktu pasti barang diterima
            ]);

            return back()->with('success', 'Terima kasih! Pesanan Anda telah selesai.');
        }

        return back()->with('error', 'Aksi tidak valid.');
    }
}
