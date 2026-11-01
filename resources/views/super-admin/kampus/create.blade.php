@extends('layouts.master')

@section('title', 'Tambah Kampus SIMM')

@section('content')
<div class="card max-w-2xl">
    <h2 class="page-title">Tambah Data Kampus</h2>

    <form action="{{ route('super-admin.kampus.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label">Nama Kampus</label>
            <input type="text" name="nama_kampus" value="{{ old('nama_kampus') }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" rows="3" class="form-textarea">{{ old('alamat') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Kota</label>
            <input type="text" name="kota" value="{{ old('kota') }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Telepon</label>
            <input type="text" name="telepon" value="{{ old('telepon') }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-input">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('super-admin.kampus.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
