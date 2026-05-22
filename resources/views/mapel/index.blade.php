@extends('layouts.app')

@section('title', 'Mata Pelajaran')
@section('page-title', 'Mata Pelajaran')
@section('page-description', 'Kelola data mata pelajaran sekolah.')

@section('page-action')
    <a href="{{ route('mapel.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Mapel
    </a>
@endsection

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-header bg-white">
        <form action="{{ route('mapel.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari kode, nama mapel, atau deskripsi..."
                       value="{{ $search }}">
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>
                    Cari
                </button>
            </div>

            <div class="col-md-auto">
                <a href="{{ route('mapel.index') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Kode Mapel</th>
                        <th>Nama Mapel</th>
                        <th>Deskripsi</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($mapels as $mapel)
                        <tr>
                            <td>{{ $mapels->firstItem() + $loop->index }}</td>

                            <td>
                                <span class="badge text-bg-primary">
                                    {{ $mapel->kode_mapel }}
                                </span>
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $mapel->nama_mapel }}
                                </div>
                            </td>

                            <td>
                                {{ $mapel->deskripsi ?? '-' }}
                            </td>

                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="{{ route('mapel.show', $mapel->id) }}"
                                       class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>

                                    <a href="{{ route('mapel.edit', $mapel->id) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('mapel.destroy', $mapel->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus mata pelajaran ini?')">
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
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">
                                    Data mata pelajaran belum tersedia.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $mapels->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection