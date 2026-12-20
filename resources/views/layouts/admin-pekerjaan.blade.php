<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin') · Wisata Buken</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-pekerjaan.css') }}?v={{ filemtime(public_path('css/admin-pekerjaan.css')) }}">
    @stack('css')
</head>
<body>
    @php
        $user = auth()->user();
    @endphp

    <div class="admin-pekerjaan-shell">
        <aside class="admin-pekerjaan-sidebar">
            <a href="{{ route('admin.pekerjaan.jadwal.index') }}" class="admin-brand">
                <span class="admin-brand-mark">WB</span>
                <span class="admin-brand-text">
                    <strong>Wisata Buken</strong>
                    <span>Alam &middot; Air &middot; Istirahat</span>
                </span>
            </a>

            <nav class="admin-nav" aria-label="Navigasi Ruang Kelola">
                <div class="admin-nav-group">
                    <p class="admin-nav-heading">Reservasi</p>

                    <a href="{{ route('admin.reservasi.index') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}">
                        <svg class="admin-nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <path d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                        <span>Data Reservasi</span>
                    </a>

                    <a href="{{ route('admin.reservasi-tiket.index') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.reservasi-tiket.*') ? 'active' : '' }}">
                        <svg class="admin-nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 9a2 2 0 0 0 2-2V6h14v1a2 2 0 0 0 2 2v6a2 2 0 0 0-2 2v1H5v-1a2 2 0 0 0-2-2z"/>
                            <path d="M13 6v2M13 11v2M13 16v2"/>
                        </svg>
                        <span>Reservasi Cepat</span>
                    </a>
                </div>

                <div class="admin-nav-group">
                    <p class="admin-nav-heading">Ruang Kelola</p>

                    <a href="{{ route('admin.pekerjaan.karyawan.index') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.pekerjaan.karyawan.*') ? 'active' : '' }}">
                        <svg class="admin-nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 20a8 8 0 0 1 16 0"/>
                        </svg>
                        <span>Data Karyawan</span>
                    </a>

                    <a href="{{ route('admin.pekerjaan.jadwal.index') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.pekerjaan.jadwal.*') ? 'active' : '' }}">
                        <svg class="admin-nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2.5"/>
                            <path d="M3 9h18" stroke-width="2.2"/>
                            <rect x="3" y="4" width="18" height="5" rx="2" fill="currentColor" stroke="none"/>
                            <path d="M9 9v11M15 9v11M3 14.5h18"/>
                        </svg>
                        <span>Jadwal Karyawan</span>
                    </a>
                </div>
            </nav>

            <div class="admin-sidebar-quote">
                <p>&ldquo;Hari yang baik dimulai dari pelayanan yang hangat.&rdquo;</p>
                <span>Wisata Buken</span>
            </div>

            <div class="admin-sidebar-footer">
                <div class="admin-profile">
                    <span class="admin-profile-avatar">{{ strtoupper(substr($user?->name ?? 'A', 0, 1)) }}</span>
                    <div class="admin-profile-info">
                        <strong>{{ $user?->name ?? 'Admin Buken' }}</strong>
                        <span>{{ $user?->roleLabel() ?? 'Admin' }}</span>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="admin-logout-form">
                    @csrf
                    <button type="submit" class="admin-logout-button">
                        <svg class="admin-nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/>
                            <path d="M10 17l-5-5 5-5"/>
                            <path d="M5 12h11"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-pekerjaan-main">
            <header class="admin-topbar">
                <div class="admin-topbar-title">
                    <span class="admin-topbar-eyebrow">Wisata Buken</span>
                    <strong>Ruang Kelola</strong>
                </div>

                <div class="admin-topbar-role">
                    <span class="admin-role-dot" aria-hidden="true"></span>
                    <span>Administrator</span>
                </div>
            </header>

            <main class="admin-content">
                @if (session('status'))
                    <div class="admin-alert admin-alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                @if (isset($errors) && $errors->any())
                    <div class="admin-alert admin-alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
