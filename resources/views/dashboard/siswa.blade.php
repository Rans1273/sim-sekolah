@extends('layouts.app')

@section('title', 'Dashboard Siswa')
@section('page-title', 'Dashboard Siswa')
@section('page-description', 'Jadwal pelajaran, absensi, dan informasi terbaru.')

@section('content')
@include('components.page-header')

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Kelas</div>
                <h5 class="mb-0">
                    {{ $siswa->kelas->nama_kelas ?? '-' }}
                </h5>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Status Absensi Hari Ini</div>

                @if ($absensiHariIni)
                    <span class="badge text-bg-success fs-6">
                        {{ ucfirst($absensiHariIni->status) }}
                    </span>
                @else
                    <span class="badge text-bg-secondary fs-6">
                        Belum Ada Data
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card table-card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Jadwal Mengajar Hari Ini</strong>

                <a href="{{ route('guru.jadwal') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>

            <div class="card-body">
                @if ($jadwalHariIni->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Mapel</th>
                                    <th>Guru</th>
                                    <th>Jam</th>
                                    <th>Ruangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jadwalHariIni as $jadwal)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $jadwal->mapel->nama_mapel ?? '-' }}</td>
                                        <td>{{ $jadwal->guru->nama ?? '-' }}</td>
                                        <td>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                                        <td>{{ $jadwal->ruangan ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x fs-1 text-muted"></i>
                        <p class="text-muted mt-2 mb-0">Tidak ada jadwal pelajaran hari ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card table-card">
            <div class="card-header bg-white">
                <strong>Informasi Terbaru</strong>
            </div>

            <div class="card-body">
                @if ($informasiTerbaru->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach ($informasiTerbaru as $info)
                            <div class="list-group-item px-0">
                                <div class="fw-bold">{{ $info->judul }}</div>
                                <div class="small text-muted">
                                    {{ $info->tanggal_publish }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-info-circle fs-1 text-muted"></i>
                        <p class="text-muted mt-2 mb-0">Belum ada informasi.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection