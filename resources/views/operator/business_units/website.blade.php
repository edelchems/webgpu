@extends('layouts.app')

@section('header', 'Kelola Website: ' . $unit->name)
@section('subheader', 'Atur tampilan publik untuk halaman profil unit usaha Anda.')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="p-8" x-data="{
                banners: {{ $unit->banners->map(function($b) { return ['id' => $b->id, 'url' => asset('storage/'.$b->image_path)]; })->toJson() }},
                isUploading: false,
                progress: 0,
                errorMessage: '',
                
                // Variabel untuk mengontrol Modal
                showDeleteModal: false,
                bannerToDelete: null,
                
                // 1. Fungsi saat tombol tong sampah diklik (Membuka Modal)
                confirmDelete(id) {
                    this.bannerToDelete = id;
                    this.showDeleteModal = true;
                },

                // 2. Fungsi saat tombol 'Ya, Hapus' di dalam modal diklik (Proses AJAX)
                executeDelete() {
                    if(!this.bannerToDelete) return;

                    fetch(`/operator/business-units/banners/${this.bannerToDelete}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            // Hapus gambar dari layar
                            this.banners = this.banners.filter(b => b.id !== this.bannerToDelete);
                        } else {
                            this.errorMessage = data.message;
                        }
                        // Tutup modal dan reset ID
                        this.showDeleteModal = false;
                        this.bannerToDelete = null;
                    })
                    .catch(error => {
                        this.errorMessage = 'Terjadi kesalahan saat menghubungi server.';
                        this.showDeleteModal = false;
                        this.bannerToDelete = null;
                    });
                },
                
                // Fungsi Upload (Tetap sama seperti sebelumnya)
                uploadFiles(event) {
                    let files = event.target.files;
                    if(files.length === 0) return;

                    let formData = new FormData();
                    for(let i=0; i<files.length; i++) {
                        formData.append('banners[]', files[i]);
                    }

                    this.isUploading = true;
                    this.progress = 0;
                    this.errorMessage = '';

                    let xhr = new XMLHttpRequest();
                    xhr.open('POST', '{{ route('operator.business-units.upload-banner-ajax', $unit->id) }}', true);
                    xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
                    xhr.setRequestHeader('Accept', 'application/json');

                    xhr.upload.onprogress = (e) => {
                        if (e.lengthComputable) {
                            this.progress = Math.round((e.loaded / e.total) * 100);
                        }
                    };

                    xhr.onload = () => {
                        this.isUploading = false;
                        this.progress = 0;
                        event.target.value = ''; 
                        
                        if (xhr.status >= 200 && xhr.status < 300) {
                            let response = JSON.parse(xhr.responseText);
                            if(response.success) {
                                this.banners = [...this.banners, ...response.banners];
                            }
                        } else if (xhr.status === 422) {
                            let response = JSON.parse(xhr.responseText);
                            this.errorMessage = Object.values(response.errors)[0][0] 
                                                .replace('The banners.0 field must not be greater than', 'Ukuran gambar melebihi batas')
                                                .replace('kilobytes', 'KB.'); 
                        } else {
                            this.errorMessage = 'Terjadi kesalahan pada server.';
                        }
                    };

                    xhr.onerror = () => {
                        this.isUploading = false;
                        this.progress = 0;
                        this.errorMessage = 'Koneksi terputus. Gagal mengunggah.';
                    };

                    xhr.send(formData);
                }
            }">

        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-slate-800 flex items-center">
                <i class="ph-fill ph-images mr-2 text-indigo-500 text-xl"></i> Gambar Slider Header
            </h3>
            <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-lg">Resolusi disarankan 1920x1080</span>
        </div>

        <div x-show="errorMessage !== ''" x-transition class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl flex items-start">
            <i class="ph-fill ph-warning-circle text-red-500 text-xl mr-3 mt-0.5"></i>
            <div>
                <h4 class="text-sm font-bold text-red-800">Perhatian</h4>
                <p class="text-xs text-red-600 mt-1" x-text="errorMessage"></p>
            </div>
            <button type="button" @click="errorMessage = ''" class="ml-auto text-red-400 hover:text-red-600"><i class="ph ph-x"></i></button>
        </div>

        <template x-if="banners.length > 0">
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
                <template x-for="banner in banners" :key="banner.id">
                    <div class="relative group rounded-xl overflow-hidden border border-slate-200 aspect-video shadow-sm bg-slate-50" x-transition>
                        <img :src="banner.url" class="w-full h-full object-cover">

                        <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-[2px]">
                            <button type="button" @click="confirmDelete(banner.id)" class="w-10 h-10 bg-white text-red-500 rounded-full flex items-center justify-center hover:bg-red-50 hover:scale-110 transition-transform shadow-lg">
                                <i class="ph-bold ph-trash text-lg"></i>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        <div class="w-full">
            <label x-show="!isUploading" class="flex flex-col items-center justify-center w-full h-32 border-2 border-slate-300 border-dashed rounded-2xl cursor-pointer bg-slate-50 hover:bg-indigo-50 hover:border-indigo-300 transition-all">
                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                    <i class="ph ph-upload-simple text-3xl text-slate-400 mb-2"></i>
                    <p class="mb-2 text-sm text-slate-500"><span class="font-bold text-indigo-600">Pilih gambar</span> untuk langsung diunggah</p>
                    <p class="text-xs text-slate-400">Pilih banyak file sekaligus (Maks. 2MB/file)</p>
                </div>
                <input type="file" multiple class="hidden" accept="image/*" @change="uploadFiles" />
            </label>

            <div x-show="isUploading" class="flex flex-col justify-center w-full h-32 border border-indigo-100 rounded-2xl bg-indigo-50 p-6">
                <div class="flex justify-between text-sm font-bold text-indigo-700 mb-2">
                    <span>Mengunggah Gambar...</span>
                    <span x-text="progress + '%'"></span>
                </div>
                <div class="w-full bg-indigo-100 rounded-full h-3 overflow-hidden">
                    <div class="bg-indigo-600 h-3 rounded-full transition-all duration-300 ease-out" :style="'width: ' + progress + '%'"></div>
                </div>
            </div>
        </div>

        <div x-show="showDeleteModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">

            <div x-show="showDeleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"></div>

            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="showDeleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">

                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class="ph-bold ph-warning text-red-600 text-xl"></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-slate-900" id="modal-title">Hapus Gambar Slider</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-slate-500">Apakah Anda yakin ingin menghapus gambar ini? Tindakan ini tidak dapat dibatalkan dan gambar akan dihapus dari server secara permanen.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-slate-100">
                        <button type="button" @click="executeDelete()" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors">
                            Ya, Hapus Gambar
                        </button>
                        <button type="button" @click="showDeleteModal = false; bannerToDelete = null" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-4 py-2 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-colors">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 text-green-700 p-4 rounded-2xl flex items-center border border-green-200">
        <i class="ph-fill ph-check-circle text-2xl mr-3"></i>
        <span class="font-bold">{{ session('success') }}</span>
    </div>
    @endif

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <form action="{{ route('operator.business-units.update-website', $unit->id) }}" method="POST" enctype="multipart/form-data" class="divide-y divide-slate-100">
            @csrf @method('PUT')

            <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8" x-data="{ logoPreview: '{{ $unit->logo_path ? asset('storage/'.$unit->logo_path) : '' }}' }">
                <div>
                    <h3 class="text-lg font-bold text-slate-800 flex items-center mb-4">
                        <i class="ph-fill ph-image-square mr-2 text-indigo-500 text-xl"></i> Thumbnail Toko (Logo)
                    </h3>
                    <div class="flex items-center gap-6">
                        <div class="relative w-24 h-24 rounded-full border-2 border-dashed overflow-hidden flex items-center justify-center cursor-pointer bg-slate-50 transition-colors" 
                             :class="logoPreview ? 'border-transparent' : 'border-slate-300 hover:border-indigo-400 hover:bg-indigo-50'"
                             @click="$refs.logoInput.click()">
                            <template x-if="logoPreview">
                                <img :src="logoPreview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!logoPreview">
                                <i class="ph-bold ph-camera text-2xl text-slate-400"></i>
                            </template>
                            <div class="absolute inset-0 bg-black/40 opacity-0 hover:opacity-100 transition-opacity flex items-center justify-center">
                                <i class="ph-fill ph-pencil-simple text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="logo" x-ref="logoInput" class="hidden" accept="image/*" @change="
                                const file = $event.target.files[0];
                                if (file) {
                                    if(file.size > 2 * 1024 * 1024) {
                                        alert('Ukuran maksimal logo 2MB!');
                                        $event.target.value = '';
                                    } else {
                                        logoPreview = URL.createObjectURL(file);
                                    }
                                }
                            ">
                            <p class="text-sm text-slate-500 mb-1">Pilih foto persegi untuk dijadikan foto profil toko Anda.</p>
                            <p class="text-xs font-bold text-slate-400">Format: JPG, PNG. Maks: 2MB.</p>
                            @error('logo') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-slate-800 flex items-center mb-4">
                        <i class="ph-fill ph-youtube-logo mr-2 text-red-500 text-xl"></i> URL Video Profil
                    </h3>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Tautan YouTube</label>
                    <div class="relative">
                        <i class="ph-bold ph-link absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="url" name="youtube_url" value="{{ old('youtube_url', $unit->youtube_url) }}" placeholder="https://www.youtube.com/watch?v=..." class="w-full pl-11 pr-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm transition-all font-medium">
                    </div>
                    <p class="text-xs text-slate-500 mt-2">Masukkan link video profil atau promosi unit usaha dari YouTube.</p>
                    @error('youtube_url') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="p-8">
                <h3 class="text-lg font-bold text-slate-800 flex items-center mb-4">
                    <i class="ph-fill ph-article mr-2 text-indigo-500 text-xl"></i> Profil Singkat
                </h3>

                <input type="hidden" name="about_text" id="about_text-input" value="{{ old('about_text', $unit->about_text) }}">
                <div id="editor-container">{!! old('about_text', $unit->about_text) !!}</div>

                @error('about_text') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="p-8" x-data="{ 
                // Tambahkan ID unik '_id' ke setiap item agar Alpine.js bisa melacak perubahannya
                faqs: {{ $unit->faqs ? json_encode($unit->faqs) : '[]' }}.map(faq => ({...faq, _id: Math.random().toString(36).substring(7)})).length 
                      ? {{ $unit->faqs ? json_encode($unit->faqs) : '[]' }}.map(faq => ({...faq, _id: Math.random().toString(36).substring(7)})) 
                      : [{ question: '', answer: '', _id: Math.random().toString(36).substring(7) }],
                
                addFaq() {
                    this.faqs.push({ question: '', answer: '', _id: Math.random().toString(36).substring(7) });
                },
                
                removeFaq(index) {
                    this.faqs.splice(index, 1);
                },

                initSortable() {
                    Sortable.create(this.$refs.faqList, {
                        handle: '.drag-handle', // Hanya bisa ditarik jika mengklik ikon handle
                        animation: 150,
                        ghostClass: 'opacity-50', // Efek transparan pada item yang sedang ditarik
                        onEnd: (evt) => {
                            // Sinkronisasi urutan visual dengan data array Alpine.js
                            const item = this.faqs.splice(evt.oldIndex, 1)[0];
                            this.faqs.splice(evt.newIndex, 0, item);
                        }
                    });
                }
            }" x-init="initSortable()">

                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center">
                        <i class="ph-fill ph-chats-circle mr-2 text-indigo-500 text-xl"></i> Pertanyaan Umum (FAQ)
                    </h3>
                    <button type="button" @click="addFaq()" class="text-sm font-bold text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-lg hover:bg-indigo-100 transition-colors">
                        + Tambah FAQ
                    </button>
                </div>

                <div x-ref="faqList" class="space-y-4">
                    <template x-for="(faq, index) in faqs" :key="faq._id">
                        <div class="p-4 border border-slate-200 rounded-2xl bg-slate-50 relative group flex items-start">

                            <div class="drag-handle mr-3 mt-1 cursor-move text-slate-400 hover:text-indigo-500 px-1">
                                <i class="ph-bold ph-dots-six-vertical text-2xl"></i>
                            </div>

                            <div class="flex-1">
                                <button type="button" @click="removeFaq(index)" class="absolute top-4 right-4 text-slate-400 hover:text-red-500 transition-colors">
                                    <i class="ph-bold ph-trash text-lg"></i>
                                </button>

                                <div class="mb-3 pr-8">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Pertanyaan</label>
                                    <input type="text" x-model="faq.question" name="faq_questions[]" required class="w-full p-2 bg-white border border-slate-200 rounded-xl outline-none focus:border-indigo-500" placeholder="Contoh: Apakah produk tersedia untuk dikirim keluar kota?">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Jawaban</label>
                                    <textarea x-model="faq.answer" name="faq_answers[]" rows="2" required class="w-full p-2 bg-white border border-slate-200 rounded-xl outline-none focus:border-indigo-500" placeholder="Tulis jawaban di sini..."></textarea>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="p-8 bg-slate-50 border-t border-slate-100 flex items-center justify-end">
                <a href="{{ route('operator.dashboard') }}" class="px-6 py-3 text-slate-600 font-bold hover:text-slate-800 mr-4">Kembali</a>
                <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transform hover:-translate-y-0.5 transition-all flex items-center">
                    <i class="ph ph-floppy-disk mr-2 text-xl"></i>
                    Simpan Konfigurasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
@section('scripts')
<style>
    [x-cloak] {
        display: none !important;
    }
    
    /* Custom Quill Tailwind Styling */
    .ql-toolbar.ql-snow {
        border-top-left-radius: 0.75rem;
        border-top-right-radius: 0.75rem;
        border-color: #f1f5f9;
        background-color: white;
        font-family: inherit;
    }
    .ql-container.ql-snow {
        border-bottom-left-radius: 0.75rem;
        border-bottom-right-radius: 0.75rem;
        border-color: #f1f5f9;
        background-color: #f8fafc;
        font-family: inherit;
        font-size: 1rem;
        font-weight: 500;
        color: #1e293b;
    }
    .ql-editor {
        min-height: 200px;
    }
    .ql-editor.ql-blank::before {
        color: #94a3b8;
        font-style: normal;
    }
    /* Add focus ring */
    .ql-container.ql-snow.ql-focused {
        border-color: #6366f1;
        box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
    }
</style>

<!-- Include Quill stylesheet -->
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<!-- Include Quill library -->
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var quill = new Quill('#editor-container', {
            theme: 'snow',
            placeholder: 'Ceritakan sejarah, visi, dan layanan dari unit usaha ini secara rinci...',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline', 'strike'],
                    ['blockquote', 'code-block'],
                    [{ 'header': 1 }, { 'header': 2 }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'indent': '-1'}, { 'indent': '+1' }],
                    [{ 'size': ['small', false, 'large', 'huge'] }],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'align': [] }],
                    ['clean']
                ]
            }
        });

        // Toggle focus class for tailwind styling
        const container = document.querySelector('.ql-container');
        quill.on('selection-change', function(range) {
            if (range) {
                container.classList.add('ql-focused');
            } else {
                container.classList.remove('ql-focused');
            }
        });

        // Sync to hidden input
        var form = document.querySelector('#editor-container').closest('form');
        var aboutTextInput = document.querySelector('#about_text-input');
        
        if(form && aboutTextInput) {
            form.addEventListener('submit', function() {
                aboutTextInput.value = quill.root.innerHTML;
            });
        }
    });
</script>
@endsection
