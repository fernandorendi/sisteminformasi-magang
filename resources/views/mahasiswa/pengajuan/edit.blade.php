@extends('layouts.master')

@section('title', 'Edit Pengajuan Magang SIMM')

@section('content')
<div class="card max-w-2xl">
    <h2 class="page-title">Edit Pengajuan Magang</h2>

    <form action="{{ route('mahasiswa.pengajuan.update', $pengajuan) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Nama Perusahaan</label>
            <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan', $pengajuan->nama_perusahaan) }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Alamat Perusahaan</label>
            <textarea name="alamat_perusahaan" rows="2" class="form-textarea">{{ old('alamat_perusahaan', $pengajuan->alamat_perusahaan) }}</textarea>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="form-group">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $pengajuan->tanggal_mulai) }}" class="form-input">
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $pengajuan->tanggal_selesai) }}" class="form-input">
            </div>
        </div>

        <p class="mb-4 text-xs italic text-gray-500">Catatan: Untuk mengganti file KHS/Surat Pengajuan, hubungi admin. Form ini hanya mengubah data teks.</p>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Update Pengajuan</button>
            <a href="{{ route('mahasiswa.pengajuan.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection