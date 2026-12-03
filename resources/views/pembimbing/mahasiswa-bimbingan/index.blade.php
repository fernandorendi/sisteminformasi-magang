@extends('layouts.master')

@section('title', 'Mahasiswa Bimbingan SIMM')

@section('content')
<div class="card">
    <h2 class="page-title">Mahasiswa Bimbingan</h2>
    <p class="mb-4 text-sm text-gray-500">
        Admin menunjuk Anda sebagai pembimbing mahasiswa berikut. Setujui agar mahasiswa dapat mulai mengisi logbook,
        atau tolak dengan catatan agar admin menunjuk pembimbing lain.
    </p>

    <div class="mb-5 flex flex-wrap gap-2">
        <span class="badge-yellow">Menunggu: {{ $jumlah['menunggu'] ?? 0 }}</span>
        <span class="badge-green">Disetujui: {{ $jumlah['disetujui'] ?? 0 }}</span>
        <span class="badge-red">Ditolak: {{ $jumlah['ditolak'] ?? 0 }}</span>
    </div>

    {{-- Pencarian + filter --}}
    <x-filter-bar :action="route('pembimbing.mahasiswa-bimbingan.index')" name="q" placeholder="Cari nama / NIM mahasiswa">
        <div class="filter-row">
            <label>Status Persetujuan</label>
            <div class="filter-control">
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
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
                    <th class="table-th">Periode</th>
                    <th class="table-th">Status</th>
                    <th class="table-th">Keputusan</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse($pengajuans as $item)
                    <tr class="table-row">
                        <td class="table-td">{{ $pengajuans->firstItem() + $loop->index }}</td>
                        <td class="table-td">
                            <p class="font-medium text-gray-800">{{ $item->mahasiswa->user->name ?? '-' }}</p>
                            @if($item->isKelompok())
                                <p class="mt-1 text-xs text-gray-400">Kelompok: {{ $item->kelompok->nama_kelompok ?? '-' }}</p>
                            @endif
                        </td>
                        <td class="table-td">{{ $item->mahasiswa->nim ?? '-' }}</td>
                        <td class="table-td">{{ $item->mahasiswa->kampus->nama_kampus ?? '-' }}</td>
                        <td class="table-td">
                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M Y') }}
                            s/d
                            {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y') }}
                        </td>
                        <td class="table-td">
                            @if($item->persetujuan_pembimbing === 'disetujui')
                                <span class="badge-green">Disetujui</span>
                            @elseif($item->persetujuan_pembimbing === 'ditolak')
                                <span class="badge-red">Ditolak</span>
                                @if($item->catatan_pembimbing)
                                    <p class="mt-1 text-xs text-gray-500">{{ $item->catatan_pembimbing }}</p>
                                @endif
                            @else
                                <span class="badge-yellow">Menunggu</span>
                            @endif
                        </td>
                        <td class="table-td">
                            @if(in_array($item->persetujuan_pembimbing, [null, 'menunggu'], true))
                                <form action="{{ route('pembimbing.mahasiswa-bimbingan.update', $item) }}" method="POST" class="flex flex-col gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="pengajuan_ref" value="{{ $item->id }}">
                                    <input type="text" name="catatan_pembimbing"
                                           value="{{ old('pengajuan_ref') == $item->id ? old('catatan_pembimbing') : '' }}"
                                           placeholder="Catatan (wajib jika menolak)" class="form-input" maxlength="1000">

                                    @if(old('pengajuan_ref') == $item->id)
                                        @error('catatan_pembimbing')
                                            <p class="text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    @endif

                                    <div class="flex gap-2">
                                        <button type="submit" name="keputusan" value="disetujui" class="btn-primary btn-sm">Setujui</button>
                                        <button type="submit" name="keputusan" value="ditolak" class="btn-outline btn-sm">Tolak</button>
                                    </div>
                                </form>
                            @else
                                <span class="text-xs text-gray-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="table-empty">Belum ada mahasiswa yang ditugaskan kepada Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $pengajuans->links() }}
    </div>
</div>
@endsection