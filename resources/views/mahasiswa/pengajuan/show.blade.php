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
                    Kelompok{{ $pengajuan->kelompok->nama_kelompok ? ' ' . $pengajuan->kelompok->nama_kelompok : '' }}
                    ({{ $pengajuan->isKetua() ? 'Anda sebagai Ketua' : 'Anda sebagai Anggota' }})
                @else
                    Individu
                @endif
            </td>
        </tr>
        <tr><th>Bidang Magang</th><td>{{ $pengajuan->bidang->nama_bidang ?? '-' }}</td></tr>
        <tr>
            <th>Pembimbing Bidang</th>
            <td>{{ $pengajuan->bidang?->pembimbings->pluck('name')->implode(', ') ?: 'Belum ditentukan' }}</td>
        </tr>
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
                    <a href="{{ asset('storage/' . $pengajuan->file_khs) }}" target="_blank" class="link-inline">Lihat File</a>
                @else - @endif
            </td>
        </tr>
        <tr>
            <th>File Surat Pengajuan</th>
            <td>
                @if($pengajuan->file_surat_pengajuan)
                    <a href="{{ asset('storage/' . $pengajuan->file_surat_pengajuan) }}" target="_blank" class="link-inline">Lihat File</a>
                @else - @endif
            </td>
        </tr>
        <tr><th>Status</th><td>{{ ucfirst($pengajuan->status) }}</td></tr>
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
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="form-actions">
        <a href="{{ route('mahasiswa.pengajuan.index') }}" class="btn-outline">Kembali</a>
    </div>
</div>
@endsection