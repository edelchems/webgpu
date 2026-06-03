@extends('layouts.app')
<!-- Sesuaikan dengan layout Anda -->

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Master Data Jenis Usaha</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola jenis unit usaha beserta persentase potongannya.</p>
        </div>
        <a href="{{ route('admin.business-unit-types.create') }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-indigo-700 flex items-center gap-2">
            <i class="ph-bold ph-plus"></i> Tambah Data
        </a>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 text-green-700 rounded-xl border border-green-200 font-bold flex items-center gap-2">
        <i class="ph-fill ph-check-circle text-xl"></i> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-xl border border-red-200 font-bold flex items-center gap-2">
        <i class="ph-fill ph-warning-circle text-xl"></i> {{ session('error') }}
    </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-xs uppercase tracking-wider font-bold">
                    <th class="p-4 pl-6">Jenis Usaha</th>
                    <th class="p-4">Potongan / Retribusi</th>
                    <th class="p-4">Jumlah Toko Terdaftar</th>
                    <th class="p-4 text-right pr-6">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm font-medium text-slate-800">
                @forelse($types as $type)
                <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                    <td class="p-4 pl-6 font-bold">{{ $type->name }}</td>
                    <td class="p-4">
                        <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-lg font-black border border-indigo-100">
                            {{ (float)$type->fee_percentage }}%
                        </span>
                    </td>
                    <td class="p-4">
                        {{ $type->business_units_count }} Unit
                    </td>
                    <td class="p-4 pr-6 flex justify-end gap-2">
                        <!-- Tombol Edit (Selalu Muncul) -->
                        <a href="{{ route('admin.business-unit-types.edit', $type->id) }}" class="p-2 text-amber-500 hover:bg-amber-50 rounded-lg transition-colors" title="Edit Data">
                            <i class="ph-bold ph-pencil-simple text-lg"></i>
                        </a>

                        <!-- Logika Tombol Hapus -->
                        @if($type->business_units_count > 0)
                        <!-- Jika terpakai: Tombol disable (abu-abu) -->
                        <button type="button" class="p-2 text-slate-300 cursor-not-allowed rounded-lg" title="Tidak bisa dihapus karena sedang digunakan">
                            <i class="ph-bold ph-trash text-lg"></i>
                        </button>
                        @else
                        <!-- Jika kosong (0): Tombol hapus aktif (merah) -->
                        <form action="{{ route('admin.business-unit-types.destroy', $type->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus master data ini secara permanen?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Data">
                                <i class="ph-bold ph-trash text-lg"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-8 text-center text-slate-500">Belum ada master data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
