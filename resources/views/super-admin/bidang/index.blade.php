@extends('layouts.master')

@section('title', 'Bidang Magang')

@section('content')
<div class="card" x-data="{ q: '' }">
    <div class="card-header">
        <div class="search-wrap">
            <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
            </svg>
            <input type="text" x-model="q" placeholder="Pencarian" class="search-input">
        </div>
        <a href="{{ route('super-admin.bidang.create') }}" class="btn-add">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Bidang
        </a>
    </div>

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">No</th>
                    <th class="table-th">Nama Bidang</th>
                    <th class="table-th">Deskripsi</th>
                    <th class="table-th">Kuota</th>
                    <th class="table-th">Pendaftar</th>
                    <th class="table-th">Sisa</th>
                    <th class="table-th">Periode Pendaftaran</th>
                    <th class="table-th">Ketersediaan</th>
                    <th class="table-th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse($bidang as $item)
                    <tr x-show="q === '' || '{{ strtolower($item->nama_bidang) }}'.includes(q.toLowerCase())" class="table-row">
                        <td class="table-td">{{ $loop->iteration }}</td>
                        <td class="table-td font-medium text-gray-800">{{ $item->nama_bidang }}</td>
                        <td class="table-td text-gray-500">{{ $item->deskripsi ?? '-' }}</td>
                        <td class="table-td">{{ $item->kuota }}</td>
                        <td class="table-td">{{ $item->jumlah_pendaftar }}</td>
                        <td class="table-td">{{ $item->sisa_kuota }}</td>
                        <td class="table-td text-sm">
                            {{ $item->tanggal_buka?->format('d/m/Y') ?? '-' }} s/d<br>
                            {{ $item->tanggal_tutup?->format('d/m/Y') ?? '-' }}
                        </td>
                        <td class="table-td">
                            <span class="{{ $item->isPendaftaranTersedia() ? 'badge-green' : 'badge-red' }}">
                                {{ $item->kuota_status }}
                            </span>
                        </td>
                        <td class="table-td">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('super-admin.bidang.show', $item) }}" class="btn-action">Detail</a>
                                <a href="{{ route('super-admin.bidang.edit', $item) }}" class="btn-action">Edit</a>
                                <form action="{{ route('super-admin.bidang.destroy', $item) }}" method="POST"
                                      class="delete-form inline" data-item="bidang &quot;{{ $item->nama_bidang }}&quot;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="table-empty">Belum ada data bidang magang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $bidang->links() }}
    </div>
</div>
@endsection
