@extends('layouts.master')

@section('title', 'Logbook Mahasiswa SIMM')

@section('content')
<div class="card">
    <h2 class="page-title">Logbook Mahasiswa</h2>

    {{-- Pencarian nama mahasiswa --}}
    <form method="GET" action="{{ route('pembimbing.logbook.index') }}" class="mb-5 flex flex-wrap items-center gap-3">
        <div class="search-wrap">
            <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
            </svg>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama mahasiswa" class="search-input">
        </div>

        <button type="submit" class="btn-primary">Cari</button>

        @if(request()->filled('q'))
            <a href="{{ route('pembimbing.logbook.index') }}" class="btn-outline">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">No</th>
                    <th class="table-th">Mahasiswa</th>
                    <th class="table-th">NIM</th>
                    <th class="table-th">Kampus</th>
                    <th class="table-th">Bidang</th>
                    <th class="table-th">Tanggal</th>
                    <th class="table-th">Kegiatan</th>
                    <th class="table-th">Bukti</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse($logbooks as $item)
                    @php($mhs = $item->pengajuan->mahasiswa ?? null)
                    <tr class="table-row">
                        <td class="table-td">{{ $logbooks->firstItem() + $loop->index }}</td>
                        <td class="table-td font-medium text-gray-800">{{ $mhs->user->name ?? '-' }}</td>
                        <td class="table-td">{{ $mhs->nim ?? '-' }}</td>
                        <td class="table-td">{{ $mhs->kampus->nama_kampus ?? '-' }}</td>
                        <td class="table-td">{{ $item->pengajuan->bidang->nama_bidang ?? '-' }}</td>
                        <td class="table-td whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                        <td class="table-td">{{ $item->kegiatan }}</td>
                        <td class="table-td">
                            @if($item->file_bukti)
                                <a href="{{ asset('storage/' . $item->file_bukti) }}" target="_blank" class="link-inline">Lihat</a>
                            @else - @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="table-empty">Belum ada logbook dari mahasiswa bimbingan Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $logbooks->links() }}</div>
</div>
@endsection