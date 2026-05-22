@extends('layouts.app')

@section('title', 'Absensi Saya')
@section('page-title', 'Absensi Saya')
@section('page-description', 'Lihat data absensi pribadi berdasarkan bulan dan tahun.')

@section('content')
@include('components.page-header')

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Hadir</div>
                <h3 class="mb-0">{{ $rekap['hadir'] }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Izin</div>
                <h3 class="mb-0">{{ $rekap['izin'] }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Sakit</div>
                <h3 class="mb-0">{{ $rekap['sakit'] }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Alpha</div>
                <h3 class="mb-0">{{ $rekap['alpha'] }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card table-card">
    <div class="card-header bg-white">
        <form action="{{ route('absensi.saya') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="bulan" class="form-select">
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}"
                            {{ $bulan == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="col-md-2">
                <input type="number"
                       name="tahun"
                       class="form-control"
                       value="{{ $tahun }}">
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i>
                    Filter
                </button>
            </div>
        </form>
    </div>

    <div class="card-body">
        <div class="mb-3">
            <strong>{{ $siswa->nama }}</strong>
            <div class="text-muted small">
                Kelas: {{ $siswa->kelas->nama_kelas ?? '-' }}
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Tanggal</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($absensis as $absensi)
                        <tr>
                            <td>{{ $absensis->firstItem() + $loop->index }}</td>
                            <td>{{ $absensi->tanggal }}</td>
                            <td>{{ $absensi->jadwal->mapel->nama_mapel ?? '-' }}</td>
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
                                <a href="{{ route('absensi.show', $absensi->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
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