@extends('layouts.app')

@section('header', 'Tambah Pengguna Baru')
@section('subheader', 'Daftarkan personel baru ke dalam sistem manajemen GPU.')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <form action="{{ route('users.store') }}" method="POST" class="p-8 space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                <div class="relative">
                    <i class="ph ph-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all" placeholder="Masukkan nama lengkap...">
                </div>
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Alamat Email</label>
                <div class="relative">
                    <i class="ph ph-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all" placeholder="nama@undiksha.ac.id">
                </div>
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Level Akses (Role)</label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <label class="relative flex flex-col p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:bg-white hover:border-indigo-500 transition-all group">
                        <input type="radio" name="role" value="public" class="absolute top-4 right-4 text-indigo-600" checked>
                        <i class="ph ph-user-focus text-2xl mb-2 text-slate-400 group-hover:text-indigo-600"></i>
                        <span class="font-bold text-slate-700">Public</span>
                        <span class="text-xs text-slate-500">Akses katalog terbatas</span>
                    </label>

                    <label class="relative flex flex-col p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:bg-white hover:border-indigo-500 transition-all group">
                        <input type="radio" name="role" value="operator" class="absolute top-4 right-4 text-indigo-600">
                        <i class="ph ph-wrench text-2xl mb-2 text-slate-400 group-hover:text-indigo-600"></i>
                        <span class="font-bold text-slate-700">Operator</span>
                        <span class="text-xs text-slate-500">Kelola produk & pesanan</span>
                    </label>

                    <label class="relative flex flex-col p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:bg-white hover:border-indigo-500 transition-all group">
                        <input type="radio" name="role" value="admin" class="absolute top-4 right-4 text-indigo-600">
                        <i class="ph ph-shield-check text-2xl mb-2 text-slate-400 group-hover:text-indigo-600"></i>
                        <span class="font-bold text-slate-700">Admin</span>
                        <span class="text-xs text-slate-500">Kontrol penuh sistem</span>
                    </label>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-4">
                <a href="{{ route('users.index') }}" class="px-6 py-3 text-slate-600 font-bold hover:text-slate-800 transition">Batal</a>
                <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transform hover:-translate-y-0.5 transition-all">
                    Simpan Pengguna
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
