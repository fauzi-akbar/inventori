<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordResetController extends Controller
{
    public function sendResetLinkEmail(Request $request)
    {
        // Validasi email
        $request->validate([
            'email' => 'required|email|exists:user,email',
        ]);
    
        // Ambil email dari request
        $email = $request->input('email');
    
        // Pastikan email ada dan tidak null
        if (!$email) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }
    
        // Coba kirim reset link
        $status = Password::sendResetLink(['email' => $email]);
    
        // Periksa status pengiriman reset link
        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', 'Tautan reset telah dikirim ke email Anda.');
        } else {
            return back()->withErrors(['email' => 'Gagal mengirim tautan reset.']);
        }
    }
    
    public function showResetForm($token)
    {
    return view('auth.passwords.reset', ['token' => $token]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:user,email',
            'password' => 'required|min:8|confirmed',
            'token' => 'required',
        ]);
        $email = $request->input('email');
        Log::info('Email yang diterima:', ['email' => $email]);
        if (!$email) {
            return back()->withErrors(['email' => 'Email is required.']);
        }

        $status = Password::sendResetLink(['email' => $email]);
        
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => bcrypt($password),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('backend.login')->with('success', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

}

