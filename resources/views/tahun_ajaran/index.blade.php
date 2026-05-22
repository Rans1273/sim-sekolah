@extends('layouts.app')

@section('title', 'Tahun Ajaran')
@section('page-title', 'Tahun Ajaran')
@section('page-description', 'Kelola tahun ajaran dan semester aktif.')

@section('page-action')
    <a href="{{ route('tahun-ajaran.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Tahun Ajaran
    </a>
@endsection

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-header bg-white">
        <form action="{{ route('tahun-ajaran.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari tahun, semester, atau status..."
                       value="{{ $search }}">
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>
                    Cari
                </button>
            </div>

            <div class="col-md-auto">
                <a href="{{ route('tahun-ajaran.index') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="card-body">
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-1"></i>
            Hanya boleh ada satu tahun ajaran yang berstatus aktif.
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Tahun</th>
                        <th>Semester</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th width="260">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tahunAjarans as $tahun)
                        <tr>
                            <td>{{ $tahunAjarans->firstItem() + $loop->index }}</td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $tahun->tahun }}
                                </div>
                            </td>

                            <td>{{ $tahun->semester }}</td>

                            <td>
                                @if ($tahun->status === 'aktif')
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                @endif
                            </td>

                            <td>{{ $tahun->created_at }}</td>

                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    @if ($tahun->status !== 'aktif')
                                        <form action="{{ route('tahun-ajaran.aktifkan', $tahun->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Aktifkan tahun ajaran ini? Tahun ajaran aktif lainnya akan dinonaktifkan.')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="bi bi-check-circle"></i>
                                                Aktifkan
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('tahun-ajaran.edit', $tahun->id) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('tahun-ajaran.destroy', $tahun->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus tahun ajaran ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">
                                    Data tahun ajaran belum tersedia.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $tahunAjarans->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection