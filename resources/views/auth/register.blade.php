@extends('layouts.guest')

@section('title', 'Daftar SIMM')

@section('content')
<h1 class="mb-2 text-2xl font-semibold text-gray-800">Buat Akun</h1>
<p class="mb-6 text-sm text-gray-500">Isi data di bawah ini untuk membuat akun baru!</p>

@if ($errors->any())
    <div class="alert-danger mb-4">
        <ul class="list-inside list-disc space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-4">
        <label for="name" class="auth-label">Nama Lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}"
               required autofocus autocomplete="name" placeholder="Masukkan nama lengkap" class="auth-input">
    </div>

    <div class="mb-4">
        <label for="email" class="auth-label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}"
               required autocomplete="username" placeholder="nama@email.com" class="auth-input">
    </div>

    <div class="mb-4">
        <label for="password" class="auth-label">Password</label>
        <input id="password" type="password" name="password"
               required autocomplete="new-password" placeholder="Buat password" class="auth-input">
    </div>

    <div class="mb-6">
        <label for="password_confirmation" class="auth-label">Konfirmasi Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation"
               required autocomplete="new-password" placeholder="Ulangi password" class="auth-input">
    </div>

    <button type="submit" class="auth-submit">Daftar</button>
</form>

<p class="mt-5 text-center text-sm text-gray-500">Sudah punya akun?
    <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">Masuk sekarang</a>
</p>
@endsection