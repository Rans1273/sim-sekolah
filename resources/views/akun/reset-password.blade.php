@extends('layouts.app')

@section('title', 'Reset Password')
@section('page-title', 'Reset Password')
@section('page-description', 'Atur ulang password akun pengguna.')

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-body">
        <div class="alert alert-info">
            <strong>Akun:</strong> {{ $user->name }} <br>
            <strong>Email:</strong> {{ $user->email }}
        </div>

        <form action="{{ route('akun.reset-password', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">
                        Password Baru <span class="text-danger">*</span>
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
                        Konfirmasi Password Baru <span class="text-danger">*</span>
                    </label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password baru">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('akun.index') }}" class="btn btn-outline-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-key me-1"></i>
                    Reset Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection