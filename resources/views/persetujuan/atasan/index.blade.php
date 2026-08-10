@extends('layouts.app')

@section('title', 'Persetujuan Atasan')
@section('content')
    <h1 class="page-title">Persetujuan Atasan</h1>

    @if ($pengajuans->isEmpty())
        <div class="empty">Belum ada pengajuan untuk Anda.</div>
    @else
        @foreach ($pengajuans as $p)
            <div class="card">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">Pengajuan #{{ $p->id }}</h2>
                        <p class="card-desc">Dari: {{ $p->user->name }} ({{ $p->user->email }}) &middot; {{ $p->created_at->format('d M Y, H:i') }}</p>
                        <p class="card-desc pelapor-meta">
                            NIP: {{ $p->user->nip ?? '—' }} &middot; Jabatan: {{ $p->user->jabatan ?? '—' }}
                            &middot; Departemen: {{ $p->user->departemen ?? '—' }}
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

                @if ($p->status === 'pending')
                    <form method="POST" action="{{ route('atasan.pengajuan.approve', $p) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="field">
                            <label for="barcode-{{ $p->id }}">Upload Barcode (wajib saat menyetujui)</label>
                            <input type="file" id="barcode-{{ $p->id }}" name="barcode" class="file-input"
                                   accept="image/jpeg,image/png,image/webp" data-barcode-file>
                            <small class="hint">Gambar barcode Anda (JPG/PNG/WebP, maksimal 2 MB). Tidak diperlukan saat menolak.</small>
                        </div>
                        <div class="field">
                            <label for="catatan-{{ $p->id }}">Catatan (opsional)</label>
                            <textarea id="catatan-{{ $p->id }}" name="catatan" rows="2"></textarea>
                        </div>
                        <div class="inline-actions">
                            <button type="submit" name="action" value="approve" class="btn btn-primary">Setujui</button>
                            <button type="submit" name="action" value="reject" class="btn btn-danger" data-reject-btn
                                    onclick="return confirm('Tolak pengajuan ini?');">Tolak</button>
                        </div>
                    </form>
                @else
                    <p class="card-desc">Status: {{ $p->statusLabel() }}
                        @if ($p->catatan) &middot; Catatan: {{ $p->catatan }} @endif
                    </p>
                @endif
            </div>
        @endforeach
    @endif
@endsection