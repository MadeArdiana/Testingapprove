@extends('layouts.app')

@section('title', 'Buat Pengajuan')
@section('content')
    <div class="page-head pengajuan-head">
        <div>
            <h1 class="page-title">Buat Pengajuan</h1>
            <p class="dashboard-sub">Pilih atasan dan opsi akses aplikasi yang ingin diajukan.</p>
        </div>
        <span class="step-chip">form</span>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="alert-msg">
                <strong>Periksa kembali isian berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="alert-close" data-dismiss-alert aria-label="Tutup notifikasi">&times;</button>
        </div>
    @endif

    <form method="POST" action="{{ route('user.pengajuan.store') }}" class="pengajuan-form">
        @csrf

        @php $atasanOpen = $errors->any() || !empty(old('atasan_ids')) || $atasanList->count() <= 5; @endphp

        <section class="form-section atasan-panel {{ $atasanOpen ? 'open' : '' }}" id="atasan-panel">
            <button type="button" class="atasan-toggle" id="atasan-toggle"
                    aria-expanded="{{ $atasanOpen ? 'true' : 'false' }}" aria-controls="atasan-panel-body">
                <span class="atasan-toggle-text">
                    <span class="atasan-toggle-title">1 &middot; Pilih Atasan</span>
                    <span class="atasan-toggle-status" id="atasan-status">
                        Semua atasan yang dipilih wajib menyetujui (reject satu = gagal semua).
                    </span>
                </span>
                <span class="atasan-toggle-chip" id="atasan-count-chip">0 dipilih</span>
                <svg class="atasan-chevron" viewBox="0 0 24 24" width="22" height="22" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </button>

            <div class="atasan-chips" id="atasan-chips"></div>

            <div class="atasan-body" id="atasan-panel-body">
                <div class="atasan-body-inner">
                    <div class="atasan-grid">
                        @foreach ($atasanList as $atasan)
                            <label class="atasan-card {{ in_array($atasan->id, (array) old('atasan_ids', [])) ? 'is-selected' : '' }}">
                                <input type="checkbox" name="atasan_ids[]" value="{{ $atasan->id }}"
                                       data-name="{{ $atasan->name }}" data-email="{{ $atasan->email }}"
                                       @checked(in_array($atasan->id, (array) old('atasan_ids', [])))>
                                <span class="avatar">{{ strtoupper(substr($atasan->name, 0, 1)) }}</span>
                                <span class="atasan-meta">
                                    <strong>{{ $atasan->name }}</strong>
                                    <small>{{ $atasan->email }}</small>
                                </span>
                                <span class="check-dot" aria-hidden="true"></span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="form-section">
            <div class="section-head">
                <h2 class="section-title">2 &middot; Pilih Opsi Pembukaan Akses Aplikasi</h2>
                <p class="section-sub">Centang sub-aplikasi yang ingin diakses. Gunakan kolom pencarian untuk memfilter.</p>
            </div>

            <div class="access-toolbar">
                <div class="search-box">
                    <svg class="search-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="search" id="access-search" class="search-input"
                           placeholder="Cari aplikasi atau sub-aplikasi..." autocomplete="off">
                    <button type="button" class="search-clear" id="access-clear" aria-label="Hapus pencarian" hidden>&times;</button>
                </div>
                <div class="toolbar-counts">
                    <span class="count-chip" id="selected-count">Belum ada yang dipilih</span>
                    <span class="count-chip muted" id="visible-count" hidden></span>
                </div>
            </div>

            <div class="table-wrap">
                <table class="access-table">
                    <thead>
                        <tr>
                            <th class="col-check" scope="col"><span class="visually-hidden">Pilih</span></th>
                            <th class="col-app" scope="col">Aplikasi</th>
                            <th class="col-sub" scope="col">Sub-Aplikasi</th>
                        </tr>
                    </thead>
                    @forelse ($apps as $app)
                        <tbody class="app-group" data-app-id="{{ $app->id }}"
                               data-app-name="{{ mb_strtolower($app->name) }}"
                               data-sub-names="{{ mb_strtolower($app->subApps->pluck('name')->implode(' | ')) }}">
                            <tr class="app-group-head">
                                <td class="col-check">
                                    <label class="check table-check">
                                        <input type="checkbox" class="app-check" data-app-group="{{ $app->id }}">
                                        <span class="checkbox-ui" aria-hidden="true"></span>
                                    </label>
                                </td>
                                <td colspan="2">
                                    <div class="app-head-inner">
                                        <span class="app-badge" aria-hidden="true">{{ strtoupper(substr($app->name, 0, 1)) }}</span>
                                        <span class="app-name">{{ $app->name }}</span>
                                        <span class="app-count" data-app-count>0/{{ $app->subApps->count() }} dipilih</span>
                                    </div>
                                </td>
                            </tr>
                            @foreach ($app->subApps as $sub)
                                <tr class="sub-row"
                                    data-app-id="{{ $app->id }}"
                                    data-app-name="{{ mb_strtolower($app->name) }}"
                                    data-sub-name="{{ mb_strtolower($sub->name) }}">
                                    <td class="col-check">
                                        <label class="check table-check">
                                            <input type="checkbox"
                                                   class="sub-check"
                                                   name="sub_app_ids[]"
                                                   value="{{ $sub->id }}"
                                                   data-app-group="{{ $app->id }}"
                                                   @checked(in_array($sub->id, (array) old('sub_app_ids', [])))>
                                            <span class="checkbox-ui" aria-hidden="true"></span>
                                        </label>
                                    </td>
                                    <td class="col-app cell-app">{{ $app->name }}</td>
                                    <td class="col-sub cell-sub">{{ $sub->name }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    @empty
                        <tbody>
                            <tr>
                                <td colspan="3" class="empty-cell">Belum ada aplikasi terdaftar.</td>
                            </tr>
                        </tbody>
                    @endforelse
                </table>
                <div class="empty-state" id="no-results" hidden>
                    <p>Tidak ada hasil untuk "<span id="no-results-term"></span>"</p>
                </div>
            </div>
        </section>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-block">Ajukan Pengajuan</button>
        </div>
    </form>
    <script src="{{ asset('js/pengajuan.js') }}?v=5" defer></script>
@endsection
