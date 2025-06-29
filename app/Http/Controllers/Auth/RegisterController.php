<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman registrasi.
     */
    public function showRegistrationForm()
    {
        return view('auth.register'); // Pastikan file Blade ada di resources/views/auth/register.blade.php
    }

    /**
     * Meng-handle proses registrasi.
     */
    
    public function register(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:user',
            'password' => 'required|confirmed|min:6',
            'hp' => 'nullable|numeric',
        ]);
     
        // Menyimpan data pengguna
        $user = User::create([
            'nama' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Hash password
            'role' => '2', // Default sebagai Customer
            'status' => 1, // Aktif
            'hp' => $request->hp,
            'foto' => 'img-default.jpg', // Foto default jika tidak diunggah
        ]);
        return redirect()->route('backend.login')->with('success', 'Registrasi berhasil Silahkan login');
    }    
}