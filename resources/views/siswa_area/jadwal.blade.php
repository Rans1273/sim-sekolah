@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')
@section('page-title', 'Jadwal Pelajaran')
@section('page-description', 'Lihat jadwal pelajaran sesuai kelas Anda.')

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-header bg-white">
        <form action="{{ route('siswa.jadwal') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="hari" class="form-select">
                    <option value="">Semua Hari</option>
                    @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $itemHari)
                        <option value="{{ $itemHari }}" {{ $hari === $itemHari ? 'selected' : '' }}>
                            {{ $itemHari }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i>
                    Filter
                </button>
            </div>

            <div class="col-md-auto">
                <a href="{{ route('siswa.jadwal') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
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
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru</th>
                        <th>Ruangan</th>
                        <th>Tahun Ajaran</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($jadwals as $jadwal)
                        <tr>
                            <td>{{ $jadwals->firstItem() + $loop->index }}</td>

                            <td>
                                <span class="badge text-bg-primary">
                                    {{ $jadwal->hari }}
                                </span>
                            </td>

                            <td>
                                {{ substr($jadwal->jam_mulai, 0, 5) }}
                                -
                                {{ substr($jadwal->jam_selesai, 0, 5) }}
                            </td>

                            <td>{{ $jadwal->mapel->nama_mapel ?? '-' }}</td>

                            <td>{{ $jadwal->guru->nama ?? '-' }}</td>

                            <td>{{ $jadwal->ruangan ?? '-' }}</td>

                            <td>
                                @if ($jadwal->tahunAjaran)
                                    {{ $jadwal->tahunAjaran->tahun }}
                                    -
                                    {{ $jadwal->tahunAjaran->semester }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-calendar-x fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">
                                    Jadwal pelajaran belum tersedia.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $jadwals->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection