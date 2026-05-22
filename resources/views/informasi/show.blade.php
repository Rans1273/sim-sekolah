@extends('layouts.app')

@section('title', 'Detail Informasi')
@section('page-title', 'Detail Informasi')
@section('page-description', 'Baca informasi atau pengumuman sekolah.')

@section('page-action')
    @if (session('user_role') === 'admin')
        <a href="{{ route('informasi.edit', $informasi->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i>
            Edit
        </a>
    @endif
@endsection

@section('content')
@include('components.page-header')

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card table-card">
            @if ($informasi->gambar)
                <img src="{{ asset('storage/' . $informasi->gambar) }}"
                     alt="Gambar Informasi"
                     class="card-img-top"
                     style="max-height: 360px; object-fit: cover;">
            @endif

            <div class="card-body">
                <div class="mb-3">
                    @if ($informasi->status === 'publish')
                        <span class="badge text-bg-success">Publish</span>
                    @else
                        <span class="badge text-bg-secondary">Draft</span>
                    @endif
                </div>

                <h3 class="fw-bold mb-3">
                    {{ $informasi->judul }}
                </h3>

                <div class="text-muted small mb-4">
                    <i class="bi bi-person me-1"></i>
                    Ditulis oleh {{ $informasi->user->name ?? '-' }}
                    <br>
                    <i class="bi bi-calendar me-1"></i>
                    Tanggal publish: {{ $informasi->tanggal_publish ?? '-' }}
                </div>

                <div style="white-space: pre-line;">
                    {{ $informasi->isi }}
                </div>
            </div>

            <div class="card-footer bg-white">
                <a href="{{ route('informasi.index') }}" class="btn btn-outline-secondary">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection