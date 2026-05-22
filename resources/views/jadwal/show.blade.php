@extends('layouts.app')

@section('title', 'Detail Jadwal')
@section('page-title', 'Detail Jadwal')
@section('page-description', 'Informasi lengkap jadwal pelajaran.')

@section('page-action')
    <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="btn btn-warning">
        <i class="bi bi-pencil me-1"></i>
        Edit
    </a>
@endsection

@section('content')
@include('components.page-header')

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card table-card">
            <div class="card-body text-center">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                     style="width:120px;height:120px;">
                    <i class="bi bi-calendar-week fs-1"></i>
                </div>

                <h5 class="fw-bold mb-1">
                    {{ $jadwal->mapel->nama_mapel ?? '-' }}
                </h5>

                <div class="text-muted">
                    {{ $jadwal->hari }},
                    {{ substr($jadwal->jam_mulai, 0, 5) }}
                    -
                    {{ substr($jadwal->jam_selesai, 0, 5) }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card table-card">
            <div class="card-header bg-white">
                <strong>Detail Jadwal Pelajaran</strong>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="220">Kelas</th>
                        <td>{{ $jadwal->kelas->nama_kelas ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Guru</th>
                        <td>{{ $jadwal->guru->nama ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Mata Pelajaran</th>
                        <td>
                            {{ $jadwal->mapel->kode_mapel ?? '-' }}
                            -
                            {{ $jadwal->mapel->nama_mapel ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Tahun Ajaran</th>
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

                    <tr>
                        <th>Hari</th>
                        <td>{{ $jadwal->hari }}</td>
                    </tr>

                    <tr>
                        <th>Jam</th>
                        <td>
                            {{ substr($jadwal->jam_mulai, 0, 5) }}
                            -
                            {{ substr($jadwal->jam_selesai, 0, 5) }}
                        </td>
                    </tr>

                    <tr>
                        <th>Ruangan</th>
                        <td>{{ $jadwal->ruangan ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $jadwal->created_at }}</td>
                    </tr>

                    <tr>
                        <th>Diperbarui</th>
                        <td>{{ $jadwal->updated_at }}</td>
                    </tr>
                </table>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection