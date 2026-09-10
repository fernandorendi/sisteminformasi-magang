@extends('layouts.master')

@section('title', 'Detail Pengajuan Magang SIMM')

@section('content')
<div class="card mb-6">
    <h2 class="page-title">Detail Pengajuan Magang</h2>
    <table class="detail-table">
        <tr><th>Nama Mahasiswa</th><td>{{ $pengajuan->mahasiswa->user->name ?? '-' }}</td></tr>
        <tr><th>NIM</th><td>{{ $pengajuan->mahasiswa->nim ?? '-' }}</td></tr>
        <tr><th>Program Studi</th><td>{{ $pengajuan->mahasiswa->prodi ?? '-' }}</td></tr>
        <tr><th>Kampus</th><td>{{ $pengajuan->mahasiswa->kampus->nama_kampus ?? '-' }}</td></tr>
        <tr><th>Bidang Magang</th><td>{{ $pengajuan->bidang->nama_bidang ?? '-' }}</td></tr>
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
            <td>
                @if($pengajuan->file_khs)
                    <a href="{{ asset('storage/' . $pengajuan->file_khs) }}" target="_blank" class="link-inline">Lihat File KHS</a>
                @else - @endif
            </td>
        </tr>
        <tr>
            <th>File Surat Pengajuan</th>
            <td>
                @if($pengajuan->file_surat_pengajuan)
                    <a href="{{ asset('storage/' . $pengajuan->file_surat_pengajuan) }}" target="_blank" class="link-inline">Lihat Surat Pengajuan</a>
                @else - @endif
            </td>
        </tr>
        <tr>
            <th>Status Saat Ini</th>
            <td>
                @if($pengajuan->status === 'diterima')
                    <span class="badge-green">Diterima</span>
                @elseif($pengajuan->status === 'ditolak')
                    <span class="badge-red">Ditolak</span>
                @elseif($pengajuan->status === 'selesai')
                    <span class="badge-gray">Selesai</span>
                @else
                    <span class="badge-yellow">Diajukan</span>
                @endif
            </td>
        </tr>
        <tr><th>Catatan Admin</th><td>{{ $pengajuan->catatan_admin ?? '-' }}</td></tr>
    </table>
</div>

<div class="card max-w-2xl">
    <h3 class="section-title mt-0">Update Status Pengajuan</h3>

    <form action="{{ route('admin.pengajuan.update-status', $pengajuan) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="diajukan" {{ $pengajuan->status == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                <option value="diterima" {{ $pengajuan->status == 'diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="ditolak" {{ $pengajuan->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                <option value="selesai" {{ $pengajuan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Catatan Admin</label>
            <textarea name="catatan_admin" rows="3" class="form-textarea">{{ old('catatan_admin', $pengajuan->catatan_admin) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Simpan Status</button>
            <a href="{{ route('admin.pengajuan.index') }}" class="btn-outline">Kembali</a>
        </div>
    </form>
</div>
@endsection