@extends('layouts.master')

@section('title', 'Perbaiki Laporan Magang - SIMM')

@section('content')
<div class="card max-w-2xl">
    <h2 class="page-title">Perbaiki Laporan Magang</h2>

    @if($laporan->catatan_admin)
        <div class="alert-danger mb-4">
            <strong>Catatan dari Admin:</strong> {{ $laporan->catatan_admin }}
        </div>
    @endif

    <form action="{{ route('mahasiswa.laporan.update', $laporan) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Judul Laporan</label>
            <input type="text" name="judul" value="{{ old('judul', $laporan->judul) }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Ringkasan Laporan</label>
            <textarea name="ringkasan_kegiatan" rows="6" class="form-textarea">{{ old('ringkasan_kegiatan', $laporan->ringkasan_kegiatan) }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Ganti File Laporan (opsional, kosongkan jika tidak ingin mengganti)</label>
            <input type="file" name="file_laporan" accept="application/pdf" class="form-input">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Kirim Ulang</button>
            <a href="{{ route('mahasiswa.laporan.show', $laporan) }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection