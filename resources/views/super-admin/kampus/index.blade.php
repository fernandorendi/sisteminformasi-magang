@extends('layouts.master')

@section('title', 'Data Kampus')

@section('content')
<div class="card" x-data="{ q: '' }">
    <div class="card-header">
        <div class="search-wrap">
            <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
            </svg>
            <input type="text" x-model="q" placeholder="Pencarian" class="search-input">
        </div>
        <a href="{{ route('super-admin.kampus.create') }}" class="btn-add">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Kampus
        </a>
    </div>

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">No</th>
                    <th class="table-th">Nama Kampus</th>
                    <th class="table-th">Kota</th>
                    <th class="table-th">Telepon</th>
                    <th class="table-th">Email</th>
                    <th class="table-th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse($kampus as $item)
                    <tr x-show="q === '' || '{{ strtolower($item->nama_kampus) }}'.includes(q.toLowerCase())" class="table-row">
                        <td class="table-td">{{ $loop->iteration }}</td>
                        <td class="table-td font-medium text-gray-800">{{ $item->nama_kampus }}</td>
                        <td class="table-td">{{ $item->kota }}</td>
                        <td class="table-td">{{ $item->telepon }}</td>
                        <td class="table-td text-blue-600">{{ $item->email }}</td>
                        <td class="table-td">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('super-admin.kampus.show', $item) }}" class="btn-action">Detail</a>
                                <a href="{{ route('super-admin.kampus.edit', $item) }}" class="btn-action">Edit</a>
                                <form action="{{ route('super-admin.kampus.destroy', $item) }}" method="POST"
                                      class="delete-form inline" data-item="kampus &quot;{{ $item->nama_kampus }}&quot;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="table-empty">Belum ada data kampus.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $kampus->links() }}
    </div>
</div>
@endsection
