@extends('layouts.master')

@section('title', 'Profil Saya SIMM')

@section('content')
<div class="card mb-6">
    <h2 class="page-title">Profil Saya</h2>
    <table class="detail-table">
        <tr><th>Nama</th><td>{{ auth()->user()->name }}</td></tr>
        <tr><th>Email</th><td>{{ auth()->user()->email }}</td></tr>
    </table>
</div>

<div class="card max-w-2xl">
    <h3 class="section-title mt-0">Lengkapi Data Mahasiswa</h3>

    <p class="mb-4 rounded-lg bg-blue-50 px-4 py-3 text-sm text-blue-700">
        Jika Anda mengajukan magang lewat beranda, isi <strong>NIM</strong> dan <strong>Kampus</strong>
        persis seperti yang Anda tulis saat mengajukan, agar pengajuan Anda otomatis tersambung ke akun ini.
    </p>

    <form action="{{ route('mahasiswa.profil.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">NIM</label>
            <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim ?? '') }}"
                   class="form-input @error('nim') border-red-400 @enderror">
        </div>

        <div class="form-group">
            <label class="form-label">Kampus</label>
            <select name="kampus_id" class="form-select @error('kampus_id') border-red-400 @enderror">
                <option value="">-- Pilih Kampus --</option>
                @foreach($kampus as $item)
                    <option value="{{ $item->id }}" {{ old('kampus_id', $mahasiswa->kampus_id ?? '') == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_kampus }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Program Studi</label>
            <input type="text" name="prodi" value="{{ old('prodi', $mahasiswa->prodi ?? '') }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">No. HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp', $mahasiswa->no_hp ?? '') }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" rows="3" class="form-textarea">{{ old('alamat', $mahasiswa->alamat ?? '') }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection