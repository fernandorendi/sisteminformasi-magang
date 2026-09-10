@extends('layouts.master')

@section('title', 'Logbook Kegiatan SIMM')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="page-title mb-0">Logbook Kegiatan Harian</h2>
        <a href="{{ route('mahasiswa.logbook.create') }}" class="btn-add">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Logbook
        </a>
    </div>

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">No</th>
                    <th class="table-th">Tanggal</th>
                    <th class="table-th">Kegiatan</th>
                    <th class="table-th">Bukti</th>
                    <th class="table-th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse($logbooks as $item)
                    <tr class="table-row">
                        <td class="table-td">{{ $loop->iteration }}</td>
                        <td class="table-td whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                        <td class="table-td">{{ $item->kegiatan }}</td>
                        <td class="table-td">
                            @if($item->file_bukti)
                                <a href="{{ asset('storage/' . $item->file_bukti) }}" target="_blank" class="link-inline">Lihat</a>
                            @else - @endif
                        </td>
                        <td class="table-td">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('mahasiswa.logbook.edit', $item) }}" class="btn-action">Edit</a>
                                <form action="{{ route('mahasiswa.logbook.destroy', $item) }}" method="POST"
                                      class="delete-form inline" data-item="logbook tanggal {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="table-empty">Belum ada logbook kegiatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection