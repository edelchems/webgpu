<div x-show="showStaffModal" x-cloak
    class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div @click.away="showStaffModal = false"
        class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-2xl flex flex-col max-h-[90vh] overflow-hidden border border-white">
        <div class="p-8 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-2xl font-black text-slate-900">Tugaskan Staf</h3>
                <p class="text-sm font-bold text-slate-400 mt-1">Bagi persentase poin untuk pesanan <span
                        class="text-violet-600" x-text="selectedOrder?.invoice_number"></span></p>
            </div>
            <button @click="showStaffModal = false"
                class="w-12 h-12 bg-slate-100 text-slate-500 rounded-2xl flex items-center justify-center hover:bg-rose-100 hover:text-rose-600 transition-all">
                <i class="ph-bold ph-x text-xl"></i>
            </button>
        </div>
        <div class="p-8 overflow-y-auto flex-1">
        </div>
    </div>
</div>

<div x-show="showDeleteModal" x-cloak
    class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div @click.away="cancelRemoveItem()" x-show="showDeleteModal" x-transition
        class="bg-white rounded-3xl shadow-2xl w-full max-w-sm overflow-hidden border border-white">
        <div class="p-8 text-center">
            <div
                class="w-20 h-20 bg-rose-100 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner">
                <i class="ph-bold ph-trash text-4xl"></i>
            </div>
            <h3 class="text-2xl font-black text-slate-900 mb-2">Hapus Produk?</h3>
            <p class="text-slate-500 mb-8 text-sm leading-relaxed">Apakah Anda yakin ingin menghapus produk ini dari
                pesanan pelanggan?</p>
            <div class="flex gap-3">
                <button @click="cancelRemoveItem()"
                    class="flex-1 px-4 py-3.5 bg-slate-100 text-slate-600 font-black uppercase tracking-widest text-[10px] rounded-xl hover:bg-slate-200 transition-colors">Batal</button>
                <button @click="confirmRemoveItem()"
                    class="flex-1 px-4 py-3.5 bg-rose-500 text-white font-black uppercase tracking-widest text-[10px] rounded-xl hover:bg-rose-600 shadow-lg shadow-rose-200 transition-colors">Ya,
                    Hapus</button>
            </div>
        </div>
    </div>
</div>

<div x-show="showAlertModal" x-cloak
    class="fixed inset-0 z-[1200] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div @click.away="closeAlert()" x-show="showAlertModal" x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-90"
        class="bg-white rounded-3xl shadow-2xl w-full max-w-sm overflow-hidden border border-white transform transition-all">
        <div class="p-8 text-center">

            <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner"
                :class="{
                    'bg-emerald-100 text-emerald-500': alertType === 'success',
                    'bg-rose-100 text-rose-500': alertType === 'error',
                    'bg-amber-100 text-amber-500': alertType === 'warning' || !alertType
                }">
                <i class="ph-bold text-4xl"
                    :class="{
                        'ph-check-circle': alertType === 'success',
                        'ph-x-circle': alertType === 'error',
                        'ph-warning': alertType === 'warning' || !alertType
                    }"></i>
            </div>

            <h3 class="text-2xl font-black text-slate-900 mb-2"
                x-text="alertType === 'success' ? 'Berhasil!' : (alertType === 'error' ? 'Gagal!' : 'Peringatan')">
            </h3>

            <p class="text-slate-500 mb-8 text-sm leading-relaxed whitespace-pre-line" x-text="alertMessage"></p>

            <button @click="closeAlert()"
                class="w-full px-4 py-3.5 text-white font-black uppercase tracking-widest text-[10px] rounded-xl shadow-lg transition-colors"
                :class="{
                    'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-200': alertType === 'success',
                    'bg-rose-600 hover:bg-rose-700 shadow-rose-200': alertType === 'error',
                    'bg-indigo-600 hover:bg-indigo-700 shadow-indigo-200': alertType === 'warning' || !alertType
                }">
                <span x-text="alertType === 'success' ? 'Lanjutkan' : 'Mengerti'"></span>
            </button>

        </div>
    </div>
</div>


<div x-show="showPrintModal" x-cloak
    class="fixed inset-0 z-[250] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div x-show="showPrintModal" x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
        class="bg-white rounded-[2rem] shadow-2xl w-full max-w-sm overflow-hidden border border-white">

        <div class="p-8 text-center bg-emerald-500 relative overflow-hidden">
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/20 rounded-full blur-xl"></div>
            <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-20 h-20 bg-white/20 rounded-full blur-xl"></div>

            <div
                class="w-20 h-20 bg-white text-emerald-500 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg relative z-10">
                <i class="ph-bold ph-check text-4xl"></i>
            </div>
            <h3 class="text-2xl font-black text-white relative z-10">Transaksi Berhasil!</h3>
            <p class="text-emerald-100 text-sm mt-1 relative z-10 font-bold">Pesanan telah masuk ke sistem.</p>
        </div>

        <div class="p-8 text-center">
            <p class="text-slate-500 mb-8 font-bold leading-relaxed">Apakah Anda ingin mencetak struk untuk pelanggan
                sekarang?</p>

            <div class="flex flex-col gap-3">
                <button @click="printReceipt()"
                    class="w-full py-4 bg-slate-800 text-white font-black uppercase tracking-widest text-[11px] rounded-xl hover:bg-slate-900 shadow-xl shadow-slate-200 transition-all flex items-center justify-center gap-2">
                    <i class="ph-bold ph-printer text-lg"></i> Ya, Cetak Struk
                </button>
                <button @click="closePrintModal()"
                    class="w-full py-4 bg-slate-100 text-slate-500 font-black uppercase tracking-widest text-[11px] rounded-xl hover:bg-slate-200 transition-all">
                    Lewati & Pesanan Baru
                </button>
            </div>
        </div>
    </div>
</div>

<div x-show="showDraftModal" x-cloak
    class="fixed inset-0 z-[250] flex items-center justify-center p-4 md:p-8 bg-slate-900/60 backdrop-blur-sm">
    <div @click.away="showDraftModal = false" x-show="showDraftModal" x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        class="bg-white rounded-[2rem] shadow-2xl w-full max-w-4xl flex flex-col overflow-hidden max-h-full">

        <div class="p-6 border-b border-amber-200 flex items-center justify-between bg-amber-500 text-white shrink-0">
            <div>
                <h3 class="font-black uppercase tracking-widest text-lg flex items-center gap-2">
                    <i class="ph-bold ph-archive text-2xl"></i> Daftar Pesanan Tersimpan
                </h3>
                <p class="text-amber-100 text-xs font-bold mt-1">Pilih draf untuk melanjutkan ke kasir atau hapus jika
                    batal.</p>
            </div>
            <button @click="showDraftModal = false"
                class="w-10 h-10 flex items-center justify-center bg-white/20 rounded-full hover:bg-white/40 transition-all shadow-sm">
                <i class="ph-bold ph-x text-lg"></i>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-6 bg-slate-50/50">
            <template x-if="offlineDrafts.length === 0">
                <div class="py-20 flex flex-col items-center justify-center text-slate-300">
                    <i class="ph-fill ph-folder-open text-7xl mb-4 text-slate-200"></i>
                    <p class="font-black text-slate-400 uppercase tracking-widest text-sm">Belum ada draf pesanan</p>
                </div>
            </template>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <template x-for="draft in offlineDrafts" :key="draft.id">
                    <div
                        class="bg-white p-5 border-2 border-slate-100 rounded-2xl shadow-sm hover:border-amber-300 transition-all flex flex-col">

                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="font-black text-slate-800 text-lg uppercase"
                                    x-text="draft.order_identity || 'Tanpa Identitas'"></p>
                                <p class="text-[10px] font-bold text-slate-400 flex items-center gap-1 mt-1">
                                    <i class="ph-fill ph-clock"></i> <span
                                        x-text="formatDate(draft.created_at)"></span>
                                </p>
                            </div>
                            <span
                                class="px-3 py-1 bg-amber-100 text-amber-700 text-[10px] font-black rounded-lg uppercase tracking-widest">Draf</span>
                        </div>

                        <div class="pt-4 border-t border-dashed border-slate-200 mb-5 space-y-2">
                            <div class="flex justify-between items-center">
                                <span class="text-xs font-bold text-slate-400">Total Item</span>
                                <span class="text-xs font-black text-slate-700 bg-slate-100 px-2 py-1 rounded-md"
                                    x-text="JSON.parse(draft.item_snapshot).length + ' Barang'"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-xs font-bold text-slate-400">Total Tagihan</span>
                                <span class="text-base font-black text-emerald-600"
                                    x-text="'Rp ' + formatRupiah(draft.grand_total)"></span>
                            </div>
                        </div>

                        <div class="flex gap-2 mt-auto">
                            <button @click="deleteDraftOnly(draft.id)"
                                class="w-12 h-12 flex items-center justify-center bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white rounded-xl font-bold transition-all shrink-0 border border-rose-100 hover:border-rose-500 shadow-sm"
                                title="Hapus Pesanan">
                                <i class="ph-bold ph-trash text-lg"></i>
                            </button>
                            <button @click="restoreDraft(draft)"
                                class="flex-1 h-12 bg-amber-500 text-white font-black uppercase tracking-widest text-[11px] rounded-xl hover:bg-amber-600 transition-all flex items-center justify-center gap-2 shadow-lg shadow-amber-200">
                                <i class="ph-bold ph-shopping-cart text-lg"></i> Proses Pesanan
                            </button>
                        </div>

                    </div>
                </template>
            </div>
        </div>
    </div>
</div>


<div x-show="showCustomerModal" x-cloak
    class="fixed inset-0 z-[260] flex items-center justify-center p-4 md:p-8 bg-slate-900/60 backdrop-blur-sm">
    <div @click.away="showCustomerModal = false" x-show="showCustomerModal"
        x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="bg-white rounded-[2rem] shadow-2xl w-full max-w-3xl flex flex-col overflow-hidden max-h-full">

        <div class="p-6 md:p-8 bg-indigo-500 text-white flex items-center justify-between shrink-0">
            <div>
                <h3 class="font-black uppercase tracking-widest text-xl flex items-center gap-2">
                    <i class="ph-bold ph-users text-2xl"></i> Cari Database Pelanggan
                </h3>
                <p class="text-indigo-100 text-xs font-bold mt-1">Cari berdasarkan Nama, Email, atau No. Handphone.</p>
            </div>
            <button @click="showCustomerModal = false"
                class="w-12 h-12 flex items-center justify-center bg-white/20 rounded-xl hover:bg-white/40 transition-all">
                <i class="ph-bold ph-x text-xl"></i>
            </button>
        </div>

        <div class="p-6 md:p-8 bg-indigo-50 border-b border-indigo-100 shrink-0">
            <div class="relative flex items-center">
                <input type="text" x-model="customerSearchQuery" @keydown.enter="searchCustomer()"
                    x-ref="customerSearchInput" placeholder="Ketik identitas pelanggan lalu tekan Enter..."
                    class="w-full bg-white border-2 border-indigo-200 focus:border-indigo-500 rounded-2xl px-6 py-5 text-lg font-black text-slate-700 outline-none pr-20 shadow-sm placeholder:font-bold placeholder:text-slate-300">

                <button @click="searchCustomer()"
                    class="absolute right-4 w-12 h-12 bg-indigo-500 text-white rounded-xl flex items-center justify-center hover:bg-indigo-600 transition-all shadow-md">
                    <i class="ph-bold ph-magnifying-glass text-xl"></i>
                </button>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-6 md:p-8 bg-slate-50 min-h-[300px]">
            <div x-show="isSearchingCustomer" class="flex flex-col items-center justify-center py-12 text-indigo-500">
                <i class="ph-bold ph-spinner animate-spin text-5xl mb-4"></i>
                <p class="font-bold text-sm tracking-widest uppercase">Mencari Data...</p>
            </div>

            <div x-show="!isSearchingCustomer && customerSearchResults.length === 0 && customerSearchQuery !== ''"
                class="flex flex-col items-center justify-center py-12 text-slate-400">
                <i class="ph-fill ph-user-minus text-6xl mb-4 text-slate-300"></i>
                <p class="font-black text-sm uppercase tracking-widest">Tidak ada data ditemukan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4"
                x-show="!isSearchingCustomer && customerSearchResults.length > 0">
                <template x-for="user in customerSearchResults" :key="user.id">
                    <div @click="selectCustomer(user)"
                        class="bg-white p-5 border-2 border-slate-100 rounded-2xl hover:border-indigo-400 hover:shadow-lg cursor-pointer transition-all flex items-center gap-5 group">
                        <div class="w-14 h-14 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 font-black text-2xl group-hover:bg-indigo-100 group-hover:text-indigo-500 transition-all"
                            x-text="user.name.charAt(0).toUpperCase()"></div>
                        <div class="flex-1">
                            <p class="font-black text-slate-800 text-base mb-1" x-text="user.name"></p>
                            <div class="flex flex-col gap-1">
                                <p class="text-[11px] font-bold text-slate-500 flex items-center gap-1.5"><i
                                        class="ph-fill ph-phone text-indigo-400"></i> <span
                                        x-text="user.phone || 'Tidak ada No HP'"></span></p>
                                <p class="text-[11px] font-bold text-slate-500 flex items-center gap-1.5 line-clamp-1">
                                    <i class="ph-fill ph-envelope text-indigo-400"></i> <span
                                        x-text="user.email"></span>
                                </p>
                            </div>
                        </div>
                        <i
                            class="ph-bold ph-check-circle text-2xl text-transparent group-hover:text-emerald-500 transition-all"></i>
                    </div>
                </template>
            </div>
        </div>

    </div>
</div>

<div x-show="showOfflineOrdersModal" x-cloak
    class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div @click.away="showOfflineOrdersModal = false"
        class="bg-white rounded-[2rem] shadow-2xl w-full max-w-4xl overflow-hidden flex flex-col h-[600px]">

        <div class="p-6 bg-slate-900 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center">
                    <i class="ph-bold ph-receipt text-xl text-emerald-400"></i>
                </div>
                <div>
                    <h3 class="text-lg font-black">Semua Transaksi Offline Hari Ini</h3>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">Pantau & Pulihkan Transaksi
                        Gantung</p>
                </div>
            </div>
            <button @click="showOfflineOrdersModal = false" class="text-slate-400 hover:text-white">
                <i class="ph-bold ph-x text-xl"></i>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-6 no-scrollbar bg-slate-50">

            <div x-show="isLoadingOfflineOrders"
                class="h-full flex flex-col items-center justify-center text-slate-400">
                <div class="w-10 h-10 border-4 border-indigo-500 border-t-transparent rounded-full animate-spin mb-4">
                </div>
                <p class="font-bold text-sm uppercase tracking-widest">Sedang memuat data...</p>
            </div>

            <div x-show="!isLoadingOfflineOrders && offlineOrders.length === 0"
                class="h-full flex flex-col items-center justify-center text-slate-300">
                <i class="ph-fill ph-receipt text-6xl mb-2"></i>
                <p class="font-bold text-sm uppercase tracking-widest">Belum ada rekam transaksi offline.</p>
            </div>

            <div x-show="!isLoadingOfflineOrders && offlineOrders.length > 0"
                class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-100 text-slate-500 text-[10px] uppercase tracking-widest border-b border-slate-200">
                            <th class="p-4 font-black">Waktu</th>
                            <th class="p-4 font-black">No. Invoice / Identitas</th>
                            <th class="p-4 font-black text-right">Total Belanja</th>
                            <th class="p-4 font-black text-center">Status Bayar</th>
                            <th class="p-4 font-black text-center">Aksi Manajemen</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs font-bold text-slate-600">
                        <template x-for="order in offlineOrders" :key="order.id">
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-all">
                                <td class="p-4" x-text="formatDate(order.created_at)"></td>
                                <td class="p-4">
                                    <p class="font-black text-slate-800 text-sm" x-text="order.invoice_number"></p>
                                    <p class="text-[10px] text-slate-400 mt-0.5"
                                        x-text="'Pelanggan: ' + (order.order_identity || order.customer_name || 'Walk-in')">
                                    </p>
                                </td>
                                <td class="p-4 text-right text-slate-800 font-black text-sm"
                                    x-text="'Rp ' + formatRupiah(order.grand_total)"></td>
                                <td class="p-4 text-center">
                                    <span class="px-3 py-1 rounded-lg text-[9px] uppercase font-black tracking-wider"
                                        :class="order.payment_status === 'lunas' ? 'bg-emerald-100 text-emerald-600' :
                                            'bg-amber-100 text-amber-600'"
                                        x-text="order.payment_status"></span>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex items-center justify-center gap-2">

                                        <template x-if="order.payment_status === 'belum bayar'">
                                            <div class="flex gap-2">
                                                <button @click="restoreOfflineOrderToCart(order)"
                                                    class="px-3 py-1.5 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-600 hover:text-white transition-all flex items-center gap-1">
                                                    <i class="ph-bold ph-arrow-u-up-left"></i> Kembalikan ke Kasir
                                                </button>
                                                <button @click="rollbackAndRefreshList(order.id)"
                                                    class="px-3 py-1.5 bg-rose-50 text-rose-600 rounded-lg hover:bg-rose-600 hover:text-white transition-all flex items-center gap-1">
                                                    <i class="ph-bold ph-trash"></i> Hapus
                                                </button>
                                            </div>
                                        </template>

                                        <template x-if="order.payment_status === 'lunas'">
                                            <span class="text-slate-400 italic text-[10px]"><i
                                                    class="ph-bold ph-check-circle text-emerald-500"></i> Transaksi
                                                Aman</span>
                                        </template>

                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div x-show="offlineOrdersNextPageUrl" class="mt-6 flex justify-center pb-4" x-cloak>
                <button @click="loadMoreOfflineOrders()" :disabled="isLoadingMoreOfflineOrders"
                    class="px-8 py-3 bg-white border-2 border-slate-100 text-slate-500 font-bold text-xs uppercase tracking-widest rounded-2xl hover:border-indigo-200 hover:text-indigo-600 shadow-sm transition-all flex items-center gap-2 disabled:opacity-50">
                    <i class="ph-bold ph-spinner animate-spin text-lg" x-show="isLoadingMoreOfflineOrders"></i>
                    <i class="ph-bold ph-caret-down text-lg" x-show="!isLoadingMoreOfflineOrders"></i>
                    <span x-text="isLoadingMoreOfflineOrders ? 'Memuat Data...' : 'Muat Lebih Banyak'"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<div x-show="showServiceListModal" x-cloak
    class="fixed inset-0 z-[150] flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-6">
    <div @click.away="showServiceListModal = false"
        class="bg-white rounded-[2rem] shadow-2xl w-full max-w-5xl h-full max-h-[90vh] flex flex-col overflow-hidden">

        <div class="p-6 bg-slate-900 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center">
                    <i class="ph-bold ph-wrench text-2xl text-indigo-400"></i>
                </div>
                <div>
                    <h2 class="text-xl font-black">Manajemen Pekerja & Jasa</h2>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mt-0.5">Penugasan dari order
                        Offline & Online (Selesai/Draft)</p>
                </div>
            </div>
            <button @click="showServiceListModal = false" class="text-slate-400 hover:text-white transition-colors">
                <i class="ph-bold ph-x text-2xl"></i>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-6 bg-slate-50">
            <div x-show="isLoadingServiceItems" class="text-center py-20">
                <div
                    class="w-10 h-10 border-4 border-indigo-500 border-t-transparent rounded-full animate-spin mx-auto mb-4">
                </div>
                <p class="text-slate-500 font-bold uppercase tracking-widest text-sm">Memuat Daftar Jasa...</p>
            </div>

            <div x-show="!isLoadingServiceItems && serviceItemsList.length === 0"
                class="text-center py-20 text-slate-400">
                <i class="ph-fill ph-clipboard-text text-6xl mb-3 text-slate-300"></i>
                <p class="font-bold">Belum ada pesanan jasa hari ini.</p>
            </div>

            <div x-show="!isLoadingServiceItems && serviceItemsList.length > 0"
                class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <template x-for="item in serviceItemsList" :key="item.id">
                    <div
                        class="bg-white border-2 border-slate-100 rounded-2xl p-5 hover:border-indigo-200 transition-colors flex flex-col">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="font-black text-slate-800 text-lg line-clamp-1"
                                    x-text="item.product_data?.name || item.product?.name"></h3>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">
                                    <i class="ph-fill ph-receipt text-indigo-400"></i> Inv: <span
                                        x-text="item.order?.invoice_number"></span>
                                </p>
                            </div>
                            <span class="px-2 py-1 rounded-md text-[9px] font-black uppercase tracking-wider"
                                :class="item.order?.status === 'Selesai' ? 'bg-emerald-100 text-emerald-600' :
                                    'bg-amber-100 text-amber-600'"
                                x-text="item.order?.status || 'Draft'"></span>
                        </div>

                        <div class="mb-4 flex-1">
                            <p class="text-xs font-bold text-slate-500 mb-2">Pekerja Ditugaskan:</p>
                            <div class="flex flex-wrap gap-2">
                                <template x-if="!item.staff || item.staff.length === 0">
                                    <span
                                        class="px-3 py-1 bg-rose-50 text-rose-500 rounded-lg text-[10px] font-black uppercase"><i
                                            class="ph-bold ph-warning"></i> Belum Ada</span>
                                </template>
                                <template x-for="st in item.staff" :key="st.id">
                                    <span
                                        class="px-3 py-1 bg-indigo-50 text-indigo-600 border border-indigo-100 rounded-lg text-[10px] font-black uppercase flex items-center gap-1">
                                        <i class="ph-bold ph-user"></i> <span x-text="st.name"></span> (<span
                                            x-text="st.pivot.percentage"></span>%)
                                    </span>
                                </template>
                            </div>
                        </div>

                        <button @click="openStaffAssignment(item)"
                            class="w-full py-3 bg-slate-100 text-indigo-600 font-black uppercase tracking-widest text-[10px] rounded-xl hover:bg-indigo-600 hover:text-white transition-colors flex items-center justify-center gap-2">
                            <i class="ph-bold ph-users-three text-sm"></i> Atur Pembagian Komisi
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

<div x-show="showItemStaffModal" x-cloak
    class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div @click.away="showItemStaffModal = false"
        class="bg-white rounded-[2rem] shadow-2xl w-full max-w-lg overflow-hidden flex flex-col">

        <div class="p-6 bg-indigo-600 text-white flex items-center justify-between shrink-0">
            <div>
                <h3 class="text-lg font-black line-clamp-1" x-text="activeServiceItemName"></h3>
                <p class="text-[10px] text-indigo-200 font-bold uppercase tracking-widest mt-0.5">INVOICE: <span
                        x-text="activeServiceOrderInfo"></span></p>
            </div>
            <button @click="showItemStaffModal = false" class="text-indigo-200 hover:text-white transition-colors">
                <i class="ph-bold ph-x text-xl"></i>
            </button>
        </div>

        <div class="p-6 bg-slate-50 flex-1 overflow-y-auto space-y-3 max-h-[50vh]">
            <template x-for="(staff, idx) in tempItemStaff" :key="idx">
                <div class="flex items-center gap-3 p-3 bg-white border border-slate-200 rounded-xl shadow-sm">
                    <div class="flex-1">
                        <select x-model="staff.staff_id"
                            class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-sm font-bold text-slate-700 outline-none focus:border-indigo-500">
                            <option value="">-- Pilih Pekerja --</option>
                            <template x-for="avail in availableStaffs" :key="avail.id">
                                <option :value="avail.id"
                                    :disabled="tempItemStaff.some(s => s.staff_id == avail.id && s.staff_id != staff.staff_id)"
                                    x-text="tempItemStaff.some(s => s.staff_id == avail.id && s.staff_id != staff.staff_id) ? avail.name + ' (Sudah Dipilih)' : avail.name">
                                </option>
                            </template>
                        </select>
                    </div>
                    <div class="w-20 relative">
                        <input type="number" x-model="staff.percentage" max="100" min="0"
                            class="w-full bg-slate-50 border border-slate-200 rounded-lg pl-3 pr-5 py-2 text-sm font-bold text-center outline-none focus:border-indigo-500">
                        <span
                            class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 text-[10px] font-bold">%</span>
                    </div>
                    <button @click="removeStaffRow(idx)"
                        class="w-8 h-8 flex items-center justify-center bg-rose-50 text-rose-500 rounded-lg hover:bg-rose-500 hover:text-white">
                        <i class="ph-bold ph-trash"></i>
                    </button>
                </div>
            </template>
            <button @click="addStaffRow()"
                class="w-full py-3 border-2 border-dashed border-indigo-200 text-indigo-500 font-bold text-xs uppercase tracking-widest rounded-xl hover:bg-indigo-50 transition-all">
                + Tambah Pekerja Lain
            </button>
        </div>

        <div class="p-6 bg-white border-t border-slate-100 shrink-0">
            <button @click="saveItemStaff()"
                class="w-full py-4 bg-indigo-600 text-white font-black uppercase tracking-widest text-[10px] rounded-2xl hover:bg-indigo-700 transition-all flex items-center justify-center gap-2">

                <i class="ph-bold ph-check-circle text-lg"></i>
                <span x-text="checkoutSource === 'offline' ? 'Simpan ke Keranjang' : 'Simpan ke Database'"></span>

            </button>
        </div>
    </div>
</div>

<div x-show="showCashModal" x-cloak
    class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div @click.away="showCashModal = false"
        class="bg-white rounded-[2rem] shadow-2xl w-full max-w-md overflow-hidden transform transition-all"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

        <div class="p-6 text-center bg-emerald-500 relative">
            <button @click="showCashModal = false"
                class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center bg-emerald-600 text-white rounded-full hover:bg-emerald-700 transition-colors">
                <i class="ph-bold ph-x text-sm"></i>
            </button>
            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3 text-white">
                <i class="ph-bold ph-money text-2xl"></i>
            </div>
            <h3 class="text-lg font-black text-white">Pembayaran Tunai</h3>
        </div>

        <div class="p-8">
            <div class="text-center mb-6">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Tagihan:</p>
                <p class="text-3xl font-black text-slate-800 tracking-tighter"
                    x-text="'Rp ' + formatRupiah(activeTab === 'online' && selectedOrder ? selectedOrder.grand_total : offlineGrandTotal)">
                </p>
            </div>

            <div class="mb-4">
                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 block">Uang dari
                    Pelanggan</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-lg font-black text-slate-400">Rp</span>
                    <input type="number" x-model.number="cashGiven" min="0"
                        @keydown.enter="submitCashPayment()"
                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border-2 border-slate-100 text-slate-800 text-2xl font-black rounded-xl outline-none focus:border-emerald-500 transition-all text-right"
                        onclick="this.select()">
                </div>
            </div>

            <div class="flex gap-2 mb-6 overflow-x-auto pb-2 scrollbar-hide">
                <button
                    @click="cashGiven = (activeTab === 'online' && selectedOrder ? selectedOrder.grand_total : offlineGrandTotal)"
                    class="shrink-0 px-4 py-2 bg-emerald-50 hover:bg-emerald-500 hover:text-white text-emerald-600 border border-emerald-100 text-xs font-bold rounded-lg transition-colors">Uang
                    Pas</button>
                <button @click="cashGiven = 50000"
                    class="shrink-0 px-4 py-2 bg-slate-50 hover:bg-emerald-500 hover:text-white text-slate-600 border border-slate-100 text-xs font-bold rounded-lg transition-colors">50.000</button>
                <button @click="cashGiven = 100000"
                    class="shrink-0 px-4 py-2 bg-slate-50 hover:bg-emerald-500 hover:text-white text-slate-600 border border-slate-100 text-xs font-bold rounded-lg transition-colors">100.000</button>
            </div>

            <div class="mb-8 p-5 rounded-2xl border-2 transition-all"
                :class="(cashGiven < (activeTab === 'online' && selectedOrder ? selectedOrder.grand_total :
                    offlineGrandTotal)) ? 'bg-rose-50 border-rose-100' : 'bg-emerald-50 border-emerald-100'">
                <div class="flex justify-between items-center">
                    <span class="text-[10px] font-bold uppercase tracking-widest"
                        :class="(cashGiven < (activeTab === 'online' && selectedOrder ? selectedOrder.grand_total :
                            offlineGrandTotal)) ? 'text-rose-500' : 'text-emerald-600'">
                        <span
                            x-text="(cashGiven < (activeTab === 'online' && selectedOrder ? selectedOrder.grand_total : offlineGrandTotal)) ? 'Uang Kurang' : 'Kembalian'"></span>
                    </span>

                    <span class="text-2xl font-black tracking-tight"
                        :class="(cashGiven < (activeTab === 'online' && selectedOrder ? selectedOrder.grand_total :
                            offlineGrandTotal)) ? 'text-rose-600' : 'text-emerald-600'"
                        x-text="(cashGiven < (activeTab === 'online' && selectedOrder ? selectedOrder.grand_total : offlineGrandTotal)) 
                                ? '- Rp ' + formatRupiah((activeTab === 'online' && selectedOrder ? selectedOrder.grand_total : offlineGrandTotal) - cashGiven) 
                                : 'Rp ' + formatRupiah(cashGiven - (activeTab === 'online' && selectedOrder ? selectedOrder.grand_total : offlineGrandTotal))">
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button @click="showCashModal = false"
                    class="py-4 bg-white border-2 border-slate-100 text-slate-500 font-black uppercase tracking-widest text-[10px] rounded-xl hover:bg-slate-50 transition-colors">
                    Batal
                </button>

                <button @click="submitCashPayment()"
                    :disabled="cashGiven < (activeTab === 'online' && selectedOrder ? selectedOrder.grand_total :
                        offlineGrandTotal)"
                    class="py-4 bg-emerald-500 text-white font-black uppercase tracking-widest text-[10px] rounded-xl hover:bg-emerald-600 shadow-xl shadow-emerald-200 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                    Selesaikan
                </button>
            </div>
        </div>
    </div>
</div>
