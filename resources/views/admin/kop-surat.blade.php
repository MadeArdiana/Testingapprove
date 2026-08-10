@extends('layouts.app')

@section('title', 'Kop Surat')
@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Setting Kop Surat</h1>
            <p class="dashboard-sub">Kop surat ini akan dicetak paling atas pada dokumen pengajuan.</p>
        </div>
    </div>

    <div class="auth-card">
        @if ($errors->any())
            <div class="alert alert-danger">
                <div class="alert-msg">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="alert-close" data-dismiss-alert aria-label="Tutup notifikasi">&times;</button>
            </div>
        @endif

        @if ($logo)
            <div class="kop-preview">
                <img src="{{ Storage::url($logo) }}" alt="Logo kop surat">
            </div>
        @endif

        <form method="POST" action="{{ route('admin.kopsurat.update') }}" enctype="multipart/form-data" class="pengajuan-form">
            @csrf

            <div class="field">
                <label for="instansi">Nama Instansi</label>
                <input type="text" id="instansi" name="instansi" value="{{ old('instansi', $settings['instansi']) }}" required>
            </div>

            <div class="field">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2" class="textarea" required>{{ old('alamat', $settings['alamat']) }}</textarea>
            </div>

            <div class="field">
                <label for="telepon">Telepon / HP</label>
                <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $settings['telepon']) }}">
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $settings['email']) }}">
            </div>

            <div class="field">
                <label for="website">Website</label>
                <input type="text" id="website" name="website" value="{{ old('website', $settings['website']) }}">
            </div>

            <div class="field">
                <label for="kota">Kota</label>
                <input type="text" id="kota" name="kota" value="{{ old('kota', $settings['kota']) }}"
                       placeholder="Contoh: Jakarta">
                <small class="hint">Digunakan pada baris tanggal dokumen (cth: Jakarta, 10 Agustus 2026).</small>
            </div>

            <div class="field">
                <label for="logo">Logo Instansi (opsional)</label>
                <input type="file" id="logo" name="logo" class="file-input" accept="image/jpeg,image/png,image/webp">
                <small class="hint">JPG/PNG/WebP maksimal 2 MB.</small>
            </div>

            @if ($logo)
                <label class="check">
                    <input type="checkbox" name="hapus_logo" value="1">
                    <span>Hapus logo saat ini</span>
                </label>
            @endif

            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-block">Simpan Kop Surat</button>
            </div>
        </form>
    </div>
@endsection