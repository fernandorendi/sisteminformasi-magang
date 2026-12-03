@extends('layouts.master')

@section('title', 'Pengajuan dari Landing Page SIMM')

@section('content')
<div class="card">
    <h2 class="page-title">Pengajuan Magang dari Landing Page</h2>

    {{-- Pencarian + filter --}}
    <x-filter-bar :action="route('admin.pengajuan-publik.index')" name="q" placeholder="Cari nama / NIM / kode">
        <div class="filter-row">
            <label>Status</label>
            <div class="filter-control">
                <select name="status">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\PengajuanPublik::STATUS as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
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
                    <th class="table-th">Kode</th>
                    <th class="table-th">Nama</th>
                    <th class="table-th">NIM</th>
                    <th class="table-th">Universitas</th>
                    <th class="table-th">Bidang</th>
                    <th class="table-th">Tanggal</th>
                    <th class="table-th">Status</th>
                    <th class="table-th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse ($pengajuans as $item)
                    <tr class="table-row">
                        <td class="table-td">{{ $pengajuans->firstItem() + $loop->index }}</td>
                        <td class="table-td whitespace-nowrap text-xs">{{ $item->kode }}</td>
                        <td class="table-td font-medium text-gray-800">{{ $item->nama }}</td>
                        <td class="table-td">{{ $item->nim }}</td>
                        <td class="table-td">{{ $item->universitas }}</td>
                        <td class="table-td">{{ $item->bidang->nama_bidang ?? '-' }}</td>
                        <td class="table-td whitespace-nowrap text-gray-500">{{ $item->created_at->translatedFormat('d M Y H:i') }}</td>
                        <td class="table-td"><span class="{{ $item->badgeClass() }}">{{ $item->labelStatus() }}</span></td>
                        <td class="table-td text-right">
                            <a href="{{ route('admin.pengajuan-publik.show', $item) }}" class="btn-action">Detail / Verifikasi</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="table-empty">Belum ada pengajuan dari landing page.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $pengajuans->links() }}</div>
</div>
@endsection