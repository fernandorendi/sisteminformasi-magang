@extends('layouts.guest')

@section('title', 'Reset Password SIMM')

@section('content')
<h1 class="mb-2 text-2xl font-semibold text-gray-800">Buat Password Baru</h1>
<p class="mb-6 text-sm text-gray-500">Masukkan password baru untuk akun Anda (minimal 8 karakter).</p>

@if ($errors->any())
    <div class="alert-danger mb-4">
        <ul class="list-inside list-disc space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('password.store') }}">
    @csrf

    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <div class="mb-4">
        <label for="email" class="auth-label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}"
               required autocomplete="username" class="auth-input">
    </div>

    <div class="mb-4">
        <label for="password" class="auth-label">Password Baru</label>
        <input id="password" type="password" name="password"
               required autofocus autocomplete="new-password" placeholder="Buat password baru" class="auth-input">
    </div>

    <div class="mb-6">
        <label for="password_confirmation" class="auth-label">Konfirmasi Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation"
               required autocomplete="new-password" placeholder="Ulangi password baru" class="auth-input">
    </div>

    <button type="submit" class="auth-submit">Simpan Password Baru</button>
</form>
@endsection