@extends('layouts.master')

@section('title', 'Detail Logbook SIMM')

@section('content')
@php
    $mhs = $logbook->pengajuan->mahasiswa ?? null;
    $ext = $logbook->file_bukti ? strtolower(pathinfo($logbook->file_bukti, PATHINFO_EXTENSION)) : null;
@endphp

<div class="card mb-6">
    <h2 class="page-title">Detail Logbook</h2>

    <table class="detail-table">
        <tr><th>Mahasiswa</th><td>{{ $mhs->user->name ?? '-' }}</td></tr>
        <tr><th>NIM</th><td>{{ $mhs->nim ?? '-' }}</td></tr>
        <tr><th>Kampus</th><td>{{ $mhs->kampus->nama_kampus ?? '-' }}</td></tr>
        <tr><th>Bidang Kegiatan</th><td>{{ $logbook->namaBidang() }}</td></tr>
        <tr><th>Tanggal</th><td>{{ \Carbon\Carbon::parse($logbook->tanggal)->translatedFormat('d F Y') }}</td></tr>
        <tr><th>Kegiatan</th><td class="whitespace-pre-line">{{ $logbook->kegiatan }}</td></tr>
        <tr>
            <th>Bukti</th>
            <td>
                @if($logbook->file_bukti)
                    @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                        <a href="{{ asset('storage/' . $logbook->file_bukti) }}" target="_blank">
                            <img src="{{ asset('storage/' . $logbook->file_bukti) }}" alt="Bukti kegiatan"
                                 class="max-h-64 rounded-lg border border-gray-200">
                        </a>
                    @else
                        <a href="{{ asset('storage/' . $logbook->file_bukti) }}" target="_blank" class="link-inline">Lihat / Unduh Bukti</a>
                    @endif
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <th>Status Saat Ini</th>
            <td>
                @if($logbook->isDisetujui())
                    <span class="badge-green">Disetujui</span>
                @elseif($logbook->isRevisi())
                    <span class="badge-red">Revisi</span>
                @else
                    <span class="badge-yellow">Menunggu</span>
                @endif
            </td>
        </tr>
        @if($logbook->diverifikasi_pada)
            <tr>
                <th>Diverifikasi</th>
                <td>
                    {{ $logbook->verifikator->name ?? '-' }}
                    &middot; {{ $logbook->diverifikasi_pada->translatedFormat('d F Y H:i') }}
                </td>
            </tr>
        @endif
        @if($logbook->catatan_pembimbing)
            <tr><th>Catatan Pembimbing</th><td class="whitespace-pre-line">{{ $logbook->catatan_pembimbing }}</td></tr>
        @endif
    </table>
</div>

<div class="card max-w-2xl">
    <h3 class="section-title mt-0">Verifikasi Logbook</h3>

    <form action="{{ route('pembimbing.logbook.update-status', $logbook) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">-- Pilih status --</option>
                <option value="disetujui" {{ old('status', $logbook->status) === 'disetujui' ? 'selected' : '' }}>Setujui</option>
                <option value="revisi" {{ old('status', $logbook->status) === 'revisi' ? 'selected' : '' }}>Minta Revisi</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Catatan untuk Mahasiswa (wajib diisi jika minta revisi)</label>
            <textarea name="catatan_pembimbing" rows="4" class="form-textarea">{{ old('catatan_pembimbing', $logbook->catatan_pembimbing) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Simpan Verifikasi</button>
            <a href="{{ route('pembimbing.logbook.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection