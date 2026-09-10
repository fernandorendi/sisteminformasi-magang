@extends('layouts.master')

@section('title', 'Form Pendaftaran Magang SIMM')

@section('content')
<div class="card max-w-2xl">
    <h2 class="page-title">Form Pendaftaran Magang</h2>
    <form action="{{ route('mahasiswa.pengajuan.store') }}" method="POST" enctype="multipart/form-data" id="form-pengajuan">
        @csrf

        <div class="form-group">
            <label class="form-label">Bidang Magang</label>
            <select name="bidang_id" id="bidang_id" class="form-select">
                <option value="">-- Pilih Bidang --</option>
                @foreach($bidang as $item)
                    @php
                        $kuotaStatus = ! $item->isRegistrationOpen()
                            ? 'Pendaftaran Ditutup'
                            : ($item->sisa_kuota <= 0 ? 'Kuota Penuh' : 'Tersedia (' . $item->sisa_kuota . ' tempat)');
                    @endphp
                    <option value="{{ $item->id }}" {{ old('bidang_id', $pending['bidang_id'] ?? '') == $item->id ? 'selected' : '' }} @disabled(! $item->isPendaftaranTersedia())>
                        {{ $item->nama_bidang }} — {{ $kuotaStatus }}
                    </option>
                @endforeach
            </select>
        </div>

        <div id="status-bidang" class="mb-4 min-h-[1.5rem] text-sm"></div>

        <div class="form-group">
            <label class="form-label">Nama Perusahaan / Instansi</label>
            <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan', 'Dinas Komunikasi dan Informatika Magetan') }}" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Alamat Perusahaan</label>
            <textarea name="alamat_perusahaan" rows="2" class="form-textarea">{{ old('alamat_perusahaan', 'Jl. Pahlawan No. 1, Magetan, Jawa Timur') }}</textarea>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="form-group">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $pending['tanggal_mulai'] ?? '') }}" class="form-input">
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $pending['tanggal_selesai'] ?? '') }}" class="form-input">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Upload File KHS (PDF, maks 2MB)</label>
            <input type="file" name="file_khs" accept="application/pdf" class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Upload Surat Pengajuan (PDF, maks 2MB)</label>
            <input type="file" name="file_surat_pengajuan" accept="application/pdf" class="form-input">
        </div>

        <div class="form-actions">
            <button type="submit" id="submit-pengajuan" class="btn-primary">Kirim Pendaftaran</button>
            <a href="{{ route('mahasiswa.pengajuan.index') }}" class="btn-outline">Batal</a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('bidang_id');
        const statusBox = document.getElementById('status-bidang');
        const submitBtn = document.getElementById('submit-pengajuan');

        const updateStatus = function () {
            const selected = Array.from(select.options).find(option => option.value === select.value);
            if (!selected || selected.value === '') {
                statusBox.innerHTML = '';
                submitBtn.disabled = false;
                return;
            }

            const label = selected.textContent.trim();
            const isDisabled = selected.disabled;

            if (isDisabled) {
                statusBox.innerHTML = '<strong class="text-red-600">✕ Kuota penuh atau bidang tidak tersedia.</strong>';
                submitBtn.disabled = true;
                return;
            }

            const match = label.match(/Tersedia \((\d+) tempat\)/);
            if (match) {
                statusBox.innerHTML = '<strong class="text-green-600">✓ Tersedia — ' + match[1] + ' tempat tersisa.</strong>';
                submitBtn.disabled = false;
                return;
            }

            statusBox.innerHTML = '<strong class="text-green-600">✓ Tersedia.</strong>';
            submitBtn.disabled = false;
        };

        select.addEventListener('change', updateStatus);
        updateStatus();
    });
</script>
@endsection