<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'mahasiswa',
        ]);

        Mahasiswa::create([
            'user_id' => $user->id,
            'kampus_id' => null,
            'nim' => null,
            'prodi' => null,
        ]);

        event(new Registered($user));

        Auth::login($user);

        if (session()->has('pending_application')) {
            return redirect()->route('mahasiswa.pengajuan.create')
                ->with('info', 'Akun berhasil dibuat. Lengkapi profil Anda sebelum mengirim pengajuan.');
        }

        return redirect()->route('dashboard')
            ->with('info', 'Selamat datang! Lengkapi profil Anda terlebih dahulu untuk melanjutkan pendaftaran magang.');
    }
}