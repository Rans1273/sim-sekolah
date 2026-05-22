@extends('layouts.app')

@section('title', 'Detail Kelas')
@section('page-title', 'Detail Kelas')
@section('page-description', 'Informasi kelas dan daftar siswa.')

@section('page-action')
    <a href="{{ route('kelas.edit', $kelas->id) }}" class="btn btn-warning">
        <i class="bi bi-pencil me-1"></i>
        Edit
    </a>
@endsection

@section('content')
@include('components.page-header')

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card table-card">
            <div class="card-header bg-white">
                <strong>Informasi Kelas</strong>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Nama Kelas</th>
                        <td>{{ $kelas->nama_kelas }}</td>
                    </tr>

                    <tr>
                        <th>Tingkat</th>
                        <td>{{ $kelas->tingkat ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Wali Kelas</th>
                        <td>{{ $kelas->waliKelas->nama ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Jumlah Siswa</th>
                        <td>{{ $kelas->siswas->count() }} siswa</td>
                    </tr>

                    <tr>
                        <th>Keterangan</th>
                        <td>{{ $kelas->keterangan ?? '-' }}</td>
                    </tr>
                </table>

                <a href="{{ route('kelas.index') }}" class="btn btn-outline-secondary">
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card table-card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Daftar Siswa</strong>
                <span class="badge text-bg-primary">
                    {{ $kelas->siswas->count() }} siswa
                </span>
            </div>

            <div class="card-body">
                @if ($kelas->siswas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="60">No</th>
                                    <th>Nama Siswa</th>
                                    <th>NIS</th>
                                    <th>NISN</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($kelas->siswas as $siswa)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $siswa->nama }}</td>
                                        <td>{{ $siswa->nis }}</td>
                                        <td>{{ $siswa->nisn ?? '-' }}</td>
                                        <td>
                                            {{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </td>
                                        <td>
                                            @if ($siswa->status === 'aktif')
                                                <span class="badge text-bg-success">Aktif</span>
                                            @else
                                                <span class="badge text-bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-people fs-1 text-muted"></i>
                        <p class="text-muted mt-2 mb-0">
                            Belum ada siswa pada kelas ini.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection