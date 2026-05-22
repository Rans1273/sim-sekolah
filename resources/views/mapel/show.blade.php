@extends('layouts.app')

@section('title', 'Detail Mata Pelajaran')
@section('page-title', 'Detail Mata Pelajaran')
@section('page-description', 'Informasi lengkap mata pelajaran.')

@section('page-action')
    <a href="{{ route('mapel.edit', $mapel->id) }}" class="btn btn-warning">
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
                    <i class="bi bi-book fs-1"></i>
                </div>

                <h5 class="fw-bold mb-1">
                    {{ $mapel->nama_mapel }}
                </h5>

                <span class="badge text-bg-primary">
                    {{ $mapel->kode_mapel }}
                </span>
            </div>
        </div>

        <div class="card table-card mt-3">
            <div class="card-body">
                <div class="text-muted small">Digunakan pada Jadwal</div>
                <h3 class="mb-0">{{ $mapel->jadwals_count }}</h3>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card table-card">
            <div class="card-header bg-white">
                <strong>Detail Mata Pelajaran</strong>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="220">Kode Mapel</th>
                        <td>{{ $mapel->kode_mapel }}</td>
                    </tr>

                    <tr>
                        <th>Nama Mapel</th>
                        <td>{{ $mapel->nama_mapel }}</td>
                    </tr>

                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $mapel->deskripsi ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $mapel->created_at }}</td>
                    </tr>

                    <tr>
                        <th>Diperbarui</th>
                        <td>{{ $mapel->updated_at }}</td>
                    </tr>
                </table>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('mapel.index') }}" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection