@extends('layouts.master')

@section('title', 'Verifikasi Logbook Mahasiswa SIMM')

@section('content')
<div class="card">
    <h2 class="page-title">Verifikasi Logbook Mahasiswa</h2>

    {{-- Ringkasan jumlah per status --}}
    <div class="mb-5 flex flex-wrap items-center gap-2 text-sm">
        <a href="{{ route('pembimbing.logbook.index', ['status' => 'menunggu']) }}" class="badge-yellow">Menunggu: {{ $jumlah['menunggu'] ?? 0 }}</a>
        <a href="{{ route('pembimbing.logbook.index', ['status' => 'disetujui']) }}" class="badge-green">Disetujui: {{ $jumlah['disetujui'] ?? 0 }}</a>
        <a href="{{ route('pembimbing.logbook.index', ['status' => 'revisi']) }}" class="badge-red">Revisi: {{ $jumlah['revisi'] ?? 0 }}</a>
    </div>

    {{-- Pencarian nama mahasiswa + filter status --}}
    <x-filter-bar :action="route('pembimbing.logbook.index')" name="q" placeholder="Cari nama mahasiswa">
        <div class="filter-row">
            <label>Status</label>
            <div class="filter-control">
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="revisi" {{ request('status') === 'revisi' ? 'selected' : '' }}>Revisi</option>
                </select>
            </div>
        </div>
    </x-filter-bar>

    @if(request()->filled('q') || request()->filled('status'))
        <p class="filter-result-info">Menampilkan {{ $pengajuans->total() }} hasil sesuai pencarian/filter.</p>
    @endif

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">No</th>
                    <th class="table-th">Mahasiswa</th>
                    <th class="table-th">NIM</th>
                    <th class="table-th">Kampus</th>
                    <th class="table-th">Bidang</th>
                    <th class="table-th">Total Logbook</th>
                    <th class="table-th">Menunggu</th>
                    <th class="table-th">Disetujui</th>
                    <th class="table-th">Revisi</th>
                    <th class="table-th">Logbook Terakhir</th>
                    <th class="table-th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse($pengajuans as $item)
                    @php($mhs = $item->mahasiswa)
                    <tr class="table-row">
                        <td class="table-td">{{ $pengajuans->firstItem() + $loop->index }}</td>
                        <td class="table-td font-medium text-gray-800">{{ $mhs->user->name ?? '-' }}</td>
                        <td class="table-td">{{ $mhs->nim ?? '-' }}</td>
                        <td class="table-td">{{ $mhs->kampus->nama_kampus ?? '-' }}</td>
                        <td class="table-td">{{ $item->bidang->nama_bidang ?? '-' }}</td>
                        <td class="table-td">{{ $item->logbooks_count }}</td>
                        <td class="table-td">
                            @if($item->menunggu_count > 0)
                                <span class="badge-yellow">{{ $item->menunggu_count }}</span>
                            @else
                                0
                            @endif
                        </td>
                        <td class="table-td">{{ $item->disetujui_count }}</td>
                        <td class="table-td">
                            @if($item->revisi_count > 0)
                                <span class="badge-red">{{ $item->revisi_count }}</span>
                            @else
                                0
                            @endif
                        </td>
                        <td class="table-td whitespace-nowrap">
                            {{ $item->logbooks_max_tanggal ? \Carbon\Carbon::parse($item->logbooks_max_tanggal)->translatedFormat('d F Y') : '-' }}
                        </td>
                        <td class="table-td">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('pembimbing.logbook.mahasiswa', $item) }}" class="btn-action">Lihat Logbook</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="11" class="table-empty">Belum ada logbook dari mahasiswa bimbingan Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $pengajuans->links() }}</div>
</div>
@endsection