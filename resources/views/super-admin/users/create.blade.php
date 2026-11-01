@extends('layouts.master')

@section('title', 'Tambah User SIMM')

@section('content')
<div class="card max-w-2xl" x-data="{ role: '{{ old('role') }}' }">
    <h2 class="page-title">Tambah User Baru</h2>

    <form action="{{ route('super-admin.users.store') }}" method="POST">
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
                <option value="admin">Admin (IKP)</option>
                <option value="pembimbing">Pembimbing</option>
                <option value="mahasiswa">Mahasiswa</option>
            </select>
        </div>

        {{-- Khusus pembimbing: bidang yang dibimbing --}}
        <div x-show="role === 'pembimbing'" x-cloak class="mb-5 rounded-xl border border-gray-200 p-4">
            <p class="mb-3 text-sm font-medium text-gray-600">Data Pembimbing</p>

            <div class="form-group">
                <label class="form-label">Bidang yang Dibimbing</label>
                <select name="bidang_id" class="form-select">
                    <option value="">-- Pilih Bidang --</option>
                    @foreach($bidang as $item)
                        <option value="{{ $item->id }}" {{ old('bidang_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_bidang }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-gray-400">Pembimbing hanya melihat logbook dan laporan mahasiswa dari bidang ini.</p>
            </div>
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
            <a href="{{ route('super-admin.users.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection