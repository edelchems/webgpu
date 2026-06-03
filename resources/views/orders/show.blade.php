@extends('layouts.public')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">

    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('orders.index') }}" class="flex items-center gap-2 text-slate-500 hover:text-fuchsia-600 font-bold transition-colors">
            <i class="ph-bold ph-arrow-left text-lg"></i> Kembali
        </a>
        <div class="text-right">
            <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mb-0.5">Nomor Invoice</p>
            <p class="text-sm font-black text-slate-800">{{ $order->invoice_number }}</p>
        </div>
    </div>

    <!-- Status Tracking Section -->
    <div class="bg-white shadow-sm border border-slate-100 p-6 mb-4 rounded-lg">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 relative">
            <div class="absolute top-5 left-0 w-full h-1 bg-slate-100 -z-10 hidden md:block rounded-full"></div>

            @php
            $steps = [
            ['label' => 'Pesanan Dibuat', 'icon' => 'ph-clipboard-text', 'active' => true],
            ['label' => 'Dibayar', 'icon' => 'ph-wallet', 'active' => !in_array($order->status, ['Belum Bayar', 'Dibatalkan'])],
            ['label' => 'Dikemas', 'icon' => 'ph-package', 'active' => in_array($order->status, ['Dikemas', 'Dikirim', 'Selesai'])],
            ['label' => 'Dikirim', 'icon' => 'ph-truck', 'active' => in_array($order->status, ['Dikirim', 'Selesai'])],
            ['label' => 'Selesai', 'icon' => 'ph-check-circle', 'active' => $order->status === 'Selesai'],
            ];
            @endphp

            @foreach($steps as $step)
            <div class="flex flex-col items-center text-center group bg-white px-2">
                <div class="w-10 h-10 rounded-full flex items-center justify-center border-4 border-white shadow-sm transition-all duration-300
                    {{ $step['active'] ? 'bg-fuchsia-600 text-white scale-110' : 'bg-slate-100 text-slate-400' }}">
                    <i class="ph-bold {{ $step['icon'] }} text-lg"></i>
                </div>
                <p class="mt-2 text-[10px] font-bold uppercase tracking-widest {{ $step['active'] ? 'text-fuchsia-600' : 'text-slate-400' }}">
                    {{ $step['label'] }}
                </p>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Alamat Pengiriman Section -->
    <div class="bg-white shadow-sm mb-4 overflow-hidden relative border border-slate-100 rounded-lg">
        <!-- Shopee Stripe -->
        <div class="h-1.5 w-full bg-[repeating-linear-gradient(45deg,#f59e0b_0,#f59e0b_10px,transparent_10px,transparent_20px,#d946ef_20px,#d946ef_30px,transparent_30px,transparent_40px)]"></div>

        <div class="p-6">
            <h3 class="flex items-center gap-2 text-slate-800 font-bold mb-4 text-base">
                <i class="ph-fill ph-map-pin text-fuchsia-600 text-xl"></i> Alamat Pengiriman
            </h3>

            @if($order->address)
            <div class="flex flex-col md:flex-row gap-2 md:gap-8 items-start">
                <div class="md:w-1/4">
                    <p class="font-bold text-slate-800 text-sm">{{ $order->address->receiver_name }}</p>
                    <p class="text-slate-600 text-sm mt-0.5">{{ $order->address->phone_number }}</p>
                </div>
                <div class="md:w-3/4">
                    <p class="text-slate-600 text-sm leading-relaxed">
                        {{ $order->address->full_address }}, {{ $order->address->district }}, {{ $order->address->city }}, {{ $order->address->postal_code }}
                    </p>
                </div>
            </div>
            @else
            <div class="bg-amber-50 border border-amber-100 p-4 rounded-md flex items-start gap-3">
                <i class="ph-fill ph-info text-amber-500 text-xl mt-0.5"></i>
                <div>
                    <p class="font-bold text-amber-800 text-sm">Pesanan Layanan / Jasa</p>
                    <p class="text-amber-700 text-xs mt-1">Pesanan ini tidak membutuhkan pengiriman barang fisik ke alamat Anda.</p>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Order Items Section -->
    <div class="bg-white shadow-sm mb-4 border border-slate-100 overflow-hidden rounded-lg">
        <div class="p-4 bg-slate-50/80 border-b border-slate-100 flex items-center gap-2">
            <i class="ph-fill ph-storefront text-fuchsia-500 text-lg"></i>
            <span class="font-bold text-slate-800 text-sm">
                {{ $order->items->first()->product_data['business_unit_name'] ?? 'Unit Usaha' }}
            </span>
            <button class="bg-fuchsia-100 text-fuchsia-700 px-2 py-0.5 rounded text-[10px] font-bold ml-2">Chat Penjual</button>
        </div>

        <div class="p-0 divide-y divide-slate-100">
            @foreach($order->items as $item)
            @php
            $productData = $item->product_data ?? [];

            // Logika Gambar Sama Seperti Keranjang
            $imagePath = $productData['image_path'] ?? null;
            if (empty($imagePath) && $item->product) {
                $primaryImg = $item->product->images()->where('is_primary', true)->first();
                $imagePath = $primaryImg ? $primaryImg->image_path : ($item->product->images()->first()->image_path ?? null);
            }

            // Logika Info Jasa
            $resDate = $item->reservation_date ?? ($productData['reservation_date'] ?? null);
            $resTime = $item->reservation_time ?? ($productData['reservation_time'] ?? null);
            $itemNote = $item->note ?? ($productData['note'] ?? null);
            $isService = isset($item->product) ? $item->product->is_service : false;
            @endphp

            <div class="flex flex-col md:flex-row gap-4 p-6">
                <!-- Inner Product Details -->
                <div class="flex gap-4 flex-1">
                    <div class="w-20 h-20 bg-slate-100 border border-slate-200 shrink-0 relative">
                        @if($isService)
                        <div class="absolute top-0 left-0 bg-amber-500 text-white text-[8px] font-black px-1.5 py-0.5 z-10 uppercase tracking-widest">Jasa</div>
                        @endif
                        <img src="{{ $imagePath ? Storage::url($imagePath) : 'https://ui-avatars.com/api/?name=' . urlencode($productData['name'] ?? 'P') . '&color=d946ef&background=fae8ff' }}" class="w-full h-full object-cover">
                    </div>

                    <div class="flex-1 min-w-0">
                        <h4 class="text-slate-800 text-base line-clamp-2 leading-tight mb-1">{{ $productData['name'] ?? 'Produk Tidak Diketahui' }}</h4>

                        @if(!empty($productData['variation_name']))
                        <p class="text-xs text-slate-500 mb-1">
                            Variasi: {{ $productData['variation_name'] }}
                        </p>
                        @endif
                        <p class="text-sm text-slate-700 mb-2">
                            x{{ $item->quantity }}
                        </p>

                        @if($resDate || $itemNote)
                        <div class="flex flex-col gap-1.5 mt-2">
                            @if($resDate && $resTime)
                            <div class="flex items-center gap-1.5 bg-amber-50 border border-amber-100 px-2 py-1 rounded w-fit text-amber-800">
                                <i class="ph-bold ph-calendar-plus text-amber-500 text-xs"></i>
                                <span class="text-[10px] font-bold">
                                    {{ \Carbon\Carbon::parse($resDate)->translatedFormat('d M Y') }} | {{ \Carbon\Carbon::parse($resTime)->format('H:i') }}
                                </span>
                            </div>
                            @endif
                            @if($itemNote)
                            <div class="flex items-start gap-1.5 bg-slate-50 border border-slate-100 px-2 py-1.5 rounded w-fit text-slate-600 max-w-full">
                                <i class="ph-bold ph-pencil-simple text-slate-400 mt-0.5 text-xs shrink-0"></i>
                                <span class="text-xs italic break-words">"{{ $itemNote }}"</span>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Price Area -->
                <div class="text-right shrink-0 md:pl-4 flex items-center justify-end md:items-start">
                    <p class="text-sm text-fuchsia-600 font-medium">Rp{{ number_format($item->price ?? ($productData['price'] ?? 0), 0, ',', '.') }}</p>
                </div>
            </div>
            
            <!-- Ulasan Produk jika Selesai -->
            @if($order->status === 'Selesai')
            <div class="bg-slate-50/50 p-4 flex justify-end border-t border-slate-50" x-data="{ showReviewModal: false, rating: 5 }">
                @php
                $existingReview = $order->reviews->where('product_id', $item->product_id)->first();
                @endphp

                @if($existingReview)
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-500">Penilaian Anda:</span>
                    <div class="flex items-center text-amber-400">
                        @for($i = 1; $i <= 5; $i++) 
                            <i class="{{ $i <= $existingReview->rating ? 'ph-fill' : 'ph-bold' }} ph-star text-sm"></i>
                        @endfor
                    </div>
                </div>
                @else
                <button @click="showReviewModal = true" class="text-xs font-bold text-fuchsia-600 bg-white hover:bg-fuchsia-50 border border-fuchsia-600 transition-colors px-6 py-2 rounded">
                    Nilai
                </button>
                @endif

                <!-- Modal Review -->
                @if(!isset($existingReview))
                <div x-show="showReviewModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
                    <div @click.away="showReviewModal = false" class="bg-white rounded-lg p-6 max-w-sm w-full shadow-2xl text-left">
                        <div class="mb-4">
                            <h3 class="text-lg font-bold text-slate-800">Nilai Produk</h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-1">{{ $productData['name'] ?? 'Produk' }}</p>
                        </div>

                        <form action="{{ route('reviews.store', $order->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item->product_id }}">

                            <div class="flex justify-center gap-3 mb-6 py-4">
                                <template x-for="star in 5">
                                    <button type="button" @click="rating = star" class="focus:outline-none transition-transform hover:scale-110">
                                        <i class="ph-star text-3xl transition-colors" :class="rating >= star ? 'ph-fill text-amber-400' : 'ph-bold text-slate-200'"></i>
                                    </button>
                                </template>
                                <input type="hidden" name="rating" x-model="rating">
                            </div>

                            <div class="mb-6">
                                <textarea name="comment" rows="3" class="w-full bg-slate-50 border-slate-200 rounded text-sm focus:ring-fuchsia-500 focus:border-fuchsia-500 p-3" placeholder="Tulis pengalaman Anda mengenai produk ini..."></textarea>
                            </div>

                            <div class="flex justify-end gap-2">
                                <button type="button" @click="showReviewModal = false" class="px-4 py-2 text-slate-500 font-bold text-sm hover:bg-slate-50 rounded">Batal</button>
                                <button type="submit" class="px-4 py-2 bg-fuchsia-600 text-white font-bold text-sm rounded hover:bg-fuchsia-700 shadow-sm">Kirim</button>
                            </div>
                        </form>
                    </div>
                </div>
                @endif
            </div>
            @endif

            @endforeach
        </div>
    </div>

    <!-- Payment Details Section -->
    <div class="bg-white shadow-sm border border-slate-100 overflow-hidden rounded-lg mb-6">
        <div class="p-6">
            <!-- Table-like layout for prices -->
            <div class="space-y-3 text-sm flex flex-col items-end border-b border-slate-100 pb-4">
                <div class="flex justify-between items-center w-full md:w-1/2">
                    <span class="text-slate-500">Subtotal untuk Produk</span>
                    <span class="text-slate-800">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>

                <div class="flex justify-between items-center w-full md:w-1/2">
                    <span class="text-slate-500">Total Ongkos Kirim</span>
                    <span class="text-slate-800">Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>

                @if($order->admin_fee > 0)
                <div class="flex justify-between items-center w-full md:w-1/2">
                    <span class="text-slate-500">Biaya Admin</span>
                    <span class="text-slate-800">Rp{{ number_format($order->admin_fee, 0, ',', '.') }}</span>
                </div>
                @endif

                @if($order->payment_fee > 0)
                <div class="flex justify-between items-center w-full md:w-1/2">
                    <span class="text-slate-500">Biaya Layanan</span>
                    <span class="text-slate-800">Rp{{ number_format($order->payment_fee, 0, ',', '.') }}</span>
                </div>
                @endif

                @if($order->ppn_fee > 0)
                <div class="flex justify-between items-center w-full md:w-1/2">
                    <span class="text-slate-500">PPN</span>
                    <span class="text-slate-800">Rp{{ number_format($order->ppn_fee, 0, ',', '.') }}</span>
                </div>
                @endif

                <div class="flex justify-between items-center w-full md:w-1/2 pt-2">
                    <span class="text-slate-800 font-medium">Total Pembayaran</span>
                    <span class="text-2xl font-bold text-fuchsia-600">Rp{{ number_format($order->grand_total, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Payment Method & Actions -->
            <div class="pt-6 flex flex-col md:flex-row justify-between items-center gap-4" x-data="{ showConfirmModal: false }">
                <div class="flex items-center gap-2 text-sm text-slate-600">
                    <i class="ph-fill ph-wallet text-fuchsia-500 text-lg"></i>
                    <span>Metode Pembayaran: <span class="font-bold text-slate-800">{{ $order->payment_method }}</span></span>
                </div>

                <div class="w-full md:w-auto flex gap-3 flex-col md:flex-row">
                    @if($order->status === 'Belum Bayar')
                        @if($order->payment_method === 'COD')
                        <div class="px-6 py-2.5 bg-amber-50 text-amber-700 border border-amber-200 font-medium rounded text-sm text-center flex items-center justify-center gap-2">
                            <i class="ph-fill ph-warning-circle"></i> Bayar saat pesanan tiba
                        </div>
                        @else
                        <button id="pay-button" class="w-full md:w-auto px-10 py-2.5 bg-fuchsia-600 text-white font-bold text-sm rounded hover:bg-fuchsia-700 transition-colors shadow-sm">
                            Bayar Sekarang
                        </button>
                        @endif
                    @elseif($order->status === 'Dikirim')
                        <button type="button" @click="showConfirmModal = true" class="w-full md:w-auto px-10 py-2.5 bg-fuchsia-600 text-white font-bold text-sm rounded hover:bg-fuchsia-700 transition-colors shadow-sm">
                            Pesanan Diterima
                        </button>

                        <div x-show="showConfirmModal" style="display: none;" class="fixed inset-0 z-[99] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
                            <div @click.away="showConfirmModal = false" class="bg-white rounded-lg p-6 max-w-sm w-full shadow-2xl">
                                <h3 class="text-lg font-bold text-slate-800 mb-2">Selesaikan Pesanan?</h3>
                                <p class="text-sm text-slate-500 mb-6">
                                    Pastikan pesanan Anda telah diterima dengan baik. Setelah diselesaikan, transaksi tidak dapat dibatalkan.
                                </p>
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="showConfirmModal = false" class="px-4 py-2 text-slate-500 font-bold text-sm hover:bg-slate-50 rounded">
                                        Batal
                                    </button>
                                    <form action="{{ route('orders.complete', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="px-4 py-2 bg-fuchsia-600 text-white font-bold text-sm rounded hover:bg-fuchsia-700 shadow-sm">
                                            Konfirmasi
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @elseif($order->status === 'Selesai')
                        <div class="px-6 py-2.5 text-slate-500 font-medium rounded text-sm text-center border border-slate-200 bg-slate-50 flex items-center justify-center gap-2">
                            Pesanan Selesai
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($order->status === 'Dikirim' || $order->status === 'Selesai')
        @if($order->tracking_number)
        <div class="bg-white shadow-sm border border-slate-100 rounded-lg p-5 mb-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-slate-50 rounded-full flex items-center justify-center text-slate-500">
                    <i class="ph-fill ph-truck text-xl"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-500 mb-0.5">Nomor Resi</p>
                    <p class="text-base font-bold text-slate-800">{{ $order->tracking_number }}</p>
                </div>
            </div>
            <button class="px-4 py-2 bg-white text-slate-600 text-sm font-medium rounded border border-slate-200 hover:bg-slate-50 transition-colors w-full md:w-auto">
                Lacak
            </button>
        </div>
        @endif
    @endif

</div>
@endsection

@section('scripts')
@if($order->status === 'Belum Bayar' && $order->payment_method !== 'COD' && $order->snap_token)

<script src="{{ env('MIDTRANS_IS_PRODUCTION', false) ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const payButton = document.getElementById('pay-button');

        if (payButton) {
            payButton.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Tombol Midtrans ditekan!');

                if (typeof snap === 'undefined') {
                    alert('Sistem pembayaran Midtrans sedang memuat atau terblokir. Matikan pemblokir iklan (AdBlocker) lalu refresh halaman.');
                    return;
                }

                snap.pay('{{ $order->snap_token }}', {
                    onSuccess: function(result) {
                        alert("Pembayaran berhasil!");
                        window.location.href = "{{ route('orders.index', ['status' => 'Dikemas']) }}";
                    }
                    , onPending: function(result) {
                        window.location.reload();
                    }
                    , onError: function(result) {
                        alert("Pembayaran gagal! Silakan coba lagi.");
                    }
                    , onClose: function() {
                        console.log('Customer menutup popup Midtrans');
                    }
                });
            });
        }
    });
</script>
@endif
@endsection
