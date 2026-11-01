@extends('layouts.master')

@section('title', 'Detail Kampus SIMM')

@section('content')
<div class="card">
    <h2 class="page-title">Detail Kampus</h2>
    <table class="detail-table">
        <tr><th>Nama Kampus</th><td>{{ $kampus->nama_kampus }}</td></tr>
        <tr><th>Alamat</th><td>{{ $kampus->alamat }}</td></tr>
        <tr><th>Kota</th><td>{{ $kampus->kota }}</td></tr>
        <tr><th>Telepon</th><td>{{ $kampus->telepon }}</td></tr>
        <tr><th>Email</th><td>{{ $kampus->email }}</td></tr>
    </table>

    <div class="form-actions">
        <a href="{{ route('super-admin.kampus.edit', $kampus) }}" class="btn-primary">Edit</a>
        <a href="{{ route('super-admin.kampus.index') }}" class="btn-outline">Kembali</a>
    </div>
</div>
@endsection
