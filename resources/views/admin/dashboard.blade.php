@extends('layouts.master')

@section('title', 'Dashboard Admin (IKP)')

@section('content')
<div class="stat-grid">
    <div class="card">
        <p class="stat-label">Total Mahasiswa</p>
        <h4 class="stat-value">{{ $totalMahasiswa }}</h4>
    </div>
    <div class="card">
        <p class="stat-label">Total Kampus</p>
        <h4 class="stat-value">{{ $totalKampus }}</h4>
    </div>
    <div class="card">
        <p class="stat-label">Menunggu Verifikasi</p>
        <h4 class="stat-value text-yellow-600">{{ $totalPengajuanDiajukan }}</h4>
    </div>
    <div class="card">
        <p class="stat-label">Pengajuan Diterima</p>
        <h4 class="stat-value text-green-600">{{ $totalPengajuanDiterima }}</h4>
    </div>
</div>
@endsection