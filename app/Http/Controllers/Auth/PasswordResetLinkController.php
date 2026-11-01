<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink($request->only('email'));

        $pesan = [
            Password::RESET_LINK_SENT => 'Tautan reset password sudah dikirim ke email Anda. Periksa kotak masuk atau folder spam.',
            Password::INVALID_USER => 'Email tersebut tidak terdaftar di sistem.',
            Password::RESET_THROTTLED => 'Terlalu sering meminta tautan. Tunggu beberapa saat lalu coba lagi.',
        ];

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', $pesan[$status]);
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $pesan[$status] ?? 'Gagal mengirim tautan reset password.']);
    }
}