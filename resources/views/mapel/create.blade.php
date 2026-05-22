@extends('layouts.app')

@section('title', 'Tambah Mata Pelajaran')
@section('page-title', 'Tambah Mata Pelajaran')
@section('page-description', 'Tambahkan data mata pelajaran baru.')

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('mapel.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">
                        Kode Mapel <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="kode_mapel"
                           class="form-control @error('kode_mapel') is-invalid @enderror"
                           value="{{ old('kode_mapel') }}"
                           placeholder="Contoh: MTK">

                    @error('kode_mapel')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Gunakan kode singkat, misalnya MTK, BIN, BIG.
                    </div>
                </div>

                <div class="col-md-8">
                    <label class="form-label">
                        Nama Mata Pelajaran <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="nama_mapel"
                           class="form-control @error('nama_mapel') is-invalid @enderror"
                           value="{{ old('nama_mapel') }}"
                           placeholder="Contoh: Matematika">

                    @error('nama_mapel')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              rows="4"
                              placeholder="Masukkan deskripsi mata pelajaran">{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('mapel.index') }}" class="btn btn-outline-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection