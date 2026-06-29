@extends('layouts.pos-mobile')

@section('title', 'POS Mobile | ' . $unit->name)

@section('content')
    <div x-data="posSystem()" class="h-full w-full flex flex-col flex-1 relative bg-slate-50">

        @include('kasir.pos.partials.modals')
        @include('kasir.pos.partials.checkout')
        @include('kasir.pos.partials.catalog')

        <header class="bg-violet-900 text-white z-20 shadow-md flex-none">
            <div class="px-4 py-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-amber-400 rounded-lg flex items-center justify-center text-violet-950 font-bold">
                        <i class="ph-bold ph-storefront text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-sm font-black tracking-tight text-amber-400">{{ $unit->name }}</h1>
                        <p class="text-[10px] text-violet-200 mt-0.5">Kasir:
                            {{ $cashier->user->name ?? auth()->user()->name }}</p>
                    </div>
                </div>

                <div class="flex flex-col items-end">
                    <span class="text-[9px] font-semibold text-violet-200">Latensi</span>
                    <div class="flex items-center gap-1 mt-0.5">
                        <i class="ph-bold" :class="connectionIcon"></i>
                        <span class="text-[10px] font-bold" :class="connectionColor" x-text="latency + ' ms'"></span>
                    </div>
                </div>
            </div>

            <div class="px-4 pb-3 flex gap-2 items-center">
                <div class="relative flex-1">
                    <i class="ph-bold ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" x-model="searchQuery" @click="openCatalogModal('offline')"
                        placeholder="Cari di Katalog..." readonly
                        class="w-full pl-10 pr-4 py-2 bg-white rounded-xl text-xs text-slate-800 font-medium cursor-pointer shadow-inner border-none">
                </div>

                <button @click="openCustomerModal()" class="p-2 bg-violet-800 rounded-xl text-white">
                    <i class="ph-bold ph-users text-lg"></i>
                </button>
                <button @click="openServiceListModal()" class="p-2 bg-violet-800 rounded-xl text-white">
                    <i class="ph-bold ph-wrench text-lg"></i>
                </button>
                <button @click="openOfflineOrdersModal()" class="p-2 bg-violet-800 rounded-xl text-white relative">
                    <i class="ph-bold ph-clock-counter-clockwise text-lg"></i>
                    <span x-show="offlineDrafts.length > 0"
                        class="absolute -top-1 -right-1 w-3 h-3 bg-amber-400 rounded-full border border-violet-800"></span>
                </button>
            </div>

            <div class="flex bg-violet-950 text-xs font-bold uppercase tracking-wider border-t border-violet-900">
                <button class="flex-1 py-3 transition-colors flex items-center justify-center gap-2"
                    :class="activeTab === 'offline' ? 'text-amber-400 border-b-2 border-amber-400 bg-violet-900/40' :
                        'text-violet-300'"
                    @click="activeTab = 'offline'">
                    <i class="ph-bold ph-device-mobile-speaker text-base"></i> Offline
                </button>
                <button class="flex-1 py-3 transition-colors relative flex items-center justify-center gap-2"
                    :class="activeTab === 'online' ? 'text-amber-400 border-b-2 border-amber-400 bg-violet-900/40' :
                        'text-violet-300'"
                    @click="activeTab = 'online'">
                    <i class="ph-bold ph-globe text-base"></i> Online
                    <span class="bg-rose-500 text-white text-[9px] px-1.5 py-0.5 rounded-full" x-text="orders.length"
                        x-show="orders.length > 0"></span>
                </button>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto relative pb-24">
            <div x-show="activeTab === 'online'" class="h-full p-3">
                @include('kasir.pos.partials.online-tab')
            </div>
            <div x-show="activeTab === 'offline'" class="h-full p-3">
                @include('kasir.pos.partials.offline-tab')
            </div>
        </main>

    </div>
@endsection

@push('scripts')
    @include('kasir.pos.partials.pos-script')
@endpush
