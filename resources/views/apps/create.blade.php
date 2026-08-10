@extends('layouts.app')

@section('title', 'Tambah Aplikasi')
@section('content')
    <div class="auth-card">
        <h1 class="auth-title">Tambah Aplikasi</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.apps.store') }}">
            @csrf
            <div class="field">
                <label for="name">Nama Aplikasi</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            </div>
            <div class="field">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="3">{{ old('description') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Simpan</button>
        </form>
    </div>
@endsection