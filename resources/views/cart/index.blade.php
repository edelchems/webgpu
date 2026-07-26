@extends('layouts.public')

@section('content')
@php
// Siapkan data JSON untuk dikelola oleh Alpine.js
$cartData = $cartItems->mapWithKeys(function($item) {
$stock = $item->variation ? $item->variation->stock : ($item->product ? $item->product->stock : 0);
$isAvailable = $item->product && $item->product->status === 'Tersedia' && $stock > 0;

$shop = $item->product_data['business_unit_name'] ?? 'Lainnya';

// Logika Rentang Harga (Quotation)
$isConfirmed = $item->is_confirmed ?? true;
$isPriceRange = $item->variation ? ($item->variation->is_price_range ?? false) : ($item->product->is_price_range ?? false);
$minPrice = $item->variation ? ($item->variation->min_price ?? 0) : ($item->product->min_price ?? 0);
$maxPrice = $item->variation ? ($item->variation->max_price ?? 0) : ($item->product->max_price ?? 0);

// Jika sudah dikonfirmasi admin, harga pastinya ada di JSON product_data
$price = $item->product_data['price'] ?? 0;

return [$item->id => [
'id' => $item->id,
'shop' => $shop,
'price' => $price,
'quantity' => $item->quantity,
'max_stock' => $stock,
'is_available' => $isAvailable,

// Data Quotation Baru
'is_confirmed' => (bool)$isConfirmed,
'is_price_range' => (bool)$isPriceRange,
'min_price' => $minPrice,
'max_price' => $maxPrice,
'can_checkout' => $isAvailable && (bool)$isConfirmed,

'selected' => false
]];
});

// Mengelompokkan item keranjang berdasarkan nama unit usaha
$groupedCart = $cartItems->groupBy(function($item) {
return $item->product_data['business_unit_name'] ?? 'Lainnya';
});
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="cartManager(@js($cartData))">
    <h1 class="text-3xl font-black text-slate-900 mb-8">Keranjang Belanja</h1>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- List Produk di Keranjang -->
        <div class="lg:w-2/3">
            @if($cartItems->isEmpty())
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-12 text-center">
                <div class="w-24 h-24 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center text-5xl mx-auto mb-6">
                    <i class="ph-bold ph-shopping-cart"></i>
                </div>
                <h2 class="text-xl font-bold text-slate-800 mb-2">Keranjang Anda Kosong</h2>
                <p class="text-slate-500 mb-8">Belum ada produk yang ditambahkan ke keranjang.</p>
                <a href="{{ route('home') }}" class="inline-block px-8 py-3.5 bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all">Mulai Belanja</a>
            </div>
            @else
            @foreach($groupedCart as $unitName => $itemsInUnit)
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden flex flex-col mb-6">
                <!-- Header Unit Usaha -->
                <div class="p-5 border-b border-slate-100 bg-slate-50 flex items-center gap-4">
                    <input type="checkbox" :checked="isShopSelected('{{ $unitName }}')" @click="toggleShop('{{ $unitName }}')" class="w-5 h-5 text-indigo-600 bg-white border-slate-300 rounded focus:ring-indigo-500 cursor-pointer">
                    <i class="ph-fill ph-storefront text-xl text-indigo-500"></i>
                    <span class="font-bold text-slate-800">{{ $unitName }}</span>
                </div>

                <ul class="divide-y divide-slate-100">
                    @foreach($itemsInUnit as $item)
                    @php
                    $productData = $item->product_data;
                    $stock = $item->variation ? $item->variation->stock : ($item->product ? $item->product->stock : 0);
                    $isAvailable = $item->product && $item->product->status === 'Tersedia' && $stock > 0;
                    $isService = $item->product->is_service ?? false;

                    $needReservation = $isService && ($item->reservation_date === null || $item->reservation_time === null);

                    // Penarikan Gambar Multi-Image & Fallback
                    $imagePath = $productData['image_path'] ?? null;
                    if (empty($imagePath) && $item->product) {
                    $primaryImg = $item->product->images()->where('is_primary', true)->first();
                    if ($primaryImg) {
                    $imagePath = $primaryImg->image_path;
                    } else {
                    $firstImg = $item->product->images()->first();
                    $imagePath = $firstImg ? $firstImg->image_path : null;
                    }
                    }
                    @endphp
                    <li class="p-6 flex flex-col transition-colors" :class="(!items['{{ $item->id }}'].is_available || !items['{{ $item->id }}'].is_confirmed) ? 'bg-slate-50' : 'hover:bg-slate-50'">
                        <!-- Baris Atas: Info Dasar Produk -->
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 w-full">
                            <div class="flex items-center w-full sm:w-auto gap-4">

                                <!-- Checkbox Produk (Dinamis: Hidden jika belum dikonfirmasi) -->
                                <div class="flex items-center justify-center w-5 h-5 shrink-0">
                                    <template x-if="items['{{ $item->id }}'].can_checkout">
                                        <input type="checkbox" x-model="items['{{ $item->id }}'].selected" class="w-5 h-5 text-indigo-600 bg-white border-slate-300 rounded focus:ring-indigo-500 cursor-pointer">
                                    </template>
                                    <template x-if="!items['{{ $item->id }}'].is_confirmed">
                                        <div class="w-5 h-5 rounded bg-amber-100 flex items-center justify-center border border-amber-300 cursor-help" title="Menunggu Konfirmasi Harga dari Admin">
                                            <i class="ph-bold ph-dots-three text-amber-600 text-xs"></i>
                                        </div>
                                    </template>
                                </div>

                                <!-- Gambar Thumbnail -->
                                <a href="{{ route('product.show', $item->product->slug) }}" class="w-24 h-24 sm:w-28 sm:h-28 rounded-xl overflow-hidden bg-slate-100 flex-shrink-0 border border-slate-200 relative block group">
                                    @if($isService)
                                    <div class="absolute top-0 left-0 bg-amber-500 text-white text-[8px] font-black px-2 py-1 rounded-br-lg z-10 uppercase tracking-widest shadow-sm">Jasa</div>
                                    @endif

                                    @if(!empty($imagePath))
                                    <img src="{{ Storage::url($imagePath) }}" alt="{{ $productData['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-400 group-hover:scale-105 transition-transform duration-300">
                                        <i class="ph-bold ph-image text-3xl"></i>
                                    </div>
                                    @endif
                                </a>

                                <!-- Info Mobile view -->
                                <div class="flex-1 sm:hidden">
                                    <h3 class="text-base font-bold text-slate-800 mb-1 line-clamp-2">
                                        <a href="{{ route('product.show', $item->product->slug) }}" class="hover:text-indigo-600 transition-colors">{{ $productData['name'] }}</a>
                                    </h3>
                                    @if(!empty($productData['variation_name']))
                                    <p class="text-xs text-slate-500 mb-1">Variasi: <span class="font-medium bg-slate-100 px-1.5 py-0.5 rounded">{{ $productData['variation_name'] }}</span></p>
                                    @endif

                                    <!-- Logika Tampil Harga Mobile -->
                                    <template x-if="items['{{ $item->id }}'].is_confirmed">
                                        <p class="text-indigo-600 font-bold" x-text="formatPrice(items['{{ $item->id }}'].price)"></p>
                                    </template>
                                    <template x-if="!items['{{ $item->id }}'].is_confirmed">
                                        <div class="mt-1 bg-amber-50 border border-amber-200 rounded-md p-1.5 w-fit">
                                            <p class="text-[8px] font-black text-amber-600 uppercase tracking-widest mb-0.5">Menunggu Harga</p>
                                            <p class="text-amber-800 font-bold text-xs" x-text="formatPrice(items['{{ $item->id }}'].min_price) + ' - ' + formatPrice(items['{{ $item->id }}'].max_price)"></p>
                                        </div>
                                    </template>

                                    <!-- INFO RESERVASI & CATATAN (Mobile) -->
                                    @if($needReservation || !empty($item->note))
                                    <div class="mt-2 flex flex-col gap-2">
                                        @if($needReservation)
                                        <div class="flex items-start gap-1.5 bg-amber-50 border border-amber-100 p-2 rounded-lg w-fit">
                                            <i class="ph-bold ph-calendar-plus text-amber-500 text-sm mt-0.5"></i>
                                            <div>
                                                <p class="text-[9px] font-black text-amber-800 uppercase tracking-widest leading-none mb-1">Reservasi</p>
                                                <p class="text-[10px] font-bold text-amber-950">
                                                    @if($item->reservation_date && $item->reservation_time)
                                                    {{ \Carbon\Carbon::parse($item->reservation_date)->translatedFormat('d M Y') }} | {{ \Carbon\Carbon::parse($item->reservation_time)->format('H:i') }}
                                                    @else
                                                    <span class="text-rose-500"><i class="ph-fill ph-warning-circle"></i> Belum ditentukan!</span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        @endif

                                        @if(!empty($item->note))
                                        <div class="flex items-start gap-1.5 bg-slate-50 border border-slate-100 p-2 rounded-lg w-fit max-w-full">
                                            <i class="ph-bold ph-pencil-simple text-slate-400 text-sm mt-0.5 shrink-0"></i>
                                            <div>
                                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Catatan</p>
                                                <p class="text-[10px] font-medium italic text-slate-600 break-words">"{{ $item->note }}"</p>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Info Desktop View -->
                            <div class="flex-1 min-w-0 hidden sm:block">
                                <h3 class="text-lg font-bold text-slate-800 mb-1 line-clamp-2">
                                    <a href="{{ route('product.show', $item->product->slug) }}" class="hover:text-indigo-600 transition-colors">{{ $productData['name'] }}</a>
                                </h3>
                                @if(!empty($productData['variation_name']))
                                <p class="text-sm text-slate-500 mb-2">Variasi: <span class="font-medium bg-slate-100 px-2 py-1 rounded">{{ $productData['variation_name'] }}</span></p>
                                @endif

                                <!-- Logika Tampil Harga Desktop -->
                                <template x-if="items['{{ $item->id }}'].is_confirmed">
                                    <p class="text-indigo-600 font-bold text-lg mt-1" x-text="formatPrice(items['{{ $item->id }}'].price)"></p>
                                </template>
                                <template x-if="!items['{{ $item->id }}'].is_confirmed">
                                    <div class="mt-1 bg-amber-50 border border-amber-200 rounded-lg p-2.5 w-fit">
                                        <p class="text-[9px] font-black text-amber-600 uppercase tracking-widest mb-0.5">Menunggu Harga Pasti Dari Admin</p>
                                        <p class="text-amber-800 font-bold text-sm" x-text="formatPrice(items['{{ $item->id }}'].min_price) + ' - ' + formatPrice(items['{{ $item->id }}'].max_price)"></p>
                                    </div>
                                </template>

                                @if(!$isAvailable)
                                <p class="text-xs text-red-500 font-semibold mt-1">Produk tidak tersedia / Stok habis</p>
                                @endif

                                <!-- INFO RESERVASI & CATATAN (Desktop) -->
                                @if($needReservation || !empty($item->note))
                                <div class="mt-3 flex flex-col gap-2">
                                    @if($isService)
                                    <div class="flex items-start gap-2 bg-amber-50 border border-amber-100 p-2.5 rounded-xl w-fit">
                                        <i class="ph-bold ph-calendar-plus text-amber-500 text-base mt-0.5"></i>
                                        <div>
                                            <p class="text-[10px] font-black text-amber-800 uppercase tracking-widest leading-none mb-1">Jadwal Reservasi</p>
                                            <p class="text-xs font-bold text-amber-950">
                                                @if($item->reservation_date && $item->reservation_time)
                                                {{ \Carbon\Carbon::parse($item->reservation_date)->translatedFormat('l, d F Y') }} <span class="mx-1 text-amber-400">|</span> {{ \Carbon\Carbon::parse($item->reservation_time)->format('H:i') }} WITA
                                                @else
                                                <span class="text-rose-500 flex items-center gap-1"><i class="ph-fill ph-warning-circle"></i> Jadwal belum ditentukan!</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    @endif

                                    @if(!empty($item->note))
                                    <div class="flex items-start gap-2 bg-slate-50 border border-slate-100 p-2.5 rounded-xl w-fit max-w-full">
                                        <i class="ph-bold ph-pencil-simple text-slate-400 text-base mt-0.5 shrink-0"></i>
                                        <div>
                                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Catatan Order</p>
                                            <p class="text-xs font-medium italic text-slate-600 break-words">"{{ $item->note }}"</p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                @endif
                            </div>

                            <!-- Aksi Kanan (Hapus & Edit Qty) -->
                            <div class="flex items-center justify-between sm:flex-col sm:items-end gap-3 w-full sm:w-32 mt-4 sm:mt-0">
                                <!-- Hapus Button (Triggers Modal) -->
                                <button type="button" @click="confirmDelete('{{ route('cart.destroy', $item->id) }}')" class="text-slate-400 hover:text-red-500 transition-colors flex items-center gap-1">
                                    <i class="ph-bold ph-trash text-xl"></i> Hapus
                                </button>

                                <!-- Edit Qty -->
                                <div class="flex items-center border border-slate-200 rounded-lg overflow-hidden shadow-sm" :class="(items['{{ $item->id }}'].is_price_range && items['{{ $item->id }}'].is_confirmed) ? 'bg-slate-100 opacity-60' : 'bg-white'" x-show="items['{{ $item->id }}'].is_available">
                                    
                                    <!-- Tombol Minus -->
                                    <button type="button" @click="updateQuantity('{{ $item->id }}', items['{{ $item->id }}'].quantity - 1)" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition-colors disabled:opacity-30" :disabled="items['{{ $item->id }}'].quantity <= 1 || (items['{{ $item->id }}'].is_price_range && items['{{ $item->id }}'].is_confirmed)">
                                        <i class="ph-bold ph-minus text-xs"></i>
                                    </button>
                                    
                                    <!-- Input Angka -->
                                    <input type="number" x-model.number="items['{{ $item->id }}'].quantity" @change="updateQuantity('{{ $item->id }}', items['{{ $item->id }}'].quantity)" class="w-10 h-8 text-center border-none focus:ring-0 text-slate-800 font-bold p-0 text-sm bg-transparent disabled:cursor-not-allowed -moz-appearance: textfield; [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none" min="1" :max="items['{{ $item->id }}'].max_stock" :disabled="(items['{{ $item->id }}'].is_price_range && items['{{ $item->id }}'].is_confirmed)">
                                    
                                    <!-- Tombol Plus -->
                                    <button type="button" @click="updateQuantity('{{ $item->id }}', items['{{ $item->id }}'].quantity + 1)" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition-colors disabled:opacity-30" :disabled="items['{{ $item->id }}'].quantity >= items['{{ $item->id }}'].max_stock || (items['{{ $item->id }}'].is_price_range && items['{{ $item->id }}'].is_confirmed)">
                                        <i class="ph-bold ph-plus text-xs"></i>
                                    </button>
                                
                                </div>
                                
                                <!-- Pesan Kunci Jml -->
                                <template x-if="items['{{ $item->id }}'].is_price_range && items['{{ $item->id }}'].is_confirmed">
                                    <p class="text-[8px] text-emerald-600 font-bold text-right leading-tight mt-1">Jml dikunci karena<br>harga disetujui</p>
                                </template>
                            </div>
                        </div>

                    </li>
                    @endforeach
                </ul>
            </div>
            @endforeach
            @endif
        </div>

        <!-- Ringkasan Belanja -->
        @if($cartItems->isNotEmpty())
        <div class="lg:w-1/3">
            <div class="bg-white rounded-[2rem] border border-slate-100 p-8 shadow-sm sticky top-8">
                <h2 class="text-xl font-black text-slate-800 mb-6">Ringkasan Belanja</h2>

                <div class="space-y-4 mb-6 pb-6 border-b border-slate-100">
                    <div class="flex justify-between text-slate-600">
                        <span x-text="`Total Harga (${totalSelectedItems} barang/sesi)`">Total Harga (0 barang)</span>
                        <span class="font-bold" x-text="formatPrice(totalPrice)">Rp 0</span>
                    </div>
                </div>

                <div class="flex justify-between items-center mb-8">
                    <span class="text-slate-800 font-bold">Total Belanja</span>
                    <span class="text-2xl font-black text-indigo-600" x-text="formatPrice(totalPrice)">Rp 0</span>
                </div>

                <form action="{{ route('checkout.index') }}" method="GET" @submit.prevent="if(totalSelectedItems > 0) $el.submit()">
                    <template x-for="item in selectedItems" :key="item.id">
                        <input type="hidden" name="selected_items[]" :value="item.id">
                    </template>
                    <button type="submit" class="w-full px-8 py-4 bg-slate-900 text-white font-bold rounded-xl shadow-lg shadow-slate-200 transition-all transform flex justify-center items-center gap-2" :class="{'opacity-50 cursor-not-allowed': totalSelectedItems === 0, 'hover:bg-indigo-600 hover:shadow-indigo-200 hover:-translate-y-0.5': totalSelectedItems > 0}" :disabled="totalSelectedItems === 0">
                        <span>Checkout</span> <i class="ph-bold ph-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div x-show="deleteModalOpen" style="display: none;" class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div x-show="deleteModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" @click="deleteModalOpen = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div @click.outside="deleteModalOpen = false" x-show="deleteModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-sm border border-slate-100">

                <div class="px-8 py-10">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="ph-bold ph-trash text-4xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-800" id="modal-title">Hapus Produk?</h3>
                        <p class="text-sm text-slate-500 mt-2">Apakah Anda yakin ingin menghapus produk ini dari keranjang belanja?</p>
                    </div>
                </div>

                <div class="bg-slate-50 px-6 py-4 grid grid-cols-2 gap-4 border-t border-slate-100">
                    <button @click="deleteModalOpen = false" type="button" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl bg-white hover:bg-slate-50 transition-colors shadow-sm text-slate-700 font-semibold text-sm">
                        Batal
                    </button>
                    <form :action="deleteUrl" method="POST" class="m-0 p-0 w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2.5 border border-transparent rounded-xl bg-red-600 hover:bg-red-700 transition-colors shadow-sm text-white font-semibold text-sm">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('cartManager', (initialItems) => ({
            items: initialItems
            , deleteModalOpen: false
            , deleteUrl: '',

            confirmDelete(url) {
                this.deleteUrl = url;
                this.deleteModalOpen = true;
            },

            get selectedItems() {
                return Object.values(this.items).filter(item => item.selected && item.can_checkout);
            }
            , get totalSelectedItems() {
                return this.selectedItems.reduce((total, item) => total + parseInt(item.quantity), 0);
            }
            , get totalPrice() {
                return this.selectedItems.reduce((total, item) => total + (item.price * item.quantity), 0);
            }
            , isShopSelected(shopName) {
                // Hanya hitung item yang bisa dicheckout
                const shopItems = Object.values(this.items).filter(item => item.shop === shopName && item.can_checkout);
                return shopItems.length > 0 && shopItems.every(item => item.selected);
            }
            , toggleShop(shopName) {
                const newValue = !this.isShopSelected(shopName);
                Object.values(this.items).forEach(item => {
                    // Hanya centang item yang punya harga pasti
                    if (item.shop === shopName && item.can_checkout) {
                        item.selected = newValue;
                    }
                });
            }
            , async updateQuantity(id, newQuantity) {
                const item = this.items[id];
                
                // Cegah update HANYA JIKA ini produk rentang harga dan SUDAH dikonfirmasi admin
                if(item.is_price_range && item.is_confirmed) {
                    alert('Jumlah tidak dapat diubah karena harga telah ditetapkan oleh Admin untuk kuantitas ini. Silakan hapus dan masukkan ulang ke keranjang jika ingin mengubah jumlah.');
                    return;
                }

                newQuantity = parseInt(newQuantity);
                if (isNaN(newQuantity) || newQuantity < 1) newQuantity = 1;

                if (newQuantity > item.max_stock) {
                    alert('Stok tidak mencukupi! Sisa stok: ' + item.max_stock);
                    newQuantity = item.max_stock;
                }

                if (item.quantity === newQuantity) {
                    item.quantity = newQuantity;
                    return;
                }

                const oldQuantity = item.quantity;
                item.quantity = newQuantity; // Optimistic update

                try {
                    const response = await fetch(`/cart/${id}`, {
                        method: 'PATCH'
                        , headers: {
                            'Content-Type': 'application/json'
                            , 'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            , 'Accept': 'application/json'
                        }
                        , body: JSON.stringify({
                            quantity: newQuantity
                        })
                    });

                    const data = await response.json();
                    if (!data.success) {
                        item.quantity = oldQuantity; // Revert
                        alert(data.message || 'Gagal mengubah jumlah');
                    }
                } catch (error) {
                    item.quantity = oldQuantity; // Revert
                    alert('Terjadi kesalahan jaringan');
                }
            }
            , formatPrice(price) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency'
                    , currency: 'IDR'
                    , minimumFractionDigits: 0
                    , maximumFractionDigits: 0
                }).format(price);
            }
        }));
    });

</script>
@endsection
