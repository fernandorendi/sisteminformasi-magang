@extends('layouts.master')

@section('title', 'Tambah Logbook SIMM')

@section('content')
<div class="card max-w-2xl">
    <h2 class="page-title">Tambah Logbook Kegiatan</h2>

    @if($pengajuans->isEmpty())
        <p class="mb-3 text-sm text-gray-500">Anda belum memiliki pengajuan magang yang berstatus <strong>diterima</strong>. Logbook hanya bisa diisi setelah pengajuan disetujui admin.</p>
        <a href="{{ route('mahasiswa.pengajuan.index') }}" class="btn-outline">Lihat Pengajuan Saya</a>
    @else
        <form action="{{ route('mahasiswa.logbook.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="pengajuan_id" value="{{ old('pengajuan_id', $pengajuans->first()->id) }}">

            <div class="form-group">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal') }}" class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label">Kegiatan</label>
                <textarea name="kegiatan" rows="3" class="form-textarea">{{ old('kegiatan') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Upload Bukti (JPG/PNG, maks 2MB)</label>
                <input type="file" name="file_bukti" accept=".pdf,.jpg,.jpeg,.png" class="form-input">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Simpan Logbook</button>
                <a href="{{ route('mahasiswa.logbook.index') }}" class="btn-outline">Batal</a>
            </div>
        </form>
    @endif
</div>
@endsection