<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - SIMM Dinas Kominfo Magetan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])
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
                        {{-- h-full + flex-col: semua kartu sama tinggi; efek hover-translate dihapus agar kartu tidak bergeser --}}
                        <article class="flex h-full flex-col rounded-2xl border border-gray-200 bg-white p-8 shadow-sm transition hover:shadow-lg">
                            {{-- Baris atas: nama instansi + status --}}
                            <div class="flex items-center justify-between gap-4">
                                <p class="text-sm text-gray-400">Diskominfo Magetan</p>
                                <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $bidang->sisa_pendaftar > 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                    {{ $bidang->sisa_pendaftar > 0 ? 'Dibuka' : 'Penuh' }}
                                </span>
                            </div>

                            {{-- Judul: leading-9 = jarak antarbaris lega, min-h menyamakan tinggi (2 baris) --}}
                            <h3 class="mt-3 min-h-[4.5rem] text-xl font-semibold leading-9 text-gray-900">{{ $bidang->nama_bidang }}</h3>

                            {{-- Deskripsi: flex-1 mendorong bagian bawah agar sejajar antar kartu --}}
                            <p class="mt-2 flex-1 text-sm leading-7 text-gray-500">
                                {{ $bidang->deskripsi ?: 'Informasi bidang magang akan segera diperbarui.' }}
                            </p>

                            {{-- Garis pemisah --}}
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

                            {{-- Tombol penuh seperti referensi --}}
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

</body>
</html>