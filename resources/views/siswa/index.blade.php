@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page-title', 'Data Siswa')
@section('page-description', 'Kelola data siswa sekolah.')

@section('page-action')
    <a href="{{ route('siswa.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Siswa
    </a>
@endsection

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-header bg-white">
        <form action="{{ route('siswa.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama, NIS, NISN, email, atau nomor HP..."
                       value="{{ $search }}">
            </div>

            <div class="col-md-3">
                <select name="kelas_id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach ($kelas as $item)
                        <option value="{{ $item->id }}" {{ (string) $kelasId === (string) $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>
                    Filter
                </button>
            </div>

            <div class="col-md-auto">
                <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary">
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
                        <th width="80">Foto</th>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>NISN</th>
                        <th>Kelas</th>
                        <th>Jenis Kelamin</th>
                        <th>Status</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($siswas as $siswa)
                        <tr>
                            <td>
                                {{ $siswas->firstItem() + $loop->index }}
                            </td>

                            <td>
                                @if ($siswa->foto)
                                    <img src="{{ asset('storage/' . $siswa->foto) }}"
                                         alt="Foto Siswa"
                                         class="rounded"
                                         width="55"
                                         height="55"
                                         style="object-fit: cover;">
                                @else
                                    <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center"
                                         style="width:55px;height:55px;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                @endif
                            </td>

                            <td>
                                <div class="fw-semibold">{{ $siswa->nama }}</div>
                                <div class="small text-muted">{{ $siswa->email ?? '-' }}</div>
                            </td>

                            <td>{{ $siswa->nis }}</td>
                            <td>{{ $siswa->nisn ?? '-' }}</td>
                            <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>

                            <td>
                                @if ($siswa->jenis_kelamin === 'L')
                                    Laki-laki
                                @else
                                    Perempuan
                                @endif
                            </td>

                            <td>
                                @if ($siswa->status === 'aktif')
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="{{ route('siswa.show', $siswa->id) }}"
                                       class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>

                                    <a href="{{ route('siswa.edit', $siswa->id) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('siswa.destroy', $siswa->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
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
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">Data siswa belum tersedia.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $siswas->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection