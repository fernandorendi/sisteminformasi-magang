@extends('layouts.master')

@section('title', 'Tambah Logbook SIMM')

@section('content')
<div class="card max-w-2xl">
    <h2 class="page-title">Tambah Logbook Kegiatan</h2>

    @if($pengajuans->isEmpty())
        <p class="mb-3 text-sm text-gray-500">Logbook hanya bisa diisi setelah pendaftaran <strong>diterima</strong>, Anda sudah <strong>registrasi</strong>, dan <strong>pembimbing menyetujui</strong> Anda sebagai mahasiswa bimbingan.</p>
        <a href="{{ route('mahasiswa.pengajuan.index') }}" class="btn-outline">Lihat Pengajuan Saya</a>
    @else
        @php
            // Periode & pembimbing per pengajuan, dipakai untuk keterangan di atas form
            $infoPengajuan = $pengajuans->mapWithKeys(fn ($p) => [
                'p' . $p->id => [
                    'periode' => \Carbon\Carbon::parse($p->tanggal_mulai)->translatedFormat('d M Y')
                        . ' s/d ' . \Carbon\Carbon::parse($p->tanggal_selesai)->translatedFormat('d M Y'),
                    'pembimbing' => $p->pembimbing->name ?? '-',
                ],
            ]);
        @endphp

        <form action="{{ route('mahasiswa.logbook.store') }}" method="POST">
            @csrf

            <div x-data="{ dipilih: '{{ old('pengajuan_id', $pengajuans->first()->id) }}', info: @js($infoPengajuan) }">

                {{-- Jika punya lebih dari satu pengajuan, pilih periode magangnya --}}
                @if($pengajuans->count() > 1)
                    <div class="form-group">
                        <label class="form-label" for="pengajuan_id">Periode Magang</label>
                        <select id="pengajuan_id" name="pengajuan_id" class="form-select" x-model="dipilih">
                            @foreach($pengajuans as $p)
                                <option value="{{ $p->id }}">
                                    {{ \Carbon\Carbon::parse($p->tanggal_mulai)->translatedFormat('d M Y') }}
                                    s/d {{ \Carbon\Carbon::parse($p->tanggal_selesai)->translatedFormat('d M Y') }}
                                    ({{ $p->bidang->nama_bidang ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="pengajuan_id" value="{{ $pengajuans->first()->id }}">
                @endif

                <div class="mb-4 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3" x-show="info['p' + dipilih]">
                    <p class="text-xs text-gray-500">
                        Periode magang:
                        <span class="font-semibold text-gray-800" x-text="info['p' + dipilih] ? info['p' + dipilih].periode : ''"></span>
                    </p>
                    <p class="text-xs text-gray-500">
                        Pembimbing:
                        <span class="font-semibold text-gray-800" x-text="info['p' + dipilih] ? info['p' + dipilih].pembimbing : ''"></span>
                    </p>
                </div>
            </div>

            {{-- Seksi/subbagian sesuai bidang pengajuan mahasiswa --}}
            @include('mahasiswa.logbook._bidang-seksi', [
                'pengajuans' => $pengajuans,
                'pengajuanAwal' => old('pengajuan_id', $pengajuans->first()->id),
                'seksiAwal' => old('seksi_id'),
            ])

            <div class="form-group">
                <label class="form-label" for="tanggal">Tanggal</label>
                <input id="tanggal" type="date" name="tanggal"
                       value="{{ old('tanggal') }}"
                       class="form-input">
                <p class="mt-1 text-xs text-gray-500">Anda dapat memilih tanggal hari ini maupun tanggal sebelumnya (mundur).</p>
            </div>

            <div class="form-group">
                <label class="form-label" for="kegiatan">Kegiatan</label>
                <textarea id="kegiatan" name="kegiatan" rows="3" class="form-textarea">{{ old('kegiatan') }}</textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Simpan Logbook</button>
                <a href="{{ route('mahasiswa.logbook.index') }}" class="btn-outline">Batal</a>
            </div>
        </form>
    @endif
</div>
@endsection