@extends('layouts.app')

@section('title', 'Edit Jadwal')
@section('page-title', 'Edit Jadwal')
@section('page-description', 'Perbarui jadwal pelajaran.')

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Kelas <span class="text-danger">*</span></label>
                    <select name="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelas as $item)
                            <option value="{{ $item->id }}"
                                {{ old('kelas_id', $jadwal->kelas_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kelas }}
                            </option>
                        @endforeach
                    </select>

                    @error('kelas_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Guru <span class="text-danger">*</span></label>
                    <select name="guru_id" class="form-select @error('guru_id') is-invalid @enderror">
                        <option value="">-- Pilih Guru --</option>
                        @foreach ($gurus as $guru)
                            <option value="{{ $guru->id }}"
                                {{ old('guru_id', $jadwal->guru_id) == $guru->id ? 'selected' : '' }}>
                                {{ $guru->nama }}
                                @if ($guru->nip)
                                    - {{ $guru->nip }}
                                @endif
                            </option>
                        @endforeach
                    </select>

                    @error('guru_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                    <select name="mapel_id" class="form-select @error('mapel_id') is-invalid @enderror">
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach ($mapels as $mapel)
                            <option value="{{ $mapel->id }}"
                                {{ old('mapel_id', $jadwal->mapel_id) == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->kode_mapel }} - {{ $mapel->nama_mapel }}
                            </option>
                        @endforeach
                    </select>

                    @error('mapel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tahun Ajaran</label>
                    <select name="tahun_ajaran_id" class="form-select @error('tahun_ajaran_id') is-invalid @enderror">
                        <option value="">-- Pilih Tahun Ajaran --</option>
                        @foreach ($tahunAjarans as $tahun)
                            <option value="{{ $tahun->id }}"
                                {{ old('tahun_ajaran_id', $jadwal->tahun_ajaran_id) == $tahun->id ? 'selected' : '' }}>
                                {{ $tahun->tahun }} - {{ $tahun->semester }}
                                @if ($tahun->status === 'aktif')
                                    (Aktif)
                                @endif
                            </option>
                        @endforeach
                    </select>

                    @error('tahun_ajaran_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Hari <span class="text-danger">*</span></label>
                    <select name="hari" class="form-select @error('hari') is-invalid @enderror">
                        <option value="">-- Pilih Hari --</option>
                        @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                            <option value="{{ $hari }}" {{ old('hari', $jadwal->hari) === $hari ? 'selected' : '' }}>
                                {{ $hari }}
                            </option>
                        @endforeach
                    </select>

                    @error('hari')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                    <input type="time"
                           name="jam_mulai"
                           class="form-control @error('jam_mulai') is-invalid @enderror"
                           value="{{ old('jam_mulai', substr($jadwal->jam_mulai, 0, 5)) }}">

                    @error('jam_mulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                    <input type="time"
                           name="jam_selesai"
                           class="form-control @error('jam_selesai') is-invalid @enderror"
                           value="{{ old('jam_selesai', substr($jadwal->jam_selesai, 0, 5)) }}">

                    @error('jam_selesai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Ruangan</label>
                    <input type="text"
                           name="ruangan"
                           class="form-control @error('ruangan') is-invalid @enderror"
                           value="{{ old('ruangan', $jadwal->ruangan) }}">

                    @error('ruangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection