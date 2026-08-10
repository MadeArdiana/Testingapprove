@extends('layouts.app')

@section('title', 'Detail Pengajuan')
@section('content')
    <div class="card">
        <div class="card-head">
            <div>
                <h1 class="card-title">Pengajuan #{{ $pengajuan->id }}</h1>
                <p class="card-desc">Diajukan pada {{ $pengajuan->created_at->format('d M Y, H:i') }}</p>
            </div>
            <span class="badge badge-{{ $pengajuan->status }}">{{ $pengajuan->statusLabel() }}</span>
        </div>

        @if ($pengajuan->status === 'approved')
            <div class="alert alert-success">
                <div class="alert-msg">
                    <strong>Disetujui!</strong> Pengajuan penggunaan aplikasi Anda telah disetujui oleh direktur.
                    Sekarang Anda sah menggunakan aplikasi tersebut.
                </div>
                <a href="{{ route('pengajuan.dokumen', $pengajuan) }}" target="_blank" class="btn btn-primary">Lihat Dokumen PDF</a>
            </div>
        @elseif ($pengajuan->status === 'rejected')
            <div class="alert alert-danger">
                <strong>Ditolak.</strong> @if ($pengajuan->catatan) Catatan: {{ $pengajuan->catatan }} @endif
            </div>
        @else
            <div class="alert alert-info">
                Pengajuan masih dalam proses persetujuan. Status final (disetujui) hanya muncul setelah
                persetujuan direktur.
            </div>
        @endif

        <h2 class="section-title">Data Pelapor</h2>
        <dl class="detail-list">
            <dt>Nama</dt>
            <dd>{{ $pengajuan->user->name }}</dd>
            <dt>Username</dt>
            <dd>{{ $pengajuan->user->username ?? '—' }}</dd>
            <dt>Email</dt>
            <dd>{{ $pengajuan->user->email }}</dd>
            <dt>No. KTP / NIK</dt>
            <dd>{{ $pengajuan->user->nik ?? '—' }}</dd>
            <dt>NIP</dt>
            <dd>{{ $pengajuan->user->nip ?? '—' }}</dd>
            <dt>Jabatan</dt>
            <dd>{{ $pengajuan->user->jabatan ?? '—' }}</dd>
            <dt>Departemen / Bagian</dt>
            <dd>{{ $pengajuan->user->departemen ?? '—' }}</dd>
            <dt>No. HP</dt>
            <dd>{{ $pengajuan->user->phone ?? '—' }}</dd>
        </dl>

        <dl class="detail-list">
            <dt>Atasan</dt>
            <dd>
                @foreach ($pengajuan->atasan as $at)
                    <div class="atasan-row">
                        <span>{{ $at->name }}</span>
                        @if ($at->pivot->rejected_at)
                            <span class="badge badge-rejected">Ditolak</span>
                        @elseif ($at->pivot->approved_at)
                            <span class="badge badge-approved">Setuju</span>
                        @else
                            <span class="badge badge-pending">Menunggu</span>
                        @endif
                    </div>
                @endforeach
            </dd>

            <dt>Disetujui Direktur</dt>
            <dd>{{ $pengajuan->approved_direksi_at?->format('d M Y, H:i') ?? 'Belum' }}</dd>
        </dl>

        <h2 class="section-title">Sub-Aplikasi Diajukan</h2>
        <div class="sub-chips">
            @foreach ($pengajuan->subApps as $sub)
                <span class="chip">{{ $sub->app->name ?? '' }} / {{ $sub->name }}</span>
            @endforeach
        </div>
    </div>
@endsection