@extends('layouts.master')

@section('title', 'Detail Laporan Magang - SIMM')

@section('content')
<div class="card mb-6">
    <h2 class="page-title">Detail Laporan Magang</h2>

    <table class="detail-table">
        <tr><th>Judul</th><td>{{ $laporan->judul }}</td></tr>
        <tr><th>Bidang</th><td>{{ $laporan->pengajuan->bidang->nama_bidang ?? '-' }}</td></tr>
        <tr><th>Perusahaan</th><td>{{ $laporan->pengajuan->nama_perusahaan }}</td></tr>
        <tr><th>Ringkasan Kegiatan</th><td>{{ $laporan->ringkasan_kegiatan }}</td></tr>
        <tr>
            <th>File Laporan</th>
            <td>
                <a href="{{ asset('storage/' . $laporan->file_laporan) }}" target="_blank" class="link-inline">Lihat / Unduh PDF</a>
            </td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                @if($laporan->status === 'disetujui')
                    <span class="badge-green">Disetujui</span>
                @elseif($laporan->status === 'revisi')
                    <span class="badge-red">Perlu Revisi</span>
                @else
                    <span class="badge-yellow">Menunggu Tinjauan</span>
                @endif
            </td>
        </tr>
        <tr><th>Catatan Admin</th><td>{{ $laporan->catatan_admin ?? '-' }}</td></tr>
        <tr><th>Tanggal Kirim</th><td>{{ $laporan->created_at->translatedFormat('d F Y H:i') }}</td></tr>
    </table>

    <div class="form-actions">
        @if($laporan->status === 'revisi')
            <a href="{{ route('mahasiswa.laporan.edit', $laporan) }}" class="btn-primary">Perbaiki Laporan</a>
        @endif
        <a href="{{ route('mahasiswa.laporan.index') }}" class="btn-outline">Kembali</a>
    </div>
</div>
@endsection