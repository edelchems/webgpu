@extends('layouts.app')

@section('content')
<div x-data="cashierManager()" class="max-w-6xl mx-auto px-4 py-8 relative">

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Manajemen Kasir</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola tim Point of Sale (POS) untuk unit usaha <span class="font-bold text-violet-600">{{ $unit->name }}</span></p>
        </div>
        <a href="{{ route('operator.dashboard') }}" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 transition-colors shadow-sm flex items-center gap-2">
            <i class="ph-bold ph-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl flex items-center gap-3 shadow-sm">
        <i class="ph-fill ph-check-circle text-xl"></i>
        <p class="text-sm font-bold">{{ session('success') }}</p>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl flex items-center gap-3 shadow-sm">
        <i class="ph-fill ph-warning-circle text-xl"></i>
        <p class="text-sm font-bold">{{ session('error') }}</p>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

        <div class="md:col-span-1">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sticky top-6">
                <h3 class="font-black text-slate-800 mb-6 flex items-center gap-2">
                    <i class="ph-bold ph-user-circle-plus text-violet-600 text-xl"></i> Tugaskan Kasir
                </h3>

                <form action="{{ route('operator.units.cashiers.store', $unit->id) }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400 block mb-2 tracking-widest">Pilih Pengguna / Tim Anda</label>

                        <div class="relative">
                            <i class="ph-bold ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <select name="user_id" required class="w-full pl-9 pr-4 py-3 bg-slate-50 border-slate-200 rounded-xl text-sm font-bold focus:ring-violet-500 focus:border-violet-500 text-slate-700 shadow-sm appearance-none">
                                <option value="">-- Cari dan Pilih Pengguna --</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->name }} {{ $user->id === auth()->id() ? '(Saya Sendiri)' : '' }}
                                </option>
                                @endforeach
                            </select>
                            <i class="ph-bold ph-caret-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                        </div>

                        <div class="mt-4 p-3 bg-blue-50 border border-blue-100 rounded-xl flex gap-2">
                            <i class="ph-fill ph-info text-blue-500 mt-0.5"></i>
                            <p class="text-[10px] text-blue-700 font-medium leading-relaxed">
                                Pilih pengguna di sistem. Anda dapat memilih diri Anda sendiri untuk dapat login ke mesin POS.
                            </p>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3.5 bg-violet-600 text-white font-black rounded-xl hover:bg-violet-700 hover:-translate-y-0.5 shadow-lg shadow-violet-200 transition-all text-xs uppercase tracking-widest mt-2 flex items-center justify-center gap-2">
                        <i class="ph-bold ph-check-circle text-lg"></i> Berikan Akses Kasir
                    </button>
                </form>
            </div>
        </div>

        <div class="md:col-span-2">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/50">
                    <h3 class="font-black text-slate-800 text-sm flex items-center gap-2">
                        <i class="ph-fill ph-users-three text-violet-600"></i> Daftar Kasir
                    </h3>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $cashiers->count() }} Orang</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-white border-b border-slate-100 text-[10px] uppercase tracking-widest text-slate-400 font-black">
                            <tr>
                                <th class="p-5">Profil Kasir</th>
                                <th class="p-5 text-center">Tgl Ditugaskan</th>
                                <th class="p-5 text-center">Status</th>
                                <th class="p-5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">

                            @if($cashiers->count() > 0)
                            @foreach($cashiers as $kasir)
                            <tr class="hover:bg-slate-50/50 transition-colors {{ !$kasir->is_active ? 'opacity-50 grayscale-[0.5]' : '' }}">
                                <td class="p-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-violet-100 text-violet-700 flex items-center justify-center font-black text-sm shrink-0 border border-violet-200">
                                            {{ substr($kasir->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800 text-sm flex items-center gap-1">
                                                {{ $kasir->name }}
                                                @if($kasir->user_id === auth()->id())
                                                <span class="px-1.5 py-0.5 bg-blue-100 text-blue-700 text-[8px] rounded uppercase tracking-wider ml-1">Anda</span>
                                                @endif
                                            </p>
                                            <p class="text-xs text-slate-400 mt-0.5">{{ $kasir->email }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="p-5 text-center">
                                    <p class="text-xs font-bold text-slate-700">{{ $kasir->created_at->format('d M Y') }}</p>
                                </td>

                                <td class="p-5 text-center">
                                    @if($kasir->is_active)
                                    <span class="px-3 py-1 bg-emerald-50 text-emerald-600 border border-emerald-200 text-[10px] font-black uppercase tracking-widest rounded-lg">Aktif</span>
                                    @else
                                    <span class="px-3 py-1 bg-rose-50 text-rose-600 border border-rose-200 text-[10px] font-black uppercase tracking-widest rounded-lg">Nonaktif</span>
                                    @endif
                                </td>

                                <td class="p-5 text-center">
                                    @if($kasir->is_active)
                                    <button type="button" @click="openConfirmModal('{{ route('operator.units.cashiers.destroy', [$unit->id, $kasir->id]) }}', '{{ $kasir->name }}', true)" class="px-3 py-2 rounded-xl bg-rose-50 text-rose-600 border border-rose-100 flex items-center gap-2 hover:bg-rose-600 hover:text-white transition-all mx-auto shadow-sm group">
                                        <i class="ph-bold ph-prohibit text-sm"></i>
                                        <span class="text-[10px] font-black uppercase tracking-widest">Nonaktifkan</span>
                                    </button>
                                    @else
                                    <button type="button" @click="openConfirmModal('{{ route('operator.units.cashiers.destroy', [$unit->id, $kasir->id]) }}', '{{ $kasir->name }}', false)" class="px-3 py-2 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center gap-2 hover:bg-emerald-600 hover:text-white transition-all mx-auto shadow-sm">
                                        <i class="ph-bold ph-check-circle text-sm"></i>
                                        <span class="text-[10px] font-black uppercase tracking-widest">Aktifkan</span>
                                    </button>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="4" class="py-16 text-center">
                                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3 border-2 border-dashed border-slate-200">
                                        <i class="ph-fill ph-user-list text-3xl text-slate-300"></i>
                                    </div>
                                    <h3 class="text-sm font-black text-slate-700">Belum Ada Kasir</h3>
                                    <p class="text-xs text-slate-400 mt-1">Silakan pilih pengguna dari form di sebelah kiri untuk menugaskan kasir baru.</p>
                                </td>
                            </tr>
                            @endif

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        <div @click.away="showModal = false" class="bg-white rounded-3xl p-6 md:p-8 max-w-sm w-full shadow-2xl relative text-center" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100">

            <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner" :class="isActivating ? 'bg-emerald-50 text-emerald-500' : 'bg-rose-50 text-rose-500'">
                <i class="text-3xl" :class="isActivating ? 'ph-fill ph-check-circle' : 'ph-fill ph-prohibit'"></i>
            </div>

            <h3 class="text-xl font-black text-slate-800 mb-2" x-text="isActivating ? 'Aktifkan Kasir?' : 'Nonaktifkan Kasir?'"></h3>

            <p class="text-xs text-slate-500 mb-8 leading-relaxed font-medium">
                <span x-show="!isActivating">Apakah Anda yakin ingin menonaktifkan <strong class="text-slate-700" x-text="kasirName"></strong>? Ia tidak akan bisa mengakses mesin POS, namun riwayat transaksinya tetap aman.</span>
                <span x-show="isActivating">Apakah Anda ingin mengaktifkan kembali akses POS untuk <strong class="text-slate-700" x-text="kasirName"></strong>?</span>
            </p>

            <div class="flex gap-3">
                <button type="button" @click="showModal = false" class="flex-1 px-4 py-3 bg-slate-50 text-slate-500 font-black uppercase tracking-widest text-[10px] rounded-xl hover:bg-slate-100 transition-colors border border-slate-200">
                    Batal
                </button>

                <form :action="actionUrl" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-3 text-white font-black uppercase tracking-widest text-[10px] rounded-xl transition-colors shadow-lg" :class="isActivating ? 'bg-emerald-500 hover:bg-emerald-600 shadow-emerald-200' : 'bg-rose-500 hover:bg-rose-600 shadow-rose-200'" x-text="isActivating ? 'Ya, Aktifkan' : 'Ya, Nonaktifkan'">
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
    function cashierManager() {
        return {
            showModal: false
            , actionUrl: ''
            , kasirName: ''
            , isActivating: false, // false = sedang menonaktifkan, true = sedang mengaktifkan

            // Fungsi ini dipanggil saat tombol di tabel diklik
            openConfirmModal(url, name, currentlyActive) {
                this.actionUrl = url;
                this.kasirName = name;
                this.isActivating = !currentlyActive; // Jika saat ini aktif (true), maka aksinya adalah menonaktifkan (false)
                this.showModal = true;
            }
        }
    }

</script>

<style>
    select option {
        padding: 10px;
        background: white;
    }

</style>
@endsection
