@extends('layouts.app')

@section('header', 'Kelola Operator: ' . $unit->name)
@section('subheader', 'Pilih personel yang bertanggung jawab mengelola unit ini.')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <form action="{{ route('business-units.assign-operators', $unit->id) }}" method="POST" class="p-8">
            @csrf
            @method('PATCH')

            <div class="mb-6">
                <h3 class="text-lg font-bold text-slate-800">Daftar Operator Tersedia</h3>
                <p class="text-sm text-slate-500">Centang nama operator untuk memberikan hak akses pengelolaan pada unit ini.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($availableOperators as $op)
                <label class="flex items-center p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:bg-indigo-50 hover:border-indigo-200 transition-all group">
                    <input type="checkbox" name="operators[]" value="{{ $op->id }}" {{ $unit->operators->contains($op->id) ? 'checked' : '' }} class="w-5 h-5 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500">

                    <div class="ml-4">
                        <p class="font-bold text-slate-700 group-hover:text-indigo-700">{{ $op->name }}</p>
                        <p class="text-xs text-slate-500">{{ $op->email }}</p>
                    </div>
                </label>
                @endforeach
            </div>

            <div class="mt-8 pt-6 border-t border-slate-100 flex justify-end space-x-4">
                <a href="{{ route('business-units.index') }}" class="px-6 py-3 text-slate-600 font-bold">Kembali</a>
                <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                    Simpan Penugasan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
