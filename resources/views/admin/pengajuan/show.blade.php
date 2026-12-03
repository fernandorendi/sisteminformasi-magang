@extends('layouts.master')

@section('title', 'Detail Pengajuan Magang SIMM')

@section('content')
<div class="card mb-6">
    <h2 class="page-title">Detail Pengajuan Magang</h2>
    <table class="detail-table">
        <tr>
            <th>Jenis Pendaftaran</th>
            <td>
                @if($pengajuan->isKelompok())
                    Kelompok{{ $pengajuan->kelompok->nama_kelompok ? ' ' . $pengajuan->kelompok->nama_kelompok : ' (belum diberi nama)' }}
                    ({{ $pengajuan->kelompok->pengajuans->count() }} orang)
                @else
                    Individu
                @endif
            </td>
        </tr>
        <tr><th>Nama Mahasiswa</th><td>{{ $pengajuan->mahasiswa->user->name ?? '-' }}</td></tr>
        <tr><th>NIM</th><td>{{ $pengajuan->mahasiswa->nim ?? '-' }}</td></tr>
        <tr><th>Program Studi</th><td>{{ $pengajuan->mahasiswa->prodi ?? '-' }}</td></tr>
        <tr><th>Kampus</th><td>{{ $pengajuan->mahasiswa->kampus->nama_kampus ?? '-' }}</td></tr>
        <tr><th>Bidang Magang</th><td>{{ $pengajuan->bidang->nama_bidang ?? '-' }}</td></tr>
        <tr><th>Pembimbing</th><td>{{ $pengajuan->pembimbing->name ?? 'Belum ditentukan' }}</td></tr>
        <tr><th>Alamat Perusahaan</th><td>{{ $pengajuan->alamat_perusahaan ?? '-' }}</td></tr>
        <tr>
            <th>Periode Magang</th>
            <td>
                {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->translatedFormat('d F Y') }}
                s/d
                {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->translatedFormat('d F Y') }}
            </td>
        </tr>
        <tr>
            <th>File KHS</th>
            <td>
                @if($pengajuan->file_khs)
                    <a href="{{ asset('storage/' . $pengajuan->file_khs) }}" target="_blank" class="link-inline">Lihat File KHS</a>
                @else - @endif
            </td>
        </tr>
        <tr>
            <th>File Surat Pengajuan</th>
            <td>
                @if($pengajuan->file_surat_pengajuan)
                    <a href="{{ asset('storage/' . $pengajuan->file_surat_pengajuan) }}" target="_blank" class="link-inline">Lihat Surat Pengajuan</a>
                @else - @endif
            </td>
        </tr>
        <tr>
            <th>Status Saat Ini</th>
            <td>
                @if($pengajuan->status === 'diterima')
                    <span class="badge-green">Diterima</span>
                @elseif($pengajuan->status === 'ditolak')
                    <span class="badge-red">Ditolak</span>
                @elseif($pengajuan->status === 'selesai')
                    <span class="badge-gray">Selesai</span>
                @else
                    <span class="badge-yellow">Diajukan</span>
                @endif
            </td>
        </tr>
        <tr><th>Catatan Admin</th><td>{{ $pengajuan->catatan_admin ?? '-' }}</td></tr>
    </table>

    @if($pengajuan->isKelompok())
        <h3 class="section-title">Anggota Kelompok</h3>
        <div class="table-wrap">
            <table class="table-base">
                <thead>
                    <tr class="table-head-row">
                        <th class="table-th">No</th>
                        <th class="table-th">Nama</th>
                        <th class="table-th">NIM</th>
                        <th class="table-th">Kampus</th>
                        <th class="table-th">Peran</th>
                        <th class="table-th">Status</th>
                    </tr>
                </thead>
                <tbody class="table-body">
                    @foreach($pengajuan->kelompok->pengajuans as $anggota)
                        <tr class="table-row">
                            <td class="table-td">{{ $loop->iteration }}</td>
                            <td class="table-td font-medium text-gray-800">{{ $anggota->mahasiswa->user->name ?? '-' }}</td>
                            <td class="table-td">{{ $anggota->mahasiswa->nim ?? '-' }}</td>
                            <td class="table-td">{{ $anggota->mahasiswa->kampus->nama_kampus ?? '-' }}</td>
                            <td class="table-td">
                                <span class="{{ $anggota->mahasiswa_id === $pengajuan->kelompok->ketua_id ? 'badge-blue' : 'badge-gray' }}">
                                    {{ $anggota->mahasiswa_id === $pengajuan->kelompok->ketua_id ? 'Ketua' : 'Anggota' }}
                                </span>
                            </td>
                            <td class="table-td">{{ ucfirst($anggota->status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- ===== Nama Kelompok (diisi admin) ===== --}}
@if($pengajuan->isKelompok())
<div class="card max-w-2xl mb-6">
    <h3 class="section-title mt-0">Nama Kelompok</h3>

    <form action="{{ route('admin.pengajuan.update-nama-kelompok', $pengajuan) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Nama Kelompok</label>
            <input type="text" name="nama_kelompok"
                   value="{{ old('nama_kelompok', $pengajuan->kelompok->nama_kelompok) }}"
                   class="form-input" maxlength="100" placeholder="Contoh: Kelompok 1 - Tim Web">
            @error('nama_kelompok')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Simpan Nama Kelompok</button>
        </div>
    </form>
</div>
@endif

<div class="card max-w-2xl">
    <h3 class="section-title mt-0">Update Status Pengajuan</h3>

    @if($pengajuan->isKelompok())
        <div class="mb-4 rounded-lg bg-blue-50 px-4 py-3 text-sm text-blue-700">
            Perubahan status ini berlaku untuk seluruh {{ $pengajuan->kelompok->pengajuans->count() }} anggota kelompok.
            Saat diterima, kuota yang terpakai sebanyak jumlah anggota.
        </div>
    @endif

    <form action="{{ route('admin.pengajuan.update-status', $pengajuan) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="diajukan" {{ $pengajuan->status == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                <option value="diterima" {{ $pengajuan->status == 'diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="ditolak" {{ $pengajuan->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                <option value="selesai" {{ $pengajuan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Catatan Admin</label>
            <textarea name="catatan_admin" rows="3" class="form-textarea">{{ old('catatan_admin', $pengajuan->catatan_admin) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Simpan Status</button>
            <a href="{{ route('admin.pengajuan.index') }}" class="btn-outline">Kembali</a>
        </div>
    </form>
</div>
@endsection