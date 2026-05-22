@extends('layouts.app')

@section('title', 'Dashboard Guru')
@section('page-title', 'Dashboard Guru')
@section('page-description', 'Jadwal mengajar dan informasi terbaru untuk guru.')

@section('content')
@include('components.page-header')

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Jumlah Kelas Diajar</div>
                        <h3 class="mb-0">{{ $jumlahKelasDiajar }}</h3>
                    </div>
                    <div class="fs-3 text-primary">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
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
                @if ($jadwalMengajar->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Kelas</th>
                                    <th>Mapel</th>
                                    <th>Jam</th>
                                    <th>Ruangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jadwalMengajar as $jadwal)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $jadwal->kelas->nama_kelas ?? '-' }}</td>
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
                        <p class="text-muted mt-2 mb-0">Tidak ada jadwal mengajar hari ini.</p>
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