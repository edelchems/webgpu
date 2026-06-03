@extends('layouts.app')

@section('header', 'Manajemen Pengguna')
@section('subheader', 'Kelola hak akses dan status akun tim GPU FTK.')

@section('content')
<div class="space-y-6" x-data="{ roleChange: { open: false, form: null, userName: '', newRole: '', originalRole: '' } }">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('users.index') }}" method="GET" class="relative flex-1 max-w-md">
            <i class="ph ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" 
                placeholder="Cari nama atau email..." 
                class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all">
        </form>
        <a href="{{ route('users.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition">
            <i class="ph ph-plus-circle mr-2 text-lg"></i> Tambah User
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-500 text-sm border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 font-semibold uppercase tracking-wider">Pengguna</th>
                    <th class="px-6 py-4 font-semibold uppercase tracking-wider">Role</th>
                    <th class="px-6 py-4 font-semibold uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 font-semibold uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $user)
                <tr class="{{ !$user->is_active ? 'bg-slate-50/50 opacity-75' : '' }} transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" class="w-10 h-10 rounded-full mr-3 border border-slate-100">
                            <div>
                                <p class="font-bold text-slate-800">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <form x-ref="form{{ $user->id }}" action="{{ route('users.updateRole', $user->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <select name="role" @change="roleChange.open = true; roleChange.form = $refs.form{{ $user->id }}; roleChange.userName = '{{ $user->name }}'; roleChange.newRole = $event.target.options[$event.target.selectedIndex].text; roleChange.originalRole = '{{ $user->role }}'"
                                class="text-xs font-bold uppercase px-3 py-1.5 rounded-lg border border-slate-200 bg-white focus:ring-2 focus:ring-indigo-100 outline-none cursor-pointer">
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>ADMIN</option>
                                <option value="operator" {{ $user->role == 'operator' ? 'selected' : '' }}>OPERATOR</option>
                                <option value="public" {{ $user->role == 'public' ? 'selected' : '' }}>PUBLIC</option>
                            </select>
                        </form>
                    </td>
                    <td class="px-6 py-4">
                        @if($user->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-50 text-green-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1.5"></span> Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-50 text-red-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1.5"></span> Suspended
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end space-x-2">
                            <form action="{{ route('users.toggleStatus', $user->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="p-2 {{ $user->is_active ? 'text-orange-500 hover:bg-orange-50' : 'text-green-500 hover:bg-green-50' }} rounded-lg transition-colors" title="{{ $user->is_active ? 'Suspend User' : 'Aktifkan User' }}">
                                    <i class="ph ph-prohibit text-xl"></i>
                                </button>
                            </form>
                            <button class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                <i class="ph ph-trash text-xl"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Role Change Confirmation Modal -->
    <div x-show="roleChange.open" style="display: none;" class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title-role" role="dialog" aria-modal="true">

        <div x-show="roleChange.open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div @click.outside="roleChange.form.elements['role'].value = roleChange.originalRole; roleChange.open = false" x-show="roleChange.open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-sm border border-slate-100">

                <div class="px-8 py-10">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="ph-bold ph-user-switch text-4xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-800" id="modal-title-role">Konfirmasi Perubahan Role</h3>
                        <p class="text-sm text-slate-500 mt-2">
                            Anda akan mengubah role untuk <strong class="text-slate-700" x-text="roleChange.userName"></strong> menjadi <strong class="text-slate-700 uppercase" x-text="roleChange.newRole"></strong>. Lanjutkan?
                        </p>
                    </div>
                </div>

                <div class="bg-slate-50 px-6 py-4 grid grid-cols-2 gap-4 border-t border-slate-100">
                    <button @click="roleChange.form.elements['role'].value = roleChange.originalRole; roleChange.open = false" type="button" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl bg-white hover:bg-slate-50 transition-colors shadow-sm text-slate-700 font-semibold text-sm">
                        Batal
                    </button>
                    <button @click="roleChange.form.submit(); roleChange.open = false" type="button" class="w-full px-4 py-2.5 border border-transparent rounded-xl bg-indigo-600 hover:bg-indigo-700 transition-colors shadow-sm text-white font-semibold text-sm">
                        Ya, Ubah Role
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection