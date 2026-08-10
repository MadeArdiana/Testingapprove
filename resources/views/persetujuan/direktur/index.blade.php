@extends('layouts.app')

@section('title', 'Persetujuan Direktur')
@section('content')
    <h1 class="page-title">Persetujuan Direktur</h1>

    @if ($pengajuans->isEmpty())
        <div class="empty">Tidak ada pengajuan yang menunggu persetujuan direktur.</div>
    @else
        @foreach ($pengajuans as $p)
            <div class="card">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">Pengajuan #{{ $p->id }}</h2>
                        <p class="card-desc">
                            Dari: {{ $p->user->name }} ({{ $p->user->email }})
                        </p>
                    </div>
                    <span class="badge badge-{{ $p->status }}">{{ $p->statusLabel() }}</span>
                </div>

                <div class="sub-chips">
                    @foreach ($p->subApps as $sub)
                        <span class="chip">{{ $sub->app->name ?? '' }} / {{ $sub->name }}</span>
                    @endforeach
                </div>

                <ul class="atasan-list">
                    @foreach ($p->atasan as $at)
                        <li>
                            <span class="atasan-name">{{ $at->name }}</span>
                            @if ($at->pivot->rejected_at)
                                <span class="badge badge-rejected">Ditolak</span>
                            @elseif ($at->pivot->approved_at)
                                <span class="badge badge-approved">Setuju</span>
                            @else
                                <span class="badge badge-pending">Menunggu</span>
                            @endif
                        </li>
                    @endforeach
                </ul>

                <form method="POST" action="{{ route('direktur.pengajuan.approve', $p) }}">
                    @csrf
                    <div class="field">
                        <label for="catatan-{{ $p->id }}">Catatan (opsional untuk setuju, wajib untuk tolak)</label>
                        <textarea id="catatan-{{ $p->id }}" name="catatan" rows="2"></textarea>
                    </div>
                    <div class="inline-actions">
                        <button type="submit" name="action" value="approve" class="btn btn-primary">Setujui (Final)</button>
                        <button type="submit" name="action" value="reject" class="btn btn-danger"
                                onclick="return confirm('Tolak pengajuan ini?');">Tolak</button>
                    </div>
                </form>
            </div>
        @endforeach
    @endif
@endsection