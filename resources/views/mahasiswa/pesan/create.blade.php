@extends('layouts.master')

@section('title', 'Hubungi Admin SIMM')

@section('content')
<div class="card mb-6 max-w-2xl">
    <h2 class="page-title">Hubungi Admin</h2>

    <form action="{{ route('mahasiswa.pesan.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label">Pesan</label>
            <textarea name="isi_pesan" rows="4" placeholder="Tulis pesan Anda di sini..." class="form-textarea">{{ old('isi_pesan') }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Kirim Pesan</button>
        </div>
    </form>
</div>

<div class="card">
    <h3 class="section-title mt-0">Riwayat Pesan Saya</h3>

    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr class="table-head-row">
                    <th class="table-th">Tanggal</th>
                    <th class="table-th">Isi Pesan</th>
                    <th class="table-th">Status</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse($riwayat as $item)
                    <tr class="table-row">
                        <td class="table-td whitespace-nowrap">{{ $item->created_at->translatedFormat('d F Y H:i') }}</td>
                        <td class="table-td">{{ $item->isi_pesan }}</td>
                        <td class="table-td">
                            @if($item->terkirim_telegram)
                                <span class="badge-green">Terkirim</span>
                            @else
                                <span class="badge-red">Gagal Terkirim</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="table-empty">Belum ada pesan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection