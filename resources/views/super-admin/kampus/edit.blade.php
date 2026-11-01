@extends('layouts.master')

@section('title', 'Edit Kampus SIMM')

@section('content')
<div class="card max-w-2xl">
    <h2 class="page-title">Edit Data Kampus</h2>

    <form action="{{ route('super-admin.kampus.update', $kampus) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Nama Kampus</label>
            <input type="text" name="nama_kampus" value="{{ old('nama_kampus', $kampus->nama_kampus) }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" rows="3" class="form-textarea">{{ old('alamat', $kampus->alamat) }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Kota</label>
            <input type="text" name="kota" value="{{ old('kota', $kampus->kota) }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Telepon</label>
            <input type="text" name="telepon" value="{{ old('telepon', $kampus->telepon) }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $kampus->email) }}" class="form-input">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Update</button>
            <a href="{{ route('super-admin.kampus.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
