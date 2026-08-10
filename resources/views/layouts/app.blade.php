<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#f5f6fa" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0f172a" media="(prefers-color-scheme: dark)">
    <title>@yield('title', 'Approve')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=5">
</head>
<body>
    <header class="topbar">
        @php $r = auth()->check() ? auth()->user()->role : null; @endphp
        <a class="brand" href="{{ match ($r) {
            'user' => route('user.dashboard'),
            'atasan' => route('atasan.dashboard'),
            'direktur' => route('direktur.dashboard'),
            'admin' => route('admin.dashboard'),
            default => url('/'),
        } }}">
            <img src="{{ asset('img/logo.svg') }}?v=1" alt="" class="brand-logo" width="32" height="32" aria-hidden="true">
            <span class="brand-text">Approve</span>
        </a>
        @auth
            <div class="topbar-actions">
                <span class="role-badge">{{ auth()->user()->role }}</span>
                <a href="{{ route('profile.edit') }}" class="btn btn-ghost btn-nav-link">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost">Keluar</button>
                </form>
            </div>
        @endauth
    </header>

    @auth
        <nav class="nav">
            @php $r = auth()->user()->role; @endphp
            @if ($r === 'user')
                <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard', 'user.pengajuan.show') ? 'active' : '' }}">Pengajuan Saya</a>
                <a href="{{ route('user.pengajuan.create') }}" class="{{ request()->routeIs('user.pengajuan.create') ? 'active' : '' }}">Buat Pengajuan</a>
            @elseif ($r === 'atasan')
                <a href="{{ route('atasan.dashboard') }}">Persetujuan Atasan</a>
            @elseif ($r === 'direktur')
                <a href="{{ route('direktur.dashboard') }}">Persetujuan Direktur</a>
            @elseif ($r === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard', 'admin.apps.*') ? 'active' : '' }}">Aplikasi</a>
                <a href="{{ route('admin.apps.create') }}" class="{{ request()->routeIs('admin.apps.create') ? 'active' : '' }}">Tambah Aplikasi</a>
                <a href="{{ route('admin.kopsurat.edit') }}" class="{{ request()->routeIs('admin.kopsurat.*') ? 'active' : '' }}">Kop Surat</a>
            @endif
        </nav>
    @endauth

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">
                <div class="alert-msg">{{ session('success') }}</div>
                <button type="button" class="alert-close" data-dismiss-alert aria-label="Tutup notifikasi">&times;</button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">
                <div class="alert-msg">{{ session('error') }}</div>
                <button type="button" class="alert-close" data-dismiss-alert aria-label="Tutup notifikasi">&times;</button>
            </div>
        @endif
        @if (session('warning'))
            <div class="alert alert-warning">
                <div class="alert-msg">{{ session('warning') }}</div>
                <button type="button" class="alert-close" data-dismiss-alert aria-label="Tutup notifikasi">&times;</button>
            </div>
        @endif
        @yield('content')
    </main>
    <script src="{{ asset('js/app.js') }}?v=5" defer></script>
</body>
</html>
