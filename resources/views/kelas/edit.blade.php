@extends('layouts.app')

@section('title', 'Edit Kelas')
@section('page-title', 'Edit Kelas')
@section('page-description', 'Perbarui data kelas.')

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">
                        Nama Kelas <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="nama_kelas"
                           class="form-control @error('nama_kelas') is-invalid @enderror"
                           value="{{ old('nama_kelas', $kelas->nama_kelas) }}">

                    @error('nama_kelas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tingkat</label>
                    <input type="text"
                           name="tingkat"
                           class="form-control @error('tingkat') is-invalid @enderror"
                           value="{{ old('tingkat', $kelas->tingkat) }}">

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
                            <option value="{{ $guru->id }}"
                                {{ old('wali_kelas_id', $kelas->wali_kelas_id) == $guru->id ? 'selected' : '' }}>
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
                        Kosongkan jika kelas belum memiliki wali kelas.
                    </div>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan"
                              class="form-control @error('keterangan') is-invalid @enderror"
                              rows="3">{{ old('keterangan', $kelas->keterangan) }}</textarea>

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
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection