@extends('layouts.master')

@section('title', 'Detail Pengajuan Magang SIMM')

@section('content')
<div class="card mb-6">
    <h2 class="page-title">Detail Pengajuan Magang</h2>
    <table class="detail-table">
        <tr><th>Nama Perusahaan</th><td>{{ $pengajuan->nama_perusahaan }}</td></tr>
        <tr><th>Alamat Perusahaan</th><td>{{ $pengajuan->alamat_perusahaan ?? '-' }}</td></tr>
        <tr>
            <th>Periode Magang</th>
            <td>
                {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->translatedFormat('d F Y') }}
                s/d
                {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->translatedFormat('d F Y') }}
            </td>
        </tr>
        <tr>
            <th>File KHS</th>
            <td>@if($pengajuan->file_khs)<a href="{{ asset('storage/' . $pengajuan->file_khs) }}" target="_blank" class="link-inline">Lihat File</a>@else - @endif</td>
        </tr>
        <tr>
            <th>File Surat Pengajuan</th>
            <td>@if($pengajuan->file_surat_pengajuan)<a href="{{ asset('storage/' . $pengajuan->file_surat_pengajuan) }}" target="_blank" class="link-inline">Lihat File</a>@else - @endif</td>
        </tr>
        <tr><th>Status</th><td>{{ ucfirst($pengajuan->status) }}</td></tr>
        <tr><th>Catatan Admin</th><td>{{ $pengajuan->catatan_admin ?? '-' }}</td></tr>
    </table>

    <div class="form-actions">
        <a href="{{ route('mahasiswa.pengajuan.index') }}" class="btn-outline">Kembali</a>
</div>
@endsection