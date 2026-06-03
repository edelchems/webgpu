@extends('layouts.app')

@section('header', 'Unit Usaha GPU')
@section('subheader', 'Kelola daftar unit usaha dan divisi di bawah naungan FTK Undiksha.')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('business-units.index') }}" method="GET" class="relative flex-1 max-w-md">
            <i class="ph ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau singkatan unit..." class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all">
        </form>
        <a href="{{ route('business-units.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition shadow-md shadow-indigo-200">
            <i class="ph ph-storefront mr-2 text-lg"></i> Tambah Unit Usaha
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-500 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4">Informasi Unit</th>
                    <th class="px-6 py-4">Bidang Usaha</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($businessUnits as $unit)
                <tr class="hover:bg-slate-50/50 transition-colors {{ !$unit->is_active ? 'opacity-60 bg-slate-50' : '' }}">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-black text-lg border border-indigo-100 mr-4 flex-shrink-0 overflow-hidden">
                                @if($unit->logo_path)
                                    <img src="{{ asset('storage/'.$unit->logo_path) }}" alt="{{ $unit->name }}" class="w-full h-full object-cover">
                                @else
                                    {{ substr($unit->abbreviation, 0, 2) }}
                                @endif
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-base">{{ $unit->name }}</p>
                                <p class="text-xs text-slate-500 mt-0.5"><span class="font-bold text-indigo-600">[{{ $unit->abbreviation }}]</span> • {{ Str::limit($unit->description, 40) }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg font-semibold text-xs border border-slate-200">
                            {{ $unit->business_field }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="inline-flex items-center border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                            @if($unit->is_active)
                                <div class="px-3 py-1.5 bg-green-50 text-green-600 text-[10px] font-black uppercase tracking-wider flex items-center border-r border-slate-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-2"></span> Beroperasi
                                </div>
                            @else
                                <div class="px-3 py-1.5 bg-red-50 text-red-600 text-[10px] font-black uppercase tracking-wider flex items-center border-r border-slate-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-2"></span> Ditutup
                                </div>
                            @endif
                            
                            <form action="{{ route('business-units.toggleStatus', $unit->id) }}" method="POST" class="m-0 flex">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-2.5 py-1.5 {{ $unit->is_active ? 'text-orange-500 hover:bg-orange-50' : 'text-green-500 hover:bg-green-50' }} transition-colors" title="{{ $unit->is_active ? 'Tutup Sementara Unit (Suspend)' : 'Aktifkan Kembali Unit' }}" onclick="return confirm('Apakah Anda yakin ingin mengubah status operasi unit ini?')">
                                    <i class="ph-bold ph-power text-lg"></i> 
                                </button>
                            </form>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end space-x-2 items-center">

                            <a href="{{ route('business-units.operators', $unit->id) }}" class="relative p-2 text-indigo-500 hover:bg-indigo-50 rounded-lg transition-colors group" title="Kelola Operator">
                                <i class="ph-bold ph-users-three text-xl"></i>

                                @if($unit->operators_count > 0)
                                <span class="absolute -top-1 -right-1 flex items-center justify-center min-w-[18px] h-[18px] bg-indigo-600 text-white text-[10px] font-bold px-1 rounded-full border-2 border-white group-hover:border-indigo-50 transition-colors">
                                    {{ $unit->operators_count }}
                                </span>
                                @else
                                <span class="absolute -top-1 -right-1 flex items-center justify-center min-w-[18px] h-[18px] bg-slate-300 text-white text-[10px] font-bold px-1 rounded-full border-2 border-white group-hover:border-indigo-50 transition-colors">
                                    0
                                </span>
                                @endif
                            </a>

                            <a href="{{ route('business-units.edit', $unit->id) }}" class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit Unit">
                                <i class="ph-bold ph-pencil-simple text-xl"></i>
                            </a>

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center">
                        <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="ph ph-storefront text-3xl"></i>
                        </div>
                        <h4 class="text-lg font-bold text-slate-700 mb-1">Belum ada Unit Usaha</h4>
                        <p class="text-slate-500 text-sm">Tambahkan unit usaha pertama Anda untuk mulai mengelola katalog.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($businessUnits->hasPages())
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
            {{ $businessUnits->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
