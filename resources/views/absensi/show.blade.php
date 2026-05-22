@extends('layouts.app')

@section('title', 'Detail Absensi')
@section('page-title', 'Detail Absensi')
@section('page-description', 'Informasi lengkap data absensi siswa.')

@section('content')
@include('components.page-header')

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card table-card">
            <div class="card-body text-center">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                     style="width:120px;height:120px;">
                    <i class="bi bi-clipboard-check fs-1"></i>
                </div>

                <h5 class="fw-bold mb-1">
                    {{ $absensi->siswa->nama ?? '-' }}
                </h5>

                <div class="text-muted mb-2">
                    {{ $absensi->tanggal }}
                </div>

                @if ($absensi->status === 'hadir')
                    <span class="badge text-bg-success">Hadir</span>
                @elseif ($absensi->status === 'izin')
                    <span class="badge text-bg-info">Izin</span>
                @elseif ($absensi->status === 'sakit')
                    <span class="badge text-bg-warning">Sakit</span>
                @else
                    <span class="badge text-bg-danger">Alpha</span>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card table-card">
            <div class="card-header bg-white">
                <strong>Detail Absensi</strong>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="220">Tanggal</th>
                        <td>{{ $absensi->tanggal }}</td>
                    </tr>

                    <tr>
                        <th>Nama Siswa</th>
                        <td>{{ $absensi->siswa->nama ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>NIS</th>
                        <td>{{ $absensi->siswa->nis ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Kelas</th>
                        <td>{{ $absensi->kelas->nama_kelas ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Mata Pelajaran</th>
                        <td>{{ $absensi->jadwal->mapel->nama_mapel ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Guru</th>
                        <td>{{ $absensi->guru->nama ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Tahun Ajaran</th>
                        <td>
                            @if ($absensi->tahunAjaran)
                                {{ $absensi->tahunAjaran->tahun }}
                                -
                                {{ $absensi->tahunAjaran->semester }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>{{ ucfirst($absensi->status) }}</td>
                    </tr>

                    <tr>
                        <th>Keterangan</th>
                        <td>{{ $absensi->keterangan ?? '-' }}</td>
                    </tr>
                </table>

                <div class="d-flex justify-content-end">
                    @if (session('user_role') === 'siswa')
                        <a href="{{ route('absensi.saya') }}" class="btn btn-outline-secondary">
                            Kembali
                        </a>
                    @else
                        <a href="{{ route('absensi.index') }}" class="btn btn-outline-secondary">
                            Kembali
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection