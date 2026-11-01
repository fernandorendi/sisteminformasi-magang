@extends('layouts.master')

@section('title', 'Detail Laporan Magang - SIMM')

@section('content')
<div class="card mb-6">
    <h2 class="page-title">Detail Laporan Magang</h2>

    <table class="detail-table">
        <tr><th>Mahasiswa</th><td>{{ $laporan->mahasiswa->user->name ?? '-' }}</td></tr>
        <tr><th>NIM</th><td>{{ $laporan->mahasiswa->nim ?? '-' }}</td></tr>
        <tr><th>Kampus</th><td>{{ $laporan->mahasiswa->kampus->nama_kampus ?? '-' }}</td></tr>
        <tr><th>Bidang</th><td>{{ $laporan->pengajuan->bidang->nama_bidang ?? '-' }}</td></tr>
        <tr><th>Judul Laporan</th><td>{{ $laporan->judul }}</td></tr>
        <tr><th>Ringkasan Laporan</th><td>{{ $laporan->ringkasan_kegiatan }}</td></tr>
        <tr>
            <th>File Laporan</th>
            <td>
                <a href="{{ asset('storage/' . $laporan->file_laporan) }}" target="_blank" class="link-inline">Lihat / Unduh PDF</a>
            </td>
        </tr>
        <tr>
            <th>Status Saat Ini</th>
            <td>
                @if($laporan->status === 'disetujui')
                    <span class="badge-green">Disetujui</span>
                @elseif($laporan->status === 'revisi')
                    <span class="badge-red">Revisi</span>
                @else
                    <span class="badge-yellow">Menunggu</span>
                @endif
            </td>
        </tr>
    </table>
</div>

<div class="card max-w-2xl">
    <h3 class="section-title mt-0">Update Status Laporan</h3>

    <form action="{{ route('pembimbing.laporan-magang.update-status', $laporan) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="diajukan" {{ $laporan->status == 'diajukan' ? 'selected' : '' }}>Menunggu Tinjauan</option>
                <option value="disetujui" {{ $laporan->status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="revisi" {{ $laporan->status == 'revisi' ? 'selected' : '' }}>Minta Revisi</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Catatan untuk Mahasiswa (wajib diisi jika minta revisi)</label>
            <textarea name="catatan_admin" rows="4" class="form-textarea">{{ old('catatan_admin', $laporan->catatan_admin) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Simpan Status</button>
            <a href="{{ route('pembimbing.laporan-magang.index') }}" class="btn-outline">Kembali</a>
        </div>
    </form>
</div>
@endsection