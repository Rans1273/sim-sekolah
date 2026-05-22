@extends('layouts.app')

@section('title', 'Detail Siswa')
@section('page-title', 'Detail Siswa')
@section('page-description', 'Informasi siswa dari kelas yang Anda ajar.')

@section('content')
@include('components.page-header')

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card table-card">
            <div class="card-body text-center">
                @if ($siswa->foto)
                    <img src="{{ asset('storage/' . $siswa->foto) }}"
                         alt="Foto Siswa"
                         class="rounded-circle border mb-3"
                         width="150"
                         height="150"
                         style="object-fit: cover;">
                @else
                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                         style="width:150px;height:150px;">
                        <i class="bi bi-person fs-1"></i>
                    </div>
                @endif

                <h5 class="fw-bold mb-1">
                    {{ $siswa->nama }}
                </h5>

                <div class="text-muted mb-2">
                    NIS: {{ $siswa->nis }}
                </div>

                <span class="badge text-bg-primary">
                    {{ $siswa->kelas->nama_kelas ?? '-' }}
                </span>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card table-card mb-3">
            <div class="card-header bg-white">
                <strong>Biodata Siswa</strong>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="220">Nama</th>
                        <td>{{ $siswa->nama }}</td>
                    </tr>

                    <tr>
                        <th>NIS</th>
                        <td>{{ $siswa->nis }}</td>
                    </tr>

                    <tr>
                        <th>NISN</th>
                        <td>{{ $siswa->nisn ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Kelas</th>
                        <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    </tr>

                    <tr>
                        <th>Tempat, Tanggal Lahir</th>
                        <td>
                            {{ $siswa->tempat_lahir ?? '-' }},
                            {{ $siswa->tanggal_lahir ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>No HP</th>
                        <td>{{ $siswa->no_hp ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $siswa->email ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Alamat</th>
                        <td>{{ $siswa->alamat ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card table-card">
            <div class="card-header bg-white">
                <strong>Riwayat Absensi Terbaru</strong>
            </div>

            <div class="card-body">
                @if ($siswa->absensis->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Mapel</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($siswa->absensis->sortByDesc('tanggal')->take(10) as $absensi)
                                    <tr>
                                        <td>{{ $absensi->tanggal }}</td>
                                        <td>{{ $absensi->jadwal->mapel->nama_mapel ?? '-' }}</td>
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
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox fs-1 text-muted"></i>
                        <p class="text-muted mt-2 mb-0">
                            Belum ada riwayat absensi.
                        </p>
                    </div>
                @endif

                <div class="d-flex justify-content-end">
                    <a href="{{ route('guru.siswa') }}" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection