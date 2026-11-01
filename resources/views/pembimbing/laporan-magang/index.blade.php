@extends('layouts.master')

@section('title', 'Verifikasi Laporan Magang - SIMM')

@section('content')
<div class="card">
    <h2 class="page-title">Verifikasi Laporan Magang</h2>

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">No</th>
                    <th class="table-th">Mahasiswa</th>
                    <th class="table-th">NIM</th>
                    <th class="table-th">Judul Laporan</th>
                    <th class="table-th">Tanggal Kirim</th>
                    <th class="table-th">Status</th>
                    <th class="table-th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse($laporans as $item)
                    <tr class="table-row">
                        <td class="table-td">{{ $laporans->firstItem() + $loop->index }}</td>
                        <td class="table-td font-medium text-gray-800">{{ $item->mahasiswa->user->name ?? '-' }}</td>
                        <td class="table-td">{{ $item->mahasiswa->nim ?? '-' }}</td>
                        <td class="table-td">{{ $item->judul }}</td>
                        <td class="table-td whitespace-nowrap">{{ $item->created_at->translatedFormat('d F Y') }}</td>
                        <td class="table-td">
                            @if($item->status === 'disetujui')
                                <span class="badge-green">Disetujui</span>
                            @elseif($item->status === 'revisi')
                                <span class="badge-red">Revisi</span>
                            @else
                                <span class="badge-yellow">Menunggu</span>
                            @endif
                        </td>
                        <td class="table-td text-right">
                            <a href="{{ route('pembimbing.laporan-magang.show', $item) }}" class="btn-action">Detail / Verifikasi</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="table-empty">Belum ada laporan magang dari mahasiswa bimbingan Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $laporans->links() }}
    </div>
</div>
@endsection