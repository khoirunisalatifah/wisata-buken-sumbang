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

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="admin-shell min-h-screen bg-[#f7f9fa] text-[#203c3f] antialiased" style="font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;">
    @php
        $user = auth()->user();
        $groups = [
            ['label' => 'Reservasi', 'items' => [
                ['label' => 'Data reservasi', 'route' => 'admin.reservasi.index', 'icon' => 'calendar', 'active' => request()->routeIs('admin.reservasi.*')],
                ['label' => 'Reservasi cepat', 'route' => 'admin.reservasi-tiket.index', 'icon' => 'ticket', 'active' => request()->routeIs('admin.reservasi-tiket.*')],
            ]],
            ['label' => 'Pekerja', 'items' => [
                ['label' => 'Data karyawan', 'route' => 'admin.pekerjaan.karyawan.index', 'icon' => 'users', 'active' => request()->routeIs('admin.pekerjaan.karyawan.*')],
                ['label' => 'Jadwal shift', 'route' => 'admin.pekerjaan.jadwal.index', 'icon' => 'clock', 'active' => request()->routeIs('admin.pekerjaan.jadwal.*')],
            ]],
        ];
    @endphp

    <aside class="fixed inset-y-0 left-0 z-40 hidden w-[244px] flex-col border-r border-[#e7efe4] bg-white lg:flex">
        <div class="flex h-[80px] items-center gap-3 border-b border-[#eef3ee] px-[22px]">
            <span class="grid h-10 w-10 place-items-center rounded-[12px] bg-aqua-600 text-white">
                <x-icon name="leaf" class="h-5 w-5" />
            </span>
            <span class="leading-tight">
                <span class="block font-display text-[16px] font-semibold tracking-tight text-[#203c3f]">Wisata Buken</span>
                <span class="mt-0.5 block text-[9px] font-semibold uppercase tracking-[0.1em] text-[#738487]">Ruang Kelola</span>
            </span>
        </div>

        <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-5">
            @foreach ($groups as $group)
                <div>
                    <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#98a7a9]">{{ $group['label'] }}</p>
                    <div class="space-y-1">
                        @foreach ($group['items'] as $item)
                            <a href="{{ route($item['route']) }}"
                               class="flex h-[46px] items-center gap-3 rounded-xl px-3.5 text-[13px] transition {{ $item['active'] ? 'bg-[#e8f6f7] font-semibold text-aqua-700' : 'font-medium text-[#5b6b6d] hover:bg-[#f4f7f5]' }}">
                                <x-icon name="{{ $item['icon'] }}" class="h-[18px] w-[18px] {{ $item['active'] ? 'text-aqua-600' : 'text-[#738487]' }}" />
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        <div class="space-y-1 border-t border-[#eef3ee] p-3">
            <a href="{{ route('pengunjung.reservasi.tiket') }}" class="flex h-[42px] items-center gap-3 rounded-xl px-3.5 text-[13px] font-medium text-[#5b6b6d] transition hover:bg-[#f4f7f5]">
                <x-icon name="globe" class="h-[18px] w-[18px] text-[#738487]" /><span>Lihat situs</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex h-[42px] w-full items-center gap-3 rounded-xl px-3.5 text-[13px] font-medium text-rose-600 transition hover:bg-rose-50">
                    <x-icon name="logout" class="h-[18px] w-[18px]" /><span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="lg:pl-[244px]">
        <header class="sticky top-0 z-30 border-b border-[#e7efe4] bg-white/95 backdrop-blur">
            <div class="flex h-[64px] items-center justify-between gap-3 px-4 sm:px-8 lg:h-[80px]">
                <a href="{{ route('admin.reservasi.index') }}" class="flex items-center gap-2 lg:hidden">
                    <span class="grid h-9 w-9 place-items-center rounded-[10px] bg-aqua-600 text-white"><x-icon name="leaf" class="h-4 w-4" /></span>
                    <span class="text-sm font-bold text-[#203c3f]">Admin</span>
                </a>
                <div class="hidden lg:block">
                    <p class="text-[11px] font-medium uppercase tracking-[0.12em] text-[#98a7a9]">Panel Pengelola</p>
                    <p class="mt-0.5 text-[13px] font-semibold text-[#203c3f]">{{ $user?->name ?? 'Administrator' }} · {{ $user?->roleLabel() ?? 'Admin' }}</p>
                </div>
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('pengunjung.reservasi.tiket') }}" class="hidden items-center gap-1.5 rounded-full border border-[#e2e8e6] bg-white px-3.5 py-1.5 text-[12px] font-semibold text-[#4b5563] transition hover:border-aqua-300 hover:text-aqua-700 sm:inline-flex">
                        <x-icon name="globe" class="h-3.5 w-3.5" /> Lihat situs
                    </a>
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-aqua-100 text-[12px] font-bold text-aqua-800">{{ strtoupper(substr($user?->name ?? 'A', 0, 1)) }}</span>
                </div>
            </div>

            <details class="group border-t border-[#eef3ee] lg:hidden">
                <summary class="flex cursor-pointer list-none items-center justify-between px-4 py-3 text-[13px] font-semibold text-[#203c3f]">
                    <span class="inline-flex items-center gap-2"><x-icon name="menu" class="h-4 w-4" /> Menu admin</span>
                    <x-icon name="chevron-down" class="h-4 w-4 text-[#98a7a9] transition group-open:rotate-180" />
                </summary>
                <div class="max-h-[70vh] space-y-4 overflow-y-auto border-t border-[#eef3ee] bg-white px-3 py-3">
                    @foreach ($groups as $group)
                        <div>
                            <p class="px-3 pb-1.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#98a7a9]">{{ $group['label'] }}</p>
                            @foreach ($group['items'] as $item)
                                <a href="{{ route($item['route']) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] {{ $item['active'] ? 'bg-[#e8f6f7] font-semibold text-aqua-700' : 'font-medium text-[#5b6b6d]' }}">
                                    <x-icon name="{{ $item['icon'] }}" class="h-4 w-4" /><span>{{ $item['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </details>
        </header>

        <main class="mx-auto flex w-full max-w-[1120px] flex-col gap-6 px-4 py-6 sm:px-8 sm:py-8">
            @if (session('status'))
                <div class="rounded-xl border border-[#286343]/20 bg-[#ebf5ee] px-4 py-3 text-[13px] font-medium text-[#286343]">
                    {{ session('status') }}
                </div>
            @endif

            @hasSection('heading')
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h1 class="text-[22px] font-bold tracking-tight text-[#1f2937] sm:text-[28px]">@yield('heading')</h1>
                        @hasSection('subheading')
                            <p class="mt-1 text-[13px] text-[#738487]">@yield('subheading')</p>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @yield('actions')
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
