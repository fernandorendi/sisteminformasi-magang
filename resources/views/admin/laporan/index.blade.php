@extends('layouts.master')

@section('title', 'Laporan & Rekapitulasi SIMM')

@section('content')
<div class="card mb-6">
    <h2 class="page-title">Laporan &amp; Rekapitulasi Magang</h2>

    <form action="{{ route('admin.laporan.index') }}" method="GET" id="filterForm" class="filter-bar">
        <div class="search-box">
            <svg class="search-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/>
                <path d="M20 20L16.65 16.65" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>

            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Pencarian" autocomplete="off">

            <button type="button" class="filter-toggle-btn" id="filterToggleBtn" aria-label="Buka filter">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 5H20L14 12.5V19L10 21V12.5L4 5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        <div class="filter-panel" id="filterPanel">
            <div class="filter-row">
                <label>Bidang</label>
                <div class="filter-control">
                    <select name="bidang_id">
                        <option value="">Semua Bidang</option>
                        @foreach($bidang as $item)
                            <option value="{{ $item->id }}" {{ request('bidang_id') == $item->id ? 'selected' : '' }}>{{ $item->nama_bidang }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="filter-row">
                <label>Bulan</label>
                <div class="filter-control">
                    <select name="bulan">
                        <option value="">Semua Bulan</option>
                        @php
                            $namaBulan = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
                        @endphp
                        @foreach($namaBulan as $angka => $nama)
                            <option value="{{ $angka }}" {{ request('bulan') == $angka ? 'selected' : '' }}>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="filter-row">
                <label>Tahun</label>
                <div class="filter-control">
                    <select name="tahun">
                        <option value="">Semua Tahun</option>
                        @for($tahun = now()->year + 1; $tahun >= now()->year - 4; $tahun--)
                            <option value="{{ $tahun }}" {{ request('tahun') == $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="filter-row">
                <label>Kampus</label>
                <div class="filter-control">
                    <select name="kampus_id">
                        <option value="">Semua Kampus</option>
                        @foreach($kampus as $item)
                            <option value="{{ $item->id }}" {{ request('kampus_id') == $item->id ? 'selected' : '' }}>{{ $item->nama_kampus }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="filter-row sm:col-span-2 lg:col-span-4">
                <label>Status</label>
                <div class="filter-control filter-checkbox-group">
                    <label class="filter-checkbox">
                        <input type="checkbox" name="status[]" value="diajukan" {{ in_array('diajukan', (array) request('status', [])) ? 'checked' : '' }}>
                        <span>Diajukan</span>
                    </label>
                    <label class="filter-checkbox">
                        <input type="checkbox" name="status[]" value="diterima" {{ in_array('diterima', (array) request('status', [])) ? 'checked' : '' }}>
                        <span>Diterima</span>
                    </label>
                    <label class="filter-checkbox">
                        <input type="checkbox" name="status[]" value="ditolak" {{ in_array('ditolak', (array) request('status', [])) ? 'checked' : '' }}>
                        <span>Ditolak</span>
                    </label>
                    <label class="filter-checkbox">
                        <input type="checkbox" name="status[]" value="selesai" {{ in_array('selesai', (array) request('status', [])) ? 'checked' : '' }}>
                        <span>Selesai</span>
                    </label>
                </div>
            </div>

            <div class="filter-panel-footer">
                <a href="{{ route('admin.laporan.index') }}" class="filter-reset-link">Reset semua filter</a>
                <button type="submit" class="btn-primary">Terapkan Filter</button>
            </div>
        </div>
    </form>

    @if(request('search') || request('bidang_id') || request('bulan') || request('tahun') || request('kampus_id') || request('status'))
        <p class="filter-result-info">Menampilkan {{ $pengajuans->count() }} hasil sesuai pencarian/filter.</p>
    @endif

    <div class="mb-4 flex gap-4 text-sm">
        <a href="{{ route('admin.laporan.pdf', request()->query()) }}" class="link-inline">Download PDF</a>
        <a href="{{ route('admin.laporan.excel', request()->query()) }}" class="link-inline">Download Excel</a>
    </div>

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">No</th>
                    <th class="table-th">Nama Mahasiswa</th>
                    <th class="table-th">NIM</th>
                    <th class="table-th">Kampus</th>
                    <th class="table-th">Bidang</th>
                    <th class="table-th">Perusahaan</th>
                    <th class="table-th">Periode</th>
                    <th class="table-th">Status</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @php
                    $statusBadge = ['diajukan'=>'badge-yellow','diterima'=>'badge-green','ditolak'=>'badge-red','selesai'=>'badge-gray'];
                @endphp
                @forelse($pengajuans as $item)
                    <tr class="table-row">
                        <td class="table-td">{{ $loop->iteration }}</td>
                        <td class="table-td">{{ $item->mahasiswa->user->name ?? '-' }}</td>
                        <td class="table-td">{{ $item->mahasiswa->nim ?? '-' }}</td>
                        <td class="table-td">{{ $item->mahasiswa->kampus->nama_kampus ?? '-' }}</td>
                        <td class="table-td">{{ $item->bidang->nama_bidang ?? '-' }}</td>
                        <td class="table-td">{{ $item->nama_perusahaan }}</td>
                        <td class="table-td whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}
                            s/d
                            {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d F Y') }}
                        </td>
                        <td class="table-td">
                            <span class="{{ $statusBadge[$item->status] ?? 'badge-gray' }}">{{ ucfirst($item->status) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="table-empty">Tidak ada data yang cocok dengan pencarian.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="stat-grid">
    <div class="card"><p class="stat-label">Total Pengajuan</p><h4 class="stat-value">{{ $pengajuans->count() }}</h4></div>
    <div class="card"><p class="stat-label">Diajukan</p><h4 class="stat-value text-yellow-600">{{ $pengajuans->where('status','diajukan')->count() }}</h4></div>
    <div class="card"><p class="stat-label">Diterima</p><h4 class="stat-value text-green-600">{{ $pengajuans->where('status','diterima')->count() }}</h4></div>
    <div class="card"><p class="stat-label">Ditolak</p><h4 class="stat-value text-red-600">{{ $pengajuans->where('status','ditolak')->count() }}</h4></div>
</div>
@endsection