@extends('layouts.master')

@section('title', 'Dashboard Super Admin (TIK)')

@section('content')
<div class="stat-grid">
    <div class="card">
        <p class="stat-label">Total Mahasiswa</p>
        <h4 class="stat-value">{{ $totalMahasiswa }}</h4>
    </div>
    <div class="card">
        <p class="stat-label">Total Admin (IKP)</p>
        <h4 class="stat-value">{{ $totalAdmin }}</h4>
    </div>
    <div class="card">
        <p class="stat-label">Total Kampus</p>
        <h4 class="stat-value">{{ $totalKampus }}</h4>
    </div>
    <div class="card">
        <p class="stat-label">Total Bidang Magang</p>
        <h4 class="stat-value">{{ $totalBidang }}</h4>
    </div>
</div>
@endsection
