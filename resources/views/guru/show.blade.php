@extends('layouts.app')

@section('title', 'Detail Guru')
@section('page-title', 'Detail Guru')
@section('page-description', 'Informasi lengkap data guru.')

@section('page-action')
    <a href="{{ route('guru.edit', $guru->id) }}" class="btn btn-warning">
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
                @if ($guru->foto)
                    <img src="{{ asset('storage/' . $guru->foto) }}"
                         alt="Foto Guru"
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

                <h5 class="fw-bold mb-1">{{ $guru->nama }}</h5>

                <div class="text-muted mb-2">
                    {{ $guru->nip ?? 'NIP belum diisi' }}
                </div>

                @if ($guru->status === 'aktif')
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
                <strong>Biodata Guru</strong>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="220">Nama</th>
                        <td>{{ $guru->nama }}</td>
                    </tr>

                    <tr>
                        <th>NIP</th>
                        <td>{{ $guru->nip ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>
                            {{ $guru->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Tempat, Tanggal Lahir</th>
                        <td>
                            {{ $guru->tempat_lahir ?? '-' }},
                            {{ $guru->tanggal_lahir ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Nomor HP</th>
                        <td>{{ $guru->no_hp ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $guru->email ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Alamat</th>
                        <td>{{ $guru->alamat ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>
                            @if ($guru->status === 'aktif')
                                <span class="badge text-bg-success">Aktif</span>
                            @else
                                <span class="badge text-bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $guru->created_at }}</td>
                    </tr>

                    <tr>
                        <th>Diperbarui</th>
                        <td>{{ $guru->updated_at }}</td>
                    </tr>
                </table>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('guru.index') }}" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection