@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8" x-data="productManager()">

    <!-- Header & Breadcrumb -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-6">
        <div>
            <div class="flex items-center text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">
                <a href="#" class="hover:text-violet-600 transition-colors">Unit Usaha Saya</a>
                <i class="ph-bold ph-caret-right mx-2 text-[8px]"></i>
                <span class="text-violet-600">{{ $unit->name }}</span>
            </div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Katalog Produk</h1>
            <p class="text-xs font-bold text-slate-500 mt-1 uppercase tracking-wider">Kelola ketersediaan produk khusus unit ini.</p>
        </div>

        <a href="{{ route('operator.units.products.create', $unit->id) }}" class="inline-flex items-center justify-center px-6 py-3.5 bg-violet-900 text-white text-sm uppercase tracking-widest font-black rounded-2xl shadow-xl shadow-violet-200/50 hover:bg-violet-950 transform hover:-translate-y-1 transition-all">
            <i class="ph-bold ph-plus-circle text-lg mr-2"></i> Tambah Produk
        </a>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-xs font-bold uppercase tracking-wider flex items-center shadow-sm">
        <i class="ph-fill ph-check-circle text-lg mr-3"></i>
        {{ session('success') }}
    </div>
    @endif

    <!-- Table Container -->
    <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm shadow-slate-200/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-slate-400 text-[10px] uppercase tracking-[0.2em] font-black">
                        <th class="px-6 py-5">Informasi Produk</th>
                        <th class="px-6 py-5">Kategori & Variasi</th>
                        <th class="px-6 py-5">Harga & Stok (Dasar)</th>
                        <th class="px-6 py-5">Status Tampil</th>
                        <th class="px-6 py-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-50">
                    @forelse($products as $product)

                    <!-- Logika Pencarian Foto Sampul (Otomatis Handle Legacy & Multi-Image) -->
                    @php
                    $coverImage = $product->images->where('is_primary', true)->first();
                    $imageUrl = $coverImage
                    ? asset('storage/' . $coverImage->image_path)
                    : ($product->image_path ? asset('storage/' . $product->image_path) : 'https://ui-avatars.com/api/?name='.urlencode($product->name).'&color=4c1d95&background=ede9fe');
                    @endphp

                    <tr class="hover:bg-violet-50/30 transition-colors group">

                        <!-- Kolom Info Produk -->
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-16 h-16 rounded-2xl bg-white overflow-hidden flex-shrink-0 border border-slate-100 shadow-sm p-0.5">
                                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-xl">
                                </div>
                                <div>
                                    <h3 class="font-black text-slate-800 text-sm md:text-base leading-tight mb-1.5 group-hover:text-violet-700 transition-colors">{{ $product->name }}</h3>
                                    <p class="text-[10px] font-bold text-slate-400 font-mono bg-slate-50 border border-slate-100 inline-block px-2 py-0.5 rounded-md">ID: {{ Str::limit($product->slug, 10) }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- Kolom Kategori & Variasi -->
                        <td class="px-6 py-4">
                            <div class="font-black text-slate-700 text-xs uppercase tracking-wider">{{ $product->category->name ?? '-' }}</div>
                            <div class="text-[10px] font-bold text-slate-400 mt-1 uppercase">{{ $product->businessField->name ?? '-' }}</div>

                            @if($product->variations->count() > 0)
                            <div class="inline-flex items-center mt-2.5 px-2.5 py-1 bg-violet-50 text-violet-700 rounded-lg text-[10px] font-black uppercase tracking-widest border border-violet-100 shadow-sm">
                                <i class="ph-fill ph-circles-three-plus mr-1.5 text-xs"></i> {{ $product->variations->count() }} Variasi
                            </div>
                            @endif
                        </td>

                        <!-- Kolom Harga & Stok -->
                        <td class="px-6 py-4">
                            
                            @if($product->variations->count() > 0)
                                <!-- Skenario 1: Produk Punya Variasi -->
                                <div class="text-[9px] font-black text-violet-400 uppercase tracking-widest mb-0.5">Mulai Dari</div>
                                <div class="font-black text-violet-950 text-base tracking-tight">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            
                            @elseif($product->is_price_range)
                                <!-- Skenario 2: Produk Tunggal (Rentang Harga) -->
                                <div class="text-[9px] font-black text-amber-500 uppercase tracking-widest mb-0.5">Rentang Harga</div>
                                <div class="font-black text-violet-950 text-[13px] tracking-tight flex items-center">
                                    Rp {{ number_format($product->min_price, 0, ',', '.') }} 
                                    <span class="mx-1.5 text-slate-300">-</span> 
                                    Rp {{ number_format($product->max_price, 0, ',', '.') }}
                                </div>
                            
                            @else
                                <!-- Skenario 3: Produk Tunggal (Harga Tetap) -->
                                <div class="font-black text-violet-950 text-base tracking-tight">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            @endif

                            <div class="text-[11px] font-bold mt-1.5 flex items-center uppercase tracking-wider" :class="{{ $product->stock }} > 5 ? 'text-emerald-500' : 'text-rose-500'">
                                <span class="mr-1 text-slate-400">{{ $product->variations->count() > 0 ? 'Total Stok:' : 'Sisa Stok:' }}</span>
                                {{ $product->stock }}
                            </div>
                        </td>

                        <!-- Kolom Status Tampil -->
                        <td class="px-6 py-4">
                            <div class="relative w-40">
                                <select @change="updateStatus({{ $product->id }}, $event.target.value)" class="appearance-none w-full pl-4 pr-10 py-2.5 rounded-xl font-black text-[10px] uppercase tracking-widest border cursor-pointer outline-none transition-colors shadow-sm focus:ring-2 focus:ring-violet-200" :class="getStatusClasses('{{ $product->status }}')" id="status-{{ $product->id }}">
                                    <option value="Tersedia" {{ $product->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="Habis" {{ $product->status == 'Habis' ? 'selected' : '' }}>Habis</option>
                                    <option value="Coming Soon" {{ $product->status == 'Coming Soon' ? 'selected' : '' }}>Coming Soon</option>
                                    <option value="Draft" {{ $product->status == 'Draft' ? 'selected' : '' }}>Draft (Sembunyi)</option>
                                </select>
                                <i class="ph-bold ph-caret-down absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none transition-colors" :class="getStatusIconColor('{{ $product->status }}')" id="status-icon-{{ $product->id }}"></i>
                            </div>
                        </td>

                        <!-- Kolom Aksi -->
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('operator.units.products.variations', ['unit' => $unit->id, 'product' => $product->id]) }}" class="w-9 h-9 inline-flex items-center justify-center rounded-xl bg-violet-50 border border-violet-100 text-violet-600 hover:bg-violet-600 hover:text-white hover:shadow-md hover:shadow-violet-200 transition-all" title="Kelola Varian">
                                    <i class="ph-bold ph-list-dashes text-base"></i>
                                </a>

                                <a href="{{ route('operator.units.products.edit', [$unit->id, $product->id]) }}" class="w-9 h-9 inline-flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-violet-600 hover:border-violet-200 shadow-sm hover:shadow-md hover:shadow-violet-100 transition-all" title="Edit Produk">
                                    <i class="ph-bold ph-pencil-simple text-base"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">
                            <div class="w-24 h-24 mx-auto bg-violet-50/50 rounded-full flex items-center justify-center mb-5 border-2 border-dashed border-violet-100">
                                <i class="ph-fill ph-package text-5xl text-violet-200"></i>
                            </div>
                            <h3 class="text-xl font-black text-slate-800 mb-2 tracking-tight">Katalog Masih Kosong</h3>
                            <p class="text-slate-500 font-medium text-sm max-w-sm mx-auto mb-6">Unit <strong class="text-violet-600 font-black">{{ $unit->name }}</strong> belum memiliki produk yang dipublikasikan.</p>
                            <a href="{{ route('operator.units.products.create', $unit->id) }}" class="inline-flex items-center justify-center px-6 py-3 bg-white border border-violet-200 text-violet-700 text-xs font-black uppercase tracking-widest rounded-xl shadow-sm hover:bg-violet-50 transition-colors">
                                <i class="ph-bold ph-plus mr-2"></i> Tambah Sekarang
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Toast Notification -->
    <div x-show="toast.show" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4" class="fixed bottom-8 right-8 flex items-center p-4 bg-violet-950 text-white rounded-2xl shadow-2xl shadow-violet-900/20 z-50 border border-violet-800">
        <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center mr-3">
            <i class="ph-fill ph-check-circle text-lg"></i>
        </div>
        <span class="font-bold text-sm tracking-wide" x-text="toast.message"></span>
    </div>

</div>
@endsection


@section('scripts')
<style>
    /* Mencegah UI berkedip saat pertama kali dimuat */
    [x-cloak] {
        display: none !important;
    }

</style>

<script>
    function productManager() {
        return {
            toast: {
                show: false
                , message: ''
            },

            updateStatus(productId, newStatus) {
                fetch(`/operator/business-units/{{ $unit->id }}/products/${productId}/status`, {
                        method: 'PATCH'
                        , headers: {
                            'Content-Type': 'application/json'
                            , 'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            , 'Accept': 'application/json'
                        }
                        , body: JSON.stringify({
                            status: newStatus
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.toast.message = "Status diperbarui menjadi " + newStatus;
                            this.toast.show = true;
                            setTimeout(() => {
                                this.toast.show = false
                            }, 3000);

                            const selectEl = document.getElementById('status-' + productId);
                            selectEl.className = `appearance-none w-full pl-4 pr-10 py-2.5 rounded-xl font-black text-[10px] uppercase tracking-widest border cursor-pointer outline-none transition-colors shadow-sm focus:ring-2 focus:ring-violet-200 ` + this.getStatusClasses(newStatus);

                            const iconEl = document.getElementById('status-icon-' + productId);
                            iconEl.className = `ph-bold ph-caret-down absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none transition-colors ` + this.getStatusIconColor(newStatus);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Gagal mengubah status. Periksa koneksi Anda.');
                    });
            },

            getStatusClasses(status) {
                if (status === 'Tersedia') return 'bg-emerald-50 border-emerald-200 text-emerald-700';
                if (status === 'Habis') return 'bg-rose-50 border-rose-200 text-rose-700';
                if (status === 'Coming Soon') return 'bg-amber-50 border-amber-200 text-amber-700';
                return 'bg-slate-50 border-slate-200 text-slate-500'; // Draft
            },

            getStatusIconColor(status) {
                if (status === 'Tersedia') return 'text-emerald-500';
                if (status === 'Habis') return 'text-rose-500';
                if (status === 'Coming Soon') return 'text-amber-500';
                return 'text-slate-400'; // Draft
            }
        }
    }

</script>
@endsection
