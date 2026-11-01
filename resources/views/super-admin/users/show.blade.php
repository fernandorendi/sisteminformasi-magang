@extends('layouts.master')

@section('title', 'Detail User SIMM')

@section('content')
<div class="card mb-6">
    <h2 class="page-title">Detail User</h2>
    <table class="detail-table">
        <tr><th>Nama</th><td>{{ $user->name }}</td></tr>
        <tr><th>Email</th><td>{{ $user->email }}</td></tr>
        <tr>
            <th>Role</th>
            <td>{{ ['super_admin' => 'Super Admin (TIK)', 'admin' => 'Admin (IKP)', 'pembimbing' => 'Pembimbing'][$user->role] ?? 'Mahasiswa' }}</td>
        </tr>
        @if($user->role === 'pembimbing')
            <tr><th>Bidang yang Dibimbing</th><td>{{ $user->bidang->nama_bidang ?? '-' }}</td></tr>
        @endif
        <tr><th>Terdaftar Sejak</th><td>{{ $user->created_at->format('d-m-Y') }}</td></tr>
    </table>
</div>

@if($user->mahasiswa)
<div class="card mb-6">
    <h3 class="section-title mt-0">Data Mahasiswa</h3>
    <table class="detail-table">
        <tr><th>NIM</th><td>{{ $user->mahasiswa->nim }}</td></tr>
        <tr><th>Program Studi</th><td>{{ $user->mahasiswa->prodi }}</td></tr>
        <tr><th>Kampus</th><td>{{ $user->mahasiswa->kampus->nama_kampus ?? '-' }}</td></tr>
        <tr><th>No. HP</th><td>{{ $user->mahasiswa->no_hp ?? '-' }}</td></tr>
        <tr><th>Alamat</th><td>{{ $user->mahasiswa->alamat ?? '-' }}</td></tr>
    </table>
</div>
@endif

<div class="form-actions">
    @if($user->role !== 'super_admin')
        <a href="{{ route('super-admin.users.edit', $user) }}" class="btn-primary">Edit</a>
    @endif
    <a href="{{ route('super-admin.users.index') }}" class="btn-outline">Kembali</a>
</div>
@endsection