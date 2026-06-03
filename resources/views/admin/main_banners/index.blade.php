@extends('layouts.app')

@section('header', 'Manajemen Slider Utama')
@section('subheader', 'Kelola banner promosi global yang muncul di beranda depan.')

@section('content')
<div class="max-w-6xl mx-auto" x-data="bannerManager()">
    <div class="mb-8 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-xl font-bold text-slate-800">Unggah Banner Baru</h3>
                <p class="text-sm text-slate-500">Gambar akan muncul sebagai slider di halaman depan.</p>
            </div>
        </div>

        <div class="w-full">
            <label x-show="!isUploading" class="flex flex-col items-center justify-center w-full h-40 border-2 border-slate-300 border-dashed rounded-2xl cursor-pointer bg-slate-50 hover:bg-indigo-50 transition-all">
                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                    <i class="ph ph-cloud-arrow-up text-4xl text-indigo-500 mb-3"></i>
                    <p class="text-sm text-slate-600 font-medium">Klik untuk memilih beberapa gambar</p>
                    <p class="text-xs text-slate-400 mt-1">Format: JPG, PNG, WEBP (Maks 3MB)</p>
                </div>
                <input type="file" multiple class="hidden" accept="image/*" @change="handleUpload" />
            </label>

            <div x-show="isUploading" class="p-6 bg-indigo-50 rounded-2xl border border-indigo-100 hidden">
                <div class="flex justify-between mb-2 text-sm font-bold text-indigo-600">
                    <span>Sedang mengunggah...</span>
                    <span x-text="progress + '%'"></span>
                </div>
                <div class="w-full bg-indigo-200 rounded-full h-3">
                    <div class="bg-indigo-600 h-3 rounded-full transition-all duration-300" :style="'width: '+progress+'%'"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-4" x-ref="sortableContainer">
        <template x-for="(banner, index) in banners" :key="banner.id">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col md:flex-row group" :data-id="banner.id">
                <div class="md:w-72 h-40 relative flex-shrink-0 bg-slate-100">
                    <img :src="banner.url" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <div class="drag-handle cursor-move p-2 bg-white rounded-lg shadow-lg text-slate-600">
                            <i class="ph-bold ph-dots-six-vertical text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="flex-1 p-6 grid grid-cols-1 md:grid-cols-2 gap-4 bg-white">
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Judul Utama</label>
                        <input type="text" x-model="banner.title" @change="saveData(banner)" class="w-full px-3 py-2 bg-slate-50 border border-slate-100 rounded-lg focus:ring-2 focus:ring-indigo-500/20 outline-none" placeholder="Contoh: Inovasi Tanpa Batas">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Sub Judul</label>
                        <input type="text" x-model="banner.subtitle" @change="saveData(banner)" class="w-full px-3 py-2 bg-slate-50 border border-slate-100 rounded-lg focus:ring-2 focus:ring-indigo-500/20 outline-none" placeholder="Deskripsi singkat promo">
                    </div>
                </div>

                <div class="p-4 bg-slate-50 flex items-center justify-center border-l border-slate-100">
                    <button @click="confirmDelete(banner.id)" class="p-3 text-red-500 hover:bg-red-100 rounded-xl transition-colors">
                        <i class="ph-bold ph-trash text-xl"></i>
                    </button>
                </div>
            </div>
        </template>
    </div>

    <div x-show="showDeleteModal" ...> </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

@php
$mappedBanners = $banners->map(function($b) {
return [
'id' => $b->id,
'url' => asset('storage/' . $b->image_path),
'title' => $b->title,
'subtitle' => $b->subtitle
];
})->values()->all();
@endphp

<script>
    function bannerManager() {
        return {
            // 2. Tinggal panggil variabel yang sudah bersih di sini
            banners: @json($mappedBanners)
            , isUploading: false
            , progress: 0
            , showDeleteModal: false
            , bannerToDelete: null,

            init() {
                Sortable.create(this.$refs.sortableContainer, {
                    handle: '.drag-handle'
                    , animation: 200
                    , onEnd: () => this.updateOrder()
                });
            },

            handleUpload(e) {
                let files = e.target.files;
                if (!files.length) return;

                let fd = new FormData();
                for (let f of files) fd.append('banners[]', f);

                this.isUploading = true;
                let xhr = new XMLHttpRequest();
                xhr.open('POST', '{{ route('main-banners.upload') }}');
                xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');

                xhr.upload.onprogress = (e) => this.progress = Math.round((e.loaded / e.total) * 100);
                xhr.onload = () => {
                    let res = JSON.parse(xhr.responseText);
                    this.banners = [...this.banners, ...res.banners];
                    this.isUploading = false;
                    e.target.value = '';
                };
                xhr.send(fd);
            },

            saveData(banner) {
                fetch(`/main-banners/${banner.id}/update`, {
                    method: 'PATCH'
                    , headers: {
                        'Content-Type': 'application/json'
                        , 'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                    , body: JSON.stringify({
                        title: banner.title
                        , subtitle: banner.subtitle
                    })
                });
            },

            updateOrder() {
                let order = Array.from(this.$refs.sortableContainer.children).map((el, idx) => ({
                    id: el.dataset.id
                    , position: idx + 1
                }));
                fetch('{{ route('main-banners.reorder') }}', {
                        method: 'POST'
                        , headers: {
                            'Content-Type': 'application/json'
                            , 'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                        , body: JSON.stringify({
                            order
                        })
                    });
            }
        }
    }

</script>
@endsection
