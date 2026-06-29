<div x-show="showCatalogModal" x-cloak
    class="fixed inset-0 z-[150] bg-slate-100 flex flex-col transition-all duration-300">

    <div class="bg-white px-8 py-4 border-b border-slate-200 flex items-center justify-between shadow-sm shrink-0">
        <h2 class="text-2xl font-black text-slate-800 flex items-center gap-3">
            <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center">
                <i class="ph-fill ph-storefront"></i>
            </div>
            Tambah Produk
        </h2>
        <div class="flex-1 max-w-2xl mx-8 relative">
            <i class="ph-bold ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
            <input type="text" x-model="searchQuery" placeholder="Cari nama produk di unit ini..."
                class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border-2 border-transparent focus:border-indigo-500 rounded-2xl outline-none font-bold text-slate-700 transition-all">
        </div>
        <button @click="showCatalogModal = false"
            class="w-12 h-12 bg-rose-50 text-rose-500 rounded-2xl flex items-center justify-center hover:bg-rose-500 hover:text-white transition-colors">
            <i class="ph-bold ph-x text-2xl"></i>
        </button>
    </div>

    <div class="flex-1 flex overflow-hidden">

        <div
            class="flex-1 overflow-y-auto p-8 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 content-start relative">

            <div x-show="isLoadingCatalog"
                class="absolute inset-0 z-10 bg-slate-100/80 backdrop-blur-sm flex flex-col items-center justify-center">
                <i class="ph-bold ph-spinner animate-spin text-5xl text-indigo-600 mb-4"></i>
                <p class="font-black text-slate-600 uppercase tracking-widest text-sm">Menyinkronkan Stok Terbaru...</p>
            </div>

            <template x-for="product in filteredCatalog" :key="product.id">
                <div @click="selectProductForAdd(product)"
                    class="bg-white rounded-3xl p-4 cursor-pointer transition-all flex flex-col group border-2"
                    :class="selectedCatalogProduct?.id === product.id ? 'border-indigo-500 shadow-lg shadow-indigo-100' :
                        'border-slate-100 hover:border-indigo-300'">

                    <div
                        class="aspect-square bg-slate-50 rounded-2xl mb-4 overflow-hidden relative border border-slate-100">
                        <img x-show="getCoverImage(product) !== null" :src="getCoverImage(product)"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                            x-on:error="$el.style.display='none'; $el.nextElementSibling.style.display='flex'">
                        <div class="w-full h-full flex items-center justify-center text-slate-300 absolute inset-0"
                            x-show="getCoverImage(product) === null" style="display: none;">
                            <i class="ph-fill ph-package text-4xl"></i>
                        </div>
                        <div x-show="product.is_service"
                            class="absolute top-2 left-2 bg-amber-500 text-white text-[9px] font-black uppercase tracking-widest px-2 py-1 rounded-lg shadow-sm">
                            Layanan Jasa
                        </div>
                    </div>

                    <h4 class="font-black text-sm text-slate-800 leading-tight mb-2 line-clamp-2" x-text="product.name">
                    </h4>

                    <div class="mt-auto flex items-center justify-between border-t border-slate-50 pt-3">
                        <div class="flex-1 pr-2 overflow-hidden">
                            <template x-if="product.is_price_range">
                                <div>
                                    <p class="text-[8px] font-bold text-amber-500 uppercase tracking-widest mb-0.5">
                                        Rentang Harga</p>
                                    <p class="text-indigo-600 font-black text-[11px] truncate"
                                        x-text="formatRupiah(product.min_price) + ' - ' + formatRupiah(product.max_price)">
                                    </p>
                                </div>
                            </template>
                            <template x-if="!product.is_price_range">
                                <div>
                                    <p x-show="product.variations && product.variations.length > 0"
                                        class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">
                                        Mulai dari</p>
                                    <p class="text-indigo-600 font-black text-sm truncate"
                                        x-text="'Rp ' + formatRupiah(product.price || product.min_price)"></p>
                                </div>
                            </template>
                        </div>
                        <div
                            class="w-8 h-8 shrink-0 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                            <i class="ph-bold ph-plus"></i>
                        </div>
                    </div>
                </div>
            </template>

            <div x-show="filteredCatalog.length === 0 && !isLoadingCatalog"
                class="col-span-full py-20 text-center text-slate-400 font-bold">
                <i class="ph-fill ph-magnifying-glass text-6xl mb-4 opacity-50"></i>
                <p>Produk yang dicari tidak ditemukan.</p>
            </div>
        </div>

        <div class="fixed md:static inset-0 z-20 bg-white md:w-[400px] flex flex-col border-l border-slate-200 transform transition-transform duration-300"
            :class="selectedCatalogProduct ? 'translate-x-0' : 'translate-x-full md:hidden'">

            <template x-if="selectedCatalogProduct">
                <div class="flex-1 flex flex-col h-full overflow-hidden">
                    <div class="md:hidden p-4 border-b flex items-center gap-4 bg-white">
                        <button @click="selectedCatalogProduct = null" class="p-2 bg-slate-100 rounded-lg"><i
                                class="ph-bold ph-arrow-left text-lg"></i></button>
                        <span class="font-black text-slate-800">Detail Produk</span>
                    </div>
                    <div class="p-8 overflow-y-auto flex-1 no-scrollbar">

                        <div
                            class="w-full aspect-[4/3] bg-slate-50 rounded-2xl mb-6 overflow-hidden border border-slate-100 relative">
                            <img x-show="getCurrentDetailImage() !== null" :src="getCurrentDetailImage()"
                                class="w-full h-full object-cover"
                                x-on:error="$el.style.display='none'; $el.nextElementSibling.style.display='flex'">
                            <div class="w-full h-full flex items-center justify-center text-slate-300 absolute inset-0"
                                x-show="getCurrentDetailImage() === null" style="display: none;"><i
                                    class="ph-fill ph-package text-6xl"></i></div>
                        </div>

                        <h3 class="font-black text-2xl text-slate-800 mb-6 leading-tight"
                            x-text="selectedCatalogProduct.name"></h3>

                        <template
                            x-if="selectedCatalogProduct.variations && selectedCatalogProduct.variations.length > 0">
                            <div class="mb-8">
                                <label
                                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 block">Pilih
                                    Varian Produk</label>
                                <div class="space-y-3">
                                    <template x-for="varItem in selectedCatalogProduct.variations"
                                        :key="varItem.id">

                                        <label
                                            class="flex items-center justify-between p-3 border-2 rounded-2xl cursor-pointer transition-all"
                                            :class="selectedVariationId == varItem.id ? 'border-indigo-600 bg-indigo-50/50' :
                                                'border-slate-100 hover:border-indigo-300'">

                                            <div class="flex items-center gap-3">
                                                <input type="radio" :value="varItem.id"
                                                    x-model="selectedVariationId"
                                                    class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-slate-300 shrink-0">
                                                <div
                                                    class="w-10 h-10 bg-white rounded-lg border border-slate-200 overflow-hidden shrink-0">
                                                    <img x-show="varItem.image_path"
                                                        :src="'/storage/' + varItem.image_path"
                                                        class="w-full h-full object-cover">
                                                    <div x-show="!varItem.image_path"
                                                        class="w-full h-full flex items-center justify-center text-slate-200">
                                                        <i class="ph-bold ph-image text-lg"></i>
                                                    </div>
                                                </div>
                                                <span class="text-sm font-bold text-slate-800 line-clamp-1"
                                                    x-text="varItem.name"></span>
                                            </div>

                                            <div class="text-right shrink-0">
                                                <span class="font-black block" :class="getVariationPriceClass(varItem)"
                                                    x-text="formatVariationPrice(varItem)"></span>
                                            </div>

                                        </label>

                                    </template>
                                </div>
                            </div>
                        </template>

                        <div
                            class="mb-8 p-4 bg-slate-50 rounded-2xl border border-slate-200 flex justify-between items-center">
                            <span
                                class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-2"><i
                                    class="ph-bold ph-package text-base text-slate-500"></i> Ketersediaan Stok</span>
                            <span class="font-black text-lg"
                                :class="currentMaxStock > 5 || selectedCatalogProduct.is_service ? 'text-emerald-600' :
                                    'text-rose-500'"
                                x-text="selectedCatalogProduct.is_service ? 'Takterbatas (Jasa)' : currentMaxStock + ' Item'"></span>
                        </div>

                        <template x-if="isNegotiable">
                            <div class="mb-8 p-5 bg-amber-50 rounded-2xl border border-amber-200 shadow-sm">
                                <label
                                    class="text-[10px] font-black text-amber-600 uppercase tracking-widest mb-3 block flex items-center gap-2">
                                    <i class="ph-bold ph-tag text-lg"></i> Masukkan Harga Kesepakatan
                                </label>
                                <div class="flex items-center gap-3">
                                    <div
                                        class="h-14 px-4 bg-amber-100 rounded-xl flex items-center justify-center font-black text-amber-700 text-xl border border-amber-200">
                                        Rp</div>
                                    <input type="number" x-model.number="customPrice" :min="currentMinPrice"
                                        :max="currentMaxPrice"
                                        class="flex-1 h-14 px-4 font-black text-2xl text-slate-800 bg-white border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:ring focus:ring-amber-200 outline-none transition-all w-full">
                                </div>
                                <div
                                    class="flex items-center gap-2 mt-3 text-[10px] font-bold text-amber-600 uppercase tracking-widest">
                                    <i class="ph-fill ph-info text-sm"></i> Batas: Rp <span
                                        x-text="formatRupiah(currentMinPrice)"></span> - Rp <span
                                        x-text="formatRupiah(currentMaxPrice)"></span>
                                </div>
                            </div>
                        </template>

                        <div>
                            <label
                                class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 block">Tentukan
                                Kuantitas</label>
                            <div class="flex items-center gap-3">
                                <button @click="if(addQuantity > 1) addQuantity--"
                                    class="w-14 h-14 bg-slate-100 rounded-2xl font-bold text-slate-500 hover:bg-rose-100 hover:text-rose-500 transition-colors"><i
                                        class="ph-bold ph-minus text-xl"></i></button>
                                <input type="number" x-model.number="addQuantity" min="1"
                                    :max="currentMaxStock"
                                    class="flex-1 h-14 text-center font-black text-2xl text-slate-800 bg-white border-2 border-slate-200 rounded-2xl focus:border-indigo-500 outline-none transition-colors">
                                <button
                                    @click="if(addQuantity < currentMaxStock || selectedCatalogProduct.is_service) addQuantity++"
                                    class="w-14 h-14 bg-slate-100 rounded-2xl font-bold text-slate-500 hover:bg-emerald-100 hover:text-emerald-600 transition-colors"><i
                                        class="ph-bold ph-plus text-xl"></i></button>
                            </div>
                        </div>
                    </div>

                    <div
                        class="p-8 bg-white border-t border-slate-100 shrink-0 shadow-[0_-10px_40px_-15px_rgba(0,0,0,0.05)]">
                        <div class="flex justify-between items-end mb-4">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Subtotal
                                Tambahan</p>
                            <p class="text-2xl font-black text-indigo-600"
                                x-text="'Rp ' + formatRupiah(currentAddPrice * addQuantity)"></p>
                        </div>
                        <button @click="confirmAddProduct()"
                            :disabled="currentMaxStock < 1 && !selectedCatalogProduct?.is_service"
                            class="w-full py-4 bg-indigo-600 text-white font-black uppercase tracking-widest text-[11px] rounded-2xl hover:bg-indigo-700 transition-colors shadow-xl shadow-indigo-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                            <i class="ph-bold ph-plus-circle text-lg"></i> Tambahkan Ke Pesanan
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
