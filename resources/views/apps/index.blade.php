@extends('layouts.app')

@section('title', 'Kelola Aplikasi')
@section('content')
    <div class="page-head">
        <h1 class="page-title">Aplikasi & Sub-Aplikasi</h1>
        <a href="{{ route('admin.apps.create') }}" class="btn btn-primary">Tambah Aplikasi</a>
    </div>

    @if ($apps->isEmpty())
        <div class="empty">Belum ada aplikasi. Tambahkan aplikasi pertama.</div>
    @else
        @foreach ($apps as $app)
            <div class="card">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">{{ $app->name }}</h2>
                        @if ($app->description)
                            <p class="card-desc">{{ $app->description }}</p>
                        @endif
                    </div>
                    <div class="card-actions">
                        <a href="{{ route('admin.apps.edit', $app) }}" class="btn btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.apps.destroy', $app) }}"
                              onsubmit="return confirm('Hapus aplikasi ini beserta sub-aplikasinya?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>

                <div class="sub-list">
                    @forelse ($app->subApps as $sub)
                        <div class="sub-item">
                            <span>{{ $sub->name }}</span>
                            <form method="POST" action="{{ route('admin.subapps.destroy', $sub) }}"
                                  onsubmit="return confirm('Hapus sub-aplikasi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-link-danger">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <div class="empty-sm">Belum ada sub-aplikasi.</div>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('admin.apps.subapps.store', $app) }}" class="sub-form">
                    @csrf
                    <input type="text" name="name" placeholder="Nama sub-aplikasi baru" required>
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </form>
            </div>
        @endforeach
    @endif
@endsection