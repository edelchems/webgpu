@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">

    <!-- Header & Tombol Kembali -->
    <div class="mb-8 flex items-center gap-4">
        <a href="{{ route('admin.business-unit-types.index') }}" class="p-2.5 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 text-slate-600 transition-colors">
            <i class="ph-bold ph-arrow-left text-lg"></i>
        </a>
        <div>
            <h1 class="text-2xl font-black text-slate-800">Edit Jenis Usaha</h1>
            <p class="text-slate-500 text-sm mt-1">Perbarui nama atau ubah persentase retribusi untuk jenis usaha ini.</p>
        </div>
    </div>

    <!-- Form Container -->
    <div class="bg-white border border-slate-200 rounded-[2rem] p-8 shadow-sm">
        <!-- PERUBAHAN 1: Action mengarah ke route update dengan membawa ID -->
        <form action="{{ route('admin.business-unit-types.update', $businessUnitType->id) }}" method="POST">
            @csrf
            <!-- PERUBAHAN 2: Wajib ada @method('PUT') untuk proses update di Laravel -->
            @method('PUT')

            <div class="space-y-6">
                <!-- Input Nama Jenis Usaha -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">
                        Nama Jenis Usaha <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="ph-bold ph-storefront text-indigo-400"></i>
                        </div>
                        <!-- PERUBAHAN 3: value memanggil data lama dari database -->
                        <input type="text" name="name" value="{{ old('name', $businessUnitType->name) }}" placeholder="Contoh: UMKM Binaan..." required class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none font-bold text-slate-800 transition-all">
                    </div>
                    @error('name')
                    <p class="text-rose-500 text-xs mt-1.5 font-medium flex items-center gap-1">
                        <i class="ph-fill ph-warning-circle"></i> {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Input Persentase Retribusi -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">
                        Persentase Retribusi / Potongan <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative w-full md:w-1/2">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="ph-bold ph-receipt text-indigo-400"></i>
                        </div>
                        <!-- PERUBAHAN 4: value memanggil data persentase (diubah jadi float agar .00 hilang jika tidak perlu) -->
                        <input type="number" name="fee_percentage" step="0.01" min="0" max="100" value="{{ old('fee_percentage', (float)$businessUnitType->fee_percentage) }}" placeholder="Contoh: 10" required class="w-full pl-11 pr-12 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none font-bold text-slate-800 transition-all">
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none font-black text-slate-400">
                            %
                        </div>
                    </div>
                    <p class="text-[10px] text-slate-500 mt-2 font-medium">
                        * Masukkan angka saja. Gunakan titik untuk desimal (Contoh: 5.5 untuk 5,5%).
                    </p>
                    @error('fee_percentage')
                    <p class="text-rose-500 text-xs mt-1.5 font-medium flex items-center gap-1">
                        <i class="ph-fill ph-warning-circle"></i> {{ $message }}
                    </p>
                    @enderror
                </div>

                <!-- Input Deskripsi -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">
                        Deskripsi / Penjelasan <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <textarea name="description" rows="3" placeholder="Contoh: Unit usaha yang dikelola langsung oleh kelompok mahasiswa untuk melatih kemandirian..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none font-medium text-slate-800 transition-all">{{ old('description', $businessUnitType->description) }}</textarea>
                    <p class="text-[10px] text-slate-500 mt-2 font-medium">
                        * Teks ini dapat ditampilkan di halaman toko untuk memberikan informasi kepada pembeli.
                    </p>
                    @error('description')
                    <p class="text-rose-500 text-xs mt-1.5 font-medium flex items-center gap-1">
                        <i class="ph-fill ph-warning-circle"></i> {{ $message }}
                    </p>
                    @enderror
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-end gap-3 pt-8 mt-8 border-t border-slate-100">
                <a href="{{ route('admin.business-unit-types.index') }}" class="px-6 py-3 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="ph-bold ph-floppy-disk text-lg"></i> Perbarui Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
