@extends('layouts.app')

@section('title', 'Informasi Sekolah')
@section('page-title', 'Informasi Sekolah')
@section('page-description', 'Kelola dan baca informasi atau pengumuman sekolah.')

@section('page-action')
    @if (session('user_role') === 'admin')
        <a href="{{ route('informasi.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Informasi
        </a>
    @endif
@endsection

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-header bg-white">
        <form action="{{ route('informasi.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari judul atau isi informasi..."
                        value="{{ $search }}">
            </div>

            @if (session('user_role') === 'admin')
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="publish" {{ $status === 'publish' ? 'selected' : '' }}>
                            Publish
                        </option>
                        <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                    </select>
                </div>
            @endif

            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>
                    Cari
                </button>
            </div>

            <div class="col-md-auto">
                <a href="{{ route('informasi.index') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="card-body">
        @if ($informasis->count() > 0)
            <div class="row g-3">
                @foreach ($informasis as $informasi)
                    <div class="col-md-6 col-xl-4">
                        <div class="card h-100 border-0 shadow-sm">
                            @if ($informasi->gambar)
                                <img src="{{ asset('storage/' . $informasi->gambar) }}"
                                    class="card-img-top"
                                    alt="Gambar Informasi"
                                    style="height: 180px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center"
                                    style="height: 180px;">
                                    <i class="bi bi-megaphone fs-1 text-muted"></i>
                                </div>
                            @endif

                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <h5 class="card-title mb-0">
                                        {{ $informasi->judul }}
                                    </h5>

                                    @if ($informasi->status === 'publish')
                                        <span class="badge text-bg-success">Publish</span>
                                    @else
                                        <span class="badge text-bg-secondary">Draft</span>
                                    @endif
                                </div>

                                <div class="small text-muted mb-2">
                                    <i class="bi bi-person me-1"></i>
                                    {{ $informasi->user->name ?? '-' }}
                                    <br>
                                    <i class="bi bi-calendar me-1"></i>
                                    {{ $informasi->tanggal_publish ?? '-' }}
                                </div>

                                <p class="card-text text-muted">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($informasi->isi), 120) }}
                                </p>
                            </div>

                            <div class="card-footer bg-white border-0">
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="{{ route('informasi.show', $informasi->id) }}"
                                        class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>

                                    @if (session('user_role') === 'admin')
                                        <a href="{{ route('informasi.edit', $informasi->id) }}"
                                            class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                            Edit
                                        </a>

                                        <form action="{{ route('informasi.destroy', $informasi->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus informasi ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-3">
                {{ $informasis->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="text-muted mt-2 mb-0">
                    Informasi sekolah belum tersedia.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection