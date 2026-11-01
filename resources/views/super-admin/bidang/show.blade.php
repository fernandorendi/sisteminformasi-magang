@extends('layouts.master')

@section('title', 'Detail Bidang SIMM')

@section('content')
<div class="card mb-6">
    <h2 class="page-title">Detail Bidang Magang</h2>
    <table class="detail-table">
        <tr><th>Nama Bidang</th><td>{{ $bidang->nama_bidang }}</td></tr>
        <tr><th>Deskripsi</th><td>{{ $bidang->deskripsi ?? '-' }}</td></tr>
        <tr><th>Kuota</th><td>{{ $bidang->kuota }}</td></tr>
        <tr><th>Jumlah Pendaftar</th><td>{{ $bidang->jumlah_pendaftar }}</td></tr>
        <tr><th>Sisa Kuota</th><td>{{ $bidang->sisa_kuota }}</td></tr>
        <tr><th>Tanggal Buka Pendaftaran</th><td>{{ $bidang->tanggal_buka?->format('d/m/Y') ?? '-' }}</td></tr>
        <tr><th>Tanggal Tutup Pendaftaran</th><td>{{ $bidang->tanggal_tutup?->format('d/m/Y') ?? '-' }}</td></tr>
        <tr><th>Ketersediaan</th><td><span class="{{ $bidang->isPendaftaranTersedia() ? 'badge-green' : 'badge-red' }}">{{ $bidang->kuota_status }}</span></td></tr>
    </table>

    <div class="form-actions">
        <a href="{{ route('super-admin.bidang.edit', $bidang) }}" class="btn-primary">Edit</a>
        <a href="{{ route('super-admin.bidang.index') }}" class="btn-outline">Kembali</a>
    </div>
</div>

<div class="card">
    <h3 class="section-title mt-0">Daftar Pengajuan pada Bidang Ini</h3>
    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">No</th>
                    <th class="table-th">Mahasiswa</th>
                    <th class="table-th">NIM</th>
                    <th class="table-th">Status</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @php
                    $statusBadge = ['diajukan'=>'badge-yellow','diterima'=>'badge-green','ditolak'=>'badge-red','selesai'=>'badge-gray'];
                @endphp
                @forelse($bidang->pengajuans as $item)
                    <tr class="table-row">
                        <td class="table-td">{{ $loop->iteration }}</td>
                        <td class="table-td">{{ $item->mahasiswa->user->name ?? '-' }}</td>
                        <td class="table-td">{{ $item->mahasiswa->nim ?? '-' }}</td>
                        <td class="table-td">
                            <span class="{{ $statusBadge[$item->status] ?? 'badge-gray' }}">{{ ucfirst($item->status) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="table-empty">Belum ada mahasiswa yang mendaftar pada bidang ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
