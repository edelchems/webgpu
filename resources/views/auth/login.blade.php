@extends('layouts.public')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-slate-50">
    <div class="max-w-md w-full bg-white rounded-[2rem] shadow-xl border border-slate-100 p-8 sm:p-10">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-inner">
                <i class="ph-fill ph-user-circle text-4xl"></i>
            </div>
            <h2 class="text-2xl font-black text-slate-900">Selamat Datang Kembali</h2>
            <p class="text-sm text-slate-500 mt-2">Masuk untuk melanjutkan ke sistem GPU FTK Undiksha</p>
        </div>

        <div class="space-y-3">
            <a href="{{ route('google.login') }}" class="w-full flex items-center justify-center px-4 py-3 border border-slate-200 rounded-xl bg-white hover:bg-slate-50 transition-colors shadow-sm text-slate-700 font-bold text-sm">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5 mr-3" alt="Google">
                Lanjutkan dengan Google
            </a>

            <a href="/login/facebook" class="w-full flex items-center justify-center px-4 py-3 border border-transparent rounded-xl bg-[#1877F2] hover:bg-[#166FE5] transition-colors shadow-sm text-white font-bold text-sm">
                <img src="https://www.svgrepo.com/show/475647/facebook-color.svg" class="w-5 h-5 mr-3 filter brightness-0 invert" alt="Facebook">
                Lanjutkan dengan Facebook
            </a>
        </div>

        <div class="mt-8 flex items-center justify-between">
            <span class="border-b border-slate-200 w-1/5"></span>
            <span class="text-xs text-center text-slate-400 uppercase font-bold tracking-widest">Atau gunakan email</span>
            <span class="border-b border-slate-200 w-1/5"></span>
        </div>

        <!-- Form Login Khusus Halaman -->
        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Alamat Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="ph-bold ph-envelope-simple text-slate-400 text-lg"></i>
                    </div>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none font-medium text-slate-800 transition-all" placeholder="contoh@undiksha.ac.id">
                </div>
                @error('email')
                    <p class="text-red-500 text-xs font-bold mt-2">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="ph-bold ph-lock-key text-slate-400 text-lg"></i>
                    </div>
                    <input type="password" name="password" required class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none font-medium text-slate-800 transition-all" placeholder="••••••••">
                </div>
                @error('password')
                    <p class="text-red-500 text-xs font-bold mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between mt-2">
                <label class="flex items-center text-sm text-slate-600 cursor-pointer group">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 mr-2 w-4 h-4">
                    <span class="group-hover:text-indigo-600 transition-colors">Ingat saya</span>
                </label>
                <a href="#" class="text-sm font-bold text-indigo-600 hover:text-indigo-500">Lupa Password?</a>
            </div>

            <button type="submit" class="w-full py-4 bg-slate-900 hover:bg-indigo-600 text-white rounded-xl font-bold transition-all shadow-lg hover:shadow-indigo-200 transform hover:-translate-y-0.5 mt-4">
                Masuk Sekarang
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-sm text-slate-500">Belum punya akun? <a href="#" class="text-indigo-600 font-bold hover:underline">Daftar sekarang</a></p>
        </div>
    </div>
</div>
@endsection