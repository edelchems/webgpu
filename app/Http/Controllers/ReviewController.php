<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Review;

class ReviewController extends Controller
{
    public function store(Request $request, Order $order)
    {
        // 1. Keamanan: Pastikan yang mengirim ulasan adalah pemilik pesanan & statusnya 'Selesai'
        abort_if($order->user_id !== auth()->id() || $order->status !== 'Selesai', 403, 'Akses ditolak.');

        // 2. Validasi input
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:1000',
        ]);

        // 3. Simpan Ulasan (updateOrCreate mencegah user memberi 2 ulasan untuk 1 produk di pesanan yang sama)
        Review::updateOrCreate(
            [
                'user_id'    => auth()->id(),
                'product_id' => $request->product_id,
                'order_id'   => $order->id,
            ],
            [
                'rating'     => $request->rating,
                'comment'    => $request->comment,
            ]
        );

        return back()->with('success', 'Terima kasih! Ulasan Anda berhasil disimpan.');
    }
}
