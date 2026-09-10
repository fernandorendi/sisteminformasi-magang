@extends('layouts.master')

@section('title', 'Pesan Masuk - SIMM')

@section('content')
<div class="card">
    <h2 class="page-title">Pesan dari Mahasiswa</h2>

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">Tanggal</th>
                    <th class="table-th">Nama Mahasiswa</th>
                    <th class="table-th">NIM</th>
                    <th class="table-th">Isi Pesan</th>
                    <th class="table-th">Status Telegram</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse($pesans as $item)
                    <tr class="table-row">
                        <td class="table-td whitespace-nowrap">{{ $item->created_at->translatedFormat('d F Y H:i') }}</td>
                        <td class="table-td font-medium text-gray-800">{{ $item->mahasiswa->user->name ?? '-' }}</td>
                        <td class="table-td">{{ $item->mahasiswa->nim ?? '-' }}</td>
                        <td class="table-td">{{ $item->isi_pesan }}</td>
                        <td class="table-td">
                            @if($item->terkirim_telegram)
                                <span class="badge-green">Terkirim</span>
                            @else
                                <span class="badge-red">Gagal</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="table-empty">Belum ada pesan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $pesans->links() }}
    </div>
</div>
@endsection