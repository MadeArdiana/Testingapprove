<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#f5f6fa" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0f172a" media="(prefers-color-scheme: dark)">
    <title>@yield('title', 'Approve')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=3">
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
                <a href="{{ route('user.dashboard') }}">Pengajuan Saya</a>
                <a href="{{ route('user.pengajuan.create') }}">Buat Pengajuan</a>
            @elseif ($r === 'atasan')
                <a href="{{ route('atasan.dashboard') }}">Persetujuan Atasan</a>
            @elseif ($r === 'direktur')
                <a href="{{ route('direktur.dashboard') }}">Persetujuan Direktur</a>
            @elseif ($r === 'admin')
                <a href="{{ route('admin.dashboard') }}">Aplikasi</a>
                <a href="{{ route('admin.apps.create') }}">Tambah Aplikasi</a>
            @endif
        </nav>
    @endauth

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>