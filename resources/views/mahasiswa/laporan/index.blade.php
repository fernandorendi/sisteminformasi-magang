@extends('layouts.master')

@section('title', 'Laporan Magang SIMM')

@section('content')
@if($pengajuanBelumLapor->isNotEmpty())
<div class="card mb-6">
    <h2 class="page-title">Buat Laporan Baru</h2>
    <p class="mb-4 text-sm text-gray-500">Pilih pengajuan magang yang ingin Anda buatkan laporannya:</p>

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">Bidang</th>
                    <th class="table-th">Perusahaan</th>
                    <th class="table-th">Status</th>
                    <th class="table-th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @php
                    $statusBadge = ['diajukan'=>'badge-yellow','diterima'=>'badge-green','ditolak'=>'badge-red','selesai'=>'badge-gray'];
                @endphp
                @foreach($pengajuanBelumLapor as $item)
                    <tr class="table-row">
                        <td class="table-td">{{ $item->bidang->nama_bidang ?? '-' }}</td>
                        <td class="table-td">{{ $item->nama_perusahaan }}</td>
                        <td class="table-td">
                            <span class="{{ $statusBadge[$item->status] ?? 'badge-gray' }}">{{ ucfirst($item->status) }}</span>
                        </td>
                        <td class="table-td text-right">
                            <a href="{{ route('mahasiswa.laporan.create', $item) }}" class="btn-action">Buat Laporan</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="card">
    <h2 class="page-title">Riwayat Laporan Saya</h2>

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">No</th>
                    <th class="table-th">Judul</th>
                    <th class="table-th">Bidang</th>
                    <th class="table-th">Tanggal Kirim</th>
                    <th class="table-th">Status</th>
                    <th class="table-th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse($laporans as $item)
                    <tr class="table-row">
                        <td class="table-td">{{ $loop->iteration }}</td>
                        <td class="table-td font-medium text-gray-800">{{ $item->judul }}</td>
                        <td class="table-td">{{ $item->pengajuan->bidang->nama_bidang ?? '-' }}</td>
                        <td class="table-td whitespace-nowrap">{{ $item->created_at->translatedFormat('d F Y') }}</td>
                        <td class="table-td">
                            @if($item->status === 'disetujui')
                                <span class="badge-green">Disetujui</span>
                            @elseif($item->status === 'revisi')
                                <span class="badge-red">Perlu Revisi</span>
                            @else
                                <span class="badge-yellow">Menunggu Tinjauan</span>
                            @endif
                        </td>
                        <td class="table-td text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('mahasiswa.laporan.show', $item) }}" class="btn-action">Detail</a>
                                @if($item->status === 'revisi')
                                    <a href="{{ route('mahasiswa.laporan.edit', $item) }}" class="btn-action">Perbaiki</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="table-empty">Belum ada laporan magang yang dikirim.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection