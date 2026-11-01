@extends('layouts.guest')

@section('title', 'Lupa Password SIMM')

@section('content')
<h1 class="mb-2 text-2xl font-semibold text-gray-800">Lupa Password?</h1>
<p class="mb-6 text-sm text-gray-500">
    Masukkan email yang terdaftar. Kami akan mengirim tautan untuk membuat password baru.
</p>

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

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="mb-6">
        <label for="email" class="auth-label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}"
               required autofocus placeholder="nama@email.com" class="auth-input">
    </div>

    <button type="submit" class="auth-submit">Kirim Tautan Reset</button>
</form>

<p class="mt-5 text-center text-sm text-gray-500">Ingat password Anda?
    <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">Kembali ke login</a>
</p>
@endsection