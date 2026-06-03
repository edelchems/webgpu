@extends('layouts.app')

@section('header', 'Edit Unit Usaha')
@section('subheader', 'Perbarui informasi detail untuk ' . $businessUnit->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <form action="{{ route('business-units.update', $businessUnit->id) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT') <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Unit Usaha</label>
                    <div class="relative">
                        <i class="ph ph-storefront absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="text" name="name" value="{{ old('name', $businessUnit->name) }}" required class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all">
                    </div>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Singkatan / Kode</label>
                    <div class="relative">
                        <i class="ph ph-hash absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="text" name="abbreviation" value="{{ old('abbreviation', $businessUnit->abbreviation) }}" required class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all">
                    </div>
                    @error('abbreviation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Bidang Usaha</label>
                    <div class="relative">
                        <i class="ph ph-briefcase absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <select name="business_field" required class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all appearance-none">
                            <option value="">Pilih Bidang...</option>
                            <option value="Teknologi Terapan" {{ old('business_field', $businessUnit->business_field) == 'Teknologi Terapan' ? 'selected' : '' }}>Teknologi Terapan</option>
                            <option value="Kuliner & Pangan" {{ old('business_field', $businessUnit->business_field) == 'Kuliner & Pangan' ? 'selected' : '' }}>Kuliner & Pangan</option>
                            <option value="Fashion & Tekstil" {{ old('business_field', $businessUnit->business_field) == 'Fashion & Tekstil' ? 'selected' : '' }}>Fashion & Tekstil</option>
                            <option value="Jasa & Konsultasi" {{ old('business_field', $businessUnit->business_field) == 'Jasa & Konsultasi' ? 'selected' : '' }}>Jasa & Konsultasi</option>
                            <option value="Kerajinan & Seni" {{ old('business_field', $businessUnit->business_field) == 'Kerajinan & Seni' ? 'selected' : '' }}>Kerajinan & Seni</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 uppercase mb-2">Jenis Unit Usaha</label>
                <select name="business_unit_type_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-slate-800">
                    <option value="">-- Pilih Jenis Unit Usaha --</option>
                    @foreach($types as $type)
                    <option value="{{ $type->id }}" {{ old('business_unit_type_id', $businessUnit->business_unit_type_id ?? '') == $type->id ? 'selected' : '' }}>
                        {{ $type->name }} (Retribusi: {{ (float)$type->fee_percentage }}%)
                    </option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-500 mt-2">* Persentase retribusi akan digunakan sebagai potongan otomatis saat terjadi transaksi penjualan online.</p>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Unit</label>
                <textarea name="description" rows="4" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all">{{ old('description', $businessUnit->description) }}</textarea>
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-4">
                <a href="{{ route('business-units.index') }}" class="px-6 py-3 text-slate-600 font-bold hover:text-slate-800 transition">Batal</a>
                <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transform hover:-translate-y-0.5 transition-all flex items-center">
                    <i class="ph ph-floppy-disk mr-2 text-xl"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
