@extends('layouts.guest')

@section('title', 'Login SIMM')

@section('content')
<h1 class="mb-2 text-2xl font-semibold text-gray-800">Masuk</h1>
<p class="mb-6 text-sm text-gray-500">Masukkan email dan password Anda untuk masuk!</p>

@if (session('status'))
    <div class="alert-success mb-4">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div class="alert-danger mb-4">
        <ul class="list-inside list-disc space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-4">
        <label for="email" class="auth-label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}"
               required autofocus autocomplete="username" placeholder="nama@email.com" class="auth-input">
    </div>

    <div class="mb-2">
        <label for="password" class="auth-label">Password</label>
        <input id="password" type="password" name="password"
               required autocomplete="current-password" placeholder="Masukkan password" class="auth-input">
    </div>

    <div class="mb-5 flex justify-end">
        <a href="{{ route('password.request') }}" class="auth-link text-sm">Lupa password?</a>
    </div>

    <button type="submit" class="auth-submit">Masuk</button>
</form>

<p class="mt-5 text-center text-sm text-gray-500">Belum punya akun?
    <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700">Daftar sekarang</a>
</p>
@endsection