@extends('layouts.master')

@section('title', 'Form Pendaftaran Magang SIMM')

@section('content')
<div class="card max-w-2xl">
    <h2 class="page-title">Form Pendaftaran Magang</h2>
    <form action="{{ route('mahasiswa.pengajuan.store') }}" method="POST" enctype="multipart/form-data" id="form-pengajuan">
        @csrf

        {{-- ===== Jenis pendaftaran: Individu / Kelompok ===== --}}
        @php
            $anggotaAwal = collect(old('anggota_nim', ['']))
                ->map(fn ($nim) => ['nim' => (string) $nim, 'nama' => '', 'kampus' => '', 'status' => 'idle', 'pesan' => ''])
                ->values();
            if ($anggotaAwal->isEmpty()) {
                $anggotaAwal = collect([['nim' => '', 'nama' => '', 'kampus' => '', 'status' => 'idle', 'pesan' => '']]);
            }
        @endphp

        <div x-data="formKelompok({
                tipe: @js(old('tipe', 'individu')),
                anggota: @js($anggotaAwal),
                maks: {{ $maksAnggota }},
                urlCek: @js(route('mahasiswa.pengajuan.cek-anggota'))
            })"
            x-init="init()">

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
                    <p class="form-label">Anggota Kelompok</p>

                    <template x-for="(a, i) in anggota" :key="i">
                        <div class="mb-3">
                            <div class="flex gap-2">
                                <input type="text" name="anggota_nim[]" x-model="a.nim"
                                       @input.debounce.500ms="cekNim(i)"
                                       @blur="cekNim(i)"
                                       :placeholder="'NIM anggota ' + (i + 1)" class="form-input"
                                       autocomplete="off">
                                <button type="button" class="btn-outline" x-show="anggota.length > 1"
                                        @click="hapus(i)">Hapus</button>
                            </div>

                            {{-- Nama anggota muncul otomatis setelah NIM diisi --}}
                            <input type="text" class="form-input mt-2 bg-gray-100"
                                   :value="a.status === 'ok' ? a.nama : ''"
                                   :placeholder="a.status === 'loading' ? 'Mencari...' : 'Nama anggota (otomatis)'"
                                   readonly tabindex="-1">

                            <p class="mt-1 text-xs text-green-600" x-show="a.status === 'ok'"
                               x-text="'✓ ' + a.kampus"></p>
                            <p class="mt-1 text-xs text-red-600" x-show="a.status === 'error'"
                               x-text="'✕ ' + a.pesan"></p>
                        </div>
                    </template>

                    <button type="button" class="btn-outline mt-1 text-sm"
                            x-show="anggota.length < maks" @click="tambah()">
                        + Tambah Anggota
                    </button>

                    <p class="mt-3 text-xs text-gray-500">
                        Maksimal {{ $maksAnggota }} anggota selain ketua. Anggota harus sudah punya akun SIMM,
                        sudah melengkapi profil (NIM), dan berasal dari kampus yang sama dengan ketua.
                        Setiap orang menempati 1 slot kuota.
                    </p>
                </div>
            </template>
        </div>

        <div class="form-group">
            <label class="form-label">Bidang Magang</label>
            <select name="bidang_id" id="bidang_id" class="form-select">
                <option value="">Pilih Bidang</option>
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

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="form-group">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                       value="{{ old('tanggal_mulai', $pending['tanggal_mulai'] ?? '') }}" class="form-input">
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                       min="{{ old('tanggal_mulai', $pending['tanggal_mulai'] ?? '') }}"
                       value="{{ old('tanggal_selesai', $pending['tanggal_selesai'] ?? '') }}" class="form-input">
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
    // Komponen Alpine untuk form kelompok
    function formKelompok(cfg) {
        return {
            tipe: cfg.tipe,
            anggota: cfg.anggota,
            maks: cfg.maks,
            urlCek: cfg.urlCek,

            init() {
                // Isi ulang nama anggota jika halaman kembali dengan old input (validasi gagal)
                this.anggota.forEach((a, i) => { if (a.nim) this.cekNim(i); });
            },

            tambah() {
                if (this.anggota.length < this.maks) {
                    this.anggota.push({ nim: '', nama: '', kampus: '', status: 'idle', pesan: '' });
                }
            },

            hapus(i) {
                this.anggota.splice(i, 1);
            },

            async cekNim(i) {
                const a = this.anggota[i];
                if (!a) return;

                const nim = (a.nim || '').trim();
                if (nim === '') {
                    a.status = 'idle'; a.nama = ''; a.kampus = ''; a.pesan = '';
                    return;
                }

                // NIM ganda di antara anggota
                const dobel = this.anggota.some((x, idx) => idx !== i && (x.nim || '').trim() === nim);
                if (dobel) {
                    a.status = 'error'; a.nama = ''; a.kampus = ''; a.pesan = 'NIM ini sudah dimasukkan di anggota lain.';
                    return;
                }

                a.status = 'loading';
                try {
                    const res = await fetch(this.urlCek + '?nim=' + encodeURIComponent(nim), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin',
                    });
                    const data = await res.json();

                    // abaikan hasil lama jika NIM sudah berubah saat menunggu respon
                    if ((this.anggota[i]?.nim || '').trim() !== nim) return;

                    if (data.found) {
                        a.status = 'ok'; a.nama = data.nama; a.kampus = data.kampus; a.pesan = '';
                    } else {
                        a.status = 'error'; a.nama = ''; a.kampus = ''; a.pesan = data.message || 'NIM tidak valid.';
                    }
                } catch (e) {
                    a.status = 'error'; a.nama = ''; a.kampus = ''; a.pesan = 'Gagal memeriksa NIM. Coba lagi.';
                }
            },
        };
    }

    // Status kuota bidang (kode asli, tidak diubah)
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