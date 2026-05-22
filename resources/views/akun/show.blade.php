@extends('layouts.app')

@section('title', 'Detail Akun')
@section('page-title', 'Detail Akun')
@section('page-description', 'Informasi lengkap akun pengguna.')

@section('page-action')
    <a href="{{ route('akun.edit', $user->id) }}" class="btn btn-warning">
        <i class="bi bi-pencil me-1"></i>
        Edit
    </a>
@endsection

@section('content')
@include('components.page-header')

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card table-card">
            <div class="card-body text-center">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                     style="width:120px;height:120px;">
                    <i class="bi bi-person fs-1"></i>
                </div>

                <h5 class="fw-bold mb-1">
                    {{ $user->name }}
                </h5>

                <div class="text-muted mb-2">
                    {{ $user->email }}
                </div>

                @if ($user->role === 'admin')
                    <span class="badge text-bg-danger">Admin</span>
                @elseif ($user->role === 'guru')
                    <span class="badge text-bg-info">Guru</span>
                @else
                    <span class="badge text-bg-primary">Siswa</span>
                @endif

                @if ($user->status === 'aktif')
                    <span class="badge text-bg-success">Aktif</span>
                @else
                    <span class="badge text-bg-secondary">Nonaktif</span>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card table-card">
            <div class="card-header bg-white">
                <strong>Detail Akun</strong>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="220">Nama</th>
                        <td>{{ $user->name }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>

                    <tr>
                        <th>Role</th>
                        <td>{{ ucfirst($user->role) }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>{{ ucfirst($user->status) }}</td>
                    </tr>

                    <tr>
                        <th>Terhubung ke Guru</th>
                        <td>
                            @if ($user->guru)
                                {{ $user->guru->nama }}
                                @if ($user->guru->nip)
                                    - {{ $user->guru->nip }}
                                @endif
                            @else
                                -
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Terhubung ke Siswa</th>
                        <td>
                            @if ($user->siswa)
                                {{ $user->siswa->nama }}
                                -
                                {{ $user->siswa->nis }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $user->created_at }}</td>
                    </tr>

                    <tr>
                        <th>Diperbarui</th>
                        <td>{{ $user->updated_at }}</td>
                    </tr>
                </table>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('akun.index') }}" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection