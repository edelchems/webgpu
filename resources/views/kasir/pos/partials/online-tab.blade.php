<div x-show="activeTab === 'online'" x-cloak class="flex-1 flex overflow-hidden w-full h-full">

    <div class="w-full md:w-1/3 lg:w-[420px] bg-white border-r border-slate-200 flex flex-col shrink-0 z-0">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 rounded-full bg-violet-500 animate-ping"></div>
                <h2 class="text-sm font-black uppercase tracking-widest text-slate-600">Antrean Pesanan</h2>
            </div>
            <span class="px-3 py-1.5 bg-violet-600 text-white text-[10px] font-black rounded-xl shadow-sm"
                x-text="orders.length"></span>
        </div>

        <div class="flex-1 overflow-y-auto p-6 space-y-4 no-scrollbar">
            <div class="grid grid-cols-1 gap-3">
                <template x-for="order in orders" :key="order.id">
                    <div @click="selectOrder(order)"
                        :class="selectedOrder && selectedOrder.id === order.id ?
                            'ring-2 ring-violet-500 bg-violet-50/50 border-violet-500' :
                            'hover:bg-violet-100 border-violet-300 shadow-sm'"
                        class="p-4 border rounded-2xl cursor-pointer transition-all relative overflow-hidden group bg-white">
                        <div class="flex items-start justify-between mb-2">
                            <div class="leading-none">
                                <h3 class="font-bold text-slate-900 text-sm md:text-base tracking-tight"
                                    x-text="order.invoice_number"></h3>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mt-0.5"
                                    x-text="formatDate(order.created_at)"></p>
                            </div>
                            <span
                                class="px-2 py-0.5 text-[9px] font-black uppercase tracking-widest rounded-md border transition-colors leading-none"
                                :class="{
                                    'bg-rose-50 text-rose-600 border-rose-100': order
                                        .payment_status === 'belum bayar',
                                    'bg-emerald-50 text-emerald-600 border-emerald-100': order
                                        .payment_status === 'sudah bayar'
                                }"
                                x-text="order.payment_status">
                            </span>
                        </div>
                        <div
                            class="flex items-center justify-between pt-2.5 mt-2.5 border-t border-slate-100 border-dashed">
                            <div class="flex items-center gap-2 leading-none">
                                <div
                                    class="w-7 h-7 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 shrink-0 text-[10px]">
                                    <i class="ph-fill ph-user"></i>
                                </div>
                                <p class="text-[11px] font-bold text-slate-600 truncate w-20 md:w-28"
                                    x-text="order.user ? order.user.name : 'Guest'"></p>
                            </div>
                            <div class="text-right leading-none">
                                <p class="text-[9px] font-bold text-slate-400 uppercase mb-0.5">Total</p>
                                <p class="font-black text-violet-700 text-sm"
                                    x-text="'Rp ' + formatRupiah(order.grand_total)"></p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <div class="flex-1 bg-slate-50/50 flex flex-col relative overflow-hidden h-full">
        <div x-show="!selectedOrder" class="flex-1 flex flex-col items-center justify-center text-slate-300">
            <div class="w-32 h-32 bg-white rounded-[3rem] shadow-sm flex items-center justify-center mb-6"><i
                    class="ph-fill ph-receipt text-6xl text-slate-100"></i></div>
            <p class="text-lg font-black text-slate-400 uppercase tracking-widest">Pilih antrean pesanan</p>
        </div>

        <template x-if="selectedOrder">
            <div class="flex-1 flex flex-col h-full overflow-hidden">
                <div class="p-8 bg-white border-b border-slate-200 flex items-center justify-between shrink-0">
                    <div>
                        <div class="flex items-center gap-3 mb-1">
                            <h2 class="text-3xl font-black text-slate-900 tracking-tighter"
                                x-text="selectedOrder.invoice_number"></h2>
                            <span
                                class="px-3 py-1.5 bg-indigo-50 text-indigo-700 text-[10px] font-black rounded-lg uppercase"
                                x-text="selectedOrder.payment_method"></span>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Waktu Transaksi: <span
                                class="text-slate-600" x-text="formatDate(selectedOrder.created_at)"></span></p>
                    </div>
                    <div class="text-right">
                        <p class="text-[11px] font-black uppercase tracking-widest mb-1"
                            :class="selectedOrder.payment_status === 'sudah bayar' ? 'text-violet-600' : 'text-amber-500'"
                            x-text="selectedOrder.payment_status === 'sudah bayar' ? 'Sudah Dibayar' : 'Belum Dibayar'">
                        </p>
                        <p class="text-4xl font-black tracking-tighter text-slate-800"
                            x-text="'Rp ' + formatRupiah(selectedOrder.grand_total)"></p>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-6 flex flex-col gap-6 no-scrollbar">
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 gap-3">
                            <template x-for="(item, index) in selectedOrder.items" :key="item.id || index">
                                <div
                                    class="flex items-start gap-4 p-4 bg-white rounded-2xl border shadow-sm hover:shadow-md border-slate-100 transition-all">

                                    <div
                                        class="w-14 h-14 bg-slate-50 rounded-xl shrink-0 border border-slate-100 overflow-hidden relative">
                                        <img x-show="getItemImage(item) !== null" :src="getItemImage(item)"
                                            alt="Gambar" class="w-full h-full object-cover"
                                            x-on:error="$el.style.display='none'; $el.nextElementSibling.style.display='flex'">
                                        <div class="w-full h-full flex items-center justify-center text-slate-300 bg-slate-50 absolute inset-0"
                                            x-show="getItemImage(item) === null" style="display: none;"><i
                                                class="ph-fill ph-package text-2xl"></i></div>
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-black text-slate-800 text-sm leading-tight truncate"
                                            x-text="item.product_data?.name || item.product?.name"></h4>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase mt-0.5 mb-2 truncate"
                                            x-text="item.product_data?.variation_name ? 'Varian: ' + item.product_data.variation_name : 'Produk Standar'">
                                        </p>

                                        <template
                                            x-if="(item.product?.is_service || item.product_data?.is_service) && item.assigned_staff && item.assigned_staff.length > 0">
                                            <div class="flex flex-wrap gap-1 mt-1.5">
                                                <template x-for="staff in item.assigned_staff" :key="staff.staff_id">
                                                    <div
                                                        class="flex items-center gap-1 bg-indigo-50 border border-indigo-100 text-indigo-700 px-1.5 py-0.5 rounded text-[9px] font-bold">
                                                        <i class="ph-bold ph-wrench"></i>
                                                        <span
                                                            x-text="(availableStaffs.find(s => s.id == staff.staff_id)?.name) || staff.name || 'Pekerja'"></span>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>

                                        <template
                                            x-if="(item.product?.is_service || item.product_data?.is_service) && (!item.assigned_staff || item.assigned_staff.length === 0)">
                                            <div
                                                class="mt-1.5 inline-block bg-rose-50 border border-rose-100 text-rose-500 px-2 py-0.5 rounded text-[9px] font-bold">
                                                <i class="ph-bold ph-warning-circle"></i> Belum ada pekerja
                                            </div>
                                        </template>
                                    </div>

                                    <div class="text-right shrink-0 flex flex-col items-end">
                                        <p class="text-[10px] font-bold text-slate-400"
                                            x-text="item.quantity + ' x Rp ' + formatRupiah(item.price)"></p>
                                        <p class="text-sm font-black text-violet-700 mt-0.5"
                                            x-text="'Rp ' + formatRupiah(item.price * item.quantity)"></p>

                                        <div
                                            class="flex items-center gap-1 mt-2 bg-slate-100 border border-slate-200 rounded-lg p-1">
                                            <button @click="updateQty(index, -1)"
                                                class="w-6 h-6 flex items-center justify-center bg-white rounded text-slate-500 hover:text-rose-500 shadow-sm"><i
                                                    class="ph-bold ph-minus"></i></button>
                                            <span class="w-6 text-center text-xs font-black text-slate-700"
                                                x-text="item.quantity"></span>
                                            <button @click="updateQty(index, 1)"
                                                class="w-6 h-6 flex items-center justify-center bg-white rounded text-slate-500 hover:text-emerald-500 shadow-sm"><i
                                                    class="ph-bold ph-plus"></i></button>
                                            <div class="w-px h-4 bg-slate-300 mx-1"></div>
                                            <button @click="removeItem(index)"
                                                class="w-6 h-6 flex items-center justify-center bg-rose-50 rounded text-rose-500 hover:bg-rose-600 hover:text-white shadow-sm transition-colors"><i
                                                    class="ph-bold ph-trash"></i></button>
                                        </div>

                                        <template x-if="item.product?.is_service || item.product_data?.is_service">
                                            <button @click="openItemStaffModal(index, 'online')"
                                                :class="item.assigned_staff && item.assigned_staff.length > 0 ?
                                                    'bg-indigo-100 text-indigo-700 hover:bg-indigo-200' :
                                                    'bg-rose-100 text-rose-700 hover:bg-rose-200 animate-pulse'"
                                                class="mt-2 text-[10px] px-3 py-1.5 rounded-lg font-black flex items-center gap-1.5 transition-colors shadow-sm cursor-pointer">
                                                <i class="ph-bold ph-user-gear text-sm"></i>
                                                <span
                                                    x-text="item.assigned_staff && item.assigned_staff.length > 0 ? 'Ubah Pekerja' : 'Pilih Pekerja (Wajib)'"></span>
                                            </button>
                                        </template>

                                    </div>
                                </div>
                            </template>
                        </div>

                        <button @click="openCatalogModal('online')"
                            class="w-full py-4 mt-2 border-2 border-dashed border-violet-200 text-violet-600 font-bold rounded-2xl hover:bg-violet-50 transition-colors flex items-center justify-center gap-2">
                            <i class="ph-bold ph-plus"></i> Tambah Produk Lain
                        </button>
                    </div>
                </div>

                <div class="p-6 bg-white border-t border-slate-100 shrink-0 flex items-center justify-between z-10">
                    <button
                        class="px-6 py-4 rounded-xl text-rose-500 font-black text-[10px] uppercase tracking-widest hover:bg-rose-50 transition-colors">Batalkan</button>
                    <div class="flex gap-3">
                        <button
                            class="px-6 py-4 rounded-xl border-2 border-slate-100 text-slate-500 hover:bg-slate-50 transition-colors"><i
                                class="ph-bold ph-printer text-lg"></i></button>
                        <button @click="openCheckoutModal()"
                            class="px-12 py-4 rounded-xl bg-violet-900 text-white font-black text-[11px] uppercase tracking-widest shadow-xl shadow-violet-200 hover:bg-violet-950 hover:-translate-y-1 transition-all flex items-center gap-2">
                            Proses Pesanan <i class="ph-bold ph-arrow-right text-lg"></i>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>
