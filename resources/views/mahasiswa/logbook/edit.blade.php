@extends('layouts.master')

@section('title', 'Edit Logbook SIMM')

@section('content')
<div class="card max-w-2xl">
    <h2 class="page-title">Edit Logbook Kegiatan</h2>

    <form action="{{ route('mahasiswa.logbook.update', $logbook) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', \Carbon\Carbon::parse($logbook->tanggal)->format('Y-m-d')) }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Kegiatan</label>
            <textarea name="kegiatan" rows="3" class="form-textarea">{{ old('kegiatan', $logbook->kegiatan) }}</textarea>
        </div>

        <p class="mb-4 text-xs italic text-gray-500">Catatan: Untuk mengganti file bukti, hapus logbook ini dan buat entri baru.</p>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Update Logbook</button>
            <a href="{{ route('mahasiswa.logbook.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection