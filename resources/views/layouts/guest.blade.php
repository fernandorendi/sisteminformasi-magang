<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMM - Sistem Informasi Magang')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">

    <div class="flex min-h-screen">

        {{-- ===== Panel Kiri: Form ===== --}}
        <div class="flex w-full items-center justify-center bg-white px-6 py-12 lg:w-1/2">
            <div class="w-full max-w-sm">
                <a href="{{ route('landing') }}" class="mb-8 inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Beranda
                </a>

                @yield('content')
            </div>
        </div>

        {{-- ===== Panel Kanan: Branding (gelap) ===== --}}
        <div class="relative hidden w-1/2 items-center justify-center overflow-hidden bg-gray-900 lg:flex">
            <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.04)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.04)_1px,transparent_1px)] bg-[size:40px_40px]"></div>

            <div class="relative z-10 flex flex-col items-center px-10 text-center">
                <div class="mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-600 text-2xl font-bold text-white">S</div>
                <h1 class="mb-2 text-2xl font-semibold text-white">SIMM</h1>
                <p class="max-w-xs text-sm text-gray-400">
                    Sistem Informasi Magang kelola pengajuan, verifikasi, logbook, dan sertifikat magang mahasiswa dalam satu platform.
                </p>
            </div>
        </div>

    </div>

</body>
</html>