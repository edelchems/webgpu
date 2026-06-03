@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-8" x-data="variationManager()">

    <div class="mb-8 border-b border-slate-100 pb-6 flex items-center justify-between">
        <div>
            <div class="flex items-center text-sm font-bold text-slate-400 mb-2">
                <a href="{{ route('operator.units.products.index', $unit->id) }}" class="hover:text-indigo-600 transition-colors">Katalog</a>
                <i class="ph-bold ph-caret-right mx-2 text-xs"></i>
                <span class="text-indigo-600">Kelola Varian</span>
            </div>
            <h1 class="text-3xl font-black text-slate-800">Manajemen Varian Produk</h1>
        </div>
        <a href="{{ route('operator.units.products.index', $unit->id) }}" class="w-10 h-10 bg-slate-100 text-slate-500 rounded-full flex items-center justify-center hover:bg-red-100 hover:text-red-500 transition-colors">
            <i class="ph-bold ph-x text-xl"></i>
        </a>
    </div>

    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5 mb-8">
        <div class="w-20 h-20 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 shrink-0">
            <img src="{{ $product->image_url }}" alt="Produk" class="w-full h-full object-cover">
        </div>
        <div>
            <h2 class="text-xl font-black text-slate-800">{{ $product->name }}</h2>
            <p class="text-slate-500 text-sm mt-1">Kategori: {{ $product->category->name }} &bull; Total Varian Saat Ini: {{ $product->variations->count() }}</p>
        </div>
    </div>

    @if($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-600 rounded-2xl text-sm font-bold">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('operator.units.products.variations.update', [$unit->id, $product->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') 
        
        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm space-y-4">

            <template x-for="(variation, index) in variations" :key="variation.unique_key">
                <div class="flex flex-col md:flex-row items-start gap-5 p-5 bg-slate-50/50 rounded-2xl border relative group transition-all" :class="variation.imageError ? 'border-red-300 bg-red-50' : 'border-slate-200 hover:border-indigo-300'">

                    <template x-if="variation.id">
                        <input type="hidden" :name="`variations[${index}][id]`" :value="variation.id">
                    </template>

                    <div class="flex-shrink-0 relative">
                        <label class="block text-[9px] uppercase tracking-widest font-black text-slate-400 mb-2 text-center md:text-left">Foto Varian</label>
                        <div class="relative w-full md:w-28 h-24 md:h-28 bg-white border-2 border-dashed rounded-xl overflow-hidden flex items-center justify-center cursor-pointer transition-colors" :class="variation.imageError ? 'border-red-400' : 'border-slate-300 hover:border-indigo-500 hover:bg-indigo-50'" @click="document.getElementById('var-img-' + index).click()">

                            <div x-show="!variation.imagePreview" class="flex flex-col items-center text-slate-300">
                                <i class="ph-bold ph-camera text-2xl mb-1"></i>
                            </div>
                            <img x-show="variation.imagePreview" :src="variation.imagePreview" class="absolute inset-0 w-full h-full object-cover bg-white">
                        </div>
                        <p x-show="variation.imageError" x-text="variation.imageError" class="absolute -bottom-6 text-red-500 text-[10px] font-bold w-full text-center bg-white border border-red-100 rounded z-10"></p>
                        <input type="file" :name="`variations[${index}][image]`" :id="'var-img-' + index" class="hidden" accept="image/*" @change="previewVarImage($event, index)">
                    </div>

                    <div class="flex-1 w-full flex flex-col gap-4 mt-2 md:mt-0">
                        
                        <div class="w-full">
                            <label class="block text-[9px] uppercase tracking-widest font-black text-slate-400 mb-2">Nama Variasi <span class="text-red-500">*</span></label>
                            <input type="text" :name="`variations[${index}][name]`" x-model="variation.name" required placeholder="Contoh: Merah XL" class="w-full px-4 py-3.5 bg-white border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 text-sm font-bold text-slate-800">
                        </div>

                        <div class="flex flex-wrap md:flex-nowrap items-start gap-4">
                            
                            <div class="flex-1 min-w-[200px]">
                                <div class="flex items-center justify-between mb-2">
                                    <label class="block text-[9px] uppercase tracking-widest font-black text-slate-400">Harga (Rp) <span class="text-red-500">*</span></label>
                                    <label class="flex items-center cursor-pointer">
                                        <span class="mr-1.5 text-[8px] font-bold uppercase tracking-wider" :class="variation.isRange ? 'text-indigo-600' : 'text-slate-400'">Rentang</span>
                                        <div class="relative">
                                            <input type="checkbox" :name="`variations[${index}][is_price_range]`" x-model="variation.isRange" value="1" class="sr-only">
                                            <div class="block w-6 h-3 rounded-full transition-colors" :class="variation.isRange ? 'bg-indigo-500' : 'bg-slate-200'"></div>
                                            <div class="dot absolute left-0.5 top-0.5 bg-white w-2 h-2 rounded-full transition transform" :class="variation.isRange ? 'translate-x-3' : ''"></div>
                                        </div>
                                    </label>
                                </div>

                                <div x-show="!variation.isRange">
                                    <input type="number" :name="`variations[${index}][price]`" x-model="variation.price" :required="!variation.isRange" min="0" placeholder="0" class="w-full px-4 py-3.5 bg-white border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 text-sm font-black text-indigo-600">
                                </div>

                                <div x-show="variation.isRange" class="flex items-center gap-1.5" style="display: none;">
                                    <input type="number" :name="`variations[${index}][min_price]`" x-model="variation.min_price" :required="variation.isRange" placeholder="Min" min="0" class="w-full px-3 py-3.5 bg-white border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 text-sm font-black text-indigo-600 text-center">
                                    <span class="text-slate-300 font-bold">-</span>
                                    <input type="number" :name="`variations[${index}][max_price]`" x-model="variation.max_price" :required="variation.isRange" placeholder="Max" min="0" class="w-full px-3 py-3.5 bg-white border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 text-sm font-black text-indigo-600 text-center">
                                </div>
                            </div>

                            <div class="w-full md:w-32 shrink-0">
                                <label class="block text-[9px] uppercase tracking-widest font-black text-amber-500 mb-2">Poin Staf</label>
                                <input type="number" :name="`variations[${index}][reward_points]`" x-model="variation.reward_points" placeholder="0" min="0" class="w-full px-3 py-3.5 bg-amber-50/30 border border-amber-200 rounded-xl outline-none focus:ring-2 focus:ring-amber-500 text-sm font-bold text-amber-900 text-center">
                            </div>

                            <div class="w-full md:w-24 shrink-0">
                                <label class="block text-[9px] uppercase tracking-widest font-black text-slate-400 mb-2">Stok <span class="text-red-500">*</span></label>
                                <input type="number" :name="`variations[${index}][stock]`" x-model="variation.stock" required min="0" class="w-full px-3 py-3.5 bg-white border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 text-sm font-bold text-slate-800 text-center">
                            </div>
                        </div>
                    </div>

                    <div class="absolute -top-3 -right-3 md:relative md:top-0 md:right-0 md:pt-6 opacity-100 md:opacity-0 group-hover:opacity-100 transition-opacity shrink-0">
                        <button type="button" @click="removeVariation(index)" x-show="variations.length > 1" title="Hapus Variasi Ini" class="w-8 h-8 flex items-center justify-center bg-white border border-red-200 text-red-500 hover:bg-red-500 hover:text-white rounded-full shadow-sm transition-colors">
                            <i class="ph-bold ph-x md:ph-trash"></i>
                        </button>
                    </div>
                </div>
            </template>

            <button type="button" @click="addVariation()" class="mt-6 px-5 py-4 border-2 border-dashed border-indigo-200 bg-indigo-50/50 text-indigo-600 font-bold rounded-2xl hover:bg-indigo-100 hover:border-indigo-300 w-full flex items-center justify-center transition-colors">
                <i class="ph-bold ph-plus-circle text-xl mr-2"></i> Tambah Varian Baru
            </button>
        </div>

        <div class="flex items-center justify-end gap-4 pt-6">
            <a href="{{ route('operator.units.products.index', $unit->id) }}" class="px-8 py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-200 transition-colors">Batal</a>
            <button type="submit" class="px-10 py-4 bg-slate-900 text-white font-bold rounded-2xl shadow-xl shadow-slate-200 hover:bg-indigo-600 transition-all transform hover:-translate-y-1 flex items-center">
                <i class="ph-bold ph-floppy-disk text-lg mr-2"></i> Simpan Perubahan Varian
            </button>
        </div>
    </form>
</div>

@endsection

@section('scripts')
@php
$mappedVariations = $product->variations->map(function($v) {
    return [
        'id' => $v->id,
        'name' => $v->name,
        
        'isRange' => (bool) $v->is_price_range, 
        'price' => $v->price,
        'min_price' => $v->min_price,
        'max_price' => $v->max_price,
        
        'reward_points' => $v->reward_points ?? 0, // <-- TARIK DATA POIN DARI DB
        
        'stock' => $v->stock,
        'imagePreview' => $v->image_path ? asset('storage/' . $v->image_path) : null,
        'imageError' => '',
        'unique_key' => uniqid() 
    ];
})->toArray();
@endphp

<script>
    function variationManager() {
        return {
            variations: @json($mappedVariations),

            addVariation() {
                this.variations.push({
                    id: null, 
                    name: '',
                    
                    isRange: false,
                    price: '',
                    min_price: '',
                    max_price: '',
                    
                    reward_points: 0, // <-- DEFAULT POIN = 0 UNTUK VARIAN BARU

                    stock: '',
                    imagePreview: null,
                    imageError: '',
                    unique_key: Date.now() 
                });
            },

            removeVariation(index) {
                if (this.variations.length > 1) {
                    if (confirm('Yakin ingin menghapus variasi ini? Jika Anda menekan "Simpan", data ini akan terhapus permanen.')) {
                        this.variations.splice(index, 1);
                    }
                }
            },

            previewVarImage(event, index) {
                const file = event.target.files[0];
                this.variations[index].imageError = '';

                if (file) {
                    if (file.size > 2097152) { // Max 2MB
                        this.variations[index].imageError = 'File maksimal 2MB!';
                        this.variations[index].imagePreview = null;
                        event.target.value = '';
                        return;
                    }
                    this.variations[index].imagePreview = URL.createObjectURL(file);
                }
            }
        }
    }
</script>
@endsection