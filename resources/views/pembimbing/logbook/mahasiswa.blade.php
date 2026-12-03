@extends('layouts.master')

@section('title', 'Detail Logbook Mahasiswa SIMM')

@section('content')
@php
    $mhs = $pengajuan->mahasiswa;
    $nMenunggu = $logbooks->where('status', \App\Models\Logbook::STATUS_MENUNGGU)->count();
    $nSetuju = $logbooks->where('status', \App\Models\Logbook::STATUS_DISETUJUI)->count();
    $nRevisi = $logbooks->where('status', \App\Models\Logbook::STATUS_REVISI)->count();
@endphp

{{-- Identitas mahasiswa --}}
<div class="card mb-6">
    <h2 class="page-title">Detail Logbook Mahasiswa</h2>

    <table class="detail-table">
        <tr><th>Mahasiswa</th><td>{{ $mhs->user->name ?? '-' }}</td></tr>
        <tr><th>NIM</th><td>{{ $mhs->nim ?? '-' }}</td></tr>
        <tr><th>Kampus</th><td>{{ $mhs->kampus->nama_kampus ?? '-' }}</td></tr>
        <tr><th>Bidang</th><td>{{ $pengajuan->bidang->nama_bidang ?? '-' }}</td></tr>
        <tr>
            <th>Ringkasan Logbook</th>
            <td>
                <div class="flex flex-wrap gap-2">
                    <span class="badge-yellow">Menunggu: {{ $nMenunggu }}</span>
                    <span class="badge-green">Disetujui: {{ $nSetuju }}</span>
                    <span class="badge-red">Revisi: {{ $nRevisi }}</span>
                </div>
            </td>
        </tr>
    </table>
</div>

{{-- Daftar logbook (klik untuk membuka kegiatan, bukti, dan verifikasi) --}}
<div class="card">
    <h3 class="section-title mt-0">Daftar Logbook ({{ $logbooks->count() }})</h3>

    <div class="space-y-3">
        @forelse($logbooks as $item)
            @php
                // Form yang barusan gagal divalidasi tetap terbuka dan menampilkan isian sebelumnya
                $ini = (string) old('logbook_id') === (string) $item->id;
                $ext = $item->file_bukti ? strtolower(pathinfo($item->file_bukti, PATHINFO_EXTENSION)) : null;
            @endphp

            <details class="rounded-xl border border-gray-200 bg-white" {{ $item->isMenunggu() || $ini ? 'open' : '' }}>
                <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-2 px-4 py-3">
                    <div>
                        <span class="font-medium text-gray-800">
                            {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                        </span>
                        <span class="ml-2 text-sm text-gray-500">{{ \Illuminate\Support\Str::limit($item->kegiatan, 60) }}</span>
                    </div>
                    @if($item->isDisetujui())
                        <span class="badge-green">Disetujui</span>
                    @elseif($item->isRevisi())
                        <span class="badge-red">Revisi</span>
                    @else
                        <span class="badge-yellow">Menunggu</span>
                    @endif
                </summary>

                <div class="border-t border-gray-100 px-4 py-4">
                    <table class="detail-table">
                        <tr><th>Tanggal Kegiatan</th><td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td></tr>
                        <tr><th>Tanggal Dibuat</th><td>{{ $item->created_at ? $item->created_at->translatedFormat('d F Y H:i') : '-' }}</td></tr>
                        <tr><th>Kegiatan</th><td class="whitespace-pre-line">{{ $item->kegiatan }}</td></tr>
                        <tr>
                            <th>Bukti</th>
                            <td>
                                @if($item->file_bukti)
                                    @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                                        <a href="{{ asset('storage/' . $item->file_bukti) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $item->file_bukti) }}" alt="Bukti kegiatan"
                                                 class="max-h-64 rounded-lg border border-gray-200">
                                        </a>
                                    @else
                                        <a href="{{ asset('storage/' . $item->file_bukti) }}" target="_blank" class="link-inline">Lihat / Unduh Bukti</a>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @if($item->diverifikasi_pada)
                            <tr>
                                <th>Diverifikasi</th>
                                <td>
                                    {{ $item->verifikator->name ?? '-' }}
                                    &middot; {{ $item->diverifikasi_pada->translatedFormat('d F Y H:i') }}
                                </td>
                            </tr>
                        @endif
                        @if($item->catatan_pembimbing)
                            <tr><th>Catatan Pembimbing</th><td class="whitespace-pre-line">{{ $item->catatan_pembimbing }}</td></tr>
                        @endif
                    </table>

                    {{-- Verifikasi logbook --}}
                    <h4 class="section-title">Verifikasi Logbook</h4>
                    <form action="{{ route('pembimbing.logbook.update-status', $item) }}" method="POST" class="max-w-2xl">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="logbook_id" value="{{ $item->id }}">

                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">-- Pilih status --</option>
                                <option value="disetujui" {{ ($ini ? old('status') : $item->status) === 'disetujui' ? 'selected' : '' }}>Setujui</option>
                                <option value="revisi" {{ ($ini ? old('status') : $item->status) === 'revisi' ? 'selected' : '' }}>Minta Revisi</option>
                            </select>
                            @if($ini)
                                @error('status') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div class="form-group">
                            <label class="form-label">Catatan untuk Mahasiswa (wajib diisi jika minta revisi)</label>
                            <textarea name="catatan_pembimbing" rows="3" class="form-textarea">{{ $ini ? old('catatan_pembimbing') : $item->catatan_pembimbing }}</textarea>
                            @if($ini)
                                @error('catatan_pembimbing') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">Simpan Verifikasi</button>
                        </div>
                    </form>
                </div>
            </details>
        @empty
            <p class="table-empty">Mahasiswa ini belum membuat logbook.</p>
        @endforelse
    </div>

    <div class="form-actions mt-5">
        <a href="{{ route('pembimbing.logbook.index') }}" class="btn-outline">Kembali</a>
    </div>
</div>
@endsection