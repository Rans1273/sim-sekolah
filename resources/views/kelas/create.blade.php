@extends('layouts.app')

@section('title', 'Tambah Kelas')
@section('page-title', 'Tambah Kelas')
@section('page-description', 'Tambahkan data kelas baru.')

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('kelas.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">
                        Nama Kelas <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="nama_kelas"
                           class="form-control @error('nama_kelas') is-invalid @enderror"
                           value="{{ old('nama_kelas') }}"
                           placeholder="Contoh: X IPA 1">

                    @error('nama_kelas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tingkat</label>
                    <input type="text"
                           name="tingkat"
                           class="form-control @error('tingkat') is-invalid @enderror"
                           value="{{ old('tingkat') }}"
                           placeholder="Contoh: X, XI, XII">

                    @error('tingkat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Wali Kelas</label>
                    <select name="wali_kelas_id"
                            class="form-select @error('wali_kelas_id') is-invalid @enderror">
                        <option value="">-- Pilih Wali Kelas --</option>

                        @foreach ($gurus as $guru)
                            <option value="{{ $guru->id }}" {{ old('wali_kelas_id') == $guru->id ? 'selected' : '' }}>
                                {{ $guru->nama }}
                                @if ($guru->nip)
                                    - {{ $guru->nip }}
                                @endif
                            </option>
                        @endforeach
                    </select>

                    @error('wali_kelas_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Wali kelas diambil dari data guru aktif.
                    </div>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan"
                              class="form-control @error('keterangan') is-invalid @enderror"
                              rows="3"
                              placeholder="Masukkan keterangan kelas">{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('kelas.index') }}" class="btn btn-outline-secondary">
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