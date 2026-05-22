@extends('layouts.app')

@section('title', 'Tambah Akun')
@section('page-title', 'Tambah Akun')
@section('page-description', 'Tambahkan akun login baru untuk admin, guru, atau siswa.')

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('akun.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">
                        Nama Akun <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama akun">

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Email Login <span class="text-danger">*</span>
                    </label>
                    <input type="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email login">

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Password <span class="text-danger">*</span>
                    </label>
                    <input type="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 6 karakter">

                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Konfirmasi Password <span class="text-danger">*</span>
                    </label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Role <span class="text-danger">*</span>
                    </label>
                    <select name="role"
                            id="role"
                            class="form-select @error('role') is-invalid @enderror">
                        <option value="">-- Pilih Role --</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>
                        <option value="guru" {{ old('role') === 'guru' ? 'selected' : '' }}>
                            Guru
                        </option>
                        <option value="siswa" {{ old('role') === 'siswa' ? 'selected' : '' }}>
                            Siswa
                        </option>
                    </select>

                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Status <span class="text-danger">*</span>
                    </label>
                    <select name="status"
                            class="form-select @error('status') is-invalid @enderror">
                        <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6" id="guru-wrapper">
                    <label class="form-label">Hubungkan ke Data Guru</label>
                    <select name="guru_id" class="form-select @error('guru_id') is-invalid @enderror">
                        <option value="">-- Pilih Guru --</option>
                        @foreach ($gurus as $guru)
                            <option value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
                                {{ $guru->nama }}
                                @if ($guru->nip)
                                    - {{ $guru->nip }}
                                @endif
                            </option>
                        @endforeach
                    </select>

                    @error('guru_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Hanya guru yang belum memiliki akun yang tampil.
                    </div>
                </div>

                <div class="col-md-6" id="siswa-wrapper">
                    <label class="form-label">Hubungkan ke Data Siswa</label>
                    <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach ($siswas as $siswa)
                            <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nama }}
                                -
                                {{ $siswa->nis }}
                            </option>
                        @endforeach
                    </select>

                    @error('siswa_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Hanya siswa yang belum memiliki akun yang tampil.
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('akun.index') }}" class="btn btn-outline-secondary">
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

@push('scripts')
<script>
    function toggleRelationFields() {
        const role = document.getElementById('role').value;
        const guruWrapper = document.getElementById('guru-wrapper');
        const siswaWrapper = document.getElementById('siswa-wrapper');

        guruWrapper.style.display = role === 'guru' ? 'block' : 'none';
        siswaWrapper.style.display = role === 'siswa' ? 'block' : 'none';
    }

    document.getElementById('role').addEventListener('change', toggleRelationFields);
    toggleRelationFields();
</script>
@endpush