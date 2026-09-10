@extends('layouts.master')

@section('title', 'Edit User SIMM')

@section('content')
<div class="card max-w-2xl" x-data="{ role: '{{ old('role', $user->role) }}' }">
    <h2 class="page-title">Edit User</h2>

    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Role</label>
            <select name="role" id="role" x-model="role" class="form-select">
                <option value="admin">Admin</option>
                <option value="mahasiswa">Mahasiswa</option>
            </select>
        </div>

        <h3 class="section-title">Ubah Password</h3>

        <div class="form-group">
            <label class="form-label">Password Baru</label>
            <input type="password" name="password" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="form-input">
        </div>

        <div x-show="role === 'mahasiswa'" x-cloak class="rounded-xl border border-gray-200 p-4">
            <p class="mb-3 text-sm font-medium text-gray-600">Data Mahasiswa</p>

            <div class="form-group">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" value="{{ old('nim', $user->mahasiswa->nim ?? '') }}" class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label">Program Studi</label>
                <input type="text" name="prodi" value="{{ old('prodi', $user->mahasiswa->prodi ?? '') }}" class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label">Kampus</label>
                <select name="kampus_id" class="form-select">
                    <option value="">-- Pilih Kampus --</option>
                    @foreach($kampus as $item)
                        <option value="{{ $item->id }}"
                            {{ old('kampus_id', $user->mahasiswa->kampus_id ?? '') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kampus }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if(!$user->mahasiswa)
                <p class="text-xs italic text-gray-500">Catatan: User ini belum punya data mahasiswa. Isi NIM &amp; simpan untuk melengkapi data.</p>
            @endif
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Update</button>
            <a href="{{ route('admin.users.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection