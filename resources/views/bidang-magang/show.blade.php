<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $bidang->nama_bidang }} - SIMM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-700 antialiased">
    <header class="sticky top-0 z-50 border-b border-slate-100 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="{{ route('landing') }}" class="flex items-center gap-2"><span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-500 font-bold text-white">S</span><span><strong class="block text-sm leading-none text-slate-800">SIMM</strong><small class="text-[11px] text-slate-400">Diskominfo Magetan</small></span></a>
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
    <main class="mx-auto w-full max-w-5xl px-5 py-12 sm:px-8 sm:py-16">
        @if(session('error'))
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700">
                {{ session('error') }}
            </div>
        @endif
        <a href="{{ route('bidang-magang.index') }}" class="inline-flex text-sm font-medium text-slate-400 hover:text-blue-500">Bidang Magang</a>
        <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
            <div class="flex flex-col justify-between gap-6 border-b border-slate-100 pb-8 sm:flex-row sm:items-start">
                <div class="max-w-3xl">
                    <p class="text-sm font-semibold uppercase tracking-widest text-blue-500">Peluang magang</p>
                    <h1 class="mt-3 text-3xl font-extrabold leading-tight text-slate-900 sm:text-4xl">{{ $bidang->nama_bidang }}</h1>
                </div>
                <span class="w-fit shrink-0 rounded-full px-4 py-2 text-sm font-semibold {{ $bidang->sisa_pendaftar > 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">{{ $bidang->sisa_pendaftar > 0 ? 'Tersedia' : 'Penuh' }}</span>
            </div>
            <div class="mt-8">
                <h2 class="text-lg font-bold text-slate-900">Tentang bidang ini</h2>
                <p class="mt-4 max-w-3xl whitespace-pre-line text-base leading-8 text-slate-500">{{ $bidang->deskripsi ?: 'Informasi bidang magang akan segera diperbarui.' }}</p>
            </div>
            <div class="mt-10 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-slate-50 p-6"><span class="text-sm text-slate-400">Kuota</span><strong class="mt-2 block text-2xl text-slate-900">{{ $bidang->kuota }}</strong></div>
                <div class="rounded-2xl bg-slate-50 p-6"><span class="text-sm text-slate-400">Pendaftar diterima</span><strong class="mt-2 block text-2xl text-slate-900">{{ $bidang->pendaftar_count }}</strong></div>
                <div class="rounded-2xl bg-blue-50 p-6"><span class="text-sm text-blue-400">Sisa kuota</span><strong class="mt-2 block text-2xl text-blue-600">{{ $bidang->sisa_pendaftar }}</strong></div>
            </div>
            <div class="mt-10 flex flex-wrap gap-4 border-t border-slate-100 pt-8">
                @if($bidang->sisa_pendaftar > 0 && $tanggalMulai && $tanggalSelesai)
                    <a href="{{ route('bidang-magang.apply', array_merge(['bidang' => $bidang], ['tanggal_mulai' => $tanggalMulai, 'tanggal_selesai' => $tanggalSelesai])) }}" class="rounded-xl bg-blue-500 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-600">Ajukan Magang</a>
                @elseif($bidang->sisa_pendaftar > 0)
                    <a href="{{ route('bidang-magang.index') }}" class="rounded-xl bg-blue-500 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-600">Pilih Periode Magang</a>
                @else
                    <span class="cursor-not-allowed rounded-xl bg-slate-200 px-6 py-3 text-sm font-semibold text-slate-500">Kuota Penuh</span>
                @endif
                <a href="{{ route('bidang-magang.index') }}" class="rounded-xl border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">Kembali</a>
            </div>
        </div>
    </main>
</body>
</html>
