@extends('layouts.master')

@section('title', 'Dashboard Pembimbing')

@section('content')
@if(!$bidang)
    <div class="card">
        <h2 class="page-title">Akun belum ditempatkan</h2>
        <p class="text-sm text-gray-500">
            Akun Anda belum ditugaskan pada bidang magang mana pun. Hubungi Super Admin (TIK) untuk menentukan bidang yang Anda bimbing.
        </p>
    </div>
@else
    <div class="mb-5">
        <p class="text-sm text-gray-500">Anda membimbing bidang</p>
        <h2 class="text-xl font-bold text-gray-800">{{ $bidang->nama_bidang }}</h2>
    </div>

    <div class="stat-grid">
        <div class="card">
            <p class="stat-label">Mahasiswa Bimbingan</p>
            <h4 class="stat-value">{{ $totalMahasiswa }}</h4>
        </div>
        <div class="card">
            <p class="stat-label">Total Logbook</p>
            <h4 class="stat-value">{{ $totalLogbook }}</h4>
        </div>
        <a href="{{ route('pembimbing.logbook.index', ['status' => 'menunggu']) }}" class="card block hover:bg-gray-50">
            <p class="stat-label">Logbook Menunggu Verifikasi</p>
            <h4 class="stat-value text-yellow-600">{{ $logbookMenunggu }}</h4>
        </a>
        <div class="card">
            <p class="stat-label">Laporan Menunggu Tinjauan</p>
            <h4 class="stat-value text-yellow-600">{{ $laporanMenunggu }}</h4>
        </div>
        <div class="card">
            <p class="stat-label">Laporan Disetujui</p>
            <h4 class="stat-value text-green-600">{{ $laporanDisetujui }}</h4>
        </div>
    </div>
@endif
@endsection