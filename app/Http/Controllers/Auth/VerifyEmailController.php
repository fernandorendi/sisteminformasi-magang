<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if (!$request->user()->hasVerifiedEmail() && $request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        if (session()->has('pending_application')) {
            return redirect()->route('mahasiswa.pengajuan.create')
                ->with('success', 'Email berhasil diverifikasi. Lanjutkan pengajuan magang Anda.');
        }

        return redirect()->route('dashboard')
            ->with('success', 'Email berhasil diverifikasi.');
    }
}