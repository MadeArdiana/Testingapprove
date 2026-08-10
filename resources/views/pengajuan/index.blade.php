@extends('layouts.app')

@section('title', 'Pengajuan Saya')
@section('content')
    <div class="page-head">
        <h1 class="page-title">Pengajuan Saya</h1>
        <a href="{{ route('user.pengajuan.create') }}" class="btn btn-primary">Buat Pengajuan</a>
    </div>

    @if ($pengajuans->isEmpty())
        <div class="empty">Belum ada pengajuan.</div>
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