@extends('layouts.master')

@section('title', 'Edit Bidang SIMM')

@section('content')
<div class="card max-w-2xl">
    <h2 class="page-title">Edit Bidang Magang</h2>

    <form action="{{ route($prefix . '.bidang.update', $bidang) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Nama Bidang</label>
            <input type="text" name="nama_bidang" value="{{ old('nama_bidang', $bidang->nama_bidang) }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="form-textarea">{{ old('deskripsi', $bidang->deskripsi) }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Kuota</label>
            <input type="number" name="kuota" min="1" value="{{ old('kuota', $bidang->kuota) }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Tanggal Buka Pendaftaran</label>
            <input type="date" name="tanggal_buka" value="{{ old('tanggal_buka', $bidang->tanggal_buka?->format('Y-m-d')) }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Tanggal Tutup Pendaftaran</label>
            <input type="date" name="tanggal_tutup" value="{{ old('tanggal_tutup', $bidang->tanggal_tutup?->format('Y-m-d')) }}" class="form-input">
        </div>

        <p class="mb-4 text-xs text-gray-500">
            Jumlah pendaftar saat ini: <strong>{{ $bidang->getActiveRegistrantCount() }}</strong> dari kuota {{ $bidang->kuota }}
            (nilai ini otomatis dihitung sistem dari data pengajuan, tidak dapat diedit manual).
        </p>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Update</button>
            <a href="{{ route($prefix . '.bidang.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection