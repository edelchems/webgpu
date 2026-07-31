    <script>
        function posSystem() {
            return {
                // --- STATE DASAR ---
                activeTab: 'online',
                businessUnitId: {{ $unit->id }},
                isFetching: false,
                isMobile: false,
                paymentMethods: {!! json_encode($paymentMethods ?? []) !!},
                ppnRate: {{ $ppnPercent ?? 12 }},

                // --- STATE ONLINE TAB ---
                selectedOrder: null,
                orders: {!! json_encode($onlineOrders ?? []) !!},
                isEdited: false,
                originalPaidAmount: 0,
                originalPaymentMethod: '',
                originalFees: {
                    shipping: 0,
                    admin: 0,
                    payment: 0,
                    ppn: 0
                },

                // --- STATE OFFLINE TAB ---
                offlineCart: [],
                offlineCustomerName: 'Pelanggan Umum (Walk-in)',
                offlinePaymentMethod: 'Tunai',

                // Variabel State untuk Perhitungan 
                offlineSubtotal: 0,
                offlinePaymentFee: 0,
                offlinePpnFee: 0,
                offlineGrandTotal: 0,

                // STATE DRAF / IDENTITAS 
                orderIdentity: '',
                offlineDrafts: [],
                showDraftModal: false,
                showIdentityModal: false,

                // STATE MEMBER
                offlineCustomerId: null,
                showCustomerModal: false,
                customerSearchQuery: '',
                customerSearchResults: [],
                isSearchingCustomer: false,

                // --- STATE KATALOG (AJAX) ---
                catalogProducts: [],
                isLoadingCatalog: false,
                showCatalogModal: false,
                searchQuery: '',
                selectedCatalogProduct: null,
                selectedVariationId: '',
                addQuantity: 1,
                customPrice: 0,
                catalogTarget: 'online',

                // --- STATE MODAL & ALERT ---
                showCashModal: false,
                cashGiven: 0,
                showStaffModal: false,
                showDeleteModal: false,
                itemToDeleteIndex: null,
                deleteTarget: 'online',

                showAlertModal: false,
                alertMessage: '',
                alertType: 'warning',

                showCheckoutModal: false,
                isProcessingPayment: false,

                // --- STATE MODAL CETAK STRUK ---
                showPrintModal: false,
                completedOrderId: null,
                checkoutSource: 'online',

                // --- VARIABEL POLLING ---
                baseOnlineInterval: {{ $pollOnline ?? 5000 }},
                offlineInterval: {{ $pollOffline ?? 180000 }},
                latency: 0,
                currentInterval: 5000,
                pollTimeout: null,

                // --- STATE MODAL RIWAYAT OFFLINE (BARU) ---
                showOfflineOrdersModal: false,
                offlineOrders: [],
                isLoadingOfflineOrders: false,

                // Variabel Tambahan untuk Load More:
                isLoadingMoreOfflineOrders: false,
                offlineOrdersNextPageUrl: null,

                // --- STATE MANAJEMEN PENUGASAN JASA ---
                showServiceListModal: false,
                serviceItemsList: [],
                isLoadingServiceItems: false,

                // State untuk Modal Pengaturan Pembagian (Sub-modal)
                showItemStaffModal: false,
                activeServiceItemId: null,
                activeServiceItemName: '',
                activeServiceOrderInfo: '',
                tempItemStaff: [],
                availableStaffs: [],

                // TANGKAP DATA DARI LARAVEL DI SINI
                availableStaffs: {!! json_encode($staffs ?? []) !!},

                init() {
                    this.checkDevice();
                    window.addEventListener('resize', () => this.checkDevice());
                    this.currentInterval = this.baseOnlineInterval;
                    this.scheduleNextPoll();
                    this.fetchOfflineDrafts();

                    this.$watch('activeTab', (newTab) => {
                        if (newTab === 'online') {
                            clearTimeout(this.pollTimeout);
                            this.fetchLiveOrders();
                        }
                    });

                    // PANTAU PERUBAHAN METODE PEMBAYARAN OFFLINE
                    this.$watch('offlinePaymentMethod', () => {
                        this.recalculateOfflineTotal();
                    });

                    this.$watch('selectedCatalogProduct', (val) => {
                        this.selectedVariationId = '';
                        this.addQuantity = 1;
                        this.customPrice = 0;
                        if (val) {
                            if (val.variations && val.variations.length > 0) {
                                this.selectedVariationId = val.variations[0].id;
                            }
                            this.$nextTick(() => {
                                if (this.isNegotiable) this.customPrice = this.currentMinPrice;
                            });
                        }
                    });

                    this.$watch('selectedVariationId', (val) => {
                        if (this.isNegotiable) this.customPrice = this.currentMinPrice;
                    });
                },

                showAlert(message, type = 'warning') {
                    this.alertMessage = message;
                    this.alertType = type;
                    this.showAlertModal = true;
                },
                closeAlert() {
                    this.showAlertModal = false;
                    this.alertMessage = '';
                },

                // ==========================================
                // FUNGSI KALKULASI TOTAL OFFLINE & ONLINE
                // ==========================================
                recalculateTotal() {
                    if (!this.selectedOrder) return;
                    this.isEdited = true;
                    let newSubtotal = this.selectedOrder.items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                    this.selectedOrder.subtotal = newSubtotal;

                    let methodStr = this.selectedOrder.payment_method ? this.selectedOrder.payment_method.toLowerCase() :
                        '';
                    let isCash = methodStr.includes('tunai') || methodStr.includes('cash') || methodStr.includes('cod');

                    this.selectedOrder.admin_fee = 0;
                    if (isCash) {
                        this.selectedOrder.payment_fee = 0;
                        this.selectedOrder.ppn_fee = 0;
                    } else {
                        let methodData = this.paymentMethods.find(m => m.name === this.selectedOrder.payment_method);
                        if (methodData) {
                            let amount = Number(methodData.fee_amount);
                            let baseForFee = newSubtotal + this.originalFees.shipping;
                            this.selectedOrder.payment_fee = methodData.fee_type === 'percent' ? Math.ceil(baseForFee * (
                                amount / 100)) : Math.ceil(amount);
                            this.selectedOrder.ppn_fee = Math.ceil(this.selectedOrder.payment_fee * (this.ppnRate / 100));
                        } else {
                            this.selectedOrder.payment_fee = this.originalFees.payment;
                            this.selectedOrder.ppn_fee = this.originalFees.ppn;
                        }
                    }

                    this.selectedOrder.grand_total = newSubtotal + this.originalFees.shipping + this.selectedOrder
                        .admin_fee + this.selectedOrder.payment_fee + this.selectedOrder.ppn_fee;
                },

                recalculateOfflineTotal() {
                    let sub = this.offlineCart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                    this.offlineSubtotal = sub;

                    let methodStr = this.offlinePaymentMethod ? this.offlinePaymentMethod.toLowerCase() : '';
                    let isCash = methodStr.includes('tunai') || methodStr.includes('cash') || methodStr.includes('cod');

                    this.offlinePaymentFee = 0;
                    this.offlinePpnFee = 0;

                    if (!isCash && this.offlineCart.length > 0) {
                        let methodData = this.paymentMethods.find(m => m.name === this.offlinePaymentMethod);
                        if (methodData) {
                            let amount = Number(methodData.fee_amount);
                            this.offlinePaymentFee = methodData.fee_type === 'percent' ?
                                Math.ceil(sub * (amount / 100)) :
                                Math.ceil(amount);

                            this.offlinePpnFee = Math.ceil(this.offlinePaymentFee * (this.ppnRate / 100));
                        }
                    }

                    this.offlineGrandTotal = sub + this.offlinePaymentFee + this.offlinePpnFee;
                },

                // ==========================================
                // FUNGSI DRAF OFFLINE (HOLD & RESTORE)
                // ==========================================
                async fetchOfflineDrafts() {
                    try {
                        const response = await fetch("{{ route('pos.api.drafts', ['unit' => $unit->id]) }}");
                        if (response.ok) {
                            this.offlineDrafts = await response.json();
                        }
                    } catch (e) {
                        console.error('Gagal mengambil draf', e);
                    }
                },

                openDraftModal() {
                    this.fetchOfflineDrafts();
                    this.showDraftModal = true;
                },

                async restoreDraft(draft) {
                    if (this.offlineCart.length > 0) {
                        const confirmReplace = confirm(
                            "Keranjang aktif saat ini akan dikosongkan dan diganti dengan pesanan draf ini. Lanjutkan?"
                        );
                        if (!confirmReplace) return;
                    }

                    try {
                        const snapshotData = typeof draft.items_snapshot === 'string' ? JSON.parse(draft
                            .items_snapshot) : (draft.items_snapshot || []);

                        // UPDATE: PEMETAAN DATA KERANJANG
                        this.offlineCart = snapshotData.map(item => {
                            return {
                                id: 'draft_' + Math.floor(Math.random() * 10000), // Berikan ID sementara
                                product_id: item.product_id,
                                product_variation_id: item.variation_id || item.product_variation_id,
                                quantity: item.quantity,
                                price: item.final_price,

                                // 1. Bawa serta identitas jasa
                                product_data: {
                                    ...item.product_data,
                                    is_service: item.product_data?.is_service || false
                                },

                                // 2. Bawa serta data pekerja dari memori draf
                                assigned_staff: item.assigned_staff || [],
                                staff_id: (item.assigned_staff && item.assigned_staff.length > 0) ? item
                                    .assigned_staff[0].staff_id : ''
                            };
                        });

                        this.offlineCustomerId = draft.user_id;

                        if (draft.notes && draft.notes.startsWith('Pelanggan: ')) {
                            this.offlineCustomerName = draft.notes.replace('Pelanggan: ', '');
                        } else {
                            this.offlineCustomerName = 'Pelanggan Umum (Walk-in)';
                        }

                        this.orderIdentity = draft.order_identity;
                        this.offlinePaymentMethod = draft.payment_method || 'Tunai';

                        this.recalculateOfflineTotal();

                        this.showDraftModal = false;

                        const response = await fetch(`{{ url('/pos/orders') }}/${draft.id}/delete-draft`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        });

                        if (response.ok) {
                            this.showAlert("Pesanan, pekerja, dan data pelanggan berhasil dipulihkan.", "success");
                            this.fetchOfflineDrafts();
                        }

                    } catch (error) {
                        console.error(error);
                        this.showAlert("Gagal memproses data draf.", "error");
                    }
                },

                async deleteDraftOnly(draftId) {
                    if (!confirm("Hapus pesanan ini secara permanen? Stok akan dikembalikan otomatis.")) return;

                    try {
                        const response = await fetch("{{ url('/pos/orders') }}/" + draftId + "/delete-draft", {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        });

                        const data = await response.json();

                        if (response.ok) {
                            this.showAlert("Pesanan batal dihapus & stok dikembalikan.", "success");
                            this.fetchOfflineDrafts();
                        } else {
                            throw new Error(data.error || "Gagal menghapus draf");
                        }
                    } catch (error) {
                        this.showAlert(error.message, "error");
                    }
                },

                // ==========================================
                // FUNGSI CHECKOUT ONLINE & OFFLINE
                // ==========================================
                selectOrder(order) {
                    this.selectedOrder = JSON.parse(JSON.stringify(order));
                    this.originalPaidAmount = this.selectedOrder.grand_total;
                    this.originalPaymentMethod = this.selectedOrder.payment_method;
                    this.originalFees = {
                        shipping: Number(this.selectedOrder.shipping_cost) || 0,
                        admin: Number(this.selectedOrder.admin_fee) || 0,
                        payment: Number(this.selectedOrder.payment_fee) || 0,
                        ppn: Number(this.selectedOrder.ppn_fee) || 0
                    };
                    this.isEdited = false;
                },

                openCheckoutModal() {
                    if (!this.selectedOrder) return;
                    this.recalculateTotal();
                    this.showCheckoutModal = true;
                },

                finalizeOrder(skipCashConfirm = false) {
                    if (!this.validateServiceStaff('online')) return;

                    let methodStr = this.selectedOrder.payment_method ? this.selectedOrder.payment_method.toLowerCase() :
                        '';
                    let isCash = methodStr.includes('tunai') || methodStr.includes('cash') || methodStr.includes('cod');

                    if (isCash && !skipCashConfirm) {
                        this.cashGiven = this.selectedOrder.grand_total;
                        this.showCashModal = true;
                        return;
                    }

                    this.processCheckoutAjax('complete');
                },

                submitCashPayment() {
                    // Tutup modal uang tunai
                    this.showCashModal = false;

                    if (this.activeTab === 'online') {
                        // Panggil finalizeOrder dengan flag skip agar tidak looping modal
                        this.finalizeOrder(true);
                    } else {
                        // Jika offline, panggil proses offline
                        this.processOfflineCheckout('complete', true);
                    }
                },

                async processCheckoutAjax(processType) {
                    this.isProcessingPayment = true;

                    // Deteksi metode pembayaran
                    let methodStr = this.selectedOrder.payment_method ? this.selectedOrder.payment_method
                        .toLowerCase() : '';
                    let isCash = methodStr.includes('tunai') || methodStr.includes('cash') || methodStr.includes('cod');

                    // Hitung nominal uang dan kembalian
                    let tendered = isCash ? (Number(this.cashGiven) || 0) : 0;
                    let returned = isCash ? (tendered - this.selectedOrder.grand_total) : 0;

                    try {
                        const response = await fetch("{{ url('/pos/orders') }}/" + this.selectedOrder.id +
                            "/checkout", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    process_type: processType,
                                    is_ajax: true,
                                    payment_method: this.selectedOrder.payment_method,
                                    edited_items: this.isEdited ? this.selectedOrder.items : null,
                                    subtotal: this.selectedOrder.subtotal,
                                    admin_fee: this.selectedOrder.admin_fee,
                                    payment_fee: this.selectedOrder.payment_fee,
                                    ppn_fee: this.selectedOrder.ppn_fee,
                                    grand_total: this.selectedOrder.grand_total,
                                    business_unit_id: this.selectedOrder.business_unit_id,
                                    // SIMPAN KE DATABASE
                                    tendered_amount: tendered,
                                    return_amount: returned
                                })
                            });

                        const data = await response.json();
                        if (!response.ok) throw new Error(data.error || 'Gagal memproses pesanan.');

                        if (data.snap_token) {
                            window.snap.pay(data.snap_token, {
                                onSuccess: (result) => {
                                    this.triggerPrintModal(this.selectedOrder.id, 'online');
                                },
                                onPending: (result) => {
                                    this.showAlert('Menunggu pembayaran...', 'warning');
                                    this.resetAndRefresh();
                                },
                                onError: (result) => {
                                    this.showAlert('Gagal.', 'error');
                                    this.isProcessingPayment = false;
                                },
                                onClose: () => {
                                    this.isProcessingPayment = false;
                                }
                            });
                        } else {
                            this.triggerPrintModal(this.selectedOrder.id, 'online');
                        }
                    } catch (error) {
                        this.showAlert(error.message, 'error');
                        this.isProcessingPayment = false;
                    }
                },

                // ==========================================
                // FUNGSI CHECKOUT OFFLINE
                // ==========================================
                async processOfflineCheckout(actionType = 'complete', skipCashConfirm = false) {
                    if (this.offlineCart.length === 0) return;

                    // 1. Validasi Pekerja Jasa
                    if (actionType === 'complete' && !this.validateServiceStaff('offline')) {
                        return; // Hentikan checkout jika validasi gagal
                    }

                    // 2. CEGAT UNTUK KONFIRMASI PEMBAYARAN TUNAI
                    let methodStr = this.offlinePaymentMethod ? this.offlinePaymentMethod.toLowerCase() : '';
                    let isCash = methodStr.includes('tunai') || methodStr.includes('cash') || methodStr.includes('cod');

                    // Jika metode tunai dan belum dikonfirmasi via modal, tampilkan modal
                    if (actionType === 'complete' && isCash && !skipCashConfirm) {
                        // Set default uang diterima sama dengan total tagihan (Uang Pas)
                        this.cashGiven = this.offlineGrandTotal;
                        this.showCashModal = true;
                        return;
                    }

                    // Mulai proses loading
                    this.isProcessingPayment = true;

                    // 3. Susun data keranjang yang akan dikirim ke Backend
                    let cartPayload = this.offlineCart.map(item => {
                        return {
                            product_id: item.product_id,
                            product_variation_id: item.product_variation_id,
                            quantity: item.quantity,
                            price: item.price,
                            product_data: item.product_data,
                            assigned_staff: item.assigned_staff || [] // Pastikan pekerja ikut dikirim
                        };
                    });

                    try {
                        // 4. Hitung uang dan kembalian (Paksa menjadi angka agar tidak undefined)
                        let nominalUang = isCash ? (Number(this.cashGiven) || 0) : 0;
                        let nominalKembalian = isCash ? (nominalUang - this.offlineGrandTotal) : 0;

                        // 5. Susun objek payload dengan rapi
                        let payloadData = {
                            action_type: actionType,
                            business_unit_id: this.businessUnitId,
                            order_identity: this.orderIdentity,
                            user_id: this.offlineCustomerId,
                            customer_name: this.offlineCustomerName,
                            payment_method: this.offlinePaymentMethod,
                            items: cartPayload,
                            subtotal: this.offlineSubtotal,
                            payment_fee: this.offlinePaymentFee,
                            ppn_fee: this.offlinePpnFee,
                            grand_total: this.offlineGrandTotal,
                            tendered_amount: nominalUang,
                            return_amount: nominalKembalian
                        };

                        const response = await fetch("{{ url('/pos/orders/offline') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(payloadData)
                        });

                        const data = await response.json();

                        if (!response.ok) throw new Error(data.error || 'Gagal membuat pesanan offline.');

                        // Jika kasir menekan tombol "Simpan Draf"
                        if (actionType === 'hold') {
                            this.showIdentityModal = false;
                            this.showAlert('Draf pesanan berhasil disimpan!', 'success');
                            this.resetOfflineCart();
                            return;
                        }

                        // Jika menggunakan Midtrans (QRIS / Transfer)
                        if (data.snap_token) {
                            window.snap.pay(data.snap_token, {
                                onSuccess: (result) => {
                                    this.triggerPrintModal(data.order_id, 'offline');
                                },
                                onPending: (result) => {
                                    this.rollbackOfflineOrder(data.order_id);
                                    this.isProcessingPayment = false;
                                },
                                onError: (result) => {
                                    this.showAlert('Pembayaran Gagal. Silakan coba metode lain.', 'error');
                                    this.rollbackOfflineOrder(data.order_id);
                                    this.isProcessingPayment = false;
                                },
                                onClose: () => {
                                    this.rollbackOfflineOrder(data.order_id);
                                    this.isProcessingPayment = false;
                                }
                            });
                        } else {
                            // Jika pembayaran Tunai (Tanpa Midtrans), langsung cetak struk
                            this.triggerPrintModal(data.order_id, 'offline');
                        }
                    } catch (error) {
                        this.showAlert(error.message, 'error');
                        this.isProcessingPayment = false;
                    }
                },

                // Fungsi untuk membatalkan pesanan yang belum lunas (Midtrans di-close)
                async rollbackOfflineOrder(orderId) {
                    try {
                        await fetch("{{ url('/pos/orders') }}/" + orderId + "/rollback", {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        });

                        // Berikan informasi halus tanpa mereset keranjang
                        toastr.info('Pembayaran dibatalkan. Keranjang dan stok sudah dikembalikan.');
                    } catch (e) {
                        console.error('Gagal membatalkan pesanan backend:', e);
                    }
                },

                // --- HELPER CETAK STRUK & RESET ---
                triggerPrintModal(orderId, source) {
                    this.completedOrderId = orderId;
                    this.checkoutSource = source;
                    this.isProcessingPayment = false;
                    this.showCheckoutModal = false;
                    this.showPrintModal = true;
                },

                closePrintModal() {
                    this.showPrintModal = false;
                    this.completedOrderId = null;
                    if (this.checkoutSource === 'online') {
                        this.resetAndRefresh();
                    } else {
                        this.resetOfflineCart();
                    }
                },

                printReceipt() {
                    if (this.completedOrderId) {
                        window.open("{{ url('/pos/orders') }}/" + this.completedOrderId + "/print", '_blank');
                    }
                    this.closePrintModal();
                },

                resetAndRefresh() {
                    this.showCheckoutModal = false;
                    this.isProcessingPayment = false;
                    this.isEdited = false;
                    this.selectedOrder = null;
                    this.fetchLiveOrders();
                },

                resetOfflineCart() {
                    this.offlineCart = [];
                    this.offlineCustomerName = 'Pelanggan Umum (Walk-in)';
                    this.orderIdentity = '';
                    this.offlinePaymentMethod = 'Tunai';
                    this.isProcessingPayment = false;

                    this.clearCustomer();
                    this.recalculateOfflineTotal();

                    this.fetchLiveOrders();
                    this.fetchOfflineDrafts();
                },

                // ==========================================
                // KONTROL KERANJANG ONLINE & OFFLINE
                // ==========================================
                updateQty(index, change) {
                    let item = this.selectedOrder.items[index];
                    let newQty = item.quantity + change;
                    if (newQty > 0) {
                        let maxStock = 999999;
                        let isService = false;
                        if (item.product) isService = item.product.is_service;
                        if (!isService) {
                            if (item.variation && item.variation.stock !== undefined) maxStock = item.variation.stock;
                            else if (item.product && item.product.stock !== undefined) maxStock = item.product.stock;
                        }
                        if (newQty > maxStock && !isService) {
                            this.showAlert('Sisa stok: ' + maxStock, 'warning');
                            return;
                        }
                        item.quantity = newQty;
                        this.recalculateTotal();
                    }
                },

                updateOfflineQty(index, change) {
                    let item = this.offlineCart[index];
                    let newQty = item.quantity + change;
                    if (newQty > 0) {
                        let maxStock = 999999;
                        let isService = false;
                        if (item.product) isService = item.product.is_service;
                        if (!isService) {
                            if (item.variation && item.variation.stock !== undefined) maxStock = item.variation.stock;
                            else if (item.product && item.product.stock !== undefined) maxStock = item.product.stock;
                        }
                        if (newQty > maxStock && !isService) {
                            this.showAlert('Maksimal stok tercapai!\nSisa stok: ' + maxStock, 'warning');
                            return;
                        }
                        item.quantity = newQty;
                        this.recalculateOfflineTotal();
                    }
                },

                removeItem(index) {
                    this.deleteTarget = 'online';
                    this.itemToDeleteIndex = index;
                    this.showDeleteModal = true;
                },

                removeOfflineItem(index) {
                    this.deleteTarget = 'offline';
                    this.itemToDeleteIndex = index;
                    this.showDeleteModal = true;
                },

                confirmRemoveItem() {
                    if (this.itemToDeleteIndex !== null) {
                        if (this.deleteTarget === 'online') {
                            this.selectedOrder.items.splice(this.itemToDeleteIndex, 1);
                            this.recalculateTotal();
                        } else if (this.deleteTarget === 'offline') {
                            this.offlineCart.splice(this.itemToDeleteIndex, 1);
                            this.recalculateOfflineTotal();
                        }

                        this.showDeleteModal = false;
                        this.itemToDeleteIndex = null;
                    }
                },

                cancelRemoveItem() {
                    this.showDeleteModal = false;
                    this.itemToDeleteIndex = null;
                },

                // ==========================================
                // FUNGSI PENCARIAN PELANGGAN (MEMBER)
                // ==========================================
                openCustomerModal() {
                    this.showCustomerModal = true;
                    setTimeout(() => {
                        this.$refs.customerSearchInput.focus();
                    }, 100);
                },

                async searchCustomer() {
                    if (this.customerSearchQuery.trim().length < 2) {
                        this.showAlert('Ketik minimal 2 karakter untuk mencari pelanggan.', 'warning');
                        return;
                    }

                    this.isSearchingCustomer = true;
                    this.customerSearchResults = [];

                    try {
                        const response = await fetch(
                            `{{ url('/pos/api/customers/search') }}?q=${encodeURIComponent(this.customerSearchQuery)}`
                        );
                        if (response.ok) {
                            this.customerSearchResults = await response.json();
                        }
                    } catch (error) {
                        this.showAlert("Gagal terhubung ke database pelanggan.", "error");
                    }

                    this.isSearchingCustomer = false;
                },

                selectCustomer(user) {
                    this.offlineCustomerId = user.id;
                    this.offlineCustomerName = user.name;
                    this.showCustomerModal = false;

                    this.customerSearchQuery = '';
                    this.customerSearchResults = [];
                },

                clearCustomer() {
                    this.offlineCustomerId = null;
                    this.offlineCustomerName = 'Pelanggan Umum (Walk-in)';
                    this.customerSearchQuery = '';
                    this.customerSearchResults = [];
                },

                // ==========================================
                // FUNGSI KATALOG
                // ==========================================
                get filteredCatalog() {
                    if (this.searchQuery === '') return this.catalogProducts;
                    return this.catalogProducts.filter(p => p.name.toLowerCase().includes(this.searchQuery
                        .toLowerCase()));
                },

                async openCatalogModal(target = 'online') {
                    this.catalogTarget = target;
                    this.showCatalogModal = true;
                    this.searchQuery = '';
                    this.selectedCatalogProduct = null;
                    await this.fetchCatalog();
                },

                async fetchCatalog() {
                    this.isLoadingCatalog = true;
                    try {
                        const response = await fetch("{{ route('pos.api.products', ['unit' => $unit->id]) }}");
                        if (!response.ok) throw new Error('Gagal');
                        this.catalogProducts = await response.json();
                    } catch (error) {
                        this.showAlert('Gagal mengambil data produk terbaru.', 'error');
                    } finally {
                        this.isLoadingCatalog = false;
                    }
                },

               selectProductForAdd(product) {
                    // 1. Cek apakah produk punya variasi ATAU merupakan produk rentang harga
                    const hasVariations = product.variations && product.variations.length > 0;
                    const isPriceRange = product.is_price_range;

                    if (hasVariations || isPriceRange) {
                        // --- KONDISI A: BUKA PANEL KANAN ---
                        // Jika butuh pilihan kasir, buka panel kanan seperti biasa
                        this.selectedCatalogProduct = product;
                        this.addQuantity = 1;
                        
                        if (hasVariations) {
                            // Opsional: Langsung pilih variasi pertama agar kasir lebih cepat
                            this.selectedVariationId = product.variations[0].id;
                        } else {
                            this.selectedVariationId = null;
                        }

                        if (isPriceRange) {
                            // Set harga awal ke harga minimal
                            this.customPrice = product.min_price || 0; 
                        }

                    } else {
                        // --- KONDISI B: LANGSUNG MASUK KASIR ---
                        // Jika produk tunggal biasa, langsung eksekusi tanpa buka panel
                        
                        // Simpan data di background secara "diam-diam"
                        this.selectedCatalogProduct = product;
                        this.selectedVariationId = null;
                        this.addQuantity = 1;
                        
                        // Panggil fungsi tambah ke keranjang
                        this.confirmAddProduct();
                        
                        // Langsung hapus selectedCatalogProduct agar panel kanan 
                        // tidak ter-trigger (tidak sempat terbuka)
                        this.selectedCatalogProduct = null;
                    }
                },

                get currentMaxStock() {
                    if (!this.selectedCatalogProduct) return 0;
                    if (this.selectedCatalogProduct.is_service) return 999999;
                    if (this.selectedCatalogProduct.variations && this.selectedCatalogProduct.variations.length > 0) {
                        let v = this.selectedCatalogProduct.variations.find(v => v.id == this.selectedVariationId);
                        return v ? v.stock : 0;
                    }
                    return this.selectedCatalogProduct.stock || 0;
                },

                get isNegotiable() {
                    if (!this.selectedCatalogProduct) return false;
                    if (this.selectedCatalogProduct.is_price_range) return true;
                    if (this.selectedCatalogProduct.variations && this.selectedCatalogProduct.variations.length > 0) {
                        let v = this.selectedCatalogProduct.variations.find(v => v.id == this.selectedVariationId);
                        if (v && Number(v.min_price) > 0 && Number(v.max_price) > Number(v.min_price)) return true;

                        if (!this.selectedVariationId) {
                            let firstVar = this.selectedCatalogProduct.variations[0];
                            if (firstVar && Number(firstVar.min_price) > 0 && Number(firstVar.max_price) > Number(
                                    firstVar.min_price)) return true;
                        }
                    } else {
                        if (Number(this.selectedCatalogProduct.min_price) > 0 && Number(this.selectedCatalogProduct
                                .max_price) > Number(this.selectedCatalogProduct.min_price)) return true;
                    }
                    return false;
                },

                get currentMinPrice() {
                    if (!this.selectedCatalogProduct) return 0;
                    if (this.selectedCatalogProduct.variations && this.selectedCatalogProduct.variations.length > 0) {
                        let v = this.selectedCatalogProduct.variations.find(v => v.id == this.selectedVariationId);
                        if (v && v.min_price !== undefined && v.min_price !== null) return Number(v.min_price);
                        if (v && v.price) return Number(v.price);
                    }
                    return Number(this.selectedCatalogProduct.min_price) || Number(this.selectedCatalogProduct.price) ||
                        0;
                },

                get currentMaxPrice() {
                    if (!this.selectedCatalogProduct) return 0;
                    if (this.selectedCatalogProduct.variations && this.selectedCatalogProduct.variations.length > 0) {
                        let v = this.selectedCatalogProduct.variations.find(v => v.id == this.selectedVariationId);
                        if (v && v.max_price !== undefined && v.max_price !== null) return Number(v.max_price);
                        if (v && v.price) return Number(v.price);
                    }
                    return Number(this.selectedCatalogProduct.max_price) || Number(this.selectedCatalogProduct.price) ||
                        0;
                },

                get currentAddPrice() {
                    if (!this.selectedCatalogProduct) return 0;
                    if (this.isNegotiable) return Number(this.customPrice) || 0;
                    if (this.selectedCatalogProduct.variations && this.selectedCatalogProduct.variations.length > 0) {
                        let v = this.selectedCatalogProduct.variations.find(v => v.id == this.selectedVariationId);
                        return v ? Number(v.price || v.min_price) : Number(this.selectedCatalogProduct.price || this
                            .selectedCatalogProduct.min_price);
                    }
                    return Number(this.selectedCatalogProduct.price) || Number(this.selectedCatalogProduct.min_price) ||
                        0;
                },

                confirmAddProduct() {
                    let max = this.currentMaxStock;
                    if (this.addQuantity > max && !this.selectedCatalogProduct.is_service) {
                        this.showAlert('Stok tidak mencukupi!\nSisa stok: ' + max, 'warning');
                        return;
                    }

                    if (this.isNegotiable) {
                        let cp = Number(this.customPrice);
                        let min = this.currentMinPrice;
                        let max_price = this.currentMaxPrice;
                        if (cp < min || cp > max_price) {
                            this.showAlert(
                                `Harga tidak valid!\nBatas: Rp ${this.formatRupiah(min)} - Rp ${this.formatRupiah(max_price)}`,
                                'warning');
                            return;
                        }
                    }

                    let targetCart = this.catalogTarget === 'offline' ? this.offlineCart : (this.selectedOrder ? this
                        .selectedOrder.items : []);

                    if (this.catalogTarget === 'online' && !this.selectedOrder) {
                        this.showAlert("Pilih pesanan antrean terlebih dahulu!", "warning");
                        return;
                    }

                    let existingItemIndex = targetCart.findIndex(i =>
                        i.product_id === this.selectedCatalogProduct.id &&
                        i.product_variation_id == (this.selectedVariationId || null) &&
                        i.price == this.currentAddPrice
                    );

                    if (existingItemIndex > -1) {
                        let newQty = targetCart[existingItemIndex].quantity + this.addQuantity;
                        if (newQty > max && !this.selectedCatalogProduct.is_service) {
                            this.showAlert('Total di keranjang melebihi sisa stok!\nMaksimal penambahan: ' + max,
                                'warning');
                            return;
                        }
                        targetCart[existingItemIndex].quantity = newQty;
                    } else {
                        let variationData = null;
                        let variationName = null;
                        let imagePath = this.selectedCatalogProduct.image_path;

                        if (this.selectedVariationId) {
                            let v = this.selectedCatalogProduct.variations.find(v => v.id == this.selectedVariationId);
                            variationData = v;
                            variationName = v.name;
                            if (v.image_path) imagePath = v.image_path;
                        }

                        if (!imagePath && this.selectedCatalogProduct.images && this.selectedCatalogProduct.images.length >
                            0) {
                            let pImg = this.selectedCatalogProduct.images.find(img => img.is_primary);
                            if (pImg) imagePath = pImg.image_path;
                            else imagePath = this.selectedCatalogProduct.images[0].image_path;
                        }

                        let detailedProductData = {
                            name: this.selectedCatalogProduct.name,
                            variation_name: variationName,
                            image_path: imagePath,
                            price: this.currentAddPrice,
                            original_price: this.selectedCatalogProduct.price || this.selectedCatalogProduct.min_price,
                            sku: this.selectedCatalogProduct.sku || null
                        };

                        targetCart.push({
                            id: 'new_' + Date.now(),
                            product_id: this.selectedCatalogProduct.id,
                            product_variation_id: this.selectedVariationId || null,
                            quantity: this.addQuantity,
                            price: this.currentAddPrice,
                            product: this.selectedCatalogProduct,
                            variation: variationData,
                            product_data: detailedProductData
                        });
                    }

                    if (this.catalogTarget === 'online') {
                        this.recalculateTotal();
                    } else if (this.catalogTarget === 'offline') {
                        this.recalculateOfflineTotal();
                    }

                    this.showCatalogModal = false;
                },

                formatVariationPrice(varItem) {
                    let isRange = (Number(varItem.min_price) > 0 && Number(varItem.max_price) > Number(varItem
                        .min_price)) || this.selectedCatalogProduct.is_price_range;
                    if (isRange) {
                        return this.formatRupiah(varItem.min_price || 0) + ' - ' + this.formatRupiah(varItem.max_price ||
                            0);
                    }
                    return 'Rp ' + this.formatRupiah(varItem.price || varItem.min_price || 0);
                },

                getVariationPriceClass(varItem) {
                    let isRange = (Number(varItem.min_price) > 0 && Number(varItem.max_price) > Number(varItem
                        .min_price)) || this.selectedCatalogProduct.is_price_range;
                    return isRange ? 'text-amber-500 text-[10px]' : 'text-indigo-600 text-xs';
                },

                // ==========================================
                // UTILITIES & POLLING
                // ==========================================
                playBeep() {
                    const AudioContext = window.AudioContext || window.webkitAudioContext;
                    if (!AudioContext) return;
                    const ctx = new AudioContext();
                    const oscillator = ctx.createOscillator();
                    const gainNode = ctx.createGain();
                    oscillator.type = 'sine';
                    oscillator.frequency.setValueAtTime(800, ctx.currentTime);
                    gainNode.gain.setValueAtTime(0.2, ctx.currentTime);
                    gainNode.gain.exponentialRampToValueAtTime(0.00001, ctx.currentTime + 0.5);
                    oscillator.connect(gainNode);
                    gainNode.connect(ctx.destination);
                    oscillator.start(ctx.currentTime);
                    oscillator.stop(ctx.currentTime + 0.5);
                },

                checkDevice() {
                    this.isMobile = window.innerWidth < 1024;
                },
                get connectionColor() {
                    if (this.latency === 0) return 'text-slate-400';
                    if (this.latency < 500) return 'text-emerald-500';
                    if (this.latency < 1500) return 'text-amber-500';
                    return 'text-rose-500';
                },
                get connectionIcon() {
                    if (this.latency < 1000) return 'ph-wifi-high text-emerald-600';
                    if (this.latency < 3000) return 'ph-wifi-medium text-amber-600';
                    return 'ph-wifi-slash text-rose-600';
                },
                get connectionBg() {
                    if (this.latency < 1000) return 'bg-emerald-50';
                    if (this.latency < 3000) return 'bg-amber-50';
                    return 'bg-rose-50';
                },

                scheduleNextPoll() {
                    this.pollTimeout = setTimeout(() => {
                        // Tambahkan !this.showItemStaffModal dan !this.showServiceListModal agar tidak reset saat atur pekerja
                        if (!this.showStaffModal && !this.showDeleteModal && !this.showCatalogModal &&
                            !this.showAlertModal && !this.showCheckoutModal && !this.showPrintModal &&
                            !this.showDraftModal && !this.showIdentityModal &&
                            !this.showItemStaffModal && !this.showServiceListModal) {
                            this.fetchLiveOrders();
                        } else {
                            this.scheduleNextPoll();
                        }
                    }, this.currentInterval);
                },

                async fetchLiveOrders() {
                    if (this.isFetching) {
                        this.scheduleNextPoll();
                        return;
                    }
                    this.isFetching = true;
                    const startTime = performance.now();

                    try {
                        const response = await fetch("{{ route('pos.api.orders', ['unit' => $unit->id]) }}");
                        if (!response.ok) throw new Error();

                        const data = await response.json();
                        if (this.orders.length > 0 || data.length > 0) {
                            const hasNewOrder = data.some(newOrder => !this.orders.find(oldOrder => oldOrder.id ===
                                newOrder.id));
                            if (hasNewOrder && this.orders.length > 0) this.playBeep();
                        }

                        this.orders = data;

                        if (this.selectedOrder && !this.isEdited && !this.showCheckoutModal) {
                            const updated = this.orders.find(o => o.id === this.selectedOrder.id);
                            if (updated) {
                                this.selectedOrder = JSON.parse(JSON.stringify(updated));
                                this.originalPaymentMethod = this.selectedOrder.payment_method;
                            } else {
                                this.selectedOrder = null;
                            }
                        }

                        const endTime = performance.now();
                        this.latency = Math.round(endTime - startTime);

                        if (this.activeTab === 'offline') {
                            this.currentInterval = this.offlineInterval;
                        } else {
                            if (this.latency < 1000) this.currentInterval = this.baseOnlineInterval;
                            else if (this.latency < 3000) this.currentInterval = this.baseOnlineInterval * 2;
                            else this.currentInterval = this.baseOnlineInterval * 3;
                        }
                    } catch (err) {
                        this.latency = 9999;
                        this.currentInterval = this.activeTab === 'offline' ? this.offlineInterval : 20000;
                    } finally {
                        this.isFetching = false;
                        this.scheduleNextPoll();
                    }
                },

                formatRupiah(angka) {
                    return new Intl.NumberFormat('id-ID').format(angka);
                },
                formatDate(dateString) {
                    const d = new Date(dateString);
                    return d.toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: 'short'
                    }) + ', ' + d.toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                },
                getSafeUrl(path) {
                    if (!path) return null;
                    if (path.startsWith('http')) return path;
                    if (path.startsWith('/storage/') || path.startsWith('storage/')) {
                        return '/' + path.replace(/^\/?/, '');
                    }
                    return '/storage/' + path;
                },
                getItemImage(item) {
                    if (!item) return null;
                    if (item.product_data && item.product_data.image_path) return this.getSafeUrl(item.product_data
                        .image_path);
                    if (item.variation && item.variation.image_path) return this.getSafeUrl(item.variation.image_path);
                    if (item.product && item.product.images && item.product.images.length > 0) {
                        let pImg = item.product.images.find(img => img.is_primary);
                        if (pImg) return this.getSafeUrl(pImg.image_path);
                        return this.getSafeUrl(item.product.images[0].image_path);
                    }
                    if (item.product && item.product.image_path) return this.getSafeUrl(item.product.image_path);
                    return null;
                },
                getCurrentDetailImage() {
                    if (!this.selectedCatalogProduct) return null;
                    if (this.selectedVariationId && this.selectedCatalogProduct.variations) {
                        let selectedVar = this.selectedCatalogProduct.variations.find(v => v.id == this
                            .selectedVariationId);
                        if (selectedVar && selectedVar.image_path) return this.getSafeUrl(selectedVar.image_path);
                    }
                    return this.getCoverImage(this.selectedCatalogProduct);
                },
                getCoverImage(prod) {
                    if (!prod) return null;
                    if (prod.images && prod.images.length > 0) {
                        let primaryImg = prod.images.find(img => img.is_primary);
                        if (primaryImg && primaryImg.image_path) return this.getSafeUrl(primaryImg.image_path);
                        if (prod.images[0].image_path) return this.getSafeUrl(prod.images[0].image_path);
                    }
                    if (prod.image_path) return this.getSafeUrl(prod.image_path);
                    return null;
                },

                // ==========================================
                // FUNGSI RIWAYAT & PENYELAMATAN TRANSAKSI
                // ==========================================
                // Fungsi utama menarik data awal atau data halaman berikutnya
                async fetchOfflineOrders(url = null) {
                    // Jika URL kosong, berarti ini panggilan pertama
                    if (!url) {
                        this.isLoadingOfflineOrders = true;
                        this.offlineOrders = []; // Pastikan selalu di-reset menjadi array kosong
                        url = `{{ url('/pos/api/units') }}/${this.businessUnitId}/offline-orders`;
                    } else {
                        // Jika URL ada, berarti ini klik "Load More"
                        this.isLoadingMoreOfflineOrders = true;
                    }

                    try {
                        const response = await fetch(url);
                        if (response.ok) {
                            const data = await response.json();

                            // FILTER AMAN: Cek apakah backend mengirim data paginate (data.data) 
                            // atau mengirim array langsung (data)
                            const newItems = data.data !== undefined ? data.data : (Array.isArray(data) ? data : []);

                            if (this.isLoadingMoreOfflineOrders) {
                                // GABUNGKAN (Append) data baru
                                this.offlineOrders = [...this.offlineOrders, ...newItems];
                            } else {
                                // TIMPA (Replace) daftar awal
                                this.offlineOrders = newItems;
                            }

                            // Simpan link URL untuk halaman selanjutnya (jika ada)
                            this.offlineOrdersNextPageUrl = data.next_page_url || null;
                        } else {
                            if (!this.isLoadingMoreOfflineOrders) this.offlineOrders = [];
                        }
                    } catch (e) {
                        console.error('Gagal mengambil riwayat transaksi offline', e);
                        // Fallback aman agar tidak undefined
                        if (!this.isLoadingMoreOfflineOrders) this.offlineOrders = [];
                    } finally {
                        this.isLoadingOfflineOrders = false;
                        this.isLoadingMoreOfflineOrders = false;
                    }
                },

                // Fungsi pemicu saat tombol Load More diklik
                loadMoreOfflineOrders() {
                    if (this.offlineOrdersNextPageUrl && !this.isLoadingMoreOfflineOrders) {
                        this.fetchOfflineOrders(this.offlineOrdersNextPageUrl);
                    }
                },

                openOfflineOrdersModal() {
                    this.fetchOfflineOrders(); // Selalu panggil halaman pertama saat dibuka
                    this.showOfflineOrdersModal = true;
                },

                async restoreOfflineOrderToCart(order) {
                    // Cek jika keranjang aktif saat ini tidak kosong
                    if (this.offlineCart.length > 0) {
                        const confirmReplace = confirm(
                            "Keranjang aktif saat ini akan dikosongkan dan diganti dengan transaksi ini. Lanjutkan?"
                        );
                        if (!confirmReplace) return;
                    }

                    try {
                        // 1. Ambil data barang dari snapshot pesanan lama
                        const snapshotData = typeof order.items_snapshot === 'string' ? JSON.parse(order
                            .items_snapshot) : (order.items_snapshot || []);

                        // 2. Kembalikan data barang ke keranjang aktif kasir
                        this.offlineCart = snapshotData.map(item => {
                            return {
                                product_id: item.product_id,
                                product_variation_id: item.variation_id,
                                quantity: item.quantity,
                                price: item.final_price,
                                product_data: item.product_data
                            };
                        });

                        // 3. Kembalikan data identitas pelanggan
                        this.offlineCustomerId = order.user_id;
                        this.offlineCustomerName = order.customer_name || 'Pelanggan Umum (Walk-in)';
                        this.orderIdentity = order.order_identity;
                        this.offlinePaymentMethod = order.payment_method || 'Tunai';

                        // 4. Hitung ulang total harga di keranjang
                        this.recalculateOfflineTotal();

                        // 5. Tutup modal riwayat
                        this.showOfflineOrdersModal = false;

                        // 6. Jalankan ROLLBACK di backend secara otomatis 
                        // (Menghapus invoice gantung dari DB & mengembalikan stok sementara agar tidak double saat dibayar nanti)
                        await fetch(`{{ url('/pos/orders') }}/${order.id}/rollback`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        });

                        this.showAlert("Transaksi berhasil ditarik kembali ke keranjang kasir utama.", "success");

                    } catch (error) {
                        console.error(error);
                        this.showAlert("Gagal memulihkan transaksi.", "error");
                    }
                },

                async rollbackAndRefreshList(orderId) {
                    if (!confirm(
                            "Apakah Anda yakin ingin menghapus transaksi gantung ini? Stok barang akan otomatis dikembalikan ke etalase."
                        )) return;

                    try {
                        const response = await fetch(`{{ url('/pos/orders') }}/${orderId}/rollback`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        });

                        if (response.ok) {
                            this.showAlert("Transaksi berhasil dihapus dan stok dikembalikan.", "success");
                            this.fetchOfflineOrders(); // Segarkan isi tabel riwayat
                        }
                    } catch (e) {
                        this.showAlert("Gagal menghapus transaksi.", "error");
                    }
                },
                // 1. Fungsi Tarik Data Jasa & Pekerja
                async openServiceListModal() {
                    this.showServiceListModal = true;
                    this.isLoadingServiceItems = true;

                    try {
                        // Tarik Pekerja (Hanya sekali)
                        if (this.availableStaffs.length === 0) {
                            let staffRes = await fetch(`{{ url('/pos/api/units') }}/${this.businessUnitId}/staff`);
                            this.availableStaffs = await staffRes.json();
                        }

                        // Tarik Daftar Item Jasa
                        let itemRes = await fetch(`{{ url('/pos/api/units') }}/${this.businessUnitId}/service-items`);
                        this.serviceItemsList = await itemRes.json();
                    } catch (e) {
                        console.error('Gagal mengambil data jasa', e);
                    } finally {
                        this.isLoadingServiceItems = false;
                    }
                },

                // 2. Fungsi Buka Modal Atur Persentase
                openStaffAssignment(item) {
                    this.activeServiceItemId = item.id;
                    this.activeServiceItemName = item.product_data?.name || item.product?.name;
                    this.activeServiceOrderInfo = item.order?.invoice_number;

                    // TAMBAHKAN BARIS INI: Penanda bahwa modal dibuka dari list global
                    this.checkoutSource = 'global';

                    this.tempItemStaff = [];
                    if (item.staff && item.staff.length > 0) {
                        this.tempItemStaff = item.staff.map(s => ({
                            staff_id: s.id,
                            percentage: s.pivot.percentage
                        }));
                    }

                    if (this.tempItemStaff.length === 0) this.addStaffRow();
                    this.showItemStaffModal = true;
                },

                addStaffRow() {
                    this.tempItemStaff.push({
                        staff_id: '',
                        percentage: 0
                    });
                    this.distributePercentage();
                },
                removeStaffRow(index) {
                    this.tempItemStaff.splice(index, 1);
                    this.distributePercentage();
                },
                distributePercentage() {
                    let count = this.tempItemStaff.length;
                    if (count > 0) {
                        let p = (100 / count).toFixed(2);
                        this.tempItemStaff.forEach(s => s.percentage = p);
                    }
                },

                // 3. Fungsi Simpan Penugasan ke Database
                async saveServiceStaff() {
                    // BLOK PELINDUNG: Cegah pengiriman jika ID kosong/undefined
                    if (!this.activeServiceItemId) {
                        this.showAlert('Sistem gagal membaca ID Pesanan. Silakan muat ulang (refresh) halaman.',
                            'error');
                        return;
                    }

                    let total = this.tempItemStaff.reduce((sum, s) => sum + Number(s.percentage), 0);
                    if (total > 100) {
                        this.showAlert('Total persentase tidak boleh lebih dari 100%!', 'warning');
                        return;
                    }

                    let validStaff = this.tempItemStaff.filter(s => s.staff_id !== '');

                    try {
                        const response = await fetch(
                            `{{ url('/pos/api/order-items') }}/${this.activeServiceItemId}/assign-staff`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    assigned_staff: validStaff
                                })
                            });

                        if (response.ok) {
                            this.showAlert('Penugasan pekerja berhasil disimpan.', 'success');
                            this.showItemStaffModal = false;
                            this.openServiceListModal(); // Refresh daftar secara otomatis
                        }
                    } catch (error) {
                        this.showAlert('Terjadi kesalahan saat menyimpan data.', 'error');
                    }
                },
                openItemStaffModal(index, source = 'offline') {
                    let cart = source === 'offline' ? this.offlineCart : this.selectedOrder.items;
                    let item = cart[index];

                    this.activeServiceItemId = index;
                    this.activeServiceItemName = (item.product_data && item.product_data.name) || (item.product && item
                        .product.name) || 'Jasa';
                    this.checkoutSource = source;

                    // JIKA SEBELUMNYA SUDAH ADA PEKERJA (Edit)
                    if (item.assigned_staff && item.assigned_staff.length > 0) {
                        // Kloning array pekerja yang sudah ada
                        this.tempItemStaff = JSON.parse(JSON.stringify(item.assigned_staff));
                    }
                    // JIKA BARU PERTAMA KALI KLIK
                    else if (item.staff_id) {
                        this.tempItemStaff = [{
                            staff_id: item.staff_id,
                            percentage: 100
                        }];
                    } else {
                        // Siapkan 1 baris kosong otomatis
                        this.tempItemStaff = [{
                            staff_id: '',
                            percentage: 100
                        }];
                    }

                    this.showItemStaffModal = true;
                },
                // Menyimpan pekerja dari modal KEMBALI KE KERANJANG LOKAL
                // ==========================================
                // FUNGSI SIMPAN PEKERJA DARI KERANJANG (HIBRIDA)
                // ==========================================
                async saveItemStaff() {
                    // PERBAIKAN BUG ANGKA 0: Cek secara spesifik terhadap null/undefined
                    if (this.activeServiceItemId === null || this.activeServiceItemId === undefined) {
                        this.showAlert('Sistem gagal membaca data Pesanan. Silakan muat ulang halaman.', 'error');
                        return;
                    }

                    // Validasi Persentase
                    let total = this.tempItemStaff.reduce((sum, s) => sum + Number(s.percentage), 0);
                    if (total > 100) {
                        this.showAlert('Total persentase tidak boleh lebih dari 100%!', 'warning');
                        return;
                    }

                    // Validasi Pekerja
                    let validStaff = this.tempItemStaff.filter(s => s.staff_id !== '');
                    if (validStaff.length === 0) {
                        this.showAlert('Silakan pilih setidaknya satu pekerja (wajib).', 'warning');
                        return;
                    }

                    // ==========================================================
                    // SKENARIO A: DARI KERANJANG OFFLINE (LOKAL SEPENUHNYA)
                    // ==========================================================
                    if (this.checkoutSource === 'offline') {
                        let item = this.offlineCart[this.activeServiceItemId];
                        item.assigned_staff = validStaff;
                        item.staff_id = validStaff[0].staff_id;

                        this.showItemStaffModal = false;
                        this.showAlert('Pekerja berhasil ditugaskan ke keranjang.', 'success');
                    }

                    // ==========================================================
                    // SKENARIO B: DARI KERANJANG ONLINE (HIBRIDA: LOKAL / DB)
                    // ==========================================================
                    else if (this.checkoutSource === 'online') {
                        let item = this.selectedOrder.items[this.activeServiceItemId];

                        if (!item.id) {
                            this.showAlert('Error: Item pesanan tidak valid.', 'error');
                            return;
                        }

                        // PERBAIKAN: Jika item ini adalah barang BARU dari kasir (ID mulai dari 'new_')
                        if (String(item.id).startsWith('new_')) {
                            // CUKUP SIMPAN DI MEMORI LOKAL, JANGAN TEMBAK API
                            item.assigned_staff = validStaff;
                            item.staff_id = validStaff[0].staff_id;

                            this.isEdited = true; // Memicu array items dikirim ke Backend saat diproses
                            this.showItemStaffModal = false;
                            this.showAlert('Pekerja berhasil ditambahkan ke barang baru.', 'success');
                        }
                        // Jika item ini barang LAMA yang memang sudah ada di database, update via API
                        else {
                            this.sendStaffToDatabase(item.id, validStaff, () => {
                                item.assigned_staff = validStaff;
                                item.staff_id = validStaff[0].staff_id;
                                this.isEdited = true;
                                this.showItemStaffModal = false;
                            });
                        }
                    }

                    // ==========================================================
                    // SKENARIO C: DARI TOMBOL HEADER JASA GLOBAL (DB LANGSUNG)
                    // ==========================================================
                    else if (this.checkoutSource === 'global') {
                        // activeServiceItemId di sini berisi ID dari Database yang valid
                        this.sendStaffToDatabase(this.activeServiceItemId, validStaff, () => {
                            this.showItemStaffModal = false;
                            this.openServiceListModal(); // Refresh modal daftar
                        });
                    }
                },
                // Fungsi Pembantu untuk tembak API
                async sendStaffToDatabase(dbItemId, validStaff, onSuccess) {
                    try {
                        const response = await fetch(`{{ url('/pos/api/order-items') }}/${dbItemId}/assign-staff`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                assigned_staff: validStaff
                            })
                        });

                        if (response.ok) {
                            this.showAlert('Data pekerja berhasil disimpan ke Database.', 'success');
                            if (onSuccess) onSuccess();
                        } else {
                            this.showAlert('Gagal menyimpan pekerja ke server.', 'error');
                        }
                    } catch (error) {
                        this.showAlert('Terjadi kesalahan jaringan.', 'error');
                    }
                },
                setStaffToItem(staffId) {
                    if (this.activeServiceItemId === null) return;

                    let cart = this.checkoutSource === 'offline' ? this.offlineCart : this.selectedOrder.items;

                    // Masukkan staff_id ke dalam data item keranjang
                    cart[this.activeServiceItemId].staff_id = staffId;

                    this.showItemStaffModal = false;
                    this.showAlert('Pekerja berhasil ditugaskan ke layanan.', 'success');
                },
                // ==========================================
                // FUNGSI PENUGASAN STAFF UNTUK JASA
                // ==========================================
                validateServiceStaff(cartType = 'offline') {
                    let cart = cartType === 'offline' ? this.offlineCart : this.selectedOrder.items;
                    let missingStaff = false;

                    cart.forEach((item) => {
                        // Deteksi apakah item adalah jasa dari struktur datanya
                        let isService = (item.product_data && item.product_data.is_service) ||
                            (item.product && item.product.is_service) || false;

                        if (isService) {
                            if (!item.staff_id) {
                                missingStaff = true;
                            }
                        }
                    });

                    if (missingStaff) {
                        this.showAlert(
                            'Ada produk jasa yang belum ditugaskan ke pekerja. Silakan pilih pekerja terlebih dahulu sebelum menyelesaikan pesanan.',
                            'error');
                        return false;
                    }
                    return true;
                },
            }
        }
    </script>
