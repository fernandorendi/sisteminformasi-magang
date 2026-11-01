@extends('layouts.master')

@section('title', 'Manajemen User SIMM')

@section('content')
<div class="card" x-data="{ q: '' }">
    <div class="card-header">
        <div class="search-wrap">
            <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
            </svg>
            <input type="text" x-model="q" placeholder="Pencarian" class="search-input">
        </div>
        <a href="{{ route('super-admin.users.create') }}" class="btn-add">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah User
        </a>
    </div>

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">No</th>
                    <th class="table-th">Nama</th>
                    <th class="table-th">Email</th>
                    <th class="table-th">Role</th>
                    <th class="table-th">NIM</th>
                    <th class="table-th">Prodi</th>
                    <th class="table-th">Kampus</th>
                    <th class="table-th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse($users as $user)
                    <tr x-show="q === '' || '{{ strtolower($user->name) }}'.includes(q.toLowerCase())" class="table-row">
                        <td class="table-td">{{ $users->firstItem() + $loop->index }}</td>
                        <td class="table-td font-medium text-gray-800">{{ $user->name }}</td>
                        <td class="table-td text-blue-600">{{ $user->email }}</td>
                        <td class="table-td">
                            <span class="{{ $user->role === 'mahasiswa' ? 'badge-gray' : 'badge-blue' }}">
                                {{ ['super_admin' => 'Super Admin (TIK)', 'admin' => 'Admin (IKP)', 'pembimbing' => 'Pembimbing'][$user->role] ?? 'Mahasiswa' }}
                            </span>
                            @if($user->role === 'pembimbing')
                                <p class="mt-1 text-xs text-gray-400">{{ $user->bidang->nama_bidang ?? 'Belum ada bidang' }}</p>
                            @endif
                        </td>
                        <td class="table-td">{{ $user->mahasiswa->nim ?? '-' }}</td>
                        <td class="table-td">{{ $user->mahasiswa->prodi ?? '-' }}</td>
                        <td class="table-td">{{ $user->mahasiswa->kampus->nama_kampus ?? '-' }}</td>
                        <td class="table-td">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('super-admin.users.show', $user) }}" class="btn-action">Detail</a>

                                {{-- Akun Super Admin tidak bisa diubah/dihapus dari menu ini --}}
                                @if($user->role !== 'super_admin')
                                    <a href="{{ route('super-admin.users.edit', $user) }}" class="btn-action">Edit</a>
                                    <form action="{{ route('super-admin.users.destroy', $user) }}" method="POST"
                                          class="delete-form inline" data-item="user &quot;{{ $user->name }}&quot;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="table-empty">Belum ada data user.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection