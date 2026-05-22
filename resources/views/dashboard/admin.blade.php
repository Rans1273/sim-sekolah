@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')
@section('page-description', 'Ringkasan data Sistem Informasi Manajemen Sekolah.')

@section('content')
@include('components.page-header')

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-2">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Guru</div>
                        <h3 class="mb-0">{{ $jumlahGuru }}</h3>
                    </div>
                    <div class="fs-3 text-primary">
                        <i class="bi bi-person-badge"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-2">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Siswa</div>
                        <h3 class="mb-0">{{ $jumlahSiswa }}</h3>
                    </div>
                    <div class="fs-3 text-primary">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-2">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Kelas</div>
                        <h3 class="mb-0">{{ $jumlahKelas }}</h3>
                    </div>
                    <div class="fs-3 text-primary">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-2">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Mapel</div>
                        <h3 class="mb-0">{{ $jumlahMapel }}</h3>
                    </div>
                    <div class="fs-3 text-primary">
                        <i class="bi bi-book"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-2">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Informasi</div>
                        <h3 class="mb-0">{{ $jumlahInformasi }}</h3>
                    </div>
                    <div class="fs-3 text-primary">
                        <i class="bi bi-megaphone"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-2">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Absensi Hari Ini</div>
                        <h3 class="mb-0">{{ $absensiHariIni }}</h3>
                    </div>
                    <div class="fs-3 text-primary">
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card table-card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Jadwal Hari Ini</strong>
        <span class="badge text-bg-primary">{{ date('d M Y') }}</span>
    </div>

    <div class="card-body">
        @if ($jadwalHariIni->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kelas</th>
                            <th>Guru</th>
                            <th>Mapel</th>
                            <th>Jam</th>
                            <th>Ruangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jadwalHariIni as $jadwal)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $jadwal->kelas->nama_kelas ?? '-' }}</td>
                                <td>{{ $jadwal->guru->nama ?? '-' }}</td>
                                <td>{{ $jadwal->mapel->nama_mapel ?? '-' }}</td>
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
                <p class="text-muted mt-2 mb-0">Tidak ada jadwal hari ini.</p>
            </div>
        @endif
    </div>
</div>
@endsection