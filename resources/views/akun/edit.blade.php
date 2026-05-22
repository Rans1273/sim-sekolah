@extends('layouts.app')

@section('title', 'Edit Akun')
@section('page-title', 'Edit Akun')
@section('page-description', 'Perbarui data akun login.')

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('akun.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">
                        Nama Akun <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}">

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
                           value="{{ old('email', $user->email) }}">

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Role <span class="text-danger">*</span>
                    </label>
                    <select name="role"
                            id="role"
                            class="form-select @error('role') is-invalid @enderror">
                        <option value="">-- Pilih Role --</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>
                        <option value="guru" {{ old('role', $user->role) === 'guru' ? 'selected' : '' }}>
                            Guru
                        </option>
                        <option value="siswa" {{ old('role', $user->role) === 'siswa' ? 'selected' : '' }}>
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
                        <option value="aktif" {{ old('status', $user->status) === 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="nonaktif" {{ old('status', $user->status) === 'nonaktif' ? 'selected' : '' }}>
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
                            <option value="{{ $guru->id }}"
                                {{ old('guru_id', optional($user->guru)->id) == $guru->id ? 'selected' : '' }}>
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
                </div>

                <div class="col-md-6" id="siswa-wrapper">
                    <label class="form-label">Hubungkan ke Data Siswa</label>
                    <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach ($siswas as $siswa)
                            <option value="{{ $siswa->id }}"
                                {{ old('siswa_id', optional($user->siswa)->id) == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nama }}
                                -
                                {{ $siswa->nis }}
                            </option>
                        @endforeach
                    </select>

                    @error('siswa_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="alert alert-warning mt-4 mb-0">
                <i class="bi bi-exclamation-triangle me-1"></i>
                Password tidak diubah dari halaman ini. Gunakan tombol Reset Password jika ingin mengganti password akun.
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('akun.index') }}" class="btn btn-outline-secondary">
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