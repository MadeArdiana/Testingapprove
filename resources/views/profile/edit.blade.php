@extends('layouts.app')

@section('title', 'Pengaturan Profil')
@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Pengaturan Profil</h1>
            <p class="dashboard-sub">Kelola data diri Anda. Data ini akan tampil pada setiap pengajuan.</p>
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

        <form method="POST" action="{{ route('profile.update') }}" class="pengajuan-form">
            @csrf

            <div class="form-section">
                <div class="section-head">
                    <h2 class="section-title">Data Akun</h2>
                    <p class="section-sub">Nama, email, dan nomor HP.</p>
                </div>

                <div class="field">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required autofocus>
                </div>

                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required>
                    <small class="hint">Nama pengguna untuk digunakan pada dokumen pengajuan.</small>
                </div>

                <div class="field">
                    <label for="nik">No. KTP / NIK</label>
                    <input type="text" id="nik" name="nik" value="{{ old('nik', $user->nik) }}"
                           inputmode="numeric" maxlength="16" required>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="field">
                    <label for="phone">No. HP</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                           inputmode="tel" {{ $user->isUser() ? 'required' : '' }}>
                </div>
            </div>

            <div class="form-section">
                <div class="section-head">
                    <h2 class="section-title">Data Pekerjaan</h2>
                    <p class="section-sub">
                        NIP, jabatan, dan departemen.
                        @if ($user->isUser())
                            Wajib diisi sebelum membuat pengajuan.
                        @endif
                    </p>
                </div>

                <div class="field">
                    <label for="nip">NIP / NIK</label>
                    <input type="text" id="nip" name="nip" value="{{ old('nip', $user->nip) }}"
                           placeholder="Nomor induk pegawai / karyawan" {{ $user->isUser() ? 'required' : '' }}>
                </div>

                <div class="field">
                    <label for="jabatan">Jabatan</label>
                    <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}"
                           placeholder="Contoh: Staf Keuangan" {{ $user->isUser() ? 'required' : '' }}>
                </div>

                <div class="field">
                    <label for="departemen">Departemen</label>
                    <input type="text" id="departemen" name="departemen" value="{{ old('departemen', $user->departemen) }}"
                           placeholder="Contoh: Keuangan" {{ $user->isUser() ? 'required' : '' }}>
                </div>
            </div>

            <div class="form-section">
                <div class="section-head">
                    <h2 class="section-title">Ganti Password</h2>
                    <p class="section-sub">Kosongkan jika tidak ingin mengganti password.</p>
                </div>

                <div class="field">
                    <label for="current_password">Password Saat Ini</label>
                    <input type="password" id="current_password" name="current_password">
                </div>

                <div class="field">
                    <label for="password">Password Baru</label>
                    <input type="password" id="password" name="password" minlength="8">
                    <small class="hint">Minimal 8 karakter.</small>
                </div>

                <div class="field">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-block">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection