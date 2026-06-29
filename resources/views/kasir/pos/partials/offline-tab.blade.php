<div x-show="activeTab === 'offline'" x-cloak class="flex-1 flex flex-col md:flex-row overflow-hidden w-full h-full bg-slate-50/50">

    <div class="flex-1 flex flex-col h-full md:border-r border-b md:border-b-0 border-slate-200">
        <div class="p-4 md:p-6 bg-white border-b border-slate-200 flex flex-wrap gap-3 items-center justify-between shrink-0">
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-2xl font-black text-slate-800 flex items-center gap-3">
                        <i class="ph-fill ph-shopping-cart text-emerald-500"></i> Kasir Utama
                    </h2>

                </div>
                <div class="flex items-center gap-2 mt-1 text-xs font-bold text-slate-400">
                    <i class="ph-fill ph-user"></i> <span x-text="offlineCustomerName"></span>
                </div>
            </div>
            <button @click="openOfflineOrdersModal()"
                class="px-6 py-3 rounded-lg bg-slate-100 text-slate-600 hover:bg-indigo-100 hover:text-indigo-600 flex items-center justify-center transition-all"
                title="Lihat Semua Transaksi Offline / Gantung">
                <i class="ph-bold ph-clock-counter-clockwise text-base"></i>
            </button>
            <button @click="openCatalogModal('offline')"
                class="px-6 py-3 bg-emerald-100 text-emerald-700 font-black uppercase tracking-widest text-[10px] rounded-xl hover:bg-emerald-500 hover:text-white transition-all flex items-center gap-2">
                <i class="ph-bold ph-plus"></i> Cari Produk
            </button>


        </div>

        <div class="flex-1 overflow-y-auto p-6 no-scrollbar">
            <div x-show="offlineCart.length === 0"
                class="h-full flex flex-col items-center justify-center text-slate-300">
                <i class="ph-fill ph-basket text-6xl mb-4 text-slate-200"></i>
                <p class="font-bold uppercase tracking-widest text-sm">Keranjang masih kosong</p>
                <p class="text-xs mt-2 text-slate-400">Klik "Cari Produk" untuk memulai transaksi.</p>
            </div>

            <div x-show="offlineCart.length > 0" class="space-y-3">
                <template x-for="(item, index) in offlineCart" :key="item.id || index">
                    <div
                        class="flex items-start gap-4 p-4 bg-white rounded-2xl border shadow-sm border-slate-100 hover:border-emerald-200 transition-all">

                        <div
                            class="w-14 h-14 bg-slate-50 rounded-xl shrink-0 border border-slate-100 overflow-hidden relative">
                            <img x-show="getItemImage(item) !== null" :src="getItemImage(item)" alt="Gambar"
                                class="w-full h-full object-cover"
                                x-on:error="$el.style.display='none'; $el.nextElementSibling.style.display='flex'">
                            <div class="w-full h-full flex items-center justify-center text-slate-300 bg-slate-50 absolute inset-0"
                                x-show="getItemImage(item) === null" style="display: none;">
                                <i class="ph-fill ph-package text-2xl"></i>
                            </div>
                        </div>

                        <div class="flex-1 min-w-0">
                            <h4 class="font-black text-slate-800 text-sm leading-tight truncate"
                                x-text="item.product_data?.name || item.product?.name"></h4>
                            <p class="text-[10px] font-bold text-slate-400 uppercase mt-0.5 mb-1 truncate"
                                x-text="item.product_data?.variation_name ? 'Varian: ' + item.product_data.variation_name : 'Produk Standar'">
                            </p>

                            <template
                                x-if="(item.product_data?.is_service || item.product?.is_service) && item.assigned_staff && item.assigned_staff.length > 0">
                                <div class="flex flex-wrap gap-1 mt-1.5">
                                    <template x-for="staff in item.assigned_staff" :key="staff.staff_id">
                                        <div
                                            class="flex items-center gap-1 bg-indigo-50 border border-indigo-100 text-indigo-700 px-1.5 py-0.5 rounded text-[9px] font-bold">
                                            <i class="ph-bold ph-wrench"></i>
                                            <span
                                                x-text="(availableStaffs.find(s => s.id == staff.staff_id)?.name) || staff.name || 'Pekerja'"></span>
                                            <span x-show="staff.percentage && staff.percentage < 100"
                                                class="text-indigo-400" x-text="`(${staff.percentage}%)`"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            <template
                                x-if="(item.product_data?.is_service || item.product?.is_service) && (!item.assigned_staff || item.assigned_staff.length === 0)">
                                <div
                                    class="mt-1.5 inline-block bg-rose-50 border border-rose-100 text-rose-500 px-2 py-0.5 rounded text-[9px] font-bold">
                                    <i class="ph-bold ph-warning-circle"></i> Belum ada pekerja
                                </div>
                            </template>
                        </div>

                        <div class="text-right shrink-0 flex flex-col items-end">
                            <p class="text-[10px] font-bold text-slate-400"
                                x-text="item.quantity + ' x ' + formatRupiah(item.price)"></p>
                            <p class="text-sm font-black text-emerald-600 mt-0.5"
                                x-text="'Rp ' + formatRupiah(item.price * item.quantity)"></p>

                            <div
                                class="flex items-center gap-1 mt-2 bg-slate-100 border border-slate-200 rounded-lg p-1">
                                <button @click="updateOfflineQty(index, -1)"
                                    class="w-6 h-6 flex items-center justify-center bg-white rounded text-slate-500 hover:text-rose-500 shadow-sm">
                                    <i class="ph-bold ph-minus"></i>
                                </button>
                                <span class="w-6 text-center text-xs font-black text-slate-700"
                                    x-text="item.quantity"></span>
                                <button @click="updateOfflineQty(index, 1)"
                                    class="w-6 h-6 flex items-center justify-center bg-white rounded text-slate-500 hover:text-emerald-500 shadow-sm">
                                    <i class="ph-bold ph-plus"></i>
                                </button>

                                <div class="w-px h-4 bg-slate-300 mx-1"></div>

                                <button @click="removeOfflineItem(index)"
                                    class="w-6 h-6 flex items-center justify-center bg-rose-50 rounded text-rose-500 hover:bg-rose-600 hover:text-white shadow-sm transition-colors">
                                    <i class="ph-bold ph-trash"></i>
                                </button>
                            </div>

                            <template x-if="item.product_data?.is_service || item.product?.is_service">
                                <button @click="openItemStaffModal(index, 'offline')"
                                    :class="item.staff_id ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' :
                                        'bg-rose-100 text-rose-700 hover:bg-rose-200'"
                                    class="mt-2 text-[10px] px-2 py-1 rounded-md font-bold flex items-center gap-1 transition-colors">
                                    <i class="ph-bold ph-user-gear"></i>
                                    <span x-text="item.staff_id ? 'Ubah Pekerja' : 'Pilih (Wajib)'"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <div class="w-full md:w-1/3 lg:w-[400px] bg-white flex flex-col shrink-0">
        <div class="p-6 overflow-y-auto flex-1 border-b border-slate-100">

            <div class="mb-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Pelanggan /
                    Member</label>
                <div class="flex items-center gap-2">
                    <button @click="openCustomerModal()"
                        class="flex-1 flex items-center justify-between px-3 py-0.5 rounded-2xl border-2 transition-all group"
                        :class="offlineCustomerId ? 'bg-indigo-50 border-indigo-200 shadow-sm' :
                            'bg-slate-50 border-violet-100 hover:border-indigo-300'">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-sm flex items-center justify-center transition-all"
                                :class="offlineCustomerId ? 'bg-indigo-500 text-white shadow-md' :
                                    'bg-slate-200 text-slate-500 group-hover:bg-indigo-100 group-hover:text-indigo-500'">
                                <i class="ph-bold ph-user text-xl"></i>
                            </div>
                            <div class="text-left">
                                <p class="font-black text-sm line-clamp-1"
                                    :class="offlineCustomerId ? 'text-indigo-800' : 'text-slate-700'"
                                    x-text="offlineCustomerName"></p>
                                <p class="text-[9px] font-black uppercase tracking-widest mt-0.5"
                                    :class="offlineCustomerId ? 'text-indigo-500' : 'text-slate-400'"
                                    x-text="offlineCustomerId ? 'Member Aktif' : 'Walk-in (Klik untuk cari)'"></p>
                            </div>
                        </div>
                        <i class="ph-bold ph-magnifying-glass text-lg text-slate-300 group-hover:text-indigo-400"
                            x-show="!offlineCustomerId"></i>
                    </button>

                    <button x-show="offlineCustomerId" @click="clearCustomer()" x-cloak
                        class="w-16 h-16 shrink-0 flex items-center justify-center bg-rose-50 text-rose-500 rounded-2xl hover:bg-rose-500 hover:text-white transition-all border border-rose-100 shadow-sm"
                        title="Hapus Member">
                        <i class="ph-bold ph-x text-xl"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between mb-6 mt-6">
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Metode Pembayaran</h3>
                <button @click="openDraftModal()"
                    class="relative p-3 bg-slate-100 rounded-xl hover:bg-amber-100 group transition-all">
                    <i class="ph-fill ph-shopping-cart-simple text-xl text-slate-600 group-hover:text-amber-600"></i>
                    <span x-show="offlineDrafts.length > 0"
                        class="absolute -top-1 -right-1 w-5 h-5 bg-amber-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white"
                        x-text="offlineDrafts.length"></span>
                </button>
            </div>

            <select x-model="offlinePaymentMethod"
                class="w-full bg-slate-50 border-2 border-slate-100 text-slate-700 text-sm font-bold rounded-xl px-4 py-3 outline-none focus:border-emerald-500 transition-all mb-6 cursor-pointer appearance-none">
                <option value="Tunai">TUNAI / CASH</option>
                <template x-for="method in paymentMethods" :key="method.id">
                    <option :value="method.name" x-text="method.name"></option>
                </template>
            </select>

            <div class="space-y-3 text-sm text-slate-600 bg-slate-50 p-5 rounded-2xl border border-slate-200">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-slate-500">Subtotal Barang</span>
                    <span class="font-black text-slate-800" x-text="'Rp ' + formatRupiah(offlineSubtotal)"></span>
                </div>

                <div class="flex justify-between items-center" x-show="offlinePaymentFee > 0" x-cloak>
                    <span class="font-bold text-slate-500">Biaya Layanan</span>
                    <span class="font-black text-rose-500" x-text="'+ Rp ' + formatRupiah(offlinePaymentFee)"></span>
                </div>

                <div class="flex justify-between items-center" x-show="offlinePpnFee > 0" x-cloak>
                    <span class="font-bold text-slate-500">PPN (<span x-text="ppnRate"></span>%)</span>
                    <span class="font-black text-rose-500" x-text="'+ Rp ' + formatRupiah(offlinePpnFee)"></span>
                </div>
            </div>

        </div>

        <div class="p-6 bg-slate-50 shrink-0">
            <p class="text-4xl font-black text-emerald-600 tracking-tighter mb-6"
                x-text="'Rp ' + formatRupiah(offlineGrandTotal)"></p>

            <div class="flex gap-3">
                <button @click="showIdentityModal = true" :disabled="offlineCart.length === 0 || isProcessingPayment"
                    class="flex-1 py-4 bg-white border-2 border-amber-200 text-amber-600 font-black uppercase tracking-widest text-[10px] rounded-2xl hover:bg-amber-50 transition-all disabled:opacity-50 flex items-center justify-center gap-2">
                    <i class="ph-bold ph-pause-circle text-lg"></i> Simpan Draf
                </button>

                <button @click="processOfflineCheckout('complete')"
                    :disabled="offlineCart.length === 0 || isProcessingPayment"
                    class="flex-1 py-4 bg-emerald-500 text-white font-black uppercase tracking-widest text-[10px] rounded-2xl hover:bg-emerald-600 shadow-lg shadow-emerald-100 transition-all disabled:opacity-50 flex items-center justify-center gap-2">
                    <i class="ph-bold ph-receipt text-lg"></i> Bayar
                </button>
            </div>
        </div>
    </div>

    <div x-show="showIdentityModal" x-cloak
        class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div @click.away="showIdentityModal = false"
            class="bg-white rounded-[2rem] shadow-2xl w-full max-w-md overflow-hidden">
            <div class="p-8 text-center bg-amber-500">
                <div
                    class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 text-white">
                    <i class="ph-bold ph-identification-card text-3xl"></i>
                </div>
                <h3 class="text-xl font-black text-white">Identitas Pesanan</h3>
                <p class="text-amber-100 text-xs mt-1 font-bold uppercase tracking-widest">Masukkan No. Meja atau Nama
                    Pelanggan</p>
            </div>
            <div class="p-8">
                <input type="text" x-model="orderIdentity" placeholder="Contoh: Meja 12 / Ibu Ani" autofocus
                    @keydown.enter="processOfflineCheckout('hold')"
                    class="w-full bg-slate-50 border-2 border-slate-100 text-center text-xl font-black text-slate-700 rounded-2xl px-4 py-5 outline-none focus:border-amber-500 transition-all mb-6 uppercase">

                <div class="grid grid-cols-2 gap-3">
                    <button @click="showIdentityModal = false"
                        class="py-4 bg-slate-100 text-slate-500 font-black uppercase tracking-widest text-[10px] rounded-xl hover:bg-slate-200">Batal</button>
                    <button @click="processOfflineCheckout('hold')" :disabled="!orderIdentity"
                        class="py-4 bg-amber-500 text-white font-black uppercase tracking-widest text-[10px] rounded-xl hover:bg-amber-600 shadow-xl shadow-amber-200 disabled:opacity-50">Konfirmasi
                        Simpan</button>
                </div>
            </div>
        </div>
    </div>
</div>
