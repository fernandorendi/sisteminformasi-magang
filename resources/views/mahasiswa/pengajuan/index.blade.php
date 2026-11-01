@extends('layouts.master')

@section('title', 'Pengajuan Magang Saya SIMM')

@section('content')
<div class="card">
    <h2 class="page-title">Pengajuan Magang Saya</h2>
    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">No</th>
                    <th class="table-th">Jenis</th>
                    <th class="table-th">Perusahaan</th>
                    <th class="table-th">Periode</th>
                    <th class="table-th">Status</th>
                    <th class="table-th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @php
                    $statusBadge = ['diajukan'=>'badge-yellow','diterima'=>'badge-green','ditolak'=>'badge-red','selesai'=>'badge-gray'];
                @endphp
                @forelse($pengajuans as $item)
                    <tr class="table-row">
                        <td class="table-td">{{ $loop->iteration }}</td>
                        <td class="table-td">
                            @if($item->isKelompok())
                                <span class="badge-blue">Kelompok</span>
                                <p class="mt-1 text-xs text-gray-400">
                                    {{ $item->kelompok->nama_kelompok }} · {{ $item->isKetua() ? 'Ketua' : 'Anggota' }}
                                </p>
                            @else
                                <span class="badge-gray">Individu</span>
                            @endif
                        </td>
                        <td class="table-td font-medium text-gray-800">{{ $item->nama_perusahaan }}</td>
                        <td class="table-td whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}
                            s/d
                            {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d F Y') }}
                        </td>
                        <td class="table-td">
                            <span class="{{ $statusBadge[$item->status] ?? 'badge-gray' }}">{{ ucfirst($item->status) }}</span>
                        </td>
                        <td class="table-td">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('mahasiswa.pengajuan.show', $item) }}" class="btn-action">Detail</a>
                                @if($item->status === 'diajukan' && (! $item->isKelompok() || $item->isKetua()))
                                    <a href="{{ route('mahasiswa.pengajuan.edit', $item) }}" class="btn-action">Edit</a>
                                @endif
                                @if($item->status === 'selesai')
                                    <a href="{{ route('mahasiswa.sertifikat.cetak', $item) }}" class="btn-action">Sertifikat</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="table-empty">Belum ada pengajuan magang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection