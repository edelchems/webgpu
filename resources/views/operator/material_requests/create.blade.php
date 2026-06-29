@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto px-6 py-8" x-data="materialRequestForm()" x-cloak>

        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-6">
            <div>
                <div class="flex items-center text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">
                    <a href="{{ route('operator.material-requests.index', $unit->id) }}"
                        class="hover:text-violet-600 transition-colors">Belanja Bahan</a>
                    <i class="ph-bold ph-caret-right mx-2 text-[8px]"></i>
                    <span class="text-violet-600">Buat Pengajuan Baru</span>
                </div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Formulir Pengadaan</h1>
                <p class="text-xs font-bold text-slate-500 mt-1 uppercase tracking-wider">Unit Usaha: <span
                        class="text-violet-700">{{ $unit->name }}</span></p>
            </div>

            <a href="{{ route('operator.material-requests.index', $unit->id) }}"
                class="inline-flex items-center justify-center px-6 py-3.5 bg-white border border-slate-200 text-slate-600 text-sm uppercase tracking-widest font-black rounded-2xl shadow-sm hover:bg-slate-50 transition-all">
                <i class="ph-bold ph-arrow-left text-lg mr-2"></i> Batal
            </a>
        </div>

        <form action="{{ route('operator.material-requests.store', $unit->id) }}" method="POST"
            class="bg-white rounded-[2rem] border border-slate-100 shadow-sm shadow-slate-200/50 overflow-hidden">
            @csrf
            <input type="hidden" name="business_unit_id" value="{{ $unit->id }}">

            <div class="p-6 md:p-8">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-6">
                    <div>
                        <h2 class="text-lg font-black text-slate-800 tracking-tight">Item Pengajuan Belanja</h2>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Gunakan tombol kanan
                            untuk mencari barang dari database master.</p>
                    </div>
                    <button type="button" @click="openModal()"
                        class="inline-flex items-center justify-center px-5 py-3 bg-violet-900 text-white text-[10px] uppercase tracking-widest font-black rounded-xl hover:bg-violet-950 transition-all shadow-md shadow-violet-200/50">
                        <i class="ph-bold ph-magnifying-glass mr-2 text-sm"></i> Tambah / Cari Barang
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-slate-50/50 border-b border-slate-100 text-slate-400 text-[10px] uppercase tracking-[0.2em] font-black">
                                <th class="px-4 py-3">Nama Barang</th>
                                <th class="px-4 py-3">Spesifikasi</th>
                                <th class="px-4 py-3 w-32">Qty</th>
                                <th class="px-4 py-3 w-40">Harga Satuan</th>
                                <th class="px-4 py-3 text-right">Subtotal</th>
                                <th class="px-4 py-3 text-center w-16"></th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-slate-100">
                            <template x-for="(item, index) in selectedItems" :key="index">
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-4 py-3 font-bold text-slate-800">
                                        <input type="hidden" :name="`items[${index}][item_name]`" x-model="item.item_name">
                                        <span x-text="item.item_name"></span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-500">
                                        <input type="hidden" :name="`items[${index}][specification]`"
                                            x-model="item.specification">
                                        <span x-text="item.specification || '-'"></span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center space-x-1">
                                            <input type="number" x-model.number="item.qty" :name="`items[${index}][qty]`"
                                                required min="1"
                                            class="w-16 p-1.5 text-xs text-center border-violet-300 border-1 rounded-lg focus:ring-violet-200 rounded-lg focus:ring-violet-500">
                                            <input type="hidden" :name="`items[${index}][unit]`" x-model="item.unit">
                                            <span class="text-xs text-slate-400 font-bold uppercase"
                                                x-text="item.unit"></span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="number" x-model.number="item.unit_price"
                                            :name="`items[${index}][unit_price]`" required min="0"
                                            class="w-32 p-1.5 text-xs border-violet-300 border-1 rounded-lg focus:ring-violet-500 font-semibold text-slate-700">
                                    </td>
                                    <td class="px-4 py-3 text-right font-black text-slate-900">
                                        <span x-text="formatRupiah(item.qty * item.unit_price)"></span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <button type="button" @click="removeItem(index)"
                                            class="text-rose-500 hover:text-rose-700 p-1">
                                            <i class="ph-bold ph-trash text-base"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>

                            <tr x-show="selectedItems.length === 0">
                                <td colspan="6"
                                    class="px-4 py-12 text-center text-slate-400 font-bold uppercase tracking-wider text-xs">
                                    <i class="ph-bold ph-shopping-cart-simple text-3xl block mb-2 text-slate-200"></i>
                                    Belum ada barang yang ditambahkan.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div
                class="bg-slate-50/80 border-t border-slate-100 p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-6">
                <div>
                    <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Grand Total
                        Estimasi</span>
                    <span class="text-3xl font-black text-violet-700 tracking-tight" x-text="formatRupiah(grandTotal)">Rp
                        0</span>
                </div>

                <button type="submit" :disabled="selectedItems.length === 0"
                    class="w-full md:w-auto inline-flex items-center justify-center px-8 py-4 bg-violet-900 text-white text-sm uppercase tracking-widest font-black rounded-2xl shadow-xl shadow-violet-200/50 hover:bg-violet-950 transform hover:-translate-y-1 transition-all disabled:opacity-50 disabled:transform-none disabled:pointer-events-none">
                    <i class="ph-bold ph-paper-plane-right text-lg mr-2"></i> Kirim Pengajuan
                </button>
            </div>
        </form>

        <div class="fixed inset-0 z-50 flex items-center justify-center p-0 md:p-6" x-show="modalOpen" x-transition>
            <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="closeModal()"></div>

            <div
                class="bg-white w-full h-full md:h-[85vh] md:rounded-[2rem] shadow-2xl relative flex flex-col overflow-hidden z-10 border border-slate-100">

                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight">Katalog Kamus Material</h3>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-0.5">Pilih material terdaftar
                            atau buat entri barang baru baru.</p>
                    </div>
                    <button type="button" @click="closeModal()"
                        class="w-10 h-10 rounded-full bg-white border border-slate-200 text-slate-400 hover:text-slate-700 flex items-center justify-center shadow-sm transition-colors">
                        <i class="ph-bold ph-x text-lg"></i>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-6 grid grid-cols-1 lg:grid-cols-12 gap-6">

                    <div class="lg:col-span-7 flex flex-col h-full border-r border-slate-100 pr-0 lg:pr-6">
                        <div class="relative mb-4">
                            <span
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="ph-bold ph-spinner animate-spin text-violet-600" x-show="isSearching"></i>
                                <i class="ph-bold ph-magnifying-glass" x-show="!isSearching"></i>
                            </span>

                            <input type="text" x-model.debounce.500ms="searchQuery"
                                placeholder="Ketik minimal 2 huruf... (Contoh: Plat, Baut...)"
                                class="w-full pl-10 pr-4 py-3 bg-slate-50 border-slate-200 rounded-xl text-sm focus:bg-white focus:border-violet-500 focus:ring-violet-500 font-medium">
                        </div>

                        <div class="flex-1 space-y-2 overflow-y-auto max-h-[350px] lg:max-h-[380px] pr-2">
                            <template x-for="item in filteredMaster" :key="item.id">
                                <div
                                    class="p-3 bg-white border border-slate-100 rounded-xl flex items-center justify-between hover:border-violet-200 hover:bg-violet-50/20 transition-all group">
                                    <div class="max-w-[75%]">
                                        <h4 class="font-black text-slate-800 text-xs md:text-sm" x-text="item.item_name">
                                        </h4>
                                        <p class="text-[10px] text-slate-400 font-bold mt-0.5 uppercase truncate"
                                            x-text="item.specification || 'Tanpa spesifikasi bawaan'"></p>
                                        <p class="text-[10px] text-violet-600 font-mono mt-1"
                                            x-text="'Est: ' + formatRupiah(item.unit_price) + ' /' + item.unit"></p>
                                    </div>
                                    <button type="button" @click="addMasterItem(item)"
                                        class="px-3 py-1.5 bg-violet-50 text-violet-700 text-[10px] font-black uppercase tracking-wider rounded-lg border border-violet-100 group-hover:bg-violet-900 group-hover:text-white transition-all">
                                        <i class="ph-bold ph-plus mr-1"></i> Add
                                    </button>
                                </div>
                            </template>

                            <div x-show="filteredMaster.length === 0"
                                class="text-center py-8 text-slate-400 font-bold text-xs">
                                Barang tidak ditemukan di database.
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-5 bg-slate-50/50 p-5 rounded-2xl border border-slate-100 h-fit">
                        <h4 class="font-black text-slate-800 text-sm mb-1 tracking-tight">Barang Belum Terdaftar?</h4>
                        <p
                            class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-4 border-b border-slate-200 pb-2">
                            Entri Barang Baru Baru</p>

                        <div class="space-y-3.5">
                            <div>
                                <label
                                    class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Nama
                                    Barang</label>
                                <input type="text" x-model="customForm.item_name" placeholder="Nama barang baru"
                                    class="w-full text-xs p-2.5 bg-white border-violet-300 rounded-lg border-1">
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Link
                                    Referensi (Opsional)</label>
                                <div class="relative">
                                    <i
                                        class="ph-bold ph-link absolute left-2.5 text-slate-400 top-1/2 -translate-y-1/2 text-sm"></i>
                                    <input type="url" x-model="customForm.reference_link"
                                        placeholder="https://tokopedia.com/..."
                                        class="w-full text-xs pl-8 p-2.5 bg-white border-violet-300 border-1 rounded-lg focus:border-violet-500 focus:ring-violet-500">
                                </div>
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Spesifikasi</label>
                                <input type="text" x-model="customForm.specification"
                                    placeholder="Dimensi / Ukuran / Grade"
                                    class="w-full text-xs p-2.5 bg-white border-violet-300 border-1 rounded-lg">
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label
                                        class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Est.
                                        Harga (Rp)</label>
                                    <input type="number" x-model.number="customForm.unit_price" placeholder="0"
                                        class="w-full text-xs p-2.5 bg-white border-violet-300 border-1 rounded-lg">
                                </div>
                                <div>
                                    <label
                                        class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Satuan</label>
                                    <select x-model="customForm.unit"
                                        class="w-full text-xs p-2.5 bg-white border-violet-300 border-1 rounded-lg text-slate-600 font-medium">
                                        <option value="Pcs">Pcs</option>
                                        <option value="Lembar">Lembar</option>
                                        <option value="Batang">Batang</option>
                                        <option value="Meter">Meter</option>
                                        <option value="Kg">Kg</option>
                                    </select>
                                </div>
                            </div>

                            <button type="button" id="btn-add-custom" @click="addCustomItem()"
                                class="w-full mt-4 py-3 bg-slate-800 hover:bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest rounded-xl transition-all shadow-md">
                                <i class="ph-bold ph-plus-circle mr-1 text-sm"></i> Tambah Entri Baru
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection

@section('scripts')
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <script>
        function materialRequestForm() {
            return {
                modalOpen: false,
                searchQuery: '',
                isSearching: false, // Indikator loading
                filteredMaster: [], // Hasil pencarian dari server

                selectedItems: [],
                customForm: {
                    item_name: '',
                    specification: '',
                    unit_price: null,
                    unit: 'Pcs'
                },

                // Fungsi init() akan dijalankan otomatis oleh Alpine saat halaman dimuat
                init() {
                    // Memantau setiap perubahan pada searchQuery
                    this.$watch('searchQuery', (value) => {
                        if (value.length < 2) {
                            this.filteredMaster = []; // Kosongkan jika kurang dari 2 huruf
                            return;
                        }
                        this.fetchMaterialsFromDatabase(value);
                    });
                },

                // Fungsi AJAX Fetch API
                async fetchMaterialsFromDatabase(query) {
                    this.isSearching = true;

                    try {
                        // Panggil URL route yang sudah kita buat
                        const response = await fetch(
                            `/operator/master-materials/search?q=${encodeURIComponent(query)}`);

                        if (!response.ok) throw new Error('Gagal mengambil data');

                        const data = await response.json();
                        this.filteredMaster = data; // Update daftar di layar
                    } catch (error) {
                        console.error('Error:', error);
                        this.filteredMaster = [];
                    } finally {
                        this.isSearching = false;
                    }
                },

                get grandTotal() {
                    return this.selectedItems.reduce((total, item) => {
                        return total + ((item.qty || 0) * (item.unit_price || 0));
                    }, 0);
                },

                openModal() {
                    this.modalOpen = true;
                    this.searchQuery = '';
                    this.filteredMaster = []; // Reset hasil saat modal dibuka
                },

                closeModal() {
                    this.modalOpen = false;
                },

                addMasterItem(master) {
                    this.selectedItems.push({
                        item_name: master.item_name,
                        specification: master.specification,
                        qty: 1,
                        unit: master.unit,
                        unit_price: master.unit_price,
                        // Tarik link dari database, jika kosong maka beri string kosong
                        reference_link: master.reference_link || ''
                    });
                    this.closeModal();
                },

                // 3. Update fungsi addCustomItem dengan AJAX
                async addCustomItem() {
                    if (!this.customForm.item_name) {
                        alert('Mohon isi nama barang baru terlebih dahulu.');
                        return;
                    }

                    // Ubah tampilan tombol menjadi loading
                    const btn = document.getElementById('btn-add-custom');
                    const originalText = btn.innerHTML;
                    btn.innerHTML = '<i class="ph-bold ph-spinner animate-spin text-sm mr-1"></i> Menyimpan...';
                    btn.disabled = true;

                    try {
                        // Tembak data ke server via AJAX
                        const response = await fetch('{{ route('operator.master-materials.ajax-store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                item_name: this.customForm.item_name,
                                specification: this.customForm.specification,
                                unit_price: this.customForm.unit_price,
                                unit: this.customForm.unit,
                                reference_link: this.customForm.reference_link // Pastikan baris ini ada
                            })
                        });

                        const result = await response.json();

                        if (!response.ok || !result.success) {
                            throw new Error(result.message || 'Gagal menyimpan ke database master');
                        }

                        // Jika sukses tersimpan di database, dorong ke tabel keranjang form utama
                        this.selectedItems.push({
                            item_name: result.data.item_name, // Ambil nama yang sudah dibersihkan server
                            specification: result.data.specification,
                            qty: 1,
                            unit: result.data.unit,
                            unit_price: result.data.unit_price,
                            reference_link: this.customForm.reference_link // Link tetap dikirim ke pengajuan
                        });

                        // Reset formulir input kanan dan tutup modal
                        this.customForm = {
                            item_name: '',
                            specification: '',
                            unit_price: null,
                            unit: 'Pcs',
                            reference_link: ''
                        };
                        this.closeModal();

                    } catch (error) {
                        console.error(error);
                        alert('Terjadi kesalahan: ' + error.message);
                    } finally {
                        // Kembalikan tombol ke kondisi semula
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    }
                },

                removeItem(index) {
                    this.selectedItems.splice(index, 1);
                },

                formatRupiah(number) {
                    return new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                    }).format(number);
                }
            }
        }
    </script>
@endsection
