@extends('layouts.app')

@section('title', 'Manajemen Akun')
@section('page-title', 'Manajemen Akun')
@section('page-description', 'Kelola akun pengguna admin, guru, dan siswa.')

@section('page-action')
    <a href="{{ route('akun.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Akun
    </a>
@endsection

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-header bg-white">
        <form action="{{ route('akun.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama, email, role, atau status..."
                       value="{{ $search }}">
            </div>

            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="guru" {{ $role === 'guru' ? 'selected' : '' }}>Guru</option>
                    <option value="siswa" {{ $role === 'siswa' ? 'selected' : '' }}>Siswa</option>
                </select>
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>
                    Filter
                </button>
            </div>

            <div class="col-md-auto">
                <a href="{{ route('akun.index') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="card-body">
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-1"></i>
            Akun yang sedang digunakan tidak dapat dihapus atau dinonaktifkan.
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th width="320">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $user->name }}
                                </div>

                                @if ($user->id == session('user_id'))
                                    <span class="badge text-bg-primary">Sedang Login</span>
                                @endif
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                @if ($user->role === 'admin')
                                    <span class="badge text-bg-danger">Admin</span>
                                @elseif ($user->role === 'guru')
                                    <span class="badge text-bg-info">Guru</span>
                                @else
                                    <span class="badge text-bg-primary">Siswa</span>
                                @endif
                            </td>

                            <td>
                                @if ($user->status === 'aktif')
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                @endif
                            </td>

                            <td>{{ $user->created_at }}</td>

                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="{{ route('akun.show', $user->id) }}"
                                       class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>

                                    <a href="{{ route('akun.edit', $user->id) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                        Edit
                                    </a>

                                    <a href="{{ route('akun.reset-password.form', $user->id) }}"
                                       class="btn btn-sm btn-secondary">
                                        <i class="bi bi-key"></i>
                                        Reset
                                    </a>

                                    @if ($user->id != session('user_id'))
                                        <form action="{{ route('akun.status', $user->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Ubah status akun ini?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm {{ $user->status === 'aktif' ? 'btn-outline-secondary' : 'btn-success' }}">
                                                @if ($user->status === 'aktif')
                                                    Nonaktifkan
                                                @else
                                                    Aktifkan
                                                @endif
                                            </button>
                                        </form>

                                        <form action="{{ route('akun.destroy', $user->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">
                                    Data akun belum tersedia.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection