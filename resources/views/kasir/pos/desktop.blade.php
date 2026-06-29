@extends('layouts.pos')

@section('title', 'POS Desktop | ' . $unit->name)

@push('scripts')
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
@endpush

@section('alpine-data')
    x-data="posSystem()"
@endsection

@section('header-center')
    <div class="flex items-center gap-6">
        <div class="flex items-center bg-slate-100 p-1 rounded-xl">
            <button @click="activeTab = 'online'"
                :class="activeTab === 'online' ? 'bg-white shadow-sm text-violet-700' : 'text-slate-500 hover:text-slate-700'"
                class="px-6 py-2 rounded-lg text-xs font-black uppercase tracking-widest transition-all flex items-center gap-2">
                <i class="ph-bold ph-globe text-base"></i> Online
                <span x-show="orders.length > 0" x-cloak
                    class="ml-1 w-5 h-5 bg-rose-500 text-white rounded-full flex items-center justify-center text-[9px] shadow-sm animate-pulse"
                    x-text="orders.length"></span>
            </button>
            <button @click="activeTab = 'offline'"
                :class="activeTab === 'offline' ? 'bg-white shadow-sm text-emerald-700' : 'text-slate-500 hover:text-slate-700'"
                class="px-6 py-2 rounded-lg text-xs font-black uppercase tracking-widest transition-all flex items-center gap-2">
                <i class="ph-bold ph-storefront text-base"></i> Offline
            </button>
            <button @click="openServiceListModal()"
                class="px-5 py-2 ml-4 rounded-lg bg-indigo-50 border border-indigo-100 text-indigo-600 text-xs font-black uppercase tracking-widest hover:bg-indigo-600 hover:text-white transition-all flex items-center gap-2 shadow-sm">
                <i class="ph-bold ph-wrench"></i> Penugasan Pekerja
            </button>
        </div>

        <div class="hidden lg:flex items-center gap-4 px-4 py-2 bg-slate-50 rounded-2xl border border-slate-100">
            <div class="flex items-center gap-2 border-r border-slate-200 pr-4">
                <div class="flex flex-col items-end">
                    <span class="text-[8px] font-black uppercase text-slate-400 leading-none">Latensi</span>
                    <span class="text-[10px] font-bold leading-none mt-1" :class="connectionColor"
                        x-text="latency + ' ms'"></span>
                </div>
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" :class="connectionBg"><i class="ph-bold"
                        :class="connectionIcon"></i></div>
            </div>
            <div class="flex items-center gap-2">
                <div
                    class="w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center text-slate-600">
                    <i class="ph-bold" :class="isMobile ? 'ph-device-mobile' : 'ph-desktop'"></i>
                </div>
                <div class="flex flex-col">
                    <span class="text-[8px] font-black uppercase text-slate-400 leading-none">Akses via</span>
                    <span class="text-[10px] font-bold text-slate-700 leading-none mt-1"
                        x-text="isMobile ? 'Mobile' : 'Desktop'"></span>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')

    @include('kasir.pos.partials.modals')
    @include('kasir.pos.partials.checkout')
    @include('kasir.pos.partials.catalog')

    <div class="flex-1 flex overflow-hidden w-full h-full relative">
        @include('kasir.pos.partials.online-tab')
        @include('kasir.pos.partials.offline-tab')
    </div>

@endsection

@push('scripts')
    @include('kasir.pos.partials.pos-script')
@endpush
