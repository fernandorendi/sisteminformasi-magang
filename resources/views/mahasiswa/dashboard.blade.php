@extends('layouts.master')

@section('title', 'Dashboard Mahasiswa SIMM')

@section('content')
<div class="card mb-6">
    <h2 class="page-title">Dashboard Mahasiswa</h2>
    @if($mahasiswa)
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 text-sm">
            <div><p class="stat-label">NIM</p><p class="font-medium text-gray-800">{{ $mahasiswa->nim }}</p></div>
            <div><p class="stat-label">Program Studi</p><p class="font-medium text-gray-800">{{ $mahasiswa->prodi }}</p></div>
            <div><p class="stat-label">Kampus</p><p class="font-medium text-gray-800">{{ $mahasiswa->kampus->nama_kampus ?? '-' }}</p></div>
        </div>
    @else
        <p class="text-sm text-gray-500">Data mahasiswa belum lengkap. Silakan lengkapi profil Anda.</p>
    @endif
</div>

<div class="card">
    <h3 class="section-title mt-0">Riwayat Pengajuan</h3>
    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">Bidang</th>
                    <th class="table-th">Status</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse($pengajuans ?? [] as $p)
                    <tr class="table-row">
                        <td class="table-td">{{ $p->bidang->nama_bidang ?? '-' }}</td>
                        <td class="table-td">{{ ucfirst($p->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="table-empty">Belum ada pengajuan magang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection