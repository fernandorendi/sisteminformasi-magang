@extends('layouts.master')

@section('title', 'Edit Logbook SIMM')

@section('content')
@php
    $logbook->loadMissing('pengajuan.bidang.seksis');
@endphp

<div class="card max-w-2xl">
    <h2 class="page-title">Edit Logbook Kegiatan</h2>

    <form action="{{ route('mahasiswa.logbook.update', $logbook) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Seksi/subbagian sesuai bidang pada pengajuan logbook ini --}}
        @include('mahasiswa.logbook._bidang-seksi', [
            'pengajuans' => collect([$logbook->pengajuan]),
            'pengajuanAwal' => $logbook->pengajuan_id,
            'seksiAwal' => old('seksi_id', $logbook->seksi_id),
        ])

        <div class="form-group">
            <label class="form-label" for="tanggal">Tanggal</label>
            <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', \Carbon\Carbon::parse($logbook->tanggal)->format('Y-m-d')) }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label" for="kegiatan">Kegiatan</label>
            <textarea id="kegiatan" name="kegiatan" rows="3" class="form-textarea">{{ old('kegiatan', $logbook->kegiatan) }}</textarea>
        </div>

        <p class="mb-4 text-xs italic text-gray-500">Catatan: Untuk mengganti file bukti, hapus logbook ini dan buat entri baru.</p>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Update Logbook</button>
            <a href="{{ route('mahasiswa.logbook.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection