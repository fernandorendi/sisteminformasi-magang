@extends('layouts.master')

@section('title', 'Tambah Bidang SIMM')

@section('content')
<div class="card max-w-2xl">
    <h2 class="page-title">Tambah Bidang Magang</h2>

    <form action="{{ route('super-admin.bidang.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label">Nama Bidang</label>
            <input type="text" name="nama_bidang" value="{{ old('nama_bidang') }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="form-textarea">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Kuota</label>
            <input type="number" name="kuota" min="1" value="{{ old('kuota') }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Tanggal Buka Pendaftaran</label>
            <input type="date" name="tanggal_buka" value="{{ old('tanggal_buka') }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Tanggal Tutup Pendaftaran</label>
            <input type="date" name="tanggal_tutup" value="{{ old('tanggal_tutup') }}" class="form-input">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('super-admin.bidang.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
