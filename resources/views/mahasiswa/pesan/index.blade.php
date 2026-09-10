@extends('layouts.master')

@section('title', 'Pesan Saya SIMM')

@section('content')
<div class="card mb-6">
    <div class="card-header">
        <h2 class="page-title mb-0">Riwayat Pesan Saya</h2>
        <a href="{{ route('mahasiswa.pesan.create') }}" class="btn-add">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Kirim Pesan Baru
        </a>
    </div>

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">Tanggal</th>
                    <th class="table-th">Isi Pesan</th>
                    <th class="table-th">Status</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse($riwayat as $item)
                    <tr class="table-row">
                        <td class="table-td whitespace-nowrap">{{ $item->created_at->translatedFormat('d F Y H:i') }}</td>
                        <td class="table-td">{{ $item->isi_pesan }}</td>
                        <td class="table-td">
                            @if($item->terkirim_telegram)
                                <span class="badge-green">Terkirim</span>
                            @else
                                <span class="badge-red">Gagal Terkirim</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="table-empty">Belum ada pesan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection