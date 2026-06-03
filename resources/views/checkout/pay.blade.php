@extends('layouts.public')

@section('content')
<div class="max-w-md mx-auto px-4 py-16 text-center">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
        <i class="ph-fill ph-wallet text-6xl text-indigo-600 mb-4"></i>
        <h2 class="text-2xl font-black text-slate-800 mb-2">Selesaikan Pembayaran</h2>
        <p class="text-slate-500 mb-6">Nomor Invoice: <span class="font-bold text-slate-800">{{ $order->invoice_number }}</span></p>

        <div class="p-4 bg-slate-50 rounded-xl mb-8">
            <p class="text-sm text-slate-500 mb-1">Total Tagihan</p>
            <p class="text-3xl font-black text-indigo-600">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</p>
        </div>

        <button id="pay-button" class="w-full px-6 py-4 bg-indigo-600 text-white font-bold rounded-xl shadow-lg hover:bg-indigo-700 transition">
            Bayar Sekarang
        </button>
    </div>
</div>
@endsection

@section('scripts')
<!-- Panggil Script Snap Midtrans -->
<!-- Gunakan URL production (app.midtrans.com) jika MIDTRANS_IS_PRODUCTION = true -->
<script src="{{ env('MIDTRANS_IS_PRODUCTION') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script>
    document.getElementById('pay-button').onclick = function() {
        // Munculkan popup Midtrans menggunakan snapToken dari controller
        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                // Arahkan ke halaman sukses
                window.location.href = "/my-orders/{{ $order->order_number }}";
            }
            , onPending: function(result) {
                // Arahkan ke daftar transaksi pending
                window.location.href = "/my-orders/{{ $order->order_number }}";
            }
            , onError: function(result) {
                alert("Pembayaran Gagal!");
            }
            , onClose: function() {
                // Apa yang terjadi jika user menutup popup tanpa membayar
                window.location.href = "/my-orders/{{ $order->order_number }}";
            }
        });
    };

    // Opsional: Langsung munculkan popup otomatis saat halaman dibuka
    // document.getElementById('pay-button').click();

</script>
@endsection
