@extends('layouts.app')

@section('title', 'Tambah Tahun Ajaran')
@section('page-title', 'Tambah Tahun Ajaran')
@section('page-description', 'Tambahkan data tahun ajaran dan semester.')

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('tahun-ajaran.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">
                        Tahun Ajaran <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="tahun"
                           class="form-control @error('tahun') is-invalid @enderror"
                           value="{{ old('tahun') }}"
                           placeholder="Contoh: 2025/2026">

                    @error('tahun')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Format bebas, contoh: 2025/2026.
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        Semester <span class="text-danger">*</span>
                    </label>
                    <select name="semester"
                            class="form-select @error('semester') is-invalid @enderror">
                        <option value="">-- Pilih Semester --</option>
                        <option value="Ganjil" {{ old('semester') === 'Ganjil' ? 'selected' : '' }}>
                            Ganjil
                        </option>
                        <option value="Genap" {{ old('semester') === 'Genap' ? 'selected' : '' }}>
                            Genap
                        </option>
                    </select>

                    @error('semester')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        Status <span class="text-danger">*</span>
                    </label>
                    <select name="status"
                            class="form-select @error('status') is-invalid @enderror">
                        <option value="nonaktif" {{ old('status', 'nonaktif') === 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                        <option value="aktif" {{ old('status') === 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Jika dipilih aktif, tahun ajaran aktif lain otomatis menjadi nonaktif.
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('tahun-ajaran.index') }}" class="btn btn-outline-secondary">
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