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
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-500 font-bold text-white">S</span>
                <div>
                    <p class="text-sm font-bold leading-none text-gray-800">SIMM</p>
                    <p class="text-[11px] text-gray-400">Diskominfo Magetan</p>
                </div>
            </div>

            <nav class="hidden items-center gap-8 text-sm font-medium text-gray-600 md:flex">
                <a href="#beranda" class="text-blue-500">Beranda</a>
                <a href="#fitur" class="hover:text-blue-500">Fitur</a>
                <a href="#alur" class="hover:text-blue-500">Alur Kerja</a>
                <a href="{{ route('bidang-magang.index') }}" class="hover:text-blue-500">Bidang Magang</a>
                <a href="#testimoni" class="hover:text-blue-500">Testimoni</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'mahasiswa.dashboard') }}"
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
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-700 hover:text-blue-500">
                            Sudah Punya Akun? Masuk →
                        </a>
                    @else
                        <a href="{{ route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'mahasiswa.dashboard') }}"
                           class="rounded-lg bg-blue-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-200 hover:bg-blue-600">
                            Ke Dashboard Saya
                        </a>
                    @endguest
                </div>

                <div class="mt-3">
                    <a href="#fitur" class="inline-flex items-center gap-1 text-sm text-gray-400 hover:text-blue-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                        </svg>
                        Jelajahi Fitur
                    </a>
                </div>
            </div>

            {{-- Ilustrasi sederhana pakai bentuk & ikon (tanpa aset gambar eksternal) --}}
            <div class="relative flex justify-center">
                <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-blue-100"></div>
                <div class="absolute -bottom-8 -left-4 h-16 w-16 rounded-full bg-blue-50"></div>

                <div class="relative w-full max-w-md rounded-3xl bg-blue-50 p-8 shadow-xl shadow-blue-100">
                    <div class="mb-4 flex items-center gap-3 rounded-xl bg-white p-4 shadow-sm">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100 text-green-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Pengajuan Diterima</p>
                            <p class="text-xs text-gray-400">Dinas Kominfo Magetan</p>
                        </div>
                    </div>

                    <div class="mb-4 flex items-center gap-3 rounded-xl bg-white p-4 shadow-sm">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Logbook Hari Ini</p>
                            <p class="text-xs text-gray-400">Tersimpan otomatis</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-xl bg-white p-4 shadow-sm">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Sertifikat Siap Diunduh</p>
                            <p class="text-xs text-gray-400">Format PDF</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== LAYANAN / FITUR ===== --}}
    <section id="fitur" class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-6">
            <div class="mb-12 text-center">
                <h2 class="text-2xl font-bold text-gray-900 sm:text-3xl">
                    Kami Menyediakan <span class="text-blue-500">Layanan Terbaik</span>
                </h2>
                <p class="mx-auto mt-2 max-w-xl text-sm text-gray-500">
                    Semua kebutuhan administrasi magang, dari pengajuan hingga sertifikat, terintegrasi dalam satu sistem.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-gray-100 p-6 shadow-sm transition hover:shadow-md">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-yellow-400 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </div>
                    <h3 class="mb-1 font-semibold text-gray-800">Pengajuan Digital</h3>
                    <p class="text-sm text-gray-500">Ajukan magang dan unggah KHS &amp; Surat Pengajuan langsung dari sistem, tanpa berkas fisik.</p>
                </div>

                <div class="rounded-2xl border border-gray-100 p-6 shadow-sm transition hover:shadow-md">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-green-500 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <h3 class="mb-1 font-semibold text-gray-800">Verifikasi Cepat</h3>
                    <p class="text-sm text-gray-500">Admin meninjau pengajuan dengan status jelas: diajukan, diterima, ditolak, atau selesai.</p>
                </div>

                <div class="rounded-2xl border border-gray-100 p-6 shadow-sm transition hover:shadow-md">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-purple-500 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <h3 class="mb-1 font-semibold text-gray-800">Logbook Harian</h3>
                    <p class="text-sm text-gray-500">Kegiatan magang tercatat rapi setiap hari, memudahkan pemantauan progres.</p>
                </div>

                <div class="rounded-2xl border border-gray-100 p-6 shadow-sm transition hover:shadow-md">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-red-500 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v8m-6 0h6" /></svg>
                    </div>
                    <h3 class="mb-1 font-semibold text-gray-800">Laporan &amp; Sertifikat</h3>
                    <p class="text-sm text-gray-500">Rekap data magang diunduh PDF/Excel, lengkap dengan sertifikat otomatis.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== ALUR KERJA / SOLUSI SEDERHANA ===== --}}
    <section id="alur" class="bg-blue-50 py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 lg:grid-cols-2">

            <div class="order-2 flex justify-center lg:order-1">
                <div class="flex h-72 w-72 items-center justify-center rounded-3xl bg-white shadow-xl sm:h-80 sm:w-80">
                    <svg class="h-32 w-32 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                </div>
            </div>

            <div class="order-1 lg:order-2">
                <h2 class="text-2xl font-bold text-gray-900 sm:text-3xl">
                    Solusi <span class="text-blue-500">Sederhana!</span>
                </h2>
                <p class="mt-3 max-w-md text-sm text-gray-500">
                    Kami memahami setiap mahasiswa punya kebutuhan berbeda. Karena itu alur magang di SIMM dibuat sesederhana mungkin.
                </p>

                <div class="mt-8 space-y-5">
                    <div class="flex gap-4">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-500 text-sm font-bold text-white">1</span>
                        <div>
                            <h4 class="font-semibold text-gray-800">Ajukan Magang</h4>
                            <p class="text-sm text-gray-500">Isi form, unggah KHS &amp; Surat Pengajuan.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-500 text-sm font-bold text-white">2</span>
                        <div>
                            <h4 class="font-semibold text-gray-800">Verifikasi Admin</h4>
                            <p class="text-sm text-gray-500">Admin meninjau &amp; menentukan status pengajuan.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-500 text-sm font-bold text-white">3</span>
                        <div>
                            <h4 class="font-semibold text-gray-800">Isi Logbook</h4>
                            <p class="text-sm text-gray-500">Catat kegiatan magang setiap hari secara online.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-500 text-sm font-bold text-white">4</span>
                        <div>
                            <h4 class="font-semibold text-gray-800">Unduh Sertifikat</h4>
                            <p class="text-sm text-gray-500">Sertifikat tersedia otomatis setelah magang selesai.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex gap-4">
                    @guest
                        <a href="{{ route('register') }}" class="rounded-lg bg-blue-500 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-600">Daftar Sekarang</a>
                        <a href="#fitur" class="rounded-lg border border-gray-300 px-6 py-3 text-sm font-semibold text-gray-700 hover:bg-white">Pelajari Lebih Lanjut</a>
                    @endguest
                </div>
            </div>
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

    {{-- ===== TESTIMONI ===== --}}
    <section id="testimoni" class="bg-gray-50 py-20">
        <div class="mx-auto max-w-7xl px-6">
            <div class="mb-12 text-center">
                <h2 class="text-2xl font-bold text-gray-900 sm:text-3xl">
                    Apa Kata <span class="text-blue-500">Mahasiswa</span>
                </h2>
                <p class="mt-2 text-sm text-gray-500">Pengalaman mahasiswa yang telah menyelesaikan magang di Diskominfo Magetan.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <div class="mb-3 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-semibold text-blue-600">A</span>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Aisyah N.</p>
                            <p class="text-xs text-gray-400">Universitas Sebelas Maret</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500">"Proses pengajuan sangat mudah, semua bisa dilakukan online tanpa harus bolak-balik ke kantor."</p>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-2 ring-blue-500">
                    <div class="mb-3 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-semibold text-blue-600">R</span>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Renzio P.</p>
                            <p class="text-xs text-gray-400">Universitas PGRI Madiun</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500">"Logbook harian membantu saya lebih disiplin mencatat kegiatan magang setiap hari."</p>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <div class="mb-3 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-semibold text-blue-600">M</span>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Mika S.</p>
                            <p class="text-xs text-gray-400">Politeknik Negeri Madiun</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500">"Sertifikat langsung bisa diunduh setelah magang selesai, tidak perlu menunggu lama."</p>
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
                <a href="{{ route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'mahasiswa.dashboard') }}"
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
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-500 text-sm font-bold text-white">S</span>
                    <span class="font-bold text-gray-800">SIMM</span>
                </div>
                <p class="text-sm text-gray-500">Sistem Informasi Magang Diskominfo Kabupaten Magetan.</p>
            </div>

            <div>
                <p class="mb-3 text-sm font-semibold text-gray-800">Tautan</p>
                <ul class="space-y-2 text-sm text-gray-500">
                    <li><a href="#beranda" class="hover:text-blue-500">Beranda</a></li>
                    <li><a href="#fitur" class="hover:text-blue-500">Fitur</a></li>
                    <li><a href="#alur" class="hover:text-blue-500">Alur Kerja</a></li>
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