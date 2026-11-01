@extends('layouts.guest')

@section('title', 'Verifikasi Email SIMM')

@section('content')
<h1 class="mb-2 text-2xl font-semibold text-gray-800">Verifikasi Email Anda</h1>
<p class="mb-6 text-sm text-gray-500">
    Kami sudah mengirim tautan verifikasi ke
    <strong class="text-gray-700">{{ auth()->user()->email }}</strong>.
    Klik tautan tersebut untuk mengaktifkan akun Anda. Jika belum menemukannya, periksa folder spam.
</p>

@if (session('info'))
    <div class="mb-4 rounded-lg bg-blue-50 px-4 py-3 text-sm text-blue-700">{{ session('info') }}</div>
@endif

@if (session('status') == 'verification-link-sent')
    <div class="alert-success mb-4">Tautan verifikasi baru sudah dikirim ke email Anda.</div>
@endif

<form method="POST" action="{{ route('verification.send') }}">
    @csrf
    <button type="submit" class="auth-submit">Kirim Ulang Tautan Verifikasi</button>
</form>

<form method="POST" action="{{ route('logout') }}" class="mt-5 text-center">
    @csrf
    <button type="submit" class="text-sm text-gray-500 hover:text-gray-700 hover:underline">Keluar</button>
</form>
@endsection