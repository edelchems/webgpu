@extends('layouts.public')

@section('content')
    <div class="max-w-6xl mx-auto px-6 py-8" x-data="{ tab: localStorage.getItem('activeProfileTab') || 'profile' }" x-init="$watch('tab', value => localStorage.setItem('activeProfileTab', value))">

        <div
            class="bg-white rounded-[2rem] border border-slate-100 p-8 mb-8 text-slate-800 relative overflow-hidden shadow-sm">
            <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-500/10 rounded-full -mr-20 -mt-20 blur-3xl"></div>

            <div class="relative flex flex-col md:flex-row items-center gap-8">
                <div
                    class="w-32 h-32 rounded-3xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-4xl font-black text-white shadow-xl shadow-indigo-200 border-4 border-white">
                    {{ substr($user->name, 0, 1) }}
                </div>

                <div class="text-center md:text-left">
                    <h1 class="text-3xl font-black mb-2 text-slate-900">{{ $user->name }}</h1>
                    <p class="text-indigo-600 font-bold mb-4 capitalize">{{ $user->role ?? 'Pengguna' }}</p>

                    <div class="flex flex-wrap justify-center md:justify-start gap-4">
                        <div
                            class="px-4 py-2 bg-slate-50 rounded-xl border border-slate-100 flex items-center gap-2 text-slate-600">
                            <i class="ph-bold ph-envelope"></i>
                            <span class="text-sm font-medium">{{ $user->email }}</span>
                        </div>
                        <div
                            class="px-4 py-2 bg-slate-50 rounded-xl border border-slate-100 flex items-center gap-2 text-slate-600">
                            <i class="ph-bold ph-whatsapp-logo"></i>
                            <span class="text-sm font-medium">{{ $user->phone ?? 'Belum diatur' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="flex items-center space-x-1 overflow-x-auto scrollbar-hide mb-8 p-1.5 bg-white rounded-2xl border border-slate-100 shadow-sm">
            <button @click="tab = 'profile'"
                :class="tab === 'profile' ? 'bg-slate-900 text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'"
                class="px-6 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap">
                My Profile
            </button>
            <button @click="tab = 'address'"
                :class="tab === 'address' ? 'bg-slate-900 text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'"
                class="px-6 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap">
                Alamat
            </button>
            <button @click="tab = 'edit'"
                :class="tab === 'edit' ? 'bg-slate-900 text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'"
                class="px-6 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap">
                Ubah Profil
            </button>
            <button @click="tab = 'password'"
                :class="tab === 'password' ? 'bg-slate-900 text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'"
                class="px-6 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap">
                Ganti Password
            </button>
            <button @click="tab = 'notification'"
                :class="tab === 'notification' ? 'bg-slate-900 text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'"
                class="px-6 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap">
                Notifikasi
            </button>
        </div>

        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition.duration.300ms x-init="setTimeout(() => show = false, 4000)" x-cloak
                class="mb-6 flex items-center justify-between bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl shadow-sm">
                <div class="flex items-center gap-3">
                    <i class="ph-fill ph-check-circle text-2xl text-emerald-500"></i>
                    <span class="text-sm font-bold">{{ session('success') }}</span>
                </div>
                <button @click="show = false"
                    class="text-emerald-500 hover:text-emerald-700 transition-colors p-1 rounded-md hover:bg-emerald-100">
                    <i class="ph-bold ph-x text-lg"></i>
                </button>
            </div>
        @endif

        <div class="transition-all duration-300">

            <div x-show="tab === 'profile'" x-cloak x-transition>
                <div class="bg-white rounded-[2rem] border border-slate-100 p-8 shadow-sm">
                    <h2 class="text-xl font-black mb-6">Ringkasan Profil</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <p class="text-slate-400 text-xs font-bold uppercase mb-1">Nama Lengkap</p>
                            <p class="text-slate-800 font-bold">{{ $user->name }}</p>
                        </div>
                        <div>
                            <p class="text-slate-400 text-xs font-bold uppercase mb-1">Email</p>
                            <p class="text-slate-800 font-bold">{{ $user->email }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="tab === 'edit'" x-cloak x-transition>
                <form action="{{ route('settings.profile.update') }}" method="POST"
                    class="bg-white rounded-[2rem] border border-slate-100 p-8 shadow-sm">
                    @csrf
                    @method('PATCH')

                    <h2 class="text-xl font-black text-slate-800 mb-6">Perbarui Informasi Profil</h2>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap <span
                                        class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="ph-bold ph-user text-slate-400 text-lg"></i>
                                    </div>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                        class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none font-bold text-slate-800 transition-all">
                                </div>
                                @error('name')
                                    <p class="text-red-500 text-xs font-bold mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Alamat Email <span
                                        class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="ph-bold ph-envelope-simple text-slate-400 text-lg"></i>
                                    </div>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                        class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none font-bold text-slate-800 transition-all">
                                </div>
                                @error('email')
                                    <p class="text-red-500 text-xs font-bold mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <div class="flex justify-end pt-6 mt-6 border-t border-slate-100">
                            <button type="submit"
                                class="px-8 py-3.5 bg-slate-900 text-white font-bold rounded-xl shadow-lg shadow-slate-200 hover:bg-indigo-600 hover:shadow-indigo-200 transition-all transform hover:-translate-y-0.5 flex items-center">
                                <i class="ph-bold ph-floppy-disk text-lg mr-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div x-show="tab === 'password'" x-cloak x-transition>
                <form action="{{ route('settings.password.update') }}" method="POST"
                    class="bg-white rounded-[2rem] border border-slate-100 p-8 shadow-sm">
                    @csrf
                    @method('PATCH')

                    <h2 class="text-xl font-black text-slate-800 mb-6">
                        {{ Auth::user()->password ? 'Ganti Password' : 'Buat Password' }}
                    </h2>

                    <div class="space-y-6">

                        @if (Auth::user()->password)
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Password Saat Ini</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="ph-bold ph-lock-key text-slate-400 text-lg"></i>
                                    </div>
                                    <input type="password" name="current_password" required
                                        class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none font-bold text-slate-800 transition-all">
                                </div>
                                @error('current_password')
                                    <p class="text-red-500 text-xs font-bold mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Password Baru</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="ph-bold ph-lock-key text-slate-400 text-lg"></i>
                                </div>
                                <input type="password" name="password" required
                                    class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none font-bold text-slate-800 transition-all">
                            </div>
                            @error('password')
                                <p class="text-red-500 text-xs font-bold mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Konfirmasi Password Baru</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="ph-bold ph-lock-key text-slate-400 text-lg"></i>
                                </div>
                                <input type="password" name="password_confirmation" required
                                    class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none font-bold text-slate-800 transition-all">
                            </div>
                        </div>

                        <div class="flex justify-end pt-6 mt-6 border-t border-slate-100">
                            <button type="submit"
                                class="px-8 py-3.5 bg-slate-900 text-white font-bold rounded-xl shadow-lg shadow-slate-200 hover:bg-indigo-600 hover:shadow-indigo-200 transition-all transform hover:-translate-y-0.5 flex items-center">
                                <i class="ph-bold ph-floppy-disk text-lg mr-2"></i>
                                {{ Auth::user()->password ? 'Update Password' : 'Simpan Password' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div x-show="tab === 'address'" x-cloak x-data="addressManager()" x-transition>
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-black text-slate-800">Daftar Alamat</h2>
                    <button @click="openModal()"
                        class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl font-bold text-sm shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all flex items-center gap-2">
                        <i class="ph-bold ph-plus"></i> Tambah Alamat
                    </button>
                </div>

                <div class="grid grid-cols-1 gap-4">
                    @forelse($user->addresses->sortByDesc('is_primary') as $addr)
                        <div
                            class="p-6 rounded-2xl border-2 transition-all {{ $addr->is_primary ? 'border-indigo-500 bg-indigo-50/30' : 'border-slate-100 bg-white' }}">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="px-3 py-1 bg-slate-900 text-white text-[10px] font-black uppercase rounded-lg">{{ $addr->label }}</span>
                                    @if ($addr->is_primary)
                                        <span class="text-indigo-600 font-bold text-xs flex items-center gap-1">
                                            <i class="ph-fill ph-check-circle"></i> Utama
                                        </span>
                                    @endif
                                </div>
                                <div class="flex gap-2">
                                    <button @click='openModal(@json($addr))'
                                        class="text-slate-400 hover:text-indigo-600 transition-colors">
                                        <i class="ph-bold ph-pencil-simple text-lg"></i>
                                    </button>
                                    @if (!$addr->is_primary)
                                        <button type="button" @click="openDeleteModal({{ $addr->id }})"
                                            class="text-slate-400 hover:text-red-500 transition-colors"><i
                                                class="ph-bold ph-trash text-lg"></i></button>
                                    @endif
                                </div>
                            </div>

                            <h3 class="font-black text-slate-800 mb-1">{{ $addr->receiver_name }}</h3>
                            <p class="text-sm text-slate-500 mb-1">{{ $addr->phone_number }}</p>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $addr->full_address }},
                                {{ $addr->district }}, {{ $addr->city }}, {{ $addr->postal_code }}</p>

                            @if (!$addr->is_primary)
                                <form action="{{ route('addresses.set-primary', $addr->id) }}" method="POST"
                                    class="mt-2 pt-4 border-t border-slate-100">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="px-3 py-1 text-xs font-normal text-indigo-600 bg-transparent border border-indigo-200 rounded-full hover:border-indigo-600 hover:bg-indigo-50 transition-all">Set
                                        sebagai Alamat Utama</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <div class="py-12 text-center bg-slate-50 rounded-[2rem] border-2 border-dashed border-slate-200">
                            <i class="ph-bold ph-map-pin text-4xl text-slate-300 mb-3"></i>
                            <p class="text-slate-500 font-medium">Belum ada alamat tersimpan.</p>
                        </div>
                    @endforelse
                </div>

                <div x-show="isModalOpen" class="fixed inset-0 z-[99] flex items-center justify-center px-4" x-cloak>
                    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="closeModal()"></div>
                    <form :action="isEdit ? `/addresses/${form.id}` : '{{ route('addresses.store') }}'" method="POST"
                        class="relative w-full max-w-lg bg-white rounded-[2.5rem] p-8 shadow-2xl transition-all">
                        @csrf
                        <template x-if="isEdit">@method('PUT')</template>

                        <h2 class="text-2xl font-black text-slate-800 mb-6"
                            x-text="isEdit ? 'Edit Alamat' : 'Tambah Alamat Baru'"></h2>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase mb-2">Label Alamat</label>
                                <input type="text" name="label" x-model="form.label" placeholder="Rumah / Kantor"
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 font-bold"
                                    required>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-black text-slate-400 uppercase mb-2">Nama
                                        Penerima</label>
                                    <input type="text" name="receiver_name" x-model="form.receiver_name"
                                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 font-bold"
                                        required>
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-400 uppercase mb-2">No.
                                        WhatsApp</label>
                                    <input type="text" name="phone_number" x-model="form.phone_number"
                                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 font-bold"
                                        required>
                                </div>
                            </div>


                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase mb-2">Alamat
                                    Lengkap</label>
                                <textarea name="full_address" x-model="form.full_address" rows="3"
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 font-bold"
                                    required></textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <input type="text" name="city" x-model="form.city" placeholder="Kota/Kabupaten"
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-bold"
                                    required>

                                <input type="text" name="district" x-model="form.district" placeholder="Kecamatan"
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-bold"
                                    required>

                                <input type="text" name="postal_code" x-model="form.postal_code"
                                    placeholder="Kode Pos"
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-bold"
                                    required>
                            </div>
                        </div>

                        <div class="flex gap-3 mt-8">
                            <button type="button" @click="closeModal()"
                                class="flex-1 px-6 py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-50 transition-colors">Batal</button>
                            <button type="submit"
                                class="flex-1 px-6 py-4 bg-slate-900 text-white rounded-2xl font-bold shadow-lg hover:bg-indigo-600 transition-all">Simpan</button>
                        </div>
                    </form>
                </div>

                <div x-show="isDeleteModalOpen" class="fixed inset-0 z-[99] flex items-center justify-center px-4"
                    x-cloak>
                    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="closeDeleteModal()"></div>
                    <div
                        class="relative w-full max-w-sm bg-white rounded-[2rem] p-8 shadow-2xl text-center transition-all">
                        <div
                            class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center text-3xl mx-auto mb-4 border-4 border-red-100">
                            <i class="ph-bold ph-trash"></i>
                        </div>
                        <h3 class="text-xl font-black text-slate-800 mb-2">Hapus Alamat?</h3>
                        <p class="text-slate-500 mb-6 text-sm leading-relaxed">Alamat yang dihapus tidak dapat dikembalikan
                            lagi. Anda yakin ingin melanjutkan?</p>
                        <form :action="`/addresses/${deleteId}`" method="POST" class="flex gap-3">
                            @csrf @method('DELETE')
                            <button type="button" @click="closeDeleteModal()"
                                class="flex-1 px-4 py-3 rounded-xl font-bold text-slate-500 hover:bg-slate-50 transition-colors">Batal</button>
                            <button type="submit"
                                class="flex-1 px-4 py-3 bg-red-500 text-white rounded-xl font-bold shadow-lg shadow-red-200 hover:bg-red-600 transition-all">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
            <div x-show="tab === 'notification'" x-cloak class="p-20 text-center">Pengaturan Notifikasi segera hadir.
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function addressManager() {
            return {
                isModalOpen: false,
                isDeleteModalOpen: false,
                deleteId: null,
                isEdit: false,
                form: {
                    id: '',
                    label: '',
                    receiver_name: '',
                    phone_number: '',
                    full_address: '',
                    city: '',
                    postal_code: '',
                    district: ''
                },

                openModal(data = null) {
                    if (data) {
                        this.isEdit = true;
                        this.form = {
                            ...data
                        };
                    } else {
                        this.isEdit = false;
                        this.form = {
                            id: '',
                            label: '',
                            receiver_name: '',
                            phone_number: '',
                            full_address: '',
                            city: '',
                            postal_code: '',
                            district: ''
                        };
                    }
                    this.isModalOpen = true;
                },
                closeModal() {
                    this.isModalOpen = false;
                },
                openDeleteModal(id) {
                    this.deleteId = id;
                    this.isDeleteModalOpen = true;
                },
                closeDeleteModal() {
                    this.isDeleteModalOpen = false;
                    this.deleteId = null;
                }
            }
        }
    </script>
@endsection
