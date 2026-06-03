@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ createModalOpen: false }">

    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Metode Pembayaran</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola rekening, QRIS, COD, dan biaya penanganan pesanan.</p>
        </div>
        <button @click="createModalOpen = true" class="px-6 py-2.5 bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all flex items-center gap-2">
            <i class="ph-bold ph-plus"></i> Tambah Metode
        </button>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-600 rounded-xl font-bold flex items-center gap-3">
        <i class="ph-fill ph-check-circle text-xl"></i> {{ session('success') }}
    </div>
    @endif
    @if($errors->any())
    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-600 rounded-xl font-medium flex flex-col gap-1 text-sm">
        @foreach($errors->all() as $error)
        <p><i class="ph-bold ph-warning-circle mr-2"></i> {{ $error }}</p>
        @endforeach
    </div>
    @endif

    <!-- Data Table / Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($paymentMethods as $pm)
        <!-- Single Item Card with Alpine Data for Edit Modal -->
        <div x-data="{ editModalOpen: false, deleteModalOpen: false }" class="bg-white rounded-2xl border {{ $pm->is_active ? 'border-slate-200' : 'border-rose-100 bg-rose-50/30' }} shadow-sm overflow-hidden flex flex-col">

            <div class="p-5 border-b border-slate-100 flex justify-between items-start">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <h3 class="font-black text-slate-800 text-lg">{{ $pm->name }}</h3>
                        @if($pm->is_active)
                        <span class="bg-emerald-100 text-emerald-600 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">Aktif</span>
                        @else
                        <span class="bg-rose-100 text-rose-600 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">Nonaktif</span>
                        @endif
                    </div>
                    @if($pm->account_number)
                    <p class="text-sm font-bold text-slate-600 tracking-wider">{{ $pm->account_number }}</p>
                    <p class="text-xs text-slate-400 font-medium uppercase mt-0.5">{{ $pm->account_name }}</p>
                    @else
                    <p class="text-xs text-slate-400 font-medium italic mt-1">Pembayaran Langsung / Tanpa Rekening</p>
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    <button @click="editModalOpen = true" class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center hover:bg-indigo-100 transition-colors">
                        <i class="ph-bold ph-pencil-simple"></i>
                    </button>
                    <button @click="deleteModalOpen = true" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-100 transition-colors">
                        <i class="ph-bold ph-trash"></i>
                    </button>
                </div>
            </div>

            <div class="p-5 flex-1 flex flex-col justify-between">
                <div class="mb-4">
                    <p class="text-xs text-slate-500 font-bold uppercase tracking-wider mb-1">Biaya Layanan / Admin:</p>
                    <div class="flex items-center gap-2">
                        <span class="text-xl font-black text-slate-800">
                            {{ $pm->fee_type === 'fixed' ? 'Rp' . number_format($pm->fee_amount, 0, ',', '.') : rtrim(rtrim(number_format($pm->fee_amount, 2, ',', '.'), '0'), ',') . '%' }}
                        </span>
                        <span class="text-xs font-bold text-slate-400 bg-slate-100 px-2 py-1 rounded">
                            {{ $pm->fee_type === 'fixed' ? 'Nominal Tetap' : 'Persentase' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- MODAL EDIT ITEM -->
            <div x-show="editModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div x-show="editModalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="editModalOpen = false"></div>
                <div x-show="editModalOpen" x-transition class="relative bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden max-h-[90vh] flex flex-col">
                    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50 shrink-0">
                        <h3 class="font-black text-slate-800 text-lg">Edit Metode: {{ $pm->name }}</h3>
                        <button @click="editModalOpen = false" class="text-slate-400 hover:text-rose-500"><i class="ph-bold ph-x text-xl"></i></button>
                    </div>
                    <div class="p-6 overflow-y-auto" x-data="{ feeType: '{{ $pm->fee_type }}' }">
                        <form action="{{ route('admin.payment-methods.update', $pm->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Metode <span class="text-rose-500">*</span></label>
                                    <input type="text" name="name" value="{{ $pm->name }}" required placeholder="Cth: Transfer Bank BRI, Bayar di Tempat (COD)" class="w-full px-2 py-1 rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Nomor Rekening</label>
                                    <input type="text" name="account_number" value="{{ $pm->account_number }}" placeholder="Cth: 0011-2233-4455" class="w-full px-2 py-1 rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Atas Nama Rekening</label>
                                    <input type="text" name="account_name" value="{{ $pm->account_name }}" placeholder="Cth: a.n Gugus Pengelola Usaha" class="w-full px-2 py-1 rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>

                                <div class="md:col-span-2 p-4 bg-slate-50 border border-slate-100 rounded-xl grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">Tipe Biaya Admin</label>
                                        <select name="fee_type" x-model="feeType" class="w-full px-2 py-1 rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="fixed">Nominal Tetap (Rp)</option>
                                            <option value="percent">Persentase (%)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">Jumlah Biaya</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none" x-show="feeType === 'fixed'">
                                                <span class="text-slate-500 sm:text-sm font-bold">Rp</span>
                                            </div>
                                            <input type="number" step="0.01" name="fee_amount" value="{{ $pm->fee_amount }}" required class="w-full px-2 py-1 rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" :class="feeType === 'fixed' ? 'pl-10' : 'pr-10'">
                                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none" x-show="feeType === 'percent'" style="display: none;">
                                                <span class="text-slate-500 sm:text-sm font-bold">%</span>
                                            </div>
                                        </div>
                                        <p class="text-[10px] text-slate-400 mt-1" x-text="feeType === 'fixed' ? 'Isi 0 jika gratis. Cth: 2500 untuk biaya admin Rp2.500' : 'Isi 0 jika gratis. Cth: 2.5 untuk potongan 2,5%'"></p>
                                    </div>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Instruksi Pembayaran</label>
                                    <textarea name="instruction" rows="3" placeholder="Tuliskan petunjuk transfer atau COD untuk pelanggan..." class="w-full px-2 py-1 rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ $pm->instruction }}</textarea>
                                </div>

                                <div class="md:col-span-2 flex items-center gap-3">
                                    <input type="checkbox" name="is_active" id="active_{{ $pm->id }}" value="1" {{ $pm->is_active ? 'checked' : '' }} class="w-5 h-5 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500">
                                    <label for="active_{{ $pm->id }}" class="text-sm font-bold text-slate-700">Aktifkan Metode Pembayaran Ini</label>
                                </div>
                            </div>

                            <button type="submit" class="w-full py-3.5 bg-indigo-600 text-white font-black rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition-all">Simpan Perubahan</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL HAPUS ITEM -->
            <div x-show="deleteModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div x-show="deleteModalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="deleteModalOpen = false"></div>
                <div x-show="deleteModalOpen" x-transition class="relative bg-white rounded-3xl shadow-2xl w-full max-w-sm overflow-hidden text-center p-8">
                    <div class="w-16 h-16 bg-rose-50 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="ph-bold ph-trash text-3xl"></i>
                    </div>
                    <h3 class="font-black text-slate-800 text-xl mb-2">Hapus Metode?</h3>
                    <p class="text-sm text-slate-500 mb-6">Anda yakin ingin menghapus <strong>{{ $pm->name }}</strong>? Data yang dihapus tidak dapat dikembalikan.</p>

                    <div class="flex gap-3">
                        <button @click="deleteModalOpen = false" type="button" class="flex-1 py-3 bg-slate-50 text-slate-600 font-bold rounded-xl hover:bg-slate-100 transition-colors border border-slate-200">Batal</button>
                        <form action="{{ route('admin.payment-methods.destroy', $pm->id) }}" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-3 bg-rose-600 text-white font-bold rounded-xl hover:bg-rose-700 transition-all shadow-lg shadow-rose-100">Ya, Hapus</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
        @empty
        <div class="col-span-full py-16 text-center bg-white rounded-2xl border border-slate-100 border-dashed">
            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="ph-bold ph-wallet text-3xl text-slate-300"></i>
            </div>
            <h3 class="font-black text-slate-700 text-lg">Belum Ada Metode Pembayaran</h3>
            <p class="text-slate-400 text-sm mt-1">Tambahkan rekening bank atau COD untuk mulai menerima pesanan.</p>
        </div>
        @endforelse
    </div>

    <!-- MODAL TAMBAH (CREATE) -->
    <div x-show="createModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="createModalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="createModalOpen = false"></div>
        <div x-show="createModalOpen" x-transition class="relative bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden max-h-[90vh] flex flex-col">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50 shrink-0">
                <h3 class="font-black text-slate-800 text-lg">Tambah Metode Pembayaran</h3>
                <button @click="createModalOpen = false" class="text-slate-400 hover:text-rose-500"><i class="ph-bold ph-x text-xl"></i></button>
            </div>
            <div class="p-6 overflow-y-auto" x-data="{ feeType: 'fixed' }">
                <form action="{{ route('admin.payment-methods.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-slate-700 mb-2">Nama Metode <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" required placeholder="Cth: Transfer Bank BRI, Bayar di Tempat (COD)" class="w-full px-2 py-1 rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Nomor Rekening</label>
                            <input type="text" name="account_number" placeholder="Cth: 0011-2233-4455 (Kosongkan jika COD)" class="w-full px-2 py-1 rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Atas Nama Rekening</label>
                            <input type="text" name="account_name" placeholder="Cth: a.n Gugus Pengelola Usaha" class="w-full px-2 py-1 rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <!-- Blok Tipe Biaya -->
                        <div class="md:col-span-2 p-4 bg-slate-50 border border-slate-100 rounded-xl grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Tipe Biaya Admin</label>
                                <select name="fee_type" x-model="feeType" class="w-full px-2 py-1 rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="fixed">Nominal Tetap (Rp)</option>
                                    <option value="percent">Persentase (%)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Jumlah Biaya</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none" x-show="feeType === 'fixed'">
                                        <span class="text-slate-500 sm:text-sm font-bold">Rp</span>
                                    </div>
                                    <input type="number" step="0.01" name="fee_amount" value="0" required class="w-full px-2 py-1 rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" :class="feeType === 'fixed' ? 'pl-10' : 'pr-10'">
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none" x-show="feeType === 'percent'" style="display: none;">
                                        <span class="text-slate-500 sm:text-sm font-bold">%</span>
                                    </div>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1" x-text="feeType === 'fixed' ? 'Isi 0 jika gratis. Cth: 2500 untuk biaya admin Rp2.500' : 'Isi 0 jika gratis. Cth: 2.5 untuk potongan 2,5%'"></p>
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-slate-700 mb-2">Instruksi Pembayaran</label>
                            <textarea name="instruction" rows="3" placeholder="Tuliskan petunjuk transfer atau COD untuk pelanggan..." class="w-full px-2 py-1 rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        </div>

                        <div class="md:col-span-2 flex items-center gap-3">
                            <input type="checkbox" name="is_active" id="active_new" value="1" checked class="w-5 h-5 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500">
                            <label for="active_new" class="text-sm font-bold text-slate-700">Aktifkan Metode Pembayaran Ini</label>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3.5 bg-indigo-600 text-white font-black rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition-all">Simpan Metode Pembayaran</button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
