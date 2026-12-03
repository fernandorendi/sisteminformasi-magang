@extends('layouts.master')

@section('title', 'Edit Pengajuan Magang SIMM')

@section('content')
@php
    $mulaiLama = \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->toDateString();
@endphp

<div class="card max-w-2xl">
    <h2 class="page-title">Edit Pengajuan Magang</h2>

    <form action="{{ route('mahasiswa.pengajuan.update', $pengajuan) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="form-group">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                       value="{{ old('tanggal_mulai', $mulaiLama) }}" class="form-input">
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                       min="{{ old('tanggal_mulai', $mulaiLama) }}"
                       value="{{ old('tanggal_selesai', $pengajuan->tanggal_selesai) }}" class="form-input">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Update Pengajuan</button>
            <a href="{{ route('mahasiswa.pengajuan.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tglMulai = document.getElementById('tanggal_mulai');
        const tglSelesai = document.getElementById('tanggal_selesai');

        const syncTanggal = function () {
            const batas = tglMulai.value || tglMulai.min;
            tglSelesai.min = batas;

            if (tglSelesai.value && tglSelesai.value < batas) {
                tglSelesai.value = '';
            }
        };

        tglMulai.addEventListener('change', syncTanggal);
        syncTanggal();
    });
</script>
@endsection