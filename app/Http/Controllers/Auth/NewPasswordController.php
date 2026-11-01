<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    public function create(Request $request): View
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();

                // Menerima tautan reset di email membuktikan email ini milik user
                if (!$user->hasVerifiedEmail()) {
                    $user->markEmailAsVerified();
                }

                event(new PasswordReset($user));
            }
        );

        $pesan = [
            Password::PASSWORD_RESET => 'Password berhasil diubah. Silakan login dengan password baru.',
            Password::INVALID_TOKEN => 'Tautan reset sudah tidak berlaku. Silakan minta tautan baru.',
            Password::INVALID_USER => 'Email tidak cocok dengan permintaan reset.',
            Password::RESET_THROTTLED => 'Terlalu sering mencoba. Tunggu beberapa saat lalu coba lagi.',
        ];

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', $pesan[$status]);
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $pesan[$status] ?? 'Gagal mengubah password.']);
    }
}