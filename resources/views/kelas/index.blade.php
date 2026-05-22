@extends('layouts.app')

@section('title', 'Data Kelas')
@section('page-title', 'Data Kelas')
@section('page-description', 'Kelola data kelas dan wali kelas.')

@section('page-action')
    <a href="{{ route('kelas.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Kelas
    </a>
@endsection

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-header bg-white">
        <form action="{{ route('kelas.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama kelas, tingkat, atau keterangan..."
                       value="{{ $search }}">
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>
                    Cari
                </button>
            </div>

            <div class="col-md-auto">
                <a href="{{ route('kelas.index') }}" class="btn btn-outline-secondary">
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
                        <th>Nama Kelas</th>
                        <th>Tingkat</th>
                        <th>Wali Kelas</th>
                        <th>Jumlah Siswa</th>
                        <th>Keterangan</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kelas as $item)
                        <tr>
                            <td>{{ $kelas->firstItem() + $loop->index }}</td>

                            <td>
                                <div class="fw-semibold">{{ $item->nama_kelas }}</div>
                            </td>

                            <td>{{ $item->tingkat ?? '-' }}</td>

                            <td>{{ $item->waliKelas->nama ?? '-' }}</td>

                            <td>
                                <span class="badge text-bg-primary">
                                    {{ $item->siswas->count() }} siswa
                                </span>
                            </td>

                            <td>{{ $item->keterangan ?? '-' }}</td>

                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="{{ route('kelas.show', $item->id) }}"
                                       class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>

                                    <a href="{{ route('kelas.edit', $item->id) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('kelas.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data kelas ini?')">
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
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">Data kelas belum tersedia.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $kelas->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection