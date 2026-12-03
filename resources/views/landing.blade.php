<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - SIMM Dinas Kominfo Magetan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>[x-cloak]{display:none !important}html{scroll-behavior:smooth}section[id]{scroll-margin-top:5rem}
        /* Form rapi (tidak bergantung pada build Tailwind) */
        .simm-form{display:flex;flex-direction:column;gap:1.25rem;background:#fff;border:1px solid #e5e7eb;border-radius:1rem;padding:2rem;box-shadow:0 1px 3px rgba(16,24,40,.08)}
        .simm-row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1.25rem}
        .simm-form>div,.simm-row>div{min-width:0}
        .simm-form label{display:block;margin-bottom:.5rem;font-size:.875rem;font-weight:500;color:#344054}
        .simm-form input[type=text],.simm-form input[type=date],.simm-form select{display:block;width:100%;height:2.75rem;box-sizing:border-box;padding:0 1rem;border:1px solid #d0d5dd;border-radius:.625rem;background-color:#fff;font-size:.875rem;color:#344054}
        .simm-form input[type=file]{display:block;width:100%;box-sizing:border-box;padding:.375rem;border:1px solid #d0d5dd;border-radius:.625rem;background:#fff;font-size:.875rem;color:#667085}
        .simm-form input[type=file]::file-selector-button{margin-right:.75rem;padding:.5rem 1rem;border:0;border-radius:.5rem;background:#eff6ff;color:#2563eb;font-weight:500;cursor:pointer}
        .simm-form input[type=file]::file-selector-button:hover{background:#dbeafe}
        .simm-form input:focus,.simm-form select:focus{outline:none;border-color:#60a5fa;box-shadow:0 0 0 3px #dbeafe}
        .simm-form p{margin:.375rem 0 0}
        .simm-btn{display:block;width:100%;margin-top:.25rem;padding:.8rem 1rem;border:0;border-radius:.75rem;background:#3b82f6;color:#fff;font-size:.875rem;font-weight:600;cursor:pointer;box-shadow:0 8px 16px -6px rgba(59,130,246,.45);transition:background .15s}
        .simm-btn:hover{background:#2563eb}
        .simm-tipe{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem}
        .simm-tipe label{display:flex;align-items:center;gap:.75rem;margin:0;padding:.85rem 1rem;border:1px solid #d0d5dd;border-radius:.75rem;cursor:pointer;background:#fff;transition:border-color .15s,background .15s}
        .simm-tipe label:has(input:checked){border-color:#3b82f6;background:#eff6ff}
        .simm-tipe strong{display:block;font-size:.875rem;color:#101828}
        .simm-tipe small{display:block;font-size:.75rem;color:#667085}
        .simm-tipe input{width:1rem;height:1rem;accent-color:#3b82f6;flex-shrink:0}
        .simm-anggota{display:flex;flex-direction:column;gap:1rem;padding:1.25rem;border:1px dashed #cbd5e1;border-radius:.75rem;background:#f9fafb}
        .simm-anggota-head{display:flex;align-items:center;justify-content:space-between}
        .simm-anggota-head strong{font-size:.875rem;color:#101828}
        .simm-link-hapus{border:0;background:none;color:#ef4444;font-size:.8rem;font-weight:500;cursor:pointer}
        .simm-btn-outline{display:block;width:100%;padding:.7rem 1rem;border:1px dashed #3b82f6;border-radius:.75rem;background:#fff;color:#2563eb;font-size:.875rem;font-weight:600;cursor:pointer}
        .simm-btn-outline:hover{background:#eff6ff}
        .simm-form .simm-note{font-size:.75rem;color:#98a2b3}
        @media (max-width:640px){.simm-tipe{grid-template-columns:1fr}.simm-row{grid-template-columns:1fr}.simm-form{padding:1.25rem}}
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-gray-700 antialiased">

    {{-- ===== NAVBAR ===== --}}
    <header class="sticky top-0 z-50 border-b border-gray-100 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logo-kominfo.png') }}" alt="Logo Kominfo" class="h-9 w-9 object-contain">
                <div>
                    <p class="text-sm font-bold leading-none text-gray-800">SIMM</p>
                    <p class="text-[11px] text-gray-400">Diskominfo Magetan</p>
                </div>
            </div>

            <nav class="hidden items-center gap-8 text-sm font-medium text-gray-600 md:flex">
                <a href="#beranda" class="text-blue-500">Beranda</a>
                <a href="#bidang" class="hover:text-blue-500">Bidang Magang</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="rounded-lg bg-blue-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-600">
                        Ke Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden text-sm font-medium text-gray-600 hover:text-blue-500 sm:block">Login</a>
                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-blue-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-600">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- ===== HERO ===== --}}
    <section id="beranda" class="relative overflow-hidden bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-6 py-16 md:py-24 lg:grid-cols-2">
            <div>
                <h1 class="text-4xl font-extrabold leading-tight text-gray-900 sm:text-5xl">
                    Kelola <span class="text-blue-500">magang</span><br>
                    mahasiswa jadi lebih<br>mudah
                </h1>
                <p class="mt-5 max-w-md text-gray-500">
                    Sistem Informasi Magang Dinas Komunikasi dan Informatika Kabupaten Magetan
                    ajukan, verifikasi, catat logbook, dan unduh sertifikat magang dalam satu platform digital.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    @guest
                        <a href="{{ route('register') }}"
                           class="rounded-lg bg-blue-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-200 hover:bg-blue-600">
                            Daftar Sekarang
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}"
                           class="rounded-lg bg-blue-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-200 hover:bg-blue-600">
                            Ke Dashboard Saya
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    {{-- ===== BIDANG MAGANG ===== --}}
    <section id="bidang" class="bg-gray-50 py-20">
        <div class="mx-auto max-w-7xl px-6">

            <div class="mb-10 text-center">
                <p class="text-xs font-semibold uppercase tracking-widest text-blue-500">Peluang belajar di Diskominfo</p>
                <h2 class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl">
                    Bidang <span class="text-blue-500">Magang</span>
                </h2>
                <p class="mx-auto mt-2 max-w-xl text-sm text-gray-500">
                    Pilih bidang untuk melihat detail dan menentukan tanggal mulai magang
                </p>
            </div>

            {{-- Pencarian nama bidang (digeser ke bawah: mt-10) --}}
            <form method="GET" action="{{ route('landing') }}#bidang"
                  class="mx-auto mb-14 mt-10 flex max-w-2xl gap-3"
                  style="margin-top: 2.5rem; margin-bottom: 3.5rem;">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari bidang, contoh: teknologi"
                       class="w-full rounded-xl border-gray-200 bg-white px-4 py-3 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-blue-100">
                <button type="submit"
                        class="rounded-xl bg-blue-500 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-600">
                    Cari
                </button>
                @if ($search)
                    <a href="{{ route('landing') }}#bidang"
                       class="rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-600 hover:bg-gray-100">Reset</a>
                @endif
            </form>

            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Daftar bidang yang masih buka --}}
            @if ($bidangs->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center">
                    <h3 class="text-lg font-semibold text-gray-800">Belum ada bidang magang yang dibuka.</h3>
                    <p class="mt-2 text-sm text-gray-500">Coba ubah kata pencarian atau kembali lagi nanti.</p>
                </div>
            @else
                <div class="grid items-stretch gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($bidangs as $bidang)
                        <article class="flex h-full flex-col rounded-2xl border border-gray-200 bg-white p-8 shadow-sm transition hover:shadow-lg">
                            {{-- Baris atas: nama instansi + status --}}
                            <div class="flex items-center justify-between gap-4">
                                <p class="text-sm text-gray-400">Diskominfo Magetan</p>
                                <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $bidang->sisa_pendaftar > 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                    {{ $bidang->sisa_pendaftar > 0 ? 'Dibuka' : 'Penuh' }}
                                </span>
                            </div>

                            <h3 class="mt-3 min-h-[4.5rem] text-xl font-semibold leading-9 text-gray-900">{{ $bidang->nama_bidang }}</h3>

                            <p class="mt-2 flex-1 text-sm leading-7 text-gray-500">
                                {{ $bidang->deskripsi ?: 'Informasi bidang magang akan segera diperbarui.' }}
                            </p>

                            <div class="mt-6 border-t border-gray-100"></div>

                            <p class="mt-5 text-sm text-gray-400">
                                Pendaftaran dibuka sampai :
                                <span class="font-semibold text-red-500">{{ $bidang->tanggal_tutup->translatedFormat('d F Y') }}</span>
                            </p>

                            {{-- Kotak statistik --}}
                            <div class="mt-4 grid grid-cols-3 divide-x divide-gray-100 rounded-xl border border-gray-100 bg-white py-4 text-center">
                                <div><strong class="block text-lg text-gray-900">{{ $bidang->kuota }}</strong><span class="text-xs text-gray-400">Kuota</span></div>
                                <div><strong class="block text-lg text-gray-900">{{ $bidang->pendaftar_count }}</strong><span class="text-xs text-gray-400">Diterima</span></div>
                                <div><strong class="block text-lg text-blue-500">{{ $bidang->sisa_pendaftar }}</strong><span class="text-xs text-gray-400">Sisa</span></div>
                            </div>

                            <a href="{{ route('bidang-magang.show', $bidang) }}"
                               class="mt-6 block rounded-xl bg-blue-500 py-3 text-center text-sm font-semibold text-white transition hover:bg-blue-600">
                                Lihat Detail &amp; Pilih Tanggal <span aria-hidden="true">→</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ===== PENGAJUAN MAGANG (tanpa login) ===== --}}
    <section id="ajukan" class="bg-white py-20">
        <div class="mx-auto max-w-3xl px-6">
            <div class="mb-10 text-center" style="margin-bottom: 3rem;">
                <p class="text-xs font-semibold uppercase tracking-widest text-blue-500">Langsung dari beranda</p>
                <h2 class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl">
                    Pengajuan <span class="text-blue-500">Magang</span>
                </h2>
                <p class="mx-auto mt-2 max-w-xl text-sm text-gray-500">
                </p>
            </div>

            @php $errForm = $errors->getBag('pengajuanPublik'); @endphp

            @if ($errForm->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600">
                    <p class="mb-1 font-semibold">Pengajuan belum terkirim:</p>
                    <ul class="list-disc space-y-0.5 pl-5">
                        @foreach ($errForm->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($bidangForm->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 px-6 py-12 text-center">
                    <h3 class="text-lg font-semibold text-gray-800">Pendaftaran sedang ditutup</h3>
                    <p class="mt-2 text-sm text-gray-500">Belum ada bidang magang yang dibuka. Silakan kembali lagi nanti.</p>
                </div>
            @else
                <form method="POST" action="{{ route('pengajuan-publik.store') }}" enctype="multipart/form-data"
                      class="simm-form"
                      x-data="{
                          kampus: '{{ old('kampus_id') }}',
                          mulai: '{{ old('tanggal_mulai') }}',
                          tipe: '{{ old('tipe', 'individu') }}',
                          anggota: {{ Js::from(collect(old('anggota', []))->map(fn ($a) => ['nim' => $a['nim'] ?? '', 'nama' => $a['nama'] ?? ''])->values()) }},
                          maks: {{ \App\Models\PengajuanPublik::MAKS_ANGGOTA }},
                          tambah() { if (this.anggota.length < this.maks) this.anggota.push({ nim: '', nama: '' }) },
                          hapus(i) { this.anggota.splice(i, 1) },
                          setTipe(t) { this.tipe = t; if (t === 'kelompok' && this.anggota.length === 0) this.tambah() }
                      }">
                    @csrf

                    {{-- Jenis pengajuan --}}
                    <div>
                        <label>Jenis Pengajuan <span class="text-red-500">*</span></label>
                        <div class="simm-tipe">
                            <label>
                                <input type="radio" name="tipe" value="individu" x-model="tipe" @change="setTipe('individu')">
                                <span><strong>Individu</strong><small>Mengajukan sendiri</small></span>
                            </label>
                            <label>
                                <input type="radio" name="tipe" value="kelompok" x-model="tipe" @change="setTipe('kelompok')">
                                <span><strong>Kelompok</strong><small>Ketua + maksimal {{ \App\Models\PengajuanPublik::MAKS_ANGGOTA }} anggota</small></span>
                            </label>
                        </div>
                    </div>

                    {{-- Data pemohon / ketua --}}
                    <div class="simm-row">
                        <div>
                            <label for="nama"><span x-text="tipe === 'kelompok' ? 'Nama Lengkap Ketua' : 'Nama Lengkap'">Nama Lengkap</span> <span class="text-red-500">*</span></label>
                            <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required maxlength="150" placeholder="Nama sesuai KTM">
                        </div>
                        <div>
                            <label for="nim"><span x-text="tipe === 'kelompok' ? 'NIM Ketua' : 'NIM'">NIM</span> <span class="text-red-500">*</span></label>
                            <input id="nim" name="nim" type="text" value="{{ old('nim') }}" required maxlength="50" placeholder="Contoh: 22010001">
                        </div>
                    </div>

                    <div>
                        <label for="kampus_id">Universitas / Kampus <span class="text-red-500">*</span></label>
                        <select id="kampus_id" name="kampus_id" required x-model="kampus">
                            <option value="">-- Pilih universitas / kampus --</option>
                            @foreach ($kampusList as $k)
                                <option value="{{ $k->id }}" @selected(old('kampus_id') == $k->id)>{{ $k->nama_kampus }}</option>
                            @endforeach
                            <option value="lainnya" @selected(old('kampus_id') === 'lainnya')>Lainnya (tidak ada di daftar)</option>
                        </select>
                    </div>

                    <div x-show="kampus === 'lainnya'" x-cloak>
                        <label for="universitas_lain">Nama Universitas / Kampus <span class="text-red-500">*</span></label>
                        <input id="universitas_lain" name="universitas_lain" type="text" value="{{ old('universitas_lain') }}" maxlength="150"
                               :required="kampus === 'lainnya'" placeholder="Tuliskan nama universitas / kampus Anda">
                    </div>

                    <div>
                        <label for="bidang_id">Bidang Magang <span class="text-red-500">*</span></label>
                        <select id="bidang_id" name="bidang_id" required>
                            <option value="">-- Pilih bidang --</option>
                            @foreach ($bidangForm as $b)
                                <option value="{{ $b->id }}" @selected(old('bidang_id') == $b->id)>{{ $b->nama_bidang }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tanggal mulai & selesai magang --}}
                    <div class="simm-row">
                        <div>
                            <label for="tanggal_mulai">Tanggal Mulai Magang <span class="text-red-500">*</span></label>
                            <input id="tanggal_mulai" name="tanggal_mulai" type="date" required
                                value="{{ old('tanggal_mulai') }}" x-model="mulai">
                        </div>
                        <div>
                            <label for="tanggal_selesai">Tanggal Selesai Magang <span class="text-red-500">*</span></label>
                            <input id="tanggal_selesai" name="tanggal_selesai" type="date" required
                                value="{{ old('tanggal_selesai') }}" :min="mulai">
                        </div>
                    </div>

                    <div class="simm-row">
                        <div>
                            <label for="file_khs"><span x-text="tipe === 'kelompok' ? 'File KHS Ketua (PDF)' : 'File KHS (PDF)'">File KHS (PDF)</span> <span class="text-red-500">*</span></label>
                            <input id="file_khs" name="file_khs" type="file" accept="application/pdf" required>
                            <p class="simm-note">Maksimal 2 MB.</p>
                        </div>
                        <div>
                            <label for="file_surat_pengajuan">Surat Pengajuan Magang (PDF) <span class="text-red-500">*</span></label>
                            <input id="file_surat_pengajuan" name="file_surat_pengajuan" type="file" accept="application/pdf" required>
                            <p class="simm-note">Maksimal 2 MB.</p>
                        </div>
                    </div>

                    {{-- Anggota kelompok --}}
                    <template x-if="tipe === 'kelompok'">
                        <div style="display:flex;flex-direction:column;gap:1rem">
                            <template x-for="(a, i) in anggota" :key="i">
                                <div class="simm-anggota">
                                    <div class="simm-anggota-head">
                                        <strong x-text="'Anggota ' + (i + 1)"></strong>
                                        <button type="button" class="simm-link-hapus" @click="hapus(i)" x-show="anggota.length > 1">Hapus</button>
                                    </div>
                                    <div class="simm-row">
                                        <div>
                                            <label>Nama Lengkap <span class="text-red-500">*</span></label>
                                            <input type="text" :name="'anggota[' + i + '][nama]'" x-model="a.nama" maxlength="150" placeholder="Nama sesuai KTM" required>
                                        </div>
                                        <div>
                                            <label>NIM <span class="text-red-500">*</span></label>
                                            <input type="text" :name="'anggota[' + i + '][nim]'" x-model="a.nim" maxlength="50" placeholder="NIM anggota" required>
                                        </div>
                                    </div>
                                    <div>
                                        <label>File KHS (PDF) <span class="text-red-500">*</span></label>
                                        <input type="file" :name="'anggota[' + i + '][file_khs]'" accept="application/pdf" required>
                                        <p class="simm-note">Maksimal 2 MB.</p>
                                    </div>
                                </div>
                            </template>
                            <button type="button" class="simm-btn-outline" @click="tambah()" x-show="anggota.length < maks">+ Tambah Anggota</button>
                            <p class="simm-note" style="margin:0">Surat pengajuan magang cukup satu untuk seluruh kelompok. Berkas yang sudah dipilih perlu diunggah ulang jika terjadi kesalahan pengisian.</p>
                        </div>
                    </template>

                    <button type="submit" class="simm-btn">Kirim Pengajuan</button>
                </form>
            @endif
        </div>
    </section>

    {{-- ===== CEK STATUS PENGAJUAN ===== --}}
    <section id="cek-status" class="bg-gray-50 py-20">
        <div class="mx-auto max-w-3xl px-6">
            <div class="mb-10 text-center" style="margin-bottom: 3rem;">
                <p class="text-xs font-semibold uppercase tracking-widest text-blue-500">Pantau pengajuan Anda</p>
                <h2 class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl">
                    Cek <span class="text-blue-500">Status</span> Pengajuan
                </h2>
            </div>

            {{-- Notifikasi setelah pengajuan terkirim --}}
            @if (session('pengajuan_berhasil'))
                @php $ok = session('pengajuan_berhasil'); @endphp
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-6 text-center">
                    <p class="text-sm font-semibold text-emerald-700">Pengajuan berhasil dikirim!</p>
                    <p class="mt-3 text-xs text-emerald-600">Simpan kode pengajuan Anda:</p>
                    <p class="mt-1 select-all text-2xl font-extrabold tracking-widest text-emerald-700">{{ $ok['kode'] }}</p>
                    <p class="mt-2 text-xs text-emerald-600">Gunakan kode ini bersama NIM <strong>{{ $ok['nim'] }}</strong> untuk mengecek status.</p>
                </div>
            @endif

            @php $errCek = $errors->getBag('cekStatus'); @endphp

            <form method="POST" action="{{ route('pengajuan-publik.cek-status') }}" class="simm-form">
                @csrf
                <div class="simm-row">
                    <div>
                        <label for="cek_kode">Kode Pengajuan</label>
                        <input id="cek_kode" name="kode" type="text" required maxlength="20" placeholder="MGG-XXXXXXXX"
                               value="{{ old('kode', session('pengajuan_berhasil.kode')) }}" style="text-transform:uppercase">
                        @if ($errCek->has('kode'))<p class="mt-1 text-xs text-red-500">{{ $errCek->first('kode') }}</p>@endif
                    </div>
                    <div>
                        <label for="cek_nim">NIM</label>
                        <input id="cek_nim" name="nim" type="text" required maxlength="50" placeholder="NIM Anda"
                               value="{{ old('nim', session('pengajuan_berhasil.nim')) }}">
                        @if ($errCek->has('nim'))<p class="mt-1 text-xs text-red-500">{{ $errCek->first('nim') }}</p>@endif
                    </div>
                </div>
                <button type="submit" class="simm-btn">Cek Status</button>
            </form>

            @if (session('cek_status_gagal'))
                <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-center text-sm text-red-600">
                    {{ session('cek_status_gagal') }}
                </div>
            @endif

            {{-- Hasil status --}}
            @if ($hasilStatus)
                @php
                    $warna = [
                        'menunggu' => 'bg-yellow-50 text-yellow-700',
                        'diproses' => 'bg-blue-50 text-blue-700',
                        'diterima' => 'bg-emerald-50 text-emerald-700',
                        'ditolak'  => 'bg-rose-50 text-rose-700',
                    ][$hasilStatus->status] ?? 'bg-gray-100 text-gray-600';
                @endphp
                <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-xs text-gray-400">Kode: <span class="font-semibold text-gray-700">{{ $hasilStatus->kode }}</span></p>
                            <h3 class="mt-1 text-lg font-semibold text-gray-900">
                                {{ $hasilStatus->nama }}{{ $hasilStatus->isKelompok() ? ' (Ketua)' : '' }}
                            </h3>
                            <p class="text-sm text-gray-500">{{ $hasilStatus->nim }} &middot; {{ $hasilStatus->universitas }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $warna }}">{{ $hasilStatus->labelStatus() }}</span>
                    </div>

                    <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                        <div><dt class="text-xs text-gray-400">Bidang</dt><dd class="font-medium text-gray-800">{{ $hasilStatus->bidang->nama_bidang ?? '-' }}</dd></div>
                        <div><dt class="text-xs text-gray-400">Jenis</dt><dd class="font-medium text-gray-800">{{ $hasilStatus->labelTipe() }}</dd></div>
                        <div><dt class="text-xs text-gray-400">Periode Magang</dt><dd class="font-medium text-gray-800">{{ $hasilStatus->labelPeriode() }}</dd></div>
                        <div><dt class="text-xs text-gray-400">Dikirim pada</dt><dd class="font-medium text-gray-800">{{ $hasilStatus->created_at->translatedFormat('d F Y, H:i') }}</dd></div>
                    </dl>

                    @if ($hasilStatus->isKelompok())
                        <div class="mt-4 rounded-lg border border-gray-200 px-4 py-3 text-sm">
                            <p class="text-xs font-semibold text-gray-400">Anggota Kelompok</p>
                            <ul class="mt-1 space-y-1 text-gray-700">
                                @foreach ($hasilStatus->anggota ?? [] as $a)
                                    <li>{{ $a['nama'] }} <span class="text-gray-400">({{ $a['nim'] }})</span></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Progres --}}
                    <ol class="mt-6 grid grid-cols-3 gap-2 text-center text-xs">
                        @foreach ($hasilStatus->langkah() as $i => $l)
                            @php
                                $cls = match ($l['status']) {
                                    'selesai' => 'bg-emerald-500 text-white',
                                    'berjalan' => 'bg-blue-500 text-white',
                                    'gagal' => 'bg-rose-500 text-white',
                                    default => 'bg-gray-200 text-gray-500',
                                };
                            @endphp
                            <li>
                                <span class="mx-auto flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold {{ $cls }}">
                                    {{ $l['status'] === 'selesai' ? '✓' : ($l['status'] === 'gagal' ? '✕' : $i + 1) }}
                                </span>
                                <span class="mt-1 block font-medium text-gray-600">{{ $l['judul'] }}</span>
                            </li>
                        @endforeach
                    </ol>

                    <p class="mt-5 rounded-lg bg-gray-50 px-4 py-3 text-sm text-gray-600">{{ $hasilStatus->keteranganStatus() }}</p>

                    @if ($hasilStatus->status === 'diterima')
                        <p class="mt-3 rounded-lg bg-blue-50 px-4 py-3 text-sm text-blue-700">
                            Login ke SIMM memakai akun mahasiswa dengan NIM yang sama. Pengajuan Anda otomatis muncul di menu
                            Pengajuan Magang, tidak perlu mengajukan lagi.
                        </p>
                    @endif

                    @if ($hasilStatus->catatan_admin)
                        <div class="mt-3 rounded-lg border border-gray-200 px-4 py-3 text-sm">
                            <p class="text-xs font-semibold text-gray-400">Catatan Admin</p>
                            <p class="mt-1 text-gray-700">{{ $hasilStatus->catatan_admin }}</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>

    {{-- ===== TENTANG DISKOMINFO ===== --}}
    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 lg:grid-cols-2">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 sm:text-3xl">
                    Tentang <span class="text-blue-500">Diskominfo</span> Magetan
                </h2>
                <p class="mt-3 text-sm text-gray-500">
                    Dinas Komunikasi dan Informatika Kabupaten Magetan berkomitmen memberikan pengalaman magang yang terstruktur
                    bagi mahasiswa dari berbagai kampus mitra. Melalui SIMM, seluruh proses administrasi magang mulai dari
                    penempatan bidang, verifikasi berkas, hingga penerbitan sertifikat dikelola secara transparan dan efisien.
                </p>
                <a href="{{ route('register') }}" class="mt-6 inline-block rounded-lg bg-blue-500 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-600">
                    Bergabung Sekarang
                </a>
            </div>

            <div class="flex justify-center">
                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-2xl bg-blue-50 p-6 text-center">
                        <p class="text-3xl font-extrabold text-blue-500">4+</p>
                        <p class="mt-1 text-xs text-gray-500">Bidang Magang</p>
                    </div>
                    <div class="rounded-2xl bg-blue-50 p-6 text-center">
                        <p class="text-3xl font-extrabold text-blue-500">6+</p>
                        <p class="mt-1 text-xs text-gray-500">Kampus Mitra</p>
                    </div>
                    <div class="rounded-2xl bg-blue-50 p-6 text-center">
                        <p class="text-3xl font-extrabold text-blue-500">100%</p>
                        <p class="mt-1 text-xs text-gray-500">Proses Digital</p>
                    </div>
                    <div class="rounded-2xl bg-blue-50 p-6 text-center">
                        <p class="text-3xl font-extrabold text-blue-500">24/7</p>
                        <p class="mt-1 text-xs text-gray-500">Akses Online</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== CTA BANNER ===== --}}
    <section class="bg-white px-6 py-10">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-6 rounded-2xl bg-blue-500 px-8 py-10 sm:flex-row">
            <div>
                <h3 class="text-xl font-bold text-white sm:text-2xl">Siap memulai magang Anda?</h3>
                <p class="mt-1 text-sm text-blue-50">Daftar sekarang dan ajukan magang di Diskominfo Magetan.</p>
            </div>
            @guest
                <a href="{{ route('register') }}" class="shrink-0 rounded-lg bg-white px-6 py-3 text-sm font-semibold text-blue-600 hover:bg-blue-50">
                    Daftar Sekarang
                </a>
            @else
                <a href="{{ route('dashboard') }}"
                   class="shrink-0 rounded-lg bg-white px-6 py-3 text-sm font-semibold text-blue-600 hover:bg-blue-50">
                    Ke Dashboard
                </a>
            @endguest
        </div>
    </section>

    {{-- ===== FOOTER ===== --}}
    <footer class="border-t border-gray-100 bg-white py-12">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-8 px-6 sm:grid-cols-4">
            <div class="col-span-2 sm:col-span-1">
                <div class="mb-3 flex items-center gap-2">
                    <img src="{{ asset('images/logo-kominfo.png') }}" alt="Logo Kominfo" class="h-8 w-8 object-contain">
                    <span class="font-bold text-gray-800">SIMM</span>
                </div>
                <p class="text-sm text-gray-500">Sistem Informasi Magang Diskominfo Kabupaten Magetan.</p>
            </div>

            <div>
                <p class="mb-3 text-sm font-semibold text-gray-800">Tautan</p>
                <ul class="space-y-2 text-sm text-gray-500">
                    <li><a href="#beranda" class="hover:text-blue-500">Beranda</a></li>
                    <li><a href="#bidang" class="hover:text-blue-500">Bidang Magang</a></li>
                </ul>
            </div>

            <div>
                <p class="mb-3 text-sm font-semibold text-gray-800">Akun</p>
                <ul class="space-y-2 text-sm text-gray-500">
                    <li><a href="{{ route('login') }}" class="hover:text-blue-500">Login</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-blue-500">Daftar</a></li>
                </ul>
            </div>

            <div>
                <p class="mb-3 text-sm font-semibold text-gray-800">Kontak</p>
                <ul class="space-y-2 text-sm text-gray-500">
                    <li>Jl. Pahlawan No. 1, Magetan</li>
                    <li>info@diskominfo-magetan.go.id</li>
                </ul>
            </div>
        </div>

        <div class="mt-10 border-t border-gray-100 pt-6 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} Sistem Informasi Magang Diskominfo Kabupaten Magetan.
        </div>
    </footer>

    {{-- Setelah validasi gagal, kembali ke form yang relevan --}}
    @if ($errors->getBag('pengajuanPublik')->any())
        <script>document.getElementById('ajukan')?.scrollIntoView();</script>
    @elseif ($errors->getBag('cekStatus')->any())
        <script>document.getElementById('cek-status')?.scrollIntoView();</script>
    @endif
</body>
</html>