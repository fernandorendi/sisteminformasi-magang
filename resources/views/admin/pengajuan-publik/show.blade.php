@extends('layouts.master')

@section('title', 'Detail Pengajuan Landing Page SIMM')

@section('content')
<div class="card mb-6">
    <h2 class="page-title">Detail Pengajuan (Landing Page)</h2>

    <table class="detail-table">
        <tr><th>Kode Pengajuan</th><td>{{ $pengajuan->kode }}</td></tr>
        <tr><th>Jenis Pengajuan</th><td>{{ $pengajuan->labelTipe() }}</td></tr>
        <tr><th>{{ $pengajuan->isKelompok() ? 'Nama Ketua' : 'Nama' }}</th><td>{{ $pengajuan->nama }}</td></tr>
        <tr><th>{{ $pengajuan->isKelompok() ? 'NIM Ketua' : 'NIM' }}</th><td>{{ $pengajuan->nim }}</td></tr>
        <tr><th>Universitas / Kampus</th><td>{{ $pengajuan->universitas }}</td></tr>
        <tr><th>Bidang Magang</th><td>{{ $pengajuan->bidang->nama_bidang ?? '-' }}</td></tr>
        <tr><th>Periode Magang</th><td>{{ $pengajuan->labelPeriode() }}</td></tr>
        <tr><th>Dikirim pada</th><td>{{ $pengajuan->created_at->translatedFormat('d F Y, H:i') }}</td></tr>
        <tr>
            <th>{{ $pengajuan->isKelompok() ? 'File KHS Ketua' : 'File KHS' }}</th>
            <td><a href="{{ route('admin.pengajuan-publik.berkas', [$pengajuan, 'khs']) }}" target="_blank" class="link-inline">Lihat File KHS</a></td>
        </tr>
        <tr>
            <th>Surat Pengajuan</th>
            <td><a href="{{ route('admin.pengajuan-publik.berkas', [$pengajuan, 'surat']) }}" target="_blank" class="link-inline">Lihat Surat Pengajuan</a></td>
        </tr>
        @foreach ($pengajuan->anggota ?? [] as $i => $a)
            <tr>
                <th>Anggota {{ $i + 1 }}</th>
                <td>
                    {{ $a['nama'] }} ({{ $a['nim'] }}) &middot;
                    <a href="{{ route('admin.pengajuan-publik.berkas-anggota', [$pengajuan, $i]) }}" target="_blank" class="link-inline">Lihat KHS</a>
                </td>
            </tr>
        @endforeach
        <tr><th>Status Saat Ini</th><td><span class="{{ $pengajuan->badgeClass() }}">{{ $pengajuan->labelStatus() }}</span></td></tr>
        <tr><th>Catatan Admin</th><td>{{ $pengajuan->catatan_admin ?? '-' }}</td></tr>
    </table>
</div>

<div class="card">
    <h3 class="section-title" style="margin-top:0">Ubah Status</h3>

    <form method="POST" action="{{ route('admin.pengajuan-publik.update-status', $pengajuan) }}">
        @csrf @method('PUT')

        <div class="form-group">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-select">
                @foreach (\App\Models\PengajuanPublik::STATUS as $st)
                    <option value="{{ $st }}" @selected(old('status', $pengajuan->status) === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            @error('status')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="catatan_admin">Catatan untuk pemohon (tampil di Cek Status)</label>
            <textarea id="catatan_admin" name="catatan_admin" rows="3" class="form-textarea">{{ old('catatan_admin', $pengajuan->catatan_admin) }}</textarea>
            @error('catatan_admin')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>

        <div class="form-actions">
            <button class="btn-primary">Simpan Status</button>
            <a href="{{ route('admin.pengajuan-publik.index') }}" class="btn-outline">Kembali</a>
        </div>
    </form>
</div>
@endsection