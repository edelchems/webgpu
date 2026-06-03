@extends('layouts.app')

@section('header', 'Kategori Produk')
@section('subheader', 'Kelola klasifikasi produk untuk memudahkan navigasi pengunjung.')

@section('content')
<div class="max-w-6xl mx-auto" x-data="categoryManager()">

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl flex items-center text-green-700">
        <i class="ph-fill ph-check-circle text-xl mr-3"></i>
        <span class="font-bold text-sm">{{ session('success') }}</span>
    </div>
    @endif

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-black text-slate-800">Daftar Kategori</h2>
        <button @click="openModal('add')" class="px-5 py-2.5 bg-indigo-600 text-white font-bold rounded-xl shadow-sm hover:bg-indigo-700 transition-colors flex items-center">
            <i class="ph-bold ph-plus mr-2"></i> Tambah Kategori
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($categories as $cat)
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm hover:shadow-xl transition-all group flex flex-col relative overflow-hidden">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-slate-50 rounded-full z-0 group-hover:bg-indigo-50 transition-colors"></div>

            <div class="relative z-10 flex items-start justify-between mb-4">
                <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center text-3xl group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                    <i class="ph {{ $cat->icon }}"></i>
                </div>
                <div class="flex space-x-2">
                    <button @click="openModal('edit', {{ $cat }})" class="w-8 h-8 bg-slate-100 text-slate-500 rounded-full flex items-center justify-center hover:bg-indigo-100 hover:text-indigo-600 transition-colors">
                        <i class="ph-bold ph-pencil-simple"></i>
                    </button>
                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini? Semua produk di dalamnya mungkin akan kehilangan kategori.');">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-8 h-8 bg-slate-100 text-slate-500 rounded-full flex items-center justify-center hover:bg-red-100 hover:text-red-600 transition-colors">
                            <i class="ph-bold ph-trash"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="relative z-10">
                <h3 class="text-lg font-bold text-slate-800 mb-1">{{ $cat->name }}</h3>
                <p class="text-xs font-medium text-slate-400 mb-4 font-mono">/{{ $cat->slug }}</p>
                <p class="text-sm text-slate-600 line-clamp-2">{{ $cat->description ?? 'Tidak ada deskripsi.' }}</p>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-slate-50 rounded-3xl p-12 text-center border-2 border-dashed border-slate-200">
            <i class="ph-fill ph-folder-dashed text-6xl text-slate-300 mb-4"></i>
            <h3 class="text-lg font-bold text-slate-600">Belum Ada Kategori</h3>
            <p class="text-sm text-slate-400 mt-1">Silakan buat kategori pertama Anda untuk mengelompokkan produk.</p>
        </div>
        @endforelse
    </div>

    <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" @click="isModalOpen = false"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="isModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 translate-y-4 scale-95" class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl overflow-hidden">

                <form :action="formAction" method="POST">
                    @csrf
                    <template x-if="mode === 'edit'">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                        <h3 class="text-xl font-bold text-slate-800" x-text="mode === 'add' ? 'Tambah Kategori Baru' : 'Edit Kategori'"></h3>
                        <button type="button" @click="isModalOpen = false" class="text-slate-400 hover:text-red-500"><i class="ph-bold ph-x text-xl"></i></button>
                    </div>

                    <div class="p-8 space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Nama Kategori</label>
                            <input type="text" name="name" x-model="formData.name" required placeholder="Contoh: Teknologi Terapan" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2 flex justify-between">
                                <span>Ikon Kategori (Phosphor Class)</span>
                                <a href="https://phosphoricons.com/" target="_blank" class="text-xs text-indigo-500 hover:underline">Lihat Referensi</a>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i :class="formData.icon ? formData.icon : 'ph-tag'" class="ph text-xl text-slate-400"></i>
                                </div>
                                <input type="text" name="icon" x-model="formData.icon" placeholder="Contoh: ph-cpu" class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Singkat (Opsional)</label>
                            <textarea name="description" x-model="formData.description" rows="3" placeholder="Tuliskan keterangan tentang kategori ini..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all"></textarea>
                        </div>
                    </div>

                    <div class="px-8 py-5 bg-slate-50 border-t border-slate-100 flex justify-end space-x-3">
                        <button type="button" @click="isModalOpen = false" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-100">Batal</button>
                        <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 shadow-sm">Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection

@section('scripts')
<script>
    function categoryManager() {
        return {
            isModalOpen: false
            , mode: 'add', // 'add' atau 'edit'
            formAction: '{{ route('admin.categories.store') }}'
            , formData: {
                id: null
                , name: ''
                , icon: 'ph-tag'
                , description: ''
            },

            openModal(mode, data = null) {
                this.mode = mode;
                if (mode === 'edit' && data) {
                    this.formData.id = data.id;
                    this.formData.name = data.name;
                    this.formData.icon = data.icon;
                    this.formData.description = data.description;
                    this.formAction = `/admin/categories/${data.id}`;
                } else {
                    this.formData.id = null;
                    this.formData.name = '';
                    this.formData.icon = '';
                    this.formData.description = '';
                    this.formAction = '{{ route('admin.categories.store') }}';
                }
                this.isModalOpen = true;
            }
        }
    }

</script>
@endsection
