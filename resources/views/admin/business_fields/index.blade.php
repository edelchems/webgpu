@extends('layouts.app')

@section('header', 'Bidang Usaha')
@section('subheader', 'Kelola daftar bidang usaha untuk memetakan penugasan operator.')

@section('content')
<div class="max-w-6xl mx-auto" x-data="fieldManager()">
    
    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl flex items-center text-green-700">
        <i class="ph-fill ph-check-circle text-xl mr-3"></i>
        <span class="font-bold text-sm">{{ session('success') }}</span>
    </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        
        <div class="px-8 py-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50">
            <div>
                <h2 class="text-xl font-black text-slate-800">Daftar Bidang Usaha</h2>
                <p class="text-sm text-slate-500 mt-1">Total {{ $fields->count() }} bidang usaha terdaftar.</p>
            </div>
            <button @click="openModal('add')" class="px-5 py-2.5 bg-indigo-600 text-white font-bold rounded-xl shadow-sm hover:bg-indigo-700 transition-colors flex items-center justify-center shrink-0">
                <i class="ph-bold ph-plus mr-2"></i> Tambah Bidang
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white border-b border-slate-100 text-slate-400 text-xs uppercase tracking-wider font-bold">
                        <th class="px-8 py-4">Nama Bidang</th>
                        <th class="px-8 py-4 hidden md:table-cell">Slug</th>
                        <th class="px-8 py-4 hidden lg:table-cell w-2/5">Deskripsi</th>
                        <th class="px-8 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @forelse($fields as $field)
                    <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors group">
                        <td class="px-8 py-5">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mr-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                    <i class="ph-fill ph-briefcase text-xl"></i>
                                </div>
                                <span class="font-bold text-slate-800 text-base">{{ $field->name }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5 hidden md:table-cell font-mono text-xs text-slate-400">
                            {{ $field->slug }}
                        </td>
                        <td class="px-8 py-5 hidden lg:table-cell text-slate-600 line-clamp-2">
                            {{ $field->description ?? '-' }}
                        </td>
                        <td class="px-8 py-5 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <button @click="openModal('edit', {{ $field }})" class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-indigo-600 hover:border-indigo-200 hover:bg-indigo-50 flex items-center justify-center transition-all shadow-sm">
                                    <i class="ph-bold ph-pencil-simple text-lg"></i>
                                </button>
                                <form action="{{ route('admin.business-fields.destroy', $field->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus bidang usaha ini?');" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-red-600 hover:border-red-200 hover:bg-red-50 flex items-center justify-center transition-all shadow-sm">
                                        <i class="ph-bold ph-trash text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-12 text-center">
                            <i class="ph-fill ph-briefcase text-5xl text-slate-300 mb-3"></i>
                            <p class="text-slate-500 font-medium">Belum ada data bidang usaha.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" @click="isModalOpen = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="isModalOpen"
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                 class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl overflow-hidden">
                
                <form :action="formAction" method="POST">
                    @csrf
                    <template x-if="mode === 'edit'">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                        <h3 class="text-xl font-bold text-slate-800" x-text="mode === 'add' ? 'Tambah Bidang Usaha' : 'Edit Bidang Usaha'"></h3>
                        <button type="button" @click="isModalOpen = false" class="text-slate-400 hover:text-red-500"><i class="ph-bold ph-x text-xl"></i></button>
                    </div>

                    <div class="p-8 space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Nama Bidang</label>
                            <input type="text" name="name" x-model="formData.name" required placeholder="Contoh: Manufaktur" 
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi (Opsional)</label>
                            <textarea name="description" x-model="formData.description" rows="3" placeholder="Jelaskan cakupan bidang usaha ini..." 
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all"></textarea>
                        </div>
                    </div>

                    <div class="px-8 py-5 bg-slate-50 border-t border-slate-100 flex justify-end space-x-3">
                        <button type="button" @click="isModalOpen = false" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-100">Batal</button>
                        <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 shadow-sm">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function fieldManager() {
        return {
            isModalOpen: false,
            mode: 'add',
            formAction: '{{ route('admin.business-fields.store') }}',
            formData: { id: null, name: '', description: '' },

            openModal(mode, data = null) {
                this.mode = mode;
                if (mode === 'edit' && data) {
                    this.formData.id = data.id;
                    this.formData.name = data.name;
                    this.formData.description = data.description;
                    this.formAction = `/admin/business-fields/${data.id}`;
                } else {
                    this.formData.id = null;
                    this.formData.name = '';
                    this.formData.description = '';
                    this.formAction = '{{ route('admin.business-fields.store') }}';
                }
                this.isModalOpen = true;
            }
        }
    }
</script>
@endsection