@extends('layouts.master')

@section('title', 'Pengajuan Magang Saya SIMM')

@section('content')
    @if($pengajuans->isEmpty())
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-semibold text-gray-800">Pengajuan Magang Saya</h1>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white px-6 py-12 text-center">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                     class="h-8 w-8" aria-hidden="true">
                    <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 3 14 8 19 8"></polyline>
                    <line x1="12" y1="12" x2="12" y2="18"></line>
                    <line x1="9" y1="15" x2="15" y2="15"></line>
                </svg>
            </div>

            <h2 class="mb-2 text-lg font-semibold text-gray-800">Belum ada pengajuan magang</h2>
            <p class="mx-auto mb-6 max-w-md text-sm text-gray-500">
                Profil Anda sudah lengkap. Klik tombol di bawah untuk memilih bidang dan mengajukan magang.
            </p>

            <a href="{{ route('mahasiswa.pengajuan.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                     class="h-4 w-4 shrink-0" aria-hidden="true">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Ajukan Magang Sekarang
            </a>
        </div>
    @else
        @php
            $statusBadge = ['diajukan'=>'badge-yellow','diterima'=>'badge-green','ditolak'=>'badge-red','selesai'=>'badge-gray'];
        @endphp

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-lg font-semibold text-gray-800">Pengajuan Magang Saya</h1>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full table-fixed text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 text-xs font-semibold uppercase tracking-wide text-gray-400">
                            <th class="w-[34%] px-4 py-3 !text-left" style="text-align:left">Bidang</th>
                            <th class="w-[38%] px-4 py-3 !text-left" style="text-align:left">Periode</th>
                            <th class="w-[14%] px-4 py-3 !text-left" style="text-align:left">Status</th>
                            <th class="w-[14%] px-4 py-3 !text-right" style="text-align:right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($pengajuans as $item)
                            <tr>
                                <td class="px-4 py-4 text-gray-700">{{ $item->bidang->nama_bidang ?? '-' }}</td>
                                <td class="px-4 py-4 text-gray-700">
                                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}
                                    s/d
                                    {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d F Y') }}
                                </td>
                                <td class="px-4 py-4">
                                    <span class="{{ $statusBadge[$item->status] ?? 'badge-gray' }}">{{ ucfirst($item->status) }}</span>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <a href="{{ route('mahasiswa.pengajuan.show', $item) }}"
                                           class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">Detail</a>

                                        @if($item->status === 'diajukan')
                                            <a href="{{ route('mahasiswa.pengajuan.edit', $item) }}"
                                               class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">Edit</a>
                                        @endif

                                        @if($item->status === 'selesai')
                                            <a href="{{ route('mahasiswa.sertifikat.cetak', $item) }}"
                                               class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">Cetak Sertifikat</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection