<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bidang Magang - SIMM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-700 antialiased">
    <header class="sticky top-0 z-50 border-b border-slate-100 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="{{ route('landing') }}" class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-500 font-bold text-white">S</span>
                <span><strong class="block text-sm leading-none text-slate-800">SIMM</strong><small class="text-[11px] text-slate-400">Diskominfo Magetan</small></span>
            </a>
            <nav class="hidden items-center gap-8 text-sm font-medium text-gray-600 md:flex">
                <a href="{{ route('landing') }}#beranda" class="hover:text-blue-500">Beranda</a>
                <a href="{{ route('landing') }}#fitur" class="hover:text-blue-500">Fitur</a>
                <a href="{{ route('landing') }}#alur" class="hover:text-blue-500">Alur Kerja</a>
                <a href="{{ route('bidang-magang.index') }}" class="text-blue-500">Bidang Magang</a>
                <a href="{{ route('landing') }}#testimoni" class="hover:text-blue-500">Testimoni</a>
            </nav>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-blue-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-600">Ke Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hidden text-sm font-medium text-slate-600 hover:text-blue-500 sm:block">Login</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-blue-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-600">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <section class="relative overflow-hidden bg-white">
            <div class="mx-auto max-w-7xl px-6 pb-12 pt-16 sm:pt-20">
                <div class="max-w-2xl">
                    <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-blue-500">Peluang belajar di Diskominfo</p>
                    <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">Bidang <span class="text-blue-500">Magang</span></h1>
                    <p class="mt-5 text-lg leading-8 text-slate-500">Temukan bidang magang yang sesuai dengan minat dan kemampuanmu.</p>
                    <p class="mt-2 max-w-xl text-sm leading-6 text-slate-400">Kenali fokus pekerjaan, kapasitas peserta, dan ketersediaan bidang sebelum mengajukan magang.</p>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-6 py-12">
            <form method="GET" action="{{ route('bidang-magang.index') }}" class="mb-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="grid gap-4 md:grid-cols-[1.2fr_1fr_1fr_auto] md:items-end">
                    <label class="block"><span class="mb-2 block text-sm font-semibold text-slate-700">Cari bidang</span><input type="search" name="q" value="{{ $search }}" placeholder="Contoh: teknologi" class="w-full rounded-xl border-slate-200 py-3 px-4 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-blue-100"></label>
                    <label class="block"><span class="mb-2 block text-sm font-semibold text-slate-700">Tanggal mulai</span><input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" required class="w-full rounded-xl border-slate-200 py-3 px-4 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-blue-100"></label>
                    <label class="block"><span class="mb-2 block text-sm font-semibold text-slate-700">Tanggal selesai</span><input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}" required class="w-full rounded-xl border-slate-200 py-3 px-4 text-sm shadow-sm outline-none focus:border-blue-400 focus:ring-blue-100"></label>
                    <button type="submit" class="rounded-xl bg-blue-500 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-600">Cari</button>
                </div>
                <p class="mt-3 text-xs text-slate-400">Pilih periode magang untuk melihat bidang yang masih memiliki slot pada tanggal tersebut.</p>
            </form>

            @if($bidangs->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                    <h2 class="text-lg font-semibold text-slate-800">Belum ada bidang magang yang tersedia.</h2>
                    <p class="mt-2 text-sm text-slate-500">Coba ubah kata pencarian atau kembali lagi nanti.</p>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($bidangs as $bidang)
                        <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <div class="mb-5 flex items-start justify-between gap-4">
                                <h2 class="text-xl font-bold leading-tight text-slate-900">{{ $bidang->nama_bidang }}</h2>
                                <span class="shrink-0 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-600">{{ $bidang->sisa_pendaftar > 0 ? 'Tersedia' : 'Penuh' }}</span>
                            </div>
                            <p class="min-h-20 text-sm leading-6 text-slate-500">{{ $bidang->deskripsi ?: 'Informasi bidang magang akan segera diperbarui.' }}</p>
                            <div class="mt-6 grid grid-cols-3 divide-x divide-slate-100 rounded-xl bg-slate-50 py-4 text-center">
                                <div><strong class="block text-lg text-slate-900">{{ $bidang->kuota }}</strong><span class="text-xs text-slate-400">Kuota</span></div>
                                <div><strong class="block text-lg text-slate-900">{{ $bidang->pendaftar_count }}</strong><span class="text-xs text-slate-400">Pendaftar</span></div>
                                <div><strong class="block text-lg text-blue-500">{{ $bidang->sisa_pendaftar }}</strong><span class="text-xs text-slate-400">Sisa</span></div>
                            </div>
                            <a href="{{ route('bidang-magang.show', array_merge(['bidang' => $bidang], array_filter(['tanggal_mulai' => $tanggalMulai, 'tanggal_selesai' => $tanggalSelesai]))) }}" class="mt-6 text-center text-sm font-semibold text-blue-500 hover:text-blue-700">Lihat Detail <span aria-hidden="true">→</span></a>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="bg-blue-50">
            <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-6 py-12 sm:flex-row sm:items-center">
                <div><h2 class="text-2xl font-bold text-slate-900">Siap Memulai Magang?</h2><p class="mt-2 text-sm text-slate-500">Daftarkan dirimu dan pilih bidang magang yang sesuai dengan minatmu.</p></div>
                <a href="{{ route('register') }}" class="rounded-xl bg-blue-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-200 hover:bg-blue-600">Daftar Sekarang</a>
            </div>
        </section>
    </main>
</body>
</html>
