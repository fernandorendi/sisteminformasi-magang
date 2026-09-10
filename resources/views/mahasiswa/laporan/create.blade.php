@extends('layouts.master')

@section('title', 'Buat Laporan Magang - SIMM')

@section('content')
<div class="card mb-6">
    <table class="detail-table">
        <tr><th>Bidang</th><td>{{ $pengajuan->bidang->nama_bidang ?? '-' }}</td></tr>
        <tr><th>Perusahaan</th><td>{{ $pengajuan->nama_perusahaan }}</td></tr>
        <tr>
            <th>Periode</th>
            <td>
                {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->translatedFormat('d F Y') }}
                s/d
                {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->translatedFormat('d F Y') }}
            </td>
        </tr>
    </table>
</div>

<div class="card max-w-2xl">
    <h2 class="page-title">Buat Laporan Magang</h2>

    <form action="{{ route('mahasiswa.laporan.store', $pengajuan) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label class="form-label">Judul Laporan</label>
            <input type="text" name="judul" value="{{ old('judul') }}"
                   placeholder="Contoh: Laporan Magang Bidang Teknologi Informasi dan Komunikasi" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Ringkasan Laporan</label>
            <textarea name="ringkasan_kegiatan" rows="6"
                      placeholder="Ceritakan ringkasan kegiatan selama magang..." class="form-textarea">{{ old('ringkasan_kegiatan') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Upload File (PDF, maks 5MB)</label>
            <input type="file" name="file_laporan" accept="application/pdf" class="form-input">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Kirim Laporan</button>
            <a href="{{ route('mahasiswa.laporan.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection