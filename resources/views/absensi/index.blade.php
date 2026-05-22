@extends('layouts.app')

@section('title', 'Data Absensi')
@section('page-title', 'Data Absensi')
@section('page-description', 'Kelola dan lihat data absensi siswa.')

@section('page-action')
    @if (session('user_role') === 'admin' || session('user_role') === 'guru')
        <a href="{{ route('absensi.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Input Absensi
        </a>
    @endif
@endsection

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-header bg-white">
        <form action="{{ route('absensi.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="date"
                       name="tanggal"
                       class="form-control"
                       value="{{ $tanggal }}">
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

            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="hadir" {{ $status === 'hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="izin" {{ $status === 'izin' ? 'selected' : '' }}>Izin</option>
                    <option value="sakit" {{ $status === 'sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="alpha" {{ $status === 'alpha' ? 'selected' : '' }}>Alpha</option>
                </select>
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i>
                    Filter
                </button>
            </div>

            <div class="col-md-auto">
                <a href="{{ route('absensi.index') }}" class="btn btn-outline-secondary">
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
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Mapel</th>
                        <th>Guru</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($absensis as $absensi)
                        <tr>
                            <td>{{ $absensis->firstItem() + $loop->index }}</td>

                            <td>{{ $absensi->tanggal }}</td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $absensi->siswa->nama ?? '-' }}
                                </div>
                                <div class="small text-muted">
                                    NIS: {{ $absensi->siswa->nis ?? '-' }}
                                </div>
                            </td>

                            <td>{{ $absensi->kelas->nama_kelas ?? '-' }}</td>

                            <td>
                                {{ $absensi->jadwal->mapel->nama_mapel ?? '-' }}
                            </td>

                            <td>{{ $absensi->guru->nama ?? '-' }}</td>

                            <td>
                                @if ($absensi->status === 'hadir')
                                    <span class="badge text-bg-success">Hadir</span>
                                @elseif ($absensi->status === 'izin')
                                    <span class="badge text-bg-info">Izin</span>
                                @elseif ($absensi->status === 'sakit')
                                    <span class="badge text-bg-warning">Sakit</span>
                                @else
                                    <span class="badge text-bg-danger">Alpha</span>
                                @endif
                            </td>

                            <td>{{ $absensi->keterangan ?? '-' }}</td>

                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="{{ route('absensi.show', $absensi->id) }}"
                                       class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>

                                    @if (session('user_role') === 'admin')
                                        <form action="{{ route('absensi.destroy', $absensi->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data absensi ini?')">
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
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">
                                    Data absensi belum tersedia.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $absensis->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection