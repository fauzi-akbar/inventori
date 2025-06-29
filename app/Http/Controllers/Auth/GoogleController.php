<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
    $googleUser = Socialite::driver('google')->stateless()->user();

    // Cek atau buat user
    $user = User::firstOrCreate(
        ['email' => $googleUser->getEmail()],
        [
            'nama' => $googleUser->getName(),
            'hp' => '', // default
            'password' => bcrypt('defaultpassword'), // atau random
            'role' => '2', // role customer
            'status' => 1,  
        ]
    );

    // Jika baru dibuat, buat juga customer
    if (!\App\Models\Customer::where('user_id', $user->id)->exists()) {
        \App\Models\Customer::create([
            'user_id' => $user->id,
            // Tambahan kolom lain jika perlu, seperti alamat, kota, dsb
        ]);
    }

    Auth::login($user);
    return redirect()->route('backend.beranda')->with('success', 'Login Berhasil.');
    }
}
