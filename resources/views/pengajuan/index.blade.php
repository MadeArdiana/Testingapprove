@extends('layouts.app')

@section('title', 'Pengajuan Saya')
@section('content')
    <div class="page-head">
        <h1 class="page-title">Pengajuan Saya</h1>
        <a href="{{ route('user.pengajuan.create') }}" class="btn btn-primary">Buat Pengajuan</a>
    </div>

    @if ($pengajuans->isEmpty())
        <div class="empty">
            <span class="empty-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="16" rx="3"></rect>
                    <line x1="7" y1="9" x2="17" y2="9"></line>
                    <line x1="7" y1="13" x2="13" y2="13"></line>
                </svg>
            </span>
            <h2 class="empty-title">Belum ada pengajuan</h2>
            <p class="empty-text">Ajukan akses aplikasi pertama Anda dan pantau status persetujuannya di sini.</p>
            <a href="{{ route('user.pengajuan.create') }}" class="btn btn-primary">Buat Pengajuan</a>
        </div>
    @else
        @foreach ($pengajuans as $p)
            <a href="{{ route('user.pengajuan.show', $p) }}" class="card card-link">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">Pengajuan #{{ $p->id }}</h2>
                        <p class="card-desc">{{ $p->atasan->count() }} atasan &middot; {{ $p->subApps->count() }} sub-aplikasi</p>
                    </div>
                    <span class="badge badge-{{ $p->status }}">{{ $p->statusLabel() }}</span>
                </div>
                <div class="sub-chips">
                    @foreach ($p->subApps as $sub)
                        <span class="chip">{{ $sub->app->name ?? '' }} / {{ $sub->name }}</span>
                    @endforeach
                </div>
            </a>
        @endforeach
    @endif
@endsection