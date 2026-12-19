@extends('layouts.master')

@section('title', 'Edit Data User')

@section('content')
<div class="page-heading">
    <div class="page-title mb-3">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Data User</h3>
                <p class="text-subtitle text-muted">Perbarui data pengguna SiLab</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Data User</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Edit User: {{ $user->name }}</h4>
                        <a href="{{ route('users.index') }}" class="btn btn-sm btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="d-flex align-items-center gap-3 mb-3">
                                @if ($user->profile_photo_url)
                                    <img src="{{ $user->profile_photo_url }}" alt="Foto {{ $user->name }}" class="rounded-circle border" style="width: 68px; height: 68px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-light text-secondary d-flex align-items-center justify-content-center border" style="width: 68px; height: 68px; font-size: 26px;">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                @endif
                                <div class="flex-grow-1">
                                    <label for="profile_picture" class="form-label mb-1">Foto Profil (Opsional)</label>
                                    <input type="file" id="profile_picture" name="profile_picture" class="form-control @error('profile_picture') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                    <small class="text-muted">Format: JPG, PNG, GIF, WEBP. Maks: 2MB.</small>
                                    @error('profile_picture')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    @if ($user->profile_picture)
                                        <div class="form-check mt-1">
                                            <input class="form-check-input" type="checkbox" name="remove_profile_picture" value="1" id="remove_profile_picture">
                                            <label class="form-check-label text-danger small" for="remove_profile_picture">Hapus foto profil saat ini</label>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="password" class="form-label">Password Baru (opsional, kosongkan jika tidak ingin diubah)</label>
                                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label for="role" class="form-label">Role / Hak Akses</label>
                                <select name="role" id="role" class="form-select">
                                    <option value="mahasiswa" {{ $user->role === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa / Peminjam</option>
                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrator Lab</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">Perbarui User</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
