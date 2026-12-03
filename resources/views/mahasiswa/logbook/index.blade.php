@extends('layouts.master')

@section('title', 'Logbook Kegiatan SIMM')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="page-title mb-0">Logbook Kegiatan Harian</h2>
        <a href="{{ route('mahasiswa.logbook.create') }}" class="btn-add">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Logbook
        </a>
    </div>

    {{-- Rekap logbook: pratinjau dulu, lalu unduh --}}
    @if($logbooks->isNotEmpty())
        @php
            // Bidang yang pernah dipakai di logbook, untuk pilihan filter rekap
            $daftarBidang = $logbooks
                ->filter(fn ($l) => $l->bidangEfektifId())
                ->mapWithKeys(fn ($l) => [$l->bidangEfektifId() => $l->namaBidang()])
                ->sort();
        @endphp

        <div x-data="{
                buka: false,
                memuat: false,
                src: 'about:blank',
                unduh: '#',
                query() { return new URLSearchParams(new FormData(this.$refs.form)).toString(); },
                lihat() {
                    const dasar = this.$refs.form.action;
                    this.unduh = dasar + '?' + this.query();
                    this.src = dasar + '?mode=lihat&' + this.query();
                    this.memuat = true;
                    this.buka = true;
                },
                tutup() {
                    this.buka = false;
                    this.src = 'about:blank';
                    this.memuat = false;
                }
             }"
             @keydown.escape.window="tutup()">

            <form x-ref="form" action="{{ route('mahasiswa.logbook.rekap') }}" method="GET"
                  class="mb-5 rounded-xl border border-gray-200 bg-gray-50 p-4">
                <p class="text-sm font-semibold text-gray-800">Rekap Logbook</p>
                <p class="mb-3 text-xs text-gray-500">
                    Pilih bidang dan rentang tanggal, klik Pratinjau untuk melihat dulu hasilnya (lengkap dengan foto dokumentasi), lalu unduh jika sudah sesuai.
                    Kosongkan filter untuk merekap seluruh logbook.
                </p>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-4">
                    <div>
                        <label class="form-label" for="rekap_bidang">Bidang</label>
                        <select id="rekap_bidang" name="bidang_id" class="form-select">
                            <option value="">Semua Bidang</option>
                            @foreach($daftarBidang as $idBidang => $namaBidang)
                                <option value="{{ $idBidang }}">{{ $namaBidang }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label" for="rekap_dari">Dari tanggal</label>
                        <input id="rekap_dari" type="date" name="dari" value="{{ request('dari') }}" class="form-input">
                    </div>

                    <div>
                        <label class="form-label" for="rekap_sampai">Sampai tanggal</label>
                        <input id="rekap_sampai" type="date" name="sampai" value="{{ request('sampai') }}" class="form-input">
                    </div>

                    <div>
                        <label class="form-label" for="rekap_status">Status</label>
                        <select id="rekap_status" name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="disetujui">Disetujui</option>
                            <option value="menunggu">Menunggu</option>
                            <option value="revisi">Revisi</option>
                        </select>
                    </div>
                </div>

                <div class="mt-3 flex justify-end gap-2">
                    <button type="button" class="btn-outline" @click="lihat()">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                            <circle cx="12" cy="12" r="3" stroke-width="2" />
                        </svg>
                        Pratinjau
                    </button>
                    <button type="submit" class="btn-primary">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 4v12m0 0l-4-4m4 4l4-4" />
                        </svg>
                        Unduh PDF
                    </button>
                </div>
            </form>

            {{-- Jendela pratinjau --}}
            <div x-show="buka" x-cloak style="position: fixed; inset: 0; z-index: 9999; background: rgba(17, 24, 39, 0.6);">
                <div style="position: absolute; inset: 24px; background: #ffffff; border-radius: 14px; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);">

                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 16px; border-bottom: 1px solid #e5e7eb;">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Pratinjau Rekap Logbook</p>
                            <p class="text-xs text-gray-500">Periksa dulu isi dan fotonya sebelum mengunduh.</p>
                        </div>
                        <div class="flex gap-2">
                            <a :href="unduh" class="btn-primary">Unduh PDF</a>
                            <button type="button" class="btn-outline" @click="tutup()">Tutup</button>
                        </div>
                    </div>

                    <div style="position: relative; flex: 1;">
                        <div x-show="memuat" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; z-index: 2; background: #ffffff; padding-top: 48px; text-align: center; color: #6b7280; font-size: 14px;">
                            Memuat pratinjau...
                        </div>
                        <iframe :src="src" @load="memuat = false" title="Pratinjau rekap logbook"
                                style="width: 100%; height: 100%; border: 0;"></iframe>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">No</th>
                    <th class="table-th">Tanggal</th>
                    <th class="table-th">Seksi</th>
                    <th class="table-th">Kegiatan</th>
                    <th class="table-th">Status</th>
                    <th class="table-th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse($logbooks as $item)
                    <tr class="table-row">
                        <td class="table-td">{{ $loop->iteration }}</td>
                        <td class="table-td whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                        <td class="table-td">{{ $item->namaSeksi() ?? $item->namaBidang() }}</td>
                        <td class="table-td">{{ $item->kegiatan }}</td>
                        <td class="table-td">
                            @if($item->isDisetujui())
                                <span class="badge-green">Disetujui</span>
                            @elseif($item->isRevisi())
                                <span class="badge-red">Revisi</span>
                            @else
                                <span class="badge-yellow">Menunggu</span>
                            @endif

                            {{-- Catatan dari pembimbing saat diminta revisi --}}
                            @if($item->isRevisi() && $item->catatan_pembimbing)
                                <p class="mt-1 text-xs text-red-600">Catatan: {{ $item->catatan_pembimbing }}</p>
                            @endif
                        </td>
                        <td class="table-td">
                            @if($item->isTerkunci())
                                <div class="flex justify-end">
                                    <span class="badge-gray">Terkunci</span>
                                </div>
                            @else
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('mahasiswa.logbook.edit', $item) }}" class="btn-action">Edit</a>
                                    <form action="{{ route('mahasiswa.logbook.destroy', $item) }}" method="POST"
                                          class="delete-form inline" data-item="logbook tanggal {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">Hapus</button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="table-empty">Belum ada logbook kegiatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection