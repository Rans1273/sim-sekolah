@extends('layouts.app')

@section('title', 'Tambah Informasi')
@section('page-title', 'Tambah Informasi')
@section('page-description', 'Tambahkan informasi atau pengumuman sekolah.')

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('informasi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">
                        Judul <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul') }}"
                           placeholder="Masukkan judul informasi">

                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        Status <span class="text-danger">*</span>
                    </label>
                    <select name="status"
                            class="form-select @error('status') is-invalid @enderror">
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                        <option value="publish" {{ old('status', 'publish') === 'publish' ? 'selected' : '' }}>
                            Publish
                        </option>
                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Publish</label>
                    <input type="date"
                           name="tanggal_publish"
                           class="form-control @error('tanggal_publish') is-invalid @enderror"
                           value="{{ old('tanggal_publish', date('Y-m-d')) }}">

                    @error('tanggal_publish')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Kosongkan jika status draft.
                    </div>
                </div>

                <div class="col-md-8">
                    <label class="form-label">Gambar</label>
                    <input type="file"
                           name="gambar"
                           class="form-control @error('gambar') is-invalid @enderror"
                           accept="image/*">

                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Format JPG, JPEG, PNG. Maksimal 2 MB.
                    </div>
                </div>

                <div class="col-md-12">
                    <label class="form-label">
                        Isi Informasi <span class="text-danger">*</span>
                    </label>
                    <textarea name="isi"
                              class="form-control @error('isi') is-invalid @enderror"
                              rows="8"
                              placeholder="Masukkan isi informasi">{{ old('isi') }}</textarea>

                    @error('isi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('informasi.index') }}" class="btn btn-outline-secondary">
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