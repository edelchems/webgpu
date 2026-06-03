<template x-if="selectedOrder">
    <div x-show="showCheckoutModal" x-cloak class="fixed inset-0 z-[160] flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-sm">
        <div @click.away="showCheckoutModal = false" x-show="showCheckoutModal" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
            class="bg-slate-50 rounded-[2rem] shadow-2xl w-full max-w-5xl h-[85vh] overflow-hidden flex flex-col md:flex-row border border-slate-200 relative">
            
            <button @click="showCheckoutModal = false" class="absolute top-6 right-6 w-10 h-10 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center hover:bg-rose-500 hover:text-white transition-all z-10">
                <i class="ph-bold ph-x text-lg"></i>
            </button>

            <div class="w-full md:w-1/2 bg-white flex flex-col border-r border-slate-200">
                <div class="p-8 pb-4">
                    <h2 class="text-2xl font-black text-slate-800 flex items-center gap-3">
                        <i class="ph-fill ph-receipt text-indigo-600"></i> Ringkasan Pesanan
                    </h2>
                    <p class="text-slate-500 text-sm mt-1">Nomor: <span class="font-bold text-slate-700" x-text="selectedOrder.invoice_number"></span></p>
                </div>
                <div class="flex-1 overflow-y-auto px-8 pb-8 no-scrollbar">
                    <div class="space-y-4">
                        <template x-for="item in selectedOrder.items" :key="item.id">
                            <div class="flex items-center gap-4 p-3 border-b border-slate-100 border-dashed pb-4">
                                <div class="w-12 h-12 bg-slate-100 rounded-xl overflow-hidden shrink-0">
                                    <img x-show="getItemImage(item) !== null" :src="getItemImage(item)" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-slate-800 text-sm truncate" x-text="item.product_data?.name || item.product?.name"></h4>
                                    <p class="text-[10px] text-slate-400 uppercase tracking-wider" x-text="item.product_data?.variation_name ? 'Varian: ' + item.product_data.variation_name : 'Produk Standar'"></p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-[10px] text-slate-500" x-text="item.quantity + ' x ' + formatRupiah(item.price)"></p>
                                    <p class="font-black text-indigo-700 text-sm" x-text="'Rp ' + formatRupiah(item.price * item.quantity)"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <div class="w-full md:w-1/2 flex flex-col bg-slate-50">
                <div class="p-8 overflow-y-auto flex-1 no-scrollbar">
                    <h3 class="text-lg font-black text-slate-800 mb-4">Pilih Metode Pembayaran</h3>
                    
                    <div class="grid grid-cols-2 gap-3 mb-8">
                        <label class="cursor-pointer">
                            <input type="radio" value="Tunai" x-model="selectedOrder.payment_method" @change="recalculateTotal()" class="peer sr-only">
                            <div class="p-4 rounded-2xl border-2 transition-all peer-checked:border-indigo-600 peer-checked:bg-indigo-50 border-slate-200 bg-white hover:border-indigo-300 flex flex-col items-center justify-center text-center h-full">
                                <i class="ph-fill ph-money text-3xl mb-2 text-emerald-500 peer-checked:text-indigo-600"></i>
                                <span class="font-black text-slate-700 text-xs uppercase tracking-widest peer-checked:text-indigo-700">Tunai / Cash</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" value="COD" x-model="selectedOrder.payment_method" @change="recalculateTotal()" class="peer sr-only">
                            <div class="p-4 rounded-2xl border-2 transition-all peer-checked:border-indigo-600 peer-checked:bg-indigo-50 border-slate-200 bg-white hover:border-indigo-300 flex flex-col items-center justify-center text-center h-full">
                                <i class="ph-fill ph-hand-coins text-3xl mb-2 text-amber-500 peer-checked:text-indigo-600"></i>
                                <span class="font-black text-slate-700 text-xs uppercase tracking-widest peer-checked:text-indigo-700">COD (Di Tempat)</span>
                            </div>
                        </label>

                        <template x-for="method in paymentMethods" :key="method.id">
                            <label class="cursor-pointer">
                                <input type="radio" :value="method.name" x-model="selectedOrder.payment_method" @change="recalculateTotal()" class="peer sr-only">
                                <div class="p-4 rounded-2xl border-2 transition-all peer-checked:border-indigo-600 peer-checked:bg-indigo-50 border-slate-200 bg-white hover:border-indigo-300 flex flex-col items-center justify-center text-center h-full">
                                    <i class="ph-fill ph-credit-card text-3xl mb-2 text-blue-500 peer-checked:text-indigo-600"></i>
                                    <span class="font-black text-slate-700 text-xs uppercase tracking-widest peer-checked:text-indigo-700" x-text="method.name"></span>
                                    <span class="text-[9px] text-slate-400 mt-1" x-text="method.fee_type === 'percent' ? `Fee ${method.fee_amount}%` : `Fee Rp${formatRupiah(method.fee_amount)}`"></span>
                                </div>
                            </label>
                        </template>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 text-sm text-slate-600 space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-500">Subtotal Barang</span>
                            <span class="font-black text-slate-800" x-text="'Rp ' + formatRupiah(selectedOrder.subtotal)"></span>
                        </div>
                        <div class="flex justify-between items-center" x-show="originalFees.shipping > 0">
                            <span class="font-bold text-slate-500">Ongkos Kirim</span>
                            <span class="font-black text-slate-800" x-text="'Rp ' + formatRupiah(originalFees.shipping)"></span>
                        </div>
                        <div class="flex justify-between items-center" x-show="selectedOrder.payment_fee > 0">
                            <span class="font-bold text-blue-600">Biaya Layanan Bank</span>
                            <span class="font-black text-blue-600" x-text="'Rp ' + formatRupiah(selectedOrder.payment_fee)"></span>
                        </div>
                        <div class="flex justify-between items-center" x-show="selectedOrder.ppn_fee > 0">
                            <span class="font-bold text-rose-500">PPN Sistem</span>
                            <span class="font-black text-rose-500" x-text="'Rp ' + formatRupiah(selectedOrder.ppn_fee)"></span>
                        </div>
                    </div>
                </div>

                <div class="p-8 bg-white border-t border-slate-200 shrink-0">
                    <div class="flex justify-between items-end mb-6">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Harus Dibayar</p>
                            <p class="text-[10px] font-bold text-indigo-500 mt-1 uppercase" x-text="'Metode: ' + selectedOrder.payment_method"></p>
                        </div>
                        <p class="text-4xl font-black text-indigo-600 tracking-tighter" x-text="'Rp ' + formatRupiah(selectedOrder.grand_total)"></p>
                    </div>
                    
                    <button @click="finalizeOrder()" :disabled="isProcessingPayment"
                        class="w-full py-5 bg-indigo-600 text-white font-black uppercase tracking-widest text-sm rounded-2xl hover:bg-indigo-700 transition-colors shadow-xl shadow-indigo-200 disabled:opacity-50 disabled:cursor-wait flex items-center justify-center gap-2">
                        
                        <i x-show="!isProcessingPayment" class="ph-bold ph-check-circle text-xl"></i>
                        <i x-show="isProcessingPayment" class="ph-bold ph-spinner animate-spin text-xl"></i>
                        
                        <span x-text="isProcessingPayment ? 'Memproses Gateway...' : 'Selesaikan Pesanan'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>