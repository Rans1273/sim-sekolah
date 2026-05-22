@extends('layouts.app')

@section('title', 'Edit Profil Sekolah')
@section('page-title', 'Edit Profil Sekolah')
@section('page-description', 'Perbarui identitas, logo, visi, dan misi sekolah.')

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">
                        Nama Sekolah <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="nama_sekolah"
                           class="form-control @error('nama_sekolah') is-invalid @enderror"
                           value="{{ old('nama_sekolah', $profil->nama_sekolah) }}">

                    @error('nama_sekolah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">NPSN</label>
                    <input type="text"
                           name="npsn"
                           class="form-control @error('npsn') is-invalid @enderror"
                           value="{{ old('npsn', $profil->npsn) }}">

                    @error('npsn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat"
                              class="form-control @error('alamat') is-invalid @enderror"
                              rows="3">{{ old('alamat', $profil->alamat) }}</textarea>

                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Telepon</label>
                    <input type="text"
                           name="telepon"
                           class="form-control @error('telepon') is-invalid @enderror"
                           value="{{ old('telepon', $profil->telepon) }}">

                    @error('telepon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $profil->email) }}">

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Website</label>
                    <input type="text"
                           name="website"
                           class="form-control @error('website') is-invalid @enderror"
                           value="{{ old('website', $profil->website) }}"
                           placeholder="https://contoh.sch.id">

                    @error('website')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kepala Sekolah</label>
                    <input type="text"
                           name="kepala_sekolah"
                           class="form-control @error('kepala_sekolah') is-invalid @enderror"
                           value="{{ old('kepala_sekolah', $profil->kepala_sekolah) }}">

                    @error('kepala_sekolah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Logo Baru</label>
                    <input type="file"
                           name="logo"
                           class="form-control @error('logo') is-invalid @enderror"
                           accept="image/*">

                    @error('logo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Format JPG, JPEG, PNG. Maksimal 2 MB.
                    </div>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Logo Saat Ini</label>
                    <div>
                        @if ($profil->logo)
                            <img src="{{ asset('storage/' . $profil->logo) }}"
                                 alt="Logo Sekolah"
                                 class="rounded border"
                                 width="130"
                                 height="130"
                                 style="object-fit: cover;">
                        @else
                            <div class="text-muted">
                                Belum ada logo.
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Visi</label>
                    <textarea name="visi"
                              class="form-control @error('visi') is-invalid @enderror"
                              rows="4">{{ old('visi', $profil->visi) }}</textarea>

                    @error('visi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">Misi</label>
                    <textarea name="misi"
                              class="form-control @error('misi') is-invalid @enderror"
                              rows="6">{{ old('misi', $profil->misi) }}</textarea>

                    @error('misi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Tulis setiap poin misi pada baris baru agar tampil lebih rapi.
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('profil.index') }}" class="btn btn-outline-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Update Profil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection