@extends('layouts.app')

@section('title', 'Detail Siswa')
@section('page-title', 'Detail Siswa')
@section('page-description', 'Informasi lengkap data siswa.')

@section('page-action')
    <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-warning">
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
                @if ($siswa->foto)
                    <img src="{{ asset('storage/' . $siswa->foto) }}"
                         alt="Foto Siswa"
                         class="rounded-circle border mb-3"
                         width="160"
                         height="160"
                         style="object-fit: cover;">
                @else
                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                         style="width:160px;height:160px;">
                        <i class="bi bi-person fs-1"></i>
                    </div>
                @endif

                <h5 class="fw-bold mb-1">{{ $siswa->nama }}</h5>

                <div class="text-muted mb-2">
                    NIS: {{ $siswa->nis }}
                </div>

                <div class="mb-2">
                    <span class="badge text-bg-primary">
                        {{ $siswa->kelas->nama_kelas ?? 'Belum ada kelas' }}
                    </span>
                </div>

                @if ($siswa->status === 'aktif')
                    <span class="badge text-bg-success">Aktif</span>
                @else
                    <span class="badge text-bg-secondary">Nonaktif</span>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card table-card">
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
                        <td>
                            {{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Tempat, Tanggal Lahir</th>
                        <td>
                            {{ $siswa->tempat_lahir ?? '-' }},
                            {{ $siswa->tanggal_lahir ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Nomor HP</th>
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

                    <tr>
                        <th>Status</th>
                        <td>
                            @if ($siswa->status === 'aktif')
                                <span class="badge text-bg-success">Aktif</span>
                            @else
                                <span class="badge text-bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $siswa->created_at }}</td>
                    </tr>

                    <tr>
                        <th>Diperbarui</th>
                        <td>{{ $siswa->updated_at }}</td>
                    </tr>
                </table>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection