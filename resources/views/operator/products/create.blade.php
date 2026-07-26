@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-8" x-data="productForm()">

    <div class="mb-8 flex items-center justify-between border-b border-slate-100 pb-6">
        <div>
            <div class="flex items-center text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">
                <a href="{{ route('operator.units.products.index', $unit->id) }}" class="hover:text-violet-600 transition-colors">Katalog {{ $unit->name }}</a>
                <i class="ph-bold ph-caret-right mx-2 text-[8px]"></i>
                <span class="text-violet-600">Tambah Produk</span>
            </div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Detail Produk Baru</h1>
            <p class="text-xs text-slate-500 font-bold mt-1 uppercase tracking-wider">Mengunggah katalog untuk: <span class="text-violet-600">{{ $unit->name }}</span></p>
        </div>
        <a href="{{ route('operator.units.products.index', $unit->id) }}" class="w-10 h-10 bg-slate-100 text-slate-500 rounded-2xl flex items-center justify-center hover:bg-rose-100 hover:text-rose-600 transition-all shadow-sm">
            <i class="ph-bold ph-x text-xl"></i>
        </a>
    </div>

    @if($errors->any())
    <div class="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl text-xs font-bold shadow-sm">
        <div class="flex items-center gap-2 mb-2">
            <i class="ph-fill ph-warning-circle text-lg"></i>
            <span>Terdapat kesalahan input:</span>
        </div>
        <ul class="list-disc pl-8 space-y-1">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('operator.units.products.store', $unit->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <div class="flex flex-col lg:flex-row gap-8">

            <div class="w-full lg:w-1/3 space-y-6">

                <div class="bg-white p-6 rounded-[2rem] border-2 border-violet-200 shadow-sm shadow-slate-200/50">
                    <div class="flex justify-between items-end mb-4">
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest">Foto Produk</label>
                        <span class="text-[10px] font-bold text-violet-600 bg-violet-50 px-2 py-0.5 rounded uppercase">Maks 5 Foto</span>
                    </div>

                    <div class="grid grid-cols-4 gap-3">
                        <template x-for="(img, index) in images" :key="index">
                            <div :class="index === 0 ? 'col-span-4 aspect-[4/3]' : 'col-span-1 aspect-square'" class="relative bg-slate-50 border-2 border-dashed rounded-2xl overflow-hidden flex flex-col items-center justify-center group cursor-pointer transition-all" :class="img.error ? 'border-rose-400 bg-rose-50' : 'border-slate-200 hover:border-violet-300 hover:bg-violet-50/30'" @click="triggerInput(index)">

                                <div x-show="index === 0 && !img.preview" class="absolute top-3 left-3 flex items-center gap-1">
                                    <span class="text-rose-500 font-black text-lg">*</span>
                                </div>

                                <template x-if="!img.preview">
                                    <div class="text-center p-2">
                                        <i class="ph-fill ph-image transition-colors" :class="[img.error ? 'text-rose-300' : 'text-slate-200 group-hover:text-violet-400', index === 0 ? 'text-5xl mb-2' : 'text-2xl mb-1']"></i>
                                        <p class="font-black uppercase tracking-widest" :class="[img.error ? 'text-rose-500' : 'text-slate-400', index === 0 ? 'text-[10px]' : 'text-[8px]']" x-text="index === 0 ? 'Foto Utama' : 'Tambah'"></p>
                                    </div>
                                </template>

                                <template x-if="img.preview">
                                    <img :src="img.preview" class="absolute inset-0 w-full h-full object-cover">
                                </template>

                                <div x-show="img.preview" class="absolute inset-0 bg-violet-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-[2px]">
                                    <span class="text-white font-black bg-white/20 border border-white/30 rounded-xl uppercase tracking-widest shadow-sm" :class="index === 0 ? 'text-[10px] px-4 py-2' : 'text-[8px] px-2 py-1'">Ganti</span>
                                </div>

                                <button type="button" x-show="img.preview && index !== 0" @click.stop="removeImage(index)" class="absolute top-1.5 right-1.5 w-6 h-6 bg-rose-500 text-white rounded-full flex items-center justify-center shadow-md opacity-0 group-hover:opacity-100 hover:bg-rose-600 transition-all z-10">
                                    <i class="ph-bold ph-trash text-[10px]"></i>
                                </button>

                                <div x-show="img.preview && index === 0" class="absolute top-3 left-3 bg-violet-600/90 backdrop-blur-sm text-white text-[9px] font-black px-2.5 py-1 rounded-lg shadow-sm uppercase tracking-widest border border-white/20 z-10">
                                    Sampul
                                </div>
                            </div>
                        </template>
                    </div>

                    <template x-for="(img, index) in images" :key="'input-'+index">
                        <input type="file" :name="'images['+index+']'" :id="'img-input-'+index" class="hidden" accept="image/*" @change="previewImage($event, index)">
                    </template>

                    <p x-show="hasImageError" x-cloak class="text-rose-500 text-[10px] font-bold mt-4 bg-rose-50 p-2.5 rounded-xl border border-rose-100 uppercase tracking-wider flex items-center gap-2">
                        <i class="ph-fill ph-warning-circle text-sm"></i> Terdapat file gambar yang melebihi batas 2MB.
                    </p>
                    @error('images.*') <p class="text-rose-500 text-[10px] font-bold mt-3 uppercase tracking-wider">{{ $message }}</p> @enderror
                </div>

                <div class="bg-white p-6 rounded-[2rem] border-2 border-violet-200 shadow-sm shadow-slate-200/50 space-y-6">
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Status Publikasi</label>
                        <div class="relative">
                            <select name="status" class="appearance-none w-full px-5 py-3.5 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 outline-none font-bold text-sm text-slate-700 cursor-pointer transition-all">
                                <option value="Tersedia">Tersedia (Langsung Tampil)</option>
                                <option value="Draft">Simpan Saja (Draft)</option>
                            </select>
                            <i class="ph-bold ph-caret-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-50">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2">
                                <i class="ph-bold ph-clock-countdown text-violet-600 text-lg"></i>
                                <span class="text-sm font-black text-slate-800">Sistem PO</span>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="is_preorder" value="0">
                                <input type="checkbox" name="is_preorder" value="1" x-model="isPreorder" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-violet-600"></div>
                            </label>
                        </div>

                        <div x-show="isPreorder" x-cloak x-transition class="space-y-4 bg-violet-50/50 p-4 rounded-2xl border border-violet-100">
                            <div class="flex gap-4">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="preorder_type" value="days" x-model="poType" class="text-violet-600 focus:ring-violet-500">
                                    <span class="text-xs font-bold text-slate-700">Durasi (Hari)</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="preorder_type" value="date" x-model="poType" class="text-violet-600 focus:ring-violet-500">
                                    <span class="text-xs font-bold text-slate-700">Tanggal Pasti</span>
                                </label>
                            </div>
                            <input x-show="poType === 'days'" type="number" name="preorder_days" min="1" value="{{ old('preorder_days') }}" placeholder="Contoh: 7" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-bold text-violet-950 focus:border-violet-500 outline-none">
                            <input x-show="poType === 'date'" type="date" name="preorder_date" value="{{ old('preorder_date') }}" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-bold text-violet-950 focus:border-violet-500 outline-none">
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-2/3 space-y-6">
                <div class="bg-white p-8 rounded-[2rem] border-2 border-violet-200 shadow-sm shadow-slate-200/50 space-y-6">
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Nama Produk <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Jaket Bomber FTK Premium" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 outline-none transition-all font-bold text-slate-900">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Kategori <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <select name="category_id" required class="appearance-none w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-violet-500/20 outline-none font-bold text-slate-800 cursor-pointer">
                                    <option value="" disabled selected>Pilih Kategori...</option>
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                <i class="ph-bold ph-caret-down absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Jenis Produk <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <select name="business_field_id" required class="appearance-none w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-violet-500/20 outline-none font-bold text-slate-800 cursor-pointer">
                                    <option value="" disabled selected>Pilih Jenis...</option>
                                    @foreach($fields as $field)
                                    <option value="{{ $field->id }}" {{ old('business_field_id') == $field->id ? 'selected' : '' }}>{{ $field->name }}</option>
                                    @endforeach
                                </select>
                                <i class="ph-bold ph-caret-down absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-100">
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Deskripsi Produk</label>
                        <input type="hidden" name="description" id="description-input" value="{{ old('description') }}">
                        <div id="editor-container" class="rounded-b-sm">{!! old('description') !!}</div>
                    </div>
                </div>
            </div>

        </div>

        <div class="w-full space-y-6">
            <div class="bg-white p-8 rounded-[2rem] border-2 border-violet-200 shadow-sm shadow-slate-200/50">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 pb-6 border-b border-slate-50 gap-4">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight">Harga & Variasi</h3>
                        <p class="text-xs text-slate-500 font-bold uppercase tracking-wider mt-1">Aktifkan untuk varian warna/ukuran.</p>
                    </div>
                    <label class="flex items-center cursor-pointer shrink-0">
                        <span class="mr-3 text-xs font-black uppercase tracking-widest" :class="hasVariations ? 'text-violet-600' : 'text-slate-400'">Gunakan Variasi</span>
                        <div class="relative">
                            <input type="checkbox" name="has_variations" x-model="hasVariations" class="sr-only">
                            <div class="block w-12 h-6 rounded-full transition-colors duration-300" :class="hasVariations ? 'bg-violet-600' : 'bg-slate-200'"></div>
                            <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition transform duration-300 shadow-sm" :class="hasVariations ? 'translate-x-6' : ''"></div>
                        </div>
                    </label>
                </div>

                <div x-show="!hasVariations" class="space-y-6">
                    <div class="grid grid-cols-1">

                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest">Harga Jual (Rp) <span class="text-rose-500">*</span></label>
                                <label class="flex items-center cursor-pointer group" title="Aktifkan untuk Harga Rentang (Quotation)">
                                    <span class="mr-2 text-[10px] font-bold uppercase tracking-wider transition-colors" :class="isSinglePriceRange ? 'text-violet-600' : 'text-slate-400'">Rentang Harga</span>
                                    <div class="relative">
                                        <input type="checkbox" name="is_price_range" x-model="isSinglePriceRange" value="1" class="sr-only">
                                        <div class="block w-8 h-4 rounded-full transition-colors" :class="isSinglePriceRange ? 'bg-violet-500' : 'bg-slate-200'"></div>
                                        <div class="dot absolute left-1 top-1 bg-white w-2 h-2 rounded-full transition transform" :class="isSinglePriceRange ? 'translate-x-4' : ''"></div>
                                    </div>
                                </label>
                            </div>

                            <div x-show="!isSinglePriceRange" class="relative">
                                <span class="absolute left-5 top-1/2 -translate-y-1/2 font-black text-violet-900 opacity-30">Rp</span>
                                <input type="number" name="price" :required="!hasVariations && !isSinglePriceRange" min="0" value="{{ old('price') }}" placeholder="0" class="w-full pl-14 pr-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-violet-500/10 focus:border-violet-500 outline-none font-black text-violet-950 text-xl tracking-tight transition-all">
                            </div>

                            <div x-show="isSinglePriceRange" class="flex items-center gap-3" style="display: none;">
                                <div class="relative w-full">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 font-black text-violet-900 opacity-30 text-sm">Min</span>
                                    <input type="number" name="min_price" :required="!hasVariations && isSinglePriceRange" min="0" placeholder="0" class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-violet-500/10 focus:border-violet-500 outline-none font-black text-violet-950 text-lg tracking-tight transition-all">
                                </div>
                                <span class="font-black text-slate-300">-</span>
                                <div class="relative w-full">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 font-black text-violet-900 opacity-30 text-sm">Max</span>
                                    <input type="number" name="max_price" :required="!hasVariations && isSinglePriceRange" min="0" placeholder="0" class="w-full pl-14 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-violet-500/10 focus:border-violet-500 outline-none font-black text-violet-950 text-lg tracking-tight transition-all">
                                </div>
                            </div>
                        </div>


                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-3">
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest">Stok Tersedia <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <i class="ph-bold ph-stack absolute left-5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <input type="number" name="stock" :required="!hasVariations" min="0" value="{{ old('stock') }}" placeholder="0" class="w-full pl-14 pr-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-violet-500/10 focus:border-violet-500 outline-none font-black text-slate-900 text-xl tracking-tight transition-all">
                            </div>
                        </div>
                        <div class="space-y-3">
                            <label class="block text-xs font-black text-amber-500 uppercase tracking-widest">Insentif Poin Staf</label>
                            <div class="relative">
                                <i class="ph-bold ph-medal absolute left-5 top-1/2 -translate-y-1/2 text-amber-500 text-xl"></i>
                                <input type="number" name="reward_points" value="{{ old('reward_points', 0) }}" min="0" placeholder="0" class="w-full pl-14 pr-5 py-4 bg-amber-50/30 border border-amber-200 rounded-2xl focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 outline-none font-black text-amber-900 text-xl tracking-tight transition-all">
                            </div>
                            <p class="text-[9px] font-bold text-amber-600 mt-1">Isi poin yang dibagi rata ke teknisi. Kosongkan (0) jika bukan Jasa.</p>
                        </div>


                    </div>
                </div>

                <div x-show="hasVariations" x-cloak class="space-y-4">
                    <template x-for="(variation, index) in variations" :key="index">
                        <div class="flex flex-col md:flex-row items-start gap-5 p-5 bg-violet-50/30 rounded-2xl border relative group transition-all" :class="variation.imageError ? 'border-rose-300 bg-rose-50' : 'border-slate-100 hover:border-violet-300'">

                            <div class="flex-shrink-0 relative">
                                <label class="block text-[9px] uppercase tracking-widest font-black text-slate-400 mb-2 text-center md:text-left">Foto Varian</label>
                                <div class="relative w-full md:w-28 h-24 md:h-28 bg-white border-2 border-dashed rounded-xl overflow-hidden flex items-center justify-center cursor-pointer transition-colors" :class="variation.imageError ? 'border-rose-400' : 'border-slate-200 hover:border-violet-500 hover:bg-violet-50'" @click="document.getElementById('var-img-' + index).click()">
                                    <div x-show="!variation.imagePreview" class="flex flex-col items-center" :class="variation.imageError ? 'text-rose-300' : 'text-slate-300'">
                                        <i class="ph-bold ph-image text-2xl mb-1"></i>
                                    </div>
                                    <img x-show="variation.imagePreview" :src="variation.imagePreview" class="absolute inset-0 w-full h-full object-cover">
                                </div>
                                <p x-show="variation.imageError" x-text="variation.imageError" x-cloak class="absolute -bottom-6 left-0 text-rose-500 text-[10px] font-bold w-32 whitespace-nowrap bg-white px-2 py-0.5 rounded shadow-sm border border-rose-100 z-10"></p>
                                <input type="file" :name="`variations[${index}][image]`" :id="'var-img-' + index" class="hidden" accept="image/*" @change="previewVarImage($event, index)">
                            </div>

                            <div class="flex-1 w-full flex flex-col gap-4 mt-2 md:mt-0">
                                
                                <div class="w-full">
                                    <label class="block text-[9px] uppercase tracking-widest font-black text-slate-400 mb-2">Nama Variasi <span class="text-rose-500">*</span></label>
                                    <input type="text" :name="`variations[${index}][name]`" x-model="variation.name" placeholder="Misal: Premium Service" :required="hasVariations" class="w-full px-4 py-3.5 bg-white border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-violet-500 text-sm font-bold text-slate-800">
                                </div>

                                <div class="flex flex-wrap md:flex-nowrap items-start gap-4">
                                    
                                    <div class="flex-1 min-w-[200px]">
                                        <div class="flex items-center justify-between mb-2">
                                            <label class="block text-[9px] uppercase tracking-widest font-black text-slate-400">Harga <span class="text-rose-500">*</span></label>
                                            <label class="flex items-center cursor-pointer">
                                                <span class="mr-1.5 text-[8px] font-bold uppercase tracking-wider" :class="variation.isRange ? 'text-violet-600' : 'text-slate-400'">Rentang</span>
                                                <div class="relative">
                                                    <input type="checkbox" :name="`variations[${index}][is_price_range]`" x-model="variation.isRange" value="1" class="sr-only">
                                                    <div class="block w-6 h-3 rounded-full transition-colors" :class="variation.isRange ? 'bg-violet-500' : 'bg-slate-200'"></div>
                                                    <div class="dot absolute left-0.5 top-0.5 bg-white w-2 h-2 rounded-full transition transform" :class="variation.isRange ? 'translate-x-3' : ''"></div>
                                                </div>
                                            </label>
                                        </div>

                                        <div x-show="!variation.isRange">
                                            <input type="number" :name="`variations[${index}][price]`" x-model="variation.price" placeholder="0" min="0" :required="hasVariations && !variation.isRange" class="w-full px-4 py-3.5 bg-white border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-violet-500 text-sm font-black text-violet-900">
                                        </div>

                                        <div x-show="variation.isRange" class="flex items-center gap-1.5" style="display: none;">
                                            <input type="number" :name="`variations[${index}][min_price]`" x-model="variation.min_price" placeholder="Min" min="0" :required="hasVariations && variation.isRange" class="w-full px-3 py-3.5 bg-white border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-violet-500 text-sm font-black text-violet-900">
                                            <span class="text-slate-300 font-bold">-</span>
                                            <input type="number" :name="`variations[${index}][max_price]`" x-model="variation.max_price" placeholder="Max" min="0" :required="hasVariations && variation.isRange" class="w-full px-3 py-3.5 bg-white border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-violet-500 text-sm font-black text-violet-900">
                                        </div>
                                    </div>

                                    <div class="w-full md:w-32 shrink-0">
                                        <label class="block text-[9px] uppercase tracking-widest font-black text-amber-500 mb-2">Poin Staf</label>
                                        <input type="number" :name="`variations[${index}][reward_points]`" x-model="variation.reward_points" placeholder="0" min="0" class="w-full px-3 py-3.5 bg-amber-50/30 border border-amber-200 rounded-xl outline-none focus:ring-2 focus:ring-amber-500 text-sm font-bold text-amber-900 text-center">
                                    </div>

                                    <div class="w-full md:w-24 shrink-0">
                                        <label class="block text-[9px] uppercase tracking-widest font-black text-slate-400 mb-2">Stok <span class="text-rose-500">*</span></label>
                                        <input type="number" :name="`variations[${index}][stock]`" x-model="variation.stock" placeholder="0" min="0" :required="hasVariations" class="w-full px-3 py-3.5 bg-white border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-violet-500 text-sm font-bold text-slate-800 text-center">
                                    </div>
                                </div>
                            </div>

                            <div class="absolute -top-3 -right-3 md:relative md:top-0 md:right-0 md:pt-6 opacity-100 md:opacity-0 group-hover:opacity-100 transition-opacity shrink-0">
                                <button type="button" @click="removeVariation(index)" x-show="variations.length > 1" class="w-8 h-8 flex items-center justify-center bg-white border border-rose-200 text-rose-500 hover:bg-rose-500 hover:text-white rounded-xl shadow-sm transition-colors">
                                    <i class="ph-bold ph-x md:ph-trash"></i>
                                </button>
                            </div>
                        </div>
                    </template>

                    <button type="button" @click="addVariation()" class="mt-4 px-5 py-4 border-2 border-dashed border-violet-200 bg-violet-50/50 text-violet-700 font-black rounded-2xl hover:bg-violet-100 hover:border-violet-300 w-full flex items-center justify-center transition-colors text-xs uppercase tracking-widest">
                        <i class="ph-bold ph-plus-circle text-xl mr-2"></i> Tambah Varian Baru
                    </button>
                </div>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <div class="w-full lg:w-1/2 space-y-6">
                <div class="bg-white p-6 rounded-[2rem] border-2 border-violet-200 shadow-sm shadow-slate-200/50 space-y-6">

                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                        <i class="ph-bold ph-globe text-violet-600 text-lg"></i> Jangkauan Penjualan
                    </label>
                    <div class="space-y-3">
                        <label class="relative cursor-pointer block">
                            <input type="radio" name="can_be_ordered_online" value="0" x-model="onlineAvailability" @change="checkLogistics()" class="peer sr-only">
                            <div class="p-4 border-2 rounded-2xl transition-all peer-checked:border-violet-600 peer-checked:bg-violet-50/50 bg-slate-50 border-transparent hover:border-slate-200 flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white text-violet-600 flex items-center justify-center shrink-0 shadow-sm border border-slate-100">
                                    <i class="ph-bold ph-storefront text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-black text-slate-800">Hanya di Toko</p>
                                </div>
                                <i class="ph-fill ph-check-circle text-violet-600 text-xl opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                            </div>
                        </label>

                        <label class="relative cursor-pointer block">
                            <input type="radio" name="can_be_ordered_online" value="1" x-model="onlineAvailability" @change="checkLogistics()" class="peer sr-only">
                            <div class="p-4 border-2 rounded-2xl transition-all peer-checked:border-violet-600 peer-checked:bg-violet-50/50 bg-slate-50 border-transparent hover:border-slate-200 flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white text-violet-600 flex items-center justify-center shrink-0 shadow-sm border border-slate-100">
                                    <i class="ph-bold ph-globe text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-black text-slate-800">Bisa Online</p>
                                </div>
                                <i class="ph-fill ph-check-circle text-violet-600 text-xl opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                            </div>
                        </label>

                        <label class="relative cursor-pointer block">
                            <input type="radio" name="can_be_ordered_online" value="2" x-model="onlineAvailability" @change="checkLogistics()" class="peer sr-only">
                            <div class="p-4 border-2 rounded-2xl transition-all peer-checked:border-violet-600 peer-checked:bg-violet-50/50 bg-slate-50 border-transparent hover:border-slate-200 flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white text-violet-600 flex items-center justify-center shrink-0 shadow-sm border border-slate-100">
                                    <i class="ph-bold ph-map-pin-line text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-black text-slate-800">Area Terbatas</p>
                                </div>
                                <i class="ph-fill ph-check-circle text-violet-600 text-xl opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                            </div>
                        </label>
                    </div>

                    <div x-show="onlineAvailability === '2'" x-cloak x-transition class="mt-4 p-4 bg-violet-50/50 rounded-2xl border border-violet-100">
                        <label class="block text-[10px] font-black text-violet-900 uppercase tracking-widest mb-2">Keterangan Area</label>
                        <input type="text" name="limited_area_description" value="{{ old('limited_area_description') }}" placeholder="Misal: Singaraja & sekitarnya" class="w-full px-4 py-2.5 bg-white border border-violet-100 rounded-xl text-xs font-bold text-slate-700 focus:ring-2 focus:ring-violet-500/20 outline-none">
                    </div>

                    <div x-show="onlineAvailability === '1'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" class="pt-6 border-t border-slate-50">
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                            <i class="ph-bold ph-truck text-violet-600 text-lg"></i> Logistik Penyerahan
                        </label>
                        <div class="space-y-3">
                            <label class="relative cursor-pointer block">
                                <input type="radio" name="delivery_method" value="shipping" x-model="deliveryMethod" class="peer sr-only">
                                <div class="p-3 border-2 rounded-2xl transition-all peer-checked:border-violet-600 peer-checked:bg-violet-50/50 bg-slate-50 border-transparent hover:border-slate-200 flex items-center gap-3">
                                    <i class="ph-bold ph-package text-xl text-violet-400 peer-checked:text-violet-600"></i>
                                    <p class="text-xs font-black text-slate-800">Kirim Ekspedisi/Kurir</p>
                                </div>
                            </label>

                            <label class="relative cursor-pointer block">
                                <input type="radio" name="delivery_method" value="pickup" x-model="deliveryMethod" class="peer sr-only">
                                <div class="p-3 border-2 rounded-2xl transition-all peer-checked:border-violet-600 peer-checked:bg-violet-50/50 bg-slate-50 border-transparent hover:border-slate-200 flex items-center gap-3">
                                    <i class="ph-bold ph-hand-grabbing text-xl text-violet-400 peer-checked:text-violet-600"></i>
                                    <p class="text-xs font-black text-slate-800">Ambil di Tempat (Pickup)</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div x-show="deliveryMethod === 'pickup'" x-cloak x-transition class="mt-4 p-4 bg-violet-50/30 rounded-2xl border border-violet-100 space-y-4">
                        <div>
                            <label class="block text-[10px] font-black text-violet-900 uppercase tracking-widest mb-2">Info Waktu Pengambilan</label>
                            <input type="text" name="pickup_time_info" value="{{ old('pickup_time_info') }}" placeholder="Contoh: Sen-Jum, 09:00 - 15:00" class="w-full px-4 py-2 bg-white border border-violet-100 rounded-xl text-xs font-bold text-slate-700 outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-violet-900 uppercase tracking-widest mb-2">Titik Lokasi Pengambilan</label>
                            <input type="text" name="pickup_location" value="{{ old('pickup_location') }}" placeholder="Contoh: Lab Mesin Lantai 1" class="w-full px-4 py-2 bg-white border border-violet-100 rounded-xl text-xs font-bold text-slate-700 outline-none">
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-1/2 space-y-6">
                <div class="bg-white p-6 rounded-[2rem] border-2 border-violet-200 shadow-sm shadow-slate-200/50 space-y-6">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600 shrink-0">
                            <i class="ph-bold ph-calendar-plus text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-slate-800">Jasa & Reservasi</h3>
                            <p class="text-[10px] text-slate-500 font-medium mt-0.5 leading-tight">Aktifkan untuk layanan di tempat (cth: Cuci Motor).</p>
                        </div>
                    </div>

                    
                    <div>
                        <label class="relative flex items-center cursor-pointer w-full justify-between p-4 border border-slate-100 rounded-xl hover:bg-slate-50 transition-colors">
                            <span class="text-xs font-bold text-slate-700">Produk ini berupa Jasa</span>

                            <div class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="is_service" value="0">
                                <input type="checkbox" name="is_service" value="1" x-model="isService" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500"></div>
                            </div>
                        </label>
                    </div>


                    <div x-show="isService" x-cloak x-transition class="p-4 bg-amber-50/30 rounded-2xl border border-amber-400">
                        <div>
                            <label class="relative flex items-center cursor-pointer w-full justify-between p-4 border border-slate-100 rounded-xl hover:bg-slate-50 transition-colors">
                                <span class="text-xs font-bold text-slate-700">Harus Reservasi</span>

                                <div class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="need_reservation" value="0">
                                    <input type="checkbox" name="need_reservation" value="1" x-model="needReservation" class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500"></div>
                                </div>
                            </label>
                        </div>
                        
                        <div x-show="needReservation" x-cloak x-transition class="mt-4">
                            <label class="block text-[10px] font-black text-amber-900 uppercase tracking-widest mb-2">Durasi Pengerjaan / Sesi</label>
                            <div class="relative">
                                <input type="number" name="duration_minutes" value="{{ old('duration_minutes') }}" min="5" placeholder="Cth: 45" class="w-full pl-4 pr-16 py-2.5 bg-white border border-amber-200 rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-amber-500/20 outline-none">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">Menit</span>
                            </div>
                            <p class="text-[9px] text-amber-700 mt-2 font-medium">Berapa lama estimasi waktu yang dihabiskan untuk melayani satu pelanggan.</p>
                            @error('duration_minutes') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4 bg-white/60 backdrop-blur-md p-6 rounded-[2rem] border border-white/50 shadow-inner">
            <a href="{{ route('operator.units.products.index', $unit->id) }}" class="px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest text-slate-400 hover:text-rose-600 transition-colors">Batal</a>
            <button type="submit" :disabled="!isFormValid()" class="px-10 py-4 font-black rounded-2xl text-sm uppercase tracking-widest flex items-center transition-all disabled:opacity-50" :class="!isFormValid() ? 'bg-slate-200 text-slate-400 cursor-not-allowed shadow-none' : 'bg-violet-900 text-white shadow-xl shadow-violet-200 hover:bg-violet-950 transform hover:-translate-y-1'">
                <i class="ph-bold ph-paper-plane-tilt text-lg mr-2"></i>
                <span x-text="!isFormValid() ? 'Selesaikan Error Dulu' : 'Publikasikan Produk'"></span>
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<style>
    [x-cloak] {
        display: none !important;
    }

    .ql-toolbar.ql-snow {
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
        border-color: #f1f5f9;
        background-color: white;
        border-bottom: none;
        padding: 1rem;
    }

    .ql-container.ql-snow {
        border-bottom-left-radius: 1rem;
        border-bottom-right-radius: 1rem;
        border-color: #f1f5f9;
        background-color: #f8fafc;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .ql-editor {
        min-height: 250px;
        font-weight: 500;
        color: #1e293b;
    }

    .ql-container.ql-snow.ql-focused {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.05);
    }

</style>

<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var quill = new Quill('#editor-container', {
            theme: 'snow'
            , placeholder: 'Jelaskan detail bahan, layanan, atau spesifikasi...'
            , modules: {
                toolbar: [
                    [{
                        'header': [1, 2, false]
                    }]
                    , ['bold', 'italic', 'underline', 'strike']
                    , ['blockquote', 'code-block']
                    , [{
                        'list': 'ordered'
                    }, {
                        'list': 'bullet'
                    }]
                    , [{
                        'color': []
                    }, {
                        'background': []
                    }]
                    , [{
                        'align': []
                    }]
                    , ['clean']
                ]
            }
        });
        const container = document.querySelector('.ql-container');
        quill.on('selection-change', function(range) {
            if (range) container.classList.add('ql-focused');
            else container.classList.remove('ql-focused');
        });
        var form = document.querySelector('form');
        var descriptionInput = document.querySelector('#description-input');
        form.addEventListener('submit', function() {
            descriptionInput.value = quill.root.innerHTML;
        });
    });

    function productForm() {
        return {
            images: Array(5).fill().map(() => ({
                preview: null
                , error: ''
            }))
            , isPreorder: @json((bool) old('is_preorder', false))
            , poType: @json(old('preorder_type', 'days'))
            , onlineAvailability: @json(old('can_be_ordered_online', '1'))
            , deliveryMethod: @json(old('delivery_method', 'shipping'))
            , isService: @json((bool) old('is_service', false))
            , needReservation: @json((bool) old('need_reservation', false))
            , isSinglePriceRange: false
            , hasVariations: false
            , variations: [{
                name: ''
                , price: ''
                , stock: ''
                , imagePreview: null
                , imageError: ''
                , isRange: false
                , min_price: ''
                , max_price: ''
            }],

            checkLogistics() {
                if (this.onlineAvailability === '0') this.deliveryMethod = 'pickup';
                else if (this.onlineAvailability === '2') this.deliveryMethod = 'shipping';
            }
            , get hasImageError() {
                return this.images.some(img => img.error !== '');
            }
            , isFormValid() {
                if (this.hasImageError) return false;
                if (!this.images[0].preview) return false;
                if (this.hasVariations) {
                    for (let varItem of this.variations) {
                        if (varItem.imageError !== '') return false;
                    }
                }
                return true;
            }
            , triggerInput(index) {
                document.getElementById('img-input-' + index).click();
            }
            , previewImage(event, index) {
                const file = event.target.files[0];
                this.images[index].error = '';
                if (file) {
                    if (file.size > 2097152) {
                        this.images[index].error = 'Ukuran maksimal 2MB';
                        this.images[index].preview = null;
                        event.target.value = '';
                        return;
                    }
                    this.images[index].preview = URL.createObjectURL(file);
                }
            }
            , removeImage(index) {
                this.images[index].preview = null;
                this.images[index].error = '';
                document.getElementById('img-input-' + index).value = '';
            }
            , addVariation() {
                this.variations.push({
                    name: ''
                    , price: ''
                    , stock: ''
                    , imagePreview: null
                    , imageError: ''
                    , isRange: false
                    , min_price: ''
                    , max_price: ''
                });
            }
            , removeVariation(index) {
                if (this.variations.length > 1) this.variations.splice(index, 1);
            }
            , previewVarImage(event, index) {
                const file = event.target.files[0];
                this.variations[index].imageError = '';
                if (file) {
                    if (file.size > 2097152) {
                        this.variations[index].imageError = 'Maksimal 2MB!';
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
