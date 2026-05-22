@extends('layouts.app')

@section('title', 'Edit Informasi')
@section('page-title', 'Edit Informasi')
@section('page-description', 'Perbarui informasi atau pengumuman sekolah.')

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('informasi.update', $informasi->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">
                        Judul <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul', $informasi->judul) }}">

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
                        <option value="draft" {{ old('status', $informasi->status) === 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                        <option value="publish" {{ old('status', $informasi->status) === 'publish' ? 'selected' : '' }}>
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
                           value="{{ old('tanggal_publish', $informasi->tanggal_publish) }}">

                    @error('tanggal_publish')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label">Gambar Baru</label>
                    <input type="file"
                           name="gambar"
                           class="form-control @error('gambar') is-invalid @enderror"
                           accept="image/*">

                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </div>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Gambar Saat Ini</label>
                    <div>
                        @if ($informasi->gambar)
                            <img src="{{ asset('storage/' . $informasi->gambar) }}"
                                 alt="Gambar Informasi"
                                 class="rounded border"
                                 width="220"
                                 height="130"
                                 style="object-fit: cover;">
                        @else
                            <div class="text-muted">
                                Belum ada gambar.
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-12">
                    <label class="form-label">
                        Isi Informasi <span class="text-danger">*</span>
                    </label>
                    <textarea name="isi"
                              class="form-control @error('isi') is-invalid @enderror"
                              rows="8">{{ old('isi', $informasi->isi) }}</textarea>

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
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection