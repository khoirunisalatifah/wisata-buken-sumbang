<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin') · Wisata Buken</title>

    <title>@yield('title', 'Reservasi — Admin Wisata Buken')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

</head>
<body class="min-h-screen bg-[#f7f9fa] text-[#203c3f] antialiased" style="font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;">
    <header>
        <strong>Panel Admin — Wisata Buken</strong>
        <nav>
            <a href="{{ route('admin.pekerjaan.karyawan.index') }}">Data Karyawan</a> |
            <a href="{{ route('admin.pekerjaan.jadwal.index') }}">Jadwal Shift</a>
        </nav>
        <p>
            Masuk sebagai: <strong>{{ auth()->user()->name }}</strong>
            ({{ auth()->user()->roleLabel() }})
        </p>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </header>

    <hr>

    @if (session('status'))
        <p><strong>{{ session('status') }}</strong></p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <main>
        @yield('content')
    </main>

    <div class="flex min-h-screen w-full items-start">
        <x-admin.sidebar :pending-badge-count="$pendingBadgeCount ?? 5" />

        <div class="flex min-h-screen min-w-0 flex-1 flex-col">
            <x-admin.topbar :breadcrumb="$breadcrumb ?? 'Reservasi'" />

            <main class="flex flex-1 flex-col gap-6 p-6 md:p-8">
                @yield('content')
            </main>
        </div>
    </div>
    
</body>
</html>
