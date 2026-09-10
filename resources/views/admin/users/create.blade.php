@extends('layouts.master')

@section('title', 'Tambah User SIMM')

@section('content')
<div class="card max-w-2xl" x-data="{ role: '{{ old('role') }}' }">
    <h2 class="page-title">Tambah User Baru</h2>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Role</label>
            <select name="role" id="role" x-model="role" class="form-select">
                <option value="">-- Pilih Role --</option>
                <option value="admin">Admin</option>
                <option value="mahasiswa">Mahasiswa</option>
            </select>
        </div>

        <div x-show="role === 'mahasiswa'" x-cloak class="rounded-xl border border-gray-200 p-4">
            <p class="mb-3 text-sm font-medium text-gray-600">Data Mahasiswa</p>

            <div class="form-group">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" value="{{ old('nim') }}" class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label">Program Studi</label>
                <input type="text" name="prodi" value="{{ old('prodi') }}" class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label">Kampus</label>
                <select name="kampus_id" class="form-select">
                    <option value="">-- Pilih Kampus --</option>
                    @foreach($kampus as $item)
                        <option value="{{ $item->id }}" {{ old('kampus_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kampus }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.users.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection