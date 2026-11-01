@extends('layouts.master')

@section('title', 'Form Pendaftaran Magang SIMM')

@section('content')
<div class="card max-w-2xl">
    <h2 class="page-title">Form Pendaftaran Magang</h2>
    <form action="{{ route('mahasiswa.pengajuan.store') }}" method="POST" enctype="multipart/form-data" id="form-pengajuan">
        @csrf

        {{-- ===== Jenis pendaftaran: Individu / Kelompok ===== --}}
        <div x-data='{ tipe: @json(old("tipe", "individu")), anggota: @json(old("anggota_nim") ?: [""]), maks: {{ $maksAnggota }} }'>

            <div class="form-group">
                <label class="form-label">Jenis Pendaftaran</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex cursor-pointer items-center gap-2 rounded-lg border p-3 text-sm"
                           :class="tipe === 'individu' ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-gray-200 text-gray-600'">
                        <input type="radio" name="tipe" value="individu" x-model="tipe">
                        Individu
                    </label>
                    <label class="flex cursor-pointer items-center gap-2 rounded-lg border p-3 text-sm"
                           :class="tipe === 'kelompok' ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-gray-200 text-gray-600'">
                        <input type="radio" name="tipe" value="kelompok" x-model="tipe">
                        Kelompok
                    </label>
                </div>
            </div>

            <template x-if="tipe === 'kelompok'">
                <div class="mb-5 rounded-xl border border-blue-100 bg-blue-50/50 p-4">
                    <div class="form-group">
                        <label class="form-label">Nama Kelompok</label>
                        <input type="text" name="nama_kelompok" value="{{ old('nama_kelompok') }}"
                               placeholder="" class="form-input">
                    </div>

                    <p class="form-label">NIM Anggota</p>

                    <template x-for="(nim, i) in anggota" :key="i">
                        <div class="mb-2 flex gap-2">
                            <input type="text" name="anggota_nim[]" x-model="anggota[i]"
                                   :placeholder="'NIM anggota ' + (i + 1)" class="form-input">
                            <button type="button" class="btn-outline" x-show="anggota.length > 1"
                                    @click="anggota.splice(i, 1)">Hapus</button>
                        </div>
                    </template>

                    <button type="button" class="btn-outline mt-1 text-sm"
                            x-show="anggota.length < maks" @click="anggota.push('')">
                        + Tambah Anggota
                    </button>

                    <p class="mt-3 text-xs text-gray-500">
                        Maksimal {{ $maksAnggota }} anggota selain ketua. Setiap anggota harus sudah memiliki akun SIMM
                        dan sudah melengkapi profil (NIM). Setiap orang menempati 1 slot kuota.
                    </p>
                </div>
            </template>
        </div>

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
            <label class="form-label">Nama Perusahaan</label>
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