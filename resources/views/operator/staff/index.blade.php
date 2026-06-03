@extends('layouts.app')

@section('content')
<div x-data="staffManager()" class="max-w-6xl mx-auto px-4 py-8 relative">

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Manajemen Staf Lapangan</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola teknisi & kru lapangan untuk <span class="font-bold text-indigo-600">{{ $unit->name }}</span></p>
        </div>
        <a href="{{ route('operator.dashboard') }}" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 transition-colors shadow-sm flex items-center gap-2">
            <i class="ph-bold ph-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl flex items-center gap-3 shadow-sm">
        <i class="ph-fill ph-check-circle text-xl"></i>
        <p class="text-sm font-bold">{{ session('success') }}</p>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

        <div class="md:col-span-1">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sticky top-6">
                <h3 class="font-black text-slate-800 mb-6 flex items-center gap-2">
                    <i class="ph-bold ph-wrench text-indigo-600 text-xl"></i> Tugaskan Staf
                </h3>

                <form action="{{ route('operator.units.staff.store', $unit->id) }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400 block mb-2 tracking-widest">Pilih Pengguna</label>
                        <select name="user_id" required class="w-full px-4 py-3 bg-slate-50 border-slate-200 rounded-xl text-sm font-bold focus:ring-indigo-500">
                            <option value="">-- Pilih Nama --</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} {{ $user->id === auth()->id() ? '(Saya)' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="w-full py-3.5 bg-indigo-600 text-white font-black rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all text-xs uppercase tracking-widest flex items-center justify-center gap-2">
                        <i class="ph-bold ph-plus-circle text-lg"></i> Tambah ke Tim
                    </button>
                </form>
            </div>
        </div>

        <div class="md:col-span-2">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-slate-50/50 border-b border-slate-100 text-[10px] uppercase tracking-widest text-slate-400 font-black">
                        <tr>
                            <th class="p-5">Nama Staf</th>
                            <th class="p-5 text-center">Status</th>
                            <th class="p-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @if($staffs->count() > 0)
                        @foreach($staffs as $s)
                        <tr class="hover:bg-slate-50/50 transition-colors {{ !$s->is_active ? 'opacity-50 grayscale' : '' }}">
                            <td class="p-5">
                                <p class="font-bold text-slate-800 text-sm">{{ $s->name }}</p>
                                <p class="text-xs text-slate-400">{{ $s->email }}</p>
                            </td>
                            <td class="p-5 text-center">
                                <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase {{ $s->is_active ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-slate-100 text-slate-400' }}">
                                    {{ $s->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="p-5 text-center">
                                <button type="button" @click="openModal('{{ route('operator.units.staff.destroy', [$unit->id, $s->id]) }}', '{{ $s->name }}', {{ $s->is_active ? 'true' : 'false' }})" class="px-4 py-2 rounded-xl text-[10px] font-black uppercase border transition-all
                                            {{ $s->is_active ? 'bg-rose-50 text-rose-600 border-rose-100 hover:bg-rose-600 hover:text-white' : 'bg-emerald-50 text-emerald-600 border-emerald-100 hover:bg-emerald-600 hover:text-white' }}">
                                    {{ $s->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="3" class="p-10 text-center text-slate-400 text-xs">Belum ada staf lapangan.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div @click.away="showModal = false" class="bg-white rounded-3xl p-8 max-w-sm w-full shadow-2xl text-center">
            <h3 class="text-xl font-black text-slate-800 mb-2" x-text="isActivating ? 'Aktifkan Staf?' : 'Nonaktifkan Staf?'"></h3>
            <p class="text-xs text-slate-500 mb-8 font-medium">Konfirmasi tindakan untuk staf <strong x-text="staffName"></strong>.</p>
            <div class="flex gap-3">
                <button @click="showModal = false" class="flex-1 py-3 bg-slate-50 text-slate-500 font-black rounded-xl text-[10px] uppercase">Batal</button>
                <form :action="actionUrl" method="POST" class="flex-1">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full py-3 text-white font-black rounded-xl text-[10px] uppercase shadow-lg" :class="isActivating ? 'bg-emerald-500 shadow-emerald-200' : 'bg-rose-500 shadow-rose-200'" x-text="isActivating ? 'Ya, Aktifkan' : 'Ya, Nonaktifkan'"></button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function staffManager() {
        return {
            showModal: false
            , actionUrl: ''
            , staffName: ''
            , isActivating: false
            , openModal(url, name, currentStatus) {
                this.actionUrl = url;
                this.staffName = name;
                this.isActivating = !currentStatus;
                this.showModal = true;
            }
        }
    }

</script>
@endsection
