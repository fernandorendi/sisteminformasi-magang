<!DOCTYPE html>
<html lang="id" x-data="{ sidebarOpen: window.innerWidth >= 1024, sidebarHover: false }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMM Sistem Informasi Magang')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">

    <div class="flex h-screen overflow-hidden">

        {{-- ===== SIDEBAR ===== --}}
        <aside
            class="fixed left-0 top-0 z-9999 flex h-screen w-72 flex-col overflow-y-hidden border-r border-gray-200 bg-white transition-transform duration-300 lg:static"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0 lg:w-20'"
        >
            <div class="flex items-center gap-2 px-6 py-6">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-500 font-bold text-white">S</span>
                <div x-show="sidebarOpen" x-cloak>
                    <p class="text-sm font-semibold text-gray-800">SIMM</p>
                    <p class="text-xs text-gray-400">Sistem Informasi Magang</p>
                </div>
            </div>

            @auth
            <nav class="flex-1 overflow-y-auto px-4 pb-6">
                @if(auth()->user()->role === 'admin')
                    <p class="mb-3 px-2 text-xs font-semibold uppercase tracking-wide text-gray-400" x-show="sidebarOpen">Menu Admin</p>
                    <ul class="flex flex-col gap-1">
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span x-show="sidebarOpen">Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.kampus.index') }}" class="menu-item {{ request()->routeIs('admin.kampus.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2M5 21H3m4-14h4m-4 4h4m-4 4h4" />
                                </svg>
                                <span x-show="sidebarOpen">Data Kampus</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.bidang.index') }}" class="menu-item {{ request()->routeIs('admin.bidang.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7h-9m9 5h-9m9 5h-9M4 7h1m-1 5h1m-1 5h1" />
                                </svg>
                                <span x-show="sidebarOpen">Bidang Magang</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.users.index') }}" class="menu-item {{ request()->routeIs('admin.users.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6 0a4 4 0 10-4-4" />
                                </svg>
                                <span x-show="sidebarOpen">Manajemen User</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.pengajuan.index') }}" class="menu-item {{ request()->routeIs('admin.pengajuan.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span x-show="sidebarOpen">Verifikasi Pengajuan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.laporan.index') }}" class="menu-item {{ request()->routeIs('admin.laporan.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                <span x-show="sidebarOpen">Laporan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.laporan-magang.index') }}" class="menu-item {{ request()->routeIs('admin.laporan-magang.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17h6m-6-4h6m-6-4h2M7 3h7l5 5v11a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                </svg>
                                <span x-show="sidebarOpen">Verifikasi Laporan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.pesan.index') }}" class="menu-item {{ request()->routeIs('admin.pesan.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span x-show="sidebarOpen">Pesan Masuk</span>
                            </a>
                        </li>
                    </ul>
                @else
                    <p class="mb-3 px-2 text-xs font-semibold uppercase tracking-wide text-gray-400" x-show="sidebarOpen">Menu Mahasiswa</p>
                    <ul class="flex flex-col gap-1">
                        <li>
                            <a href="{{ route('mahasiswa.dashboard') }}" class="menu-item {{ request()->routeIs('mahasiswa.dashboard') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span x-show="sidebarOpen">Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('mahasiswa.profil.edit') }}" class="menu-item {{ request()->routeIs('mahasiswa.profil.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span x-show="sidebarOpen">Profil Saya</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('mahasiswa.pengajuan.index') }}" class="menu-item {{ request()->routeIs('mahasiswa.pengajuan.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span x-show="sidebarOpen">Pengajuan Magang</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('mahasiswa.logbook.index') }}" class="menu-item {{ request()->routeIs('mahasiswa.logbook.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                <span x-show="sidebarOpen">Logbook</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('mahasiswa.laporan.index') }}" class="menu-item {{ request()->routeIs('mahasiswa.laporan.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17h6m-6-4h6m-6-4h2M7 3h7l5 5v11a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                                </svg>
                                <span x-show="sidebarOpen">Laporan Magang</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('mahasiswa.pesan.create') }}" class="menu-item {{ request()->routeIs('mahasiswa.pesan.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span x-show="sidebarOpen">Hubungi Admin</span>
                            </a>
                        </li>
                    </ul>
                @endif
            </nav>

            <div class="border-t border-gray-100 p-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-outline w-full justify-center text-error-600 hover:bg-error-50">
                        <span x-show="sidebarOpen">Logout</span>
                        <svg x-show="!sidebarOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
            @endauth
        </aside>

        {{-- overlay mobile --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-9998 bg-gray-900/40 lg:hidden"></div>

        {{-- ===== MAIN AREA ===== --}}
        <div class="flex flex-1 flex-col overflow-y-auto">

            {{-- ===== HEADER ===== --}}
            <header class="sticky top-0 z-40 flex items-center justify-between border-b border-gray-200 bg-white px-4 py-4 md:px-6">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="rounded-lg border border-gray-200 p-2 text-gray-500 hover:bg-gray-50">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-base font-semibold text-gray-800">@yield('title', 'SIMM')</h1>
                        @hasSection('breadcrumb')
                            <div class="text-xs text-gray-400">@yield('breadcrumb')</div>
                        @endif
                    </div>
                </div>

                @auth
                    <div class="flex items-center gap-3">
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-400">{{ ucfirst(auth()->user()->role) }}</p>
                        </div>
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-100 font-semibold text-brand-600">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="btn-outline btn-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn-primary btn-sm">Register</a>
                    </div>
                @endauth
            </header>

            {{-- ===== CONTENT ===== --}}
            <main class="mx-auto w-full max-w-(--breakpoint-2xl) flex-1 p-4 md:p-6">
                <div id="toastContainer" class="toast-container"></div>

                @if(session('success'))
                    <div class="alert-flash" data-type="success" data-message="{{ session('success') }}"></div>
                @endif
                @if(session('info'))
                    <div class="alert-flash" data-type="info" data-message="{{ session('info') }}"></div>
                @endif
                @if(session('error'))
                    <div class="alert-flash" data-type="danger" data-message="{{ session('error') }}"></div>
                @endif

                @if($errors->any())
                    <div class="alert-danger mb-4">
                        <ul class="list-inside list-disc space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-gray-100 px-6 py-4 text-center text-xs text-gray-400">
                &copy; {{ date('Y') }} Sistem Informasi Magang (SIMM)
            </footer>
        </div>
    </div>

    {{-- Modal konfirmasi hapus — ID & class TIDAK diubah, hanya style --}}
    <div class="modal-overlay" id="confirmModalOverlay">
        <div class="modal-box">
            <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-error-50 text-error-500">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 id="confirmModalTitle" class="mb-1 text-lg font-semibold text-gray-800">Hapus Data?</h3>
            <p id="confirmModalMessage" class="mb-6 text-sm text-gray-500"></p>
            <div class="flex justify-center gap-3">
                <button type="button" class="btn-outline" id="confirmModalCancel">Batal</button>
                <button type="button" class="btn-danger" id="confirmModalConfirm">Hapus</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>