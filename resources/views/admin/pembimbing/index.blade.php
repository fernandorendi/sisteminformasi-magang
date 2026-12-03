@extends('layouts.master')

@section('title', 'Pembimbing Mahasiswa SIMM')

@section('content')
<div class="card">
    <div class="mb-5">
        <h2 class="page-title">Penentuan Pembimbing Mahasiswa</h2>
        <p class="text-sm text-gray-500">
            Pilih pembimbing untuk mahasiswa yang sudah diterima magang. Pilihan hanya berisi pembimbing dari bidang yang sama dengan mahasiswa.
            Anggota dalam satu kelompok boleh memiliki pembimbing yang berbeda.
            @if($totalBelum > 0)
                <span class="font-medium text-yellow-600">{{ $totalBelum }} mahasiswa belum memiliki pembimbing.</span>
            @endif
        </p>
    </div>

    {{-- Ringkasan keputusan pembimbing --}}
    @php
        $nMenunggu = $jumlahPersetujuan['menunggu'] ?? 0;
        $nSetuju = $jumlahPersetujuan['disetujui'] ?? 0;
        $nTolak = $jumlahPersetujuan['ditolak'] ?? 0;
    @endphp
    <div class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
        <a href="{{ route('admin.pembimbing.index', ['persetujuan' => 'menunggu']) }}"
           class="rounded-xl border border-gray-200 bg-white px-4 py-3 hover:bg-gray-50">
            <p class="text-xs text-gray-400">Menunggu keputusan pembimbing</p>
            <p class="mt-1 text-xl font-bold text-yellow-600">{{ $nMenunggu }}</p>
        </a>
        <a href="{{ route('admin.pembimbing.index', ['persetujuan' => 'disetujui']) }}"
           class="rounded-xl border border-gray-200 bg-white px-4 py-3 hover:bg-gray-50">
            <p class="text-xs text-gray-400">Disetujui pembimbing</p>
            <p class="mt-1 text-xl font-bold text-emerald-600">{{ $nSetuju }}</p>
        </a>
        <a href="{{ route('admin.pembimbing.index', ['persetujuan' => 'ditolak']) }}"
           class="rounded-xl border border-gray-200 bg-white px-4 py-3 hover:bg-gray-50">
            <p class="text-xs text-gray-400">Ditolak pembimbing (perlu ganti)</p>
            <p class="mt-1 text-xl font-bold text-rose-600">{{ $nTolak }}</p>
        </a>
    </div>

    {{-- Pencarian + filter --}}
    <x-filter-bar :action="route('admin.pembimbing.index')" name="q" placeholder="Cari kelompok / nama / NIM">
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
            <label>Status Pembimbing</label>
            <div class="filter-control">
                <select name="filter">
                    <option value="">Semua Status Pembimbing</option>
                    <option value="belum" {{ request('filter') === 'belum' ? 'selected' : '' }}>Belum ada pembimbing</option>
                    <option value="sudah" {{ request('filter') === 'sudah' ? 'selected' : '' }}>Sudah ada pembimbing</option>
                </select>
            </div>
        </div>

        <div class="filter-row">
            <label>Keputusan Pembimbing</label>
            <div class="filter-control">
                <select name="persetujuan">
                    <option value="">Semua Keputusan</option>
                    <option value="menunggu" {{ request('persetujuan') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="disetujui" {{ request('persetujuan') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('persetujuan') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
        </div>
    </x-filter-bar>

    @if(request()->filled('q') || request()->filled('bidang_id') || request()->filled('filter') || request()->filled('persetujuan'))
        <p class="filter-result-info">Menampilkan {{ $pengajuans->total() }} hasil sesuai pencarian/filter.</p>
    @endif

    @php
        // Kelompokkan baris pada halaman ini: anggota satu kelompok digabung, individu berdiri sendiri
        $grup = $pengajuans->getCollection()->groupBy(fn ($p) => $p->kelompok_id ? 'k' . $p->kelompok_id : 'i' . $p->id);
        $no = $pengajuans->firstItem() - 1;
        $headerIndividuTampil = false;
    @endphp

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">No</th>
                    <th class="table-th">Nama Mahasiswa</th>
                    <th class="table-th">NIM</th>
                    <th class="table-th">Bidang</th>
                    <th class="table-th">Pembimbing Saat Ini</th>
                    <th class="table-th">Status Persetujuan</th>
                    <th class="table-th">Tentukan Pembimbing</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse($grup as $anggota)
                    @php
                        $kelompok = $anggota->first()->kelompok;
                        $adaKelompok = $anggota->first()->kelompok_id !== null;
                    @endphp

                    @if($adaKelompok)
                        {{-- Judul kelompok --}}
                        <tr class="bg-gray-50">
                            <td class="table-td" colspan="7">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-sm font-semibold text-gray-800">
                                        {{ filled($kelompok->nama_kelompok ?? null) ? $kelompok->nama_kelompok : 'Kelompok (belum diberi nama)' }}
                                    </span>
                                    <span class="text-xs text-gray-400">{{ $anggota->count() }} anggota</span>
                                    <span class="text-xs text-gray-400">· pembimbing tiap anggota dapat dipilih berbeda</span>
                                </div>
                            </td>
                        </tr>
                    @elseif(! $headerIndividuTampil)
                        {{-- Pembatas untuk pengajuan individu (bukan kelompok), tampil sekali --}}
                        @php $headerIndividuTampil = true; @endphp
                        <tr class="bg-gray-50">
                            <td class="table-td" colspan="7">
                                <span class="text-sm font-semibold text-gray-800">Pengajuan Individu</span>
                                <span class="ml-2 text-xs text-gray-400">(bukan kelompok)</span>
                            </td>
                        </tr>
                    @endif

                    @foreach($anggota as $item)
                        @php
                            $no++;
                            $pilihan = $pembimbingPerBidang->get($item->bidang_id, collect());

                            // Data lama tanpa status dianggap "menunggu"
                            $keputusan = $item->persetujuan_pembimbing ?? \App\Models\Pengajuan::PEMBIMBING_MENUNGGU;
                            $ditolak = $item->pembimbing_id && $keputusan === \App\Models\Pengajuan::PEMBIMBING_DITOLAK;
                        @endphp
                        <tr class="table-row {{ $ditolak ? 'bg-rose-50/40' : '' }}">
                            <td class="table-td">{{ $no }}</td>
                            <td class="table-td">
                                <div class="{{ $adaKelompok ? 'border-l-2 border-gray-200 pl-3' : '' }}">
                                    <p class="font-medium text-gray-800">{{ $item->mahasiswa->user->name ?? '-' }}</p>
                                    @if($adaKelompok && $item->isKetua())
                                        <p class="mt-1 text-xs text-gray-400">Ketua kelompok</p>
                                    @endif
                                </div>
                            </td>
                            <td class="table-td">{{ $item->mahasiswa->nim ?? '-' }}</td>
                            <td class="table-td">{{ $item->bidang->nama_bidang ?? '-' }}</td>
                            <td class="table-td">
                                @if($item->pembimbing)
                                    <span class="{{ $ditolak ? 'badge-red' : 'badge-green' }}">{{ $item->pembimbing->name }}</span>
                                @else
                                    <span class="badge-yellow">Belum ditentukan</span>
                                @endif
                            </td>
                            <td class="table-td">
                                @if(! $item->pembimbing_id)
                                    <span class="text-xs text-gray-400">-</span>
                                @elseif($keputusan === \App\Models\Pengajuan::PEMBIMBING_DISETUJUI)
                                    <span class="badge-green">Disetujui</span>
                                    @if($item->persetujuan_pada)
                                        <p class="mt-1 text-xs text-gray-400">{{ $item->persetujuan_pada->translatedFormat('d M Y H:i') }}</p>
                                    @endif
                                @elseif($keputusan === \App\Models\Pengajuan::PEMBIMBING_DITOLAK)
                                    <span class="badge-red">Ditolak</span>
                                    @if($item->persetujuan_pada)
                                        <p class="mt-1 text-xs text-gray-400">{{ $item->persetujuan_pada->translatedFormat('d M Y H:i') }}</p>
                                    @endif
                                    @if($item->catatan_pembimbing)
                                        <p class="mt-1 max-w-xs text-xs text-rose-600">Alasan: {{ $item->catatan_pembimbing }}</p>
                                    @endif
                                    <p class="mt-1 text-xs font-medium text-rose-600">Silakan tunjuk pembimbing lain.</p>
                                @else
                                    <span class="badge-yellow">Menunggu persetujuan</span>
                                @endif
                            </td>
                            <td class="table-td">
                                @if($pilihan->isEmpty())
                                    <span class="text-xs text-gray-400">Belum ada pembimbing di bidang ini</span>
                                @else
                                    <form action="{{ route('admin.pembimbing.update', $item) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <select name="pembimbing_id" class="form-select">
                                            <option value="">— Belum ditentukan —</option>
                                            @foreach($pilihan as $pembimbing)
                                                <option value="{{ $pembimbing->id }}" {{ $item->pembimbing_id == $pembimbing->id ? 'selected' : '' }}>
                                                    {{ $pembimbing->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn-primary btn-sm">Simpan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @empty
                    <tr><td colspan="7" class="table-empty">Belum ada mahasiswa yang diterima magang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $pengajuans->links() }}
    </div>
</div>
@endsection