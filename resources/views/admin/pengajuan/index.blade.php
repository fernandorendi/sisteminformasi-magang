@extends('layouts.master')

@section('title', 'Verifikasi Pengajuan Magang SIMM')

@section('content')
<div class="card">
    <div class="mb-5">
        <h2 class="text-sm font-semibold text-gray-500">Verifikasi &amp; Approval Pengajuan Magang</h2>
    </div>

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">No</th>
                    <th class="table-th">Nama Mahasiswa</th>
                    <th class="table-th">NIM</th>
                    <th class="table-th">Jenis</th>
                    <th class="table-th">Bidang</th>
                    <th class="table-th">Perusahaan</th>
                    <th class="table-th">Periode</th>
                    <th class="table-th">Status</th>
                    <th class="table-th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @php
                    $statusBadge = [
                        'diajukan' => 'badge-yellow',
                        'diterima' => 'badge-green',
                        'ditolak'  => 'badge-red',
                        'selesai'  => 'badge-gray',
                    ];
                @endphp
                @forelse($pengajuans as $item)
                    <tr class="table-row">
                        <td class="table-td">{{ $pengajuans->firstItem() + $loop->index }}</td>
                        <td class="table-td font-medium text-gray-800">{{ $item->mahasiswa->user->name ?? '-' }}</td>
                        <td class="table-td">{{ $item->mahasiswa->nim ?? '-' }}</td>
                        <td class="table-td">
                            @if($item->isKelompok())
                                <span class="badge-blue">Kelompok</span>
                                <p class="mt-1 text-xs text-gray-400">{{ $item->kelompok->nama_kelompok }}</p>
                            @else
                                <span class="badge-gray">Individu</span>
                            @endif
                        </td>
                        <td class="table-td">{{ $item->bidang->nama_bidang ?? '-' }}</td>
                        <td class="table-td">{{ $item->nama_perusahaan }}</td>
                        <td class="table-td whitespace-nowrap text-gray-500">
                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}
                            s/d
                            {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d F Y') }}
                        </td>
                        <td class="table-td">
                            <span class="{{ $statusBadge[$item->status] ?? 'badge-gray' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="table-td text-right">
                            <a href="{{ route('admin.pengajuan.show', $item) }}" class="btn-action">Detail / Verifikasi</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="table-empty">Belum ada pengajuan magang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $pengajuans->links() }}
    </div>
</div>
@endsection