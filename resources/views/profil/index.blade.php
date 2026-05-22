@extends('layouts.app')

@section('title', 'Profil Sekolah')
@section('page-title', 'Profil Sekolah')
@section('page-description', 'Informasi identitas sekolah.')

@section('page-action')
    @if (session('user_role') === 'admin')
        <a href="{{ route('profil.edit') }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i>
            Edit Profil
        </a>
    @endif
@endsection

@section('content')
@include('components.page-header')

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card table-card">
            <div class="card-body text-center">
                @if ($profil->logo)
                    <img src="{{ asset('storage/' . $profil->logo) }}"
                         alt="Logo Sekolah"
                         class="rounded-circle border mb-3"
                         width="160"
                         height="160"
                         style="object-fit: cover;">
                @else
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                         style="width:160px;height:160px;">
                        <i class="bi bi-bank fs-1"></i>
                    </div>
                @endif

                <h4 class="fw-bold mb-1">
                    {{ $profil->nama_sekolah }}
                </h4>

                <div class="text-muted">
                    NPSN: {{ $profil->npsn ?? '-' }}
                </div>
            </div>
        </div>

        <div class="card table-card mt-3">
            <div class="card-header bg-white">
                <strong>Kontak Sekolah</strong>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <div class="text-muted small">Telepon</div>
                    <div>{{ $profil->telepon ?? '-' }}</div>
                </div>

                <div class="mb-3">
                    <div class="text-muted small">Email</div>
                    <div>{{ $profil->email ?? '-' }}</div>
                </div>

                <div>
                    <div class="text-muted small">Website</div>
                    <div>{{ $profil->website ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card table-card mb-3">
            <div class="card-header bg-white">
                <strong>Identitas Sekolah</strong>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="220">Nama Sekolah</th>
                        <td>{{ $profil->nama_sekolah }}</td>
                    </tr>

                    <tr>
                        <th>NPSN</th>
                        <td>{{ $profil->npsn ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Alamat</th>
                        <td>{{ $profil->alamat ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Telepon</th>
                        <td>{{ $profil->telepon ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $profil->email ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Website</th>
                        <td>{{ $profil->website ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Kepala Sekolah</th>
                        <td>{{ $profil->kepala_sekolah ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card table-card mb-3">
            <div class="card-header bg-white">
                <strong>Visi</strong>
            </div>

            <div class="card-body">
                <div style="white-space: pre-line;">
                    {{ $profil->visi ?? 'Visi sekolah belum diisi.' }}
                </div>
            </div>
        </div>

        <div class="card table-card">
            <div class="card-header bg-white">
                <strong>Misi</strong>
            </div>

            <div class="card-body">
                <div style="white-space: pre-line;">
                    {{ $profil->misi ?? 'Misi sekolah belum diisi.' }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection