<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GoogleController extends Controller
{
    // Mengarahkan user ke halaman login Google
    public function redirectToGoogle()
    {
        // Simpan halaman sebelumnya (misal halaman detail produk) agar setelah login kembali ke sana
        if (!session()->has('url.intended')) {
            session()->put('url.intended', url()->previous());
        }

        return Socialite::driver('google')->stateless()->redirect();
    }

    // Menangani kembalian (callback) dari Google
    public function handleGoogleCallback()
    {
                
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Cek apakah user sudah ada di database berdasarkan google_id
            $user = User::where('google_id', $googleUser->id)->first();

            if ($user) {
                // Jika user sudah ada, langsung login
                Auth::login($user);
            } else {
                // Jika belum ada, buat user baru
                $newUser = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'password' => null // Karena login via google
                ]);

                Auth::login($newUser);
            }

            // Arahkan ke halaman sebelumnya (intended) atau ke beranda jika tidak ada
            return redirect()->intended('/');
        } catch (\Exception $e) {
            // Jika error (misal user batal login), kembalikan ke halaman awal
            //return redirect('/')->with('error', 'Gagal login dengan Google.');
        }
    }
}
