@extends('layouts.app')

@section('title', 'Input Absensi')
@section('page-title', 'Input Absensi')
@section('page-description', 'Isi absensi siswa berdasarkan jadwal dan tanggal.')

@section('content')
@include('components.page-header')

<div class="card table-card mb-3">
    <div class="card-header bg-white">
        <form action="{{ route('absensi.create') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <select name="jadwal_id" class="form-select">
                    <option value="">-- Pilih Jadwal --</option>
                    @foreach ($jadwals as $item)
                        <option value="{{ $item->id }}" {{ (string) $jadwalId === (string) $item->id ? 'selected' : '' }}>
                            {{ $item->hari }}
                            |
                            {{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}
                            |
                            {{ $item->kelas->nama_kelas ?? '-' }}
                            |
                            {{ $item->mapel->nama_mapel ?? '-' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <input type="date"
                       name="tanggal"
                       class="form-control"
                       value="{{ $tanggal }}">
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>
                    Tampilkan
                </button>
            </div>

            <div class="col-md-auto">
                <a href="{{ route('absensi.create') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

@if ($jadwal)
    <div class="card table-card mb-3">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-md-3">
                    <div class="text-muted small">Kelas</div>
                    <div class="fw-semibold">{{ $jadwal->kelas->nama_kelas ?? '-' }}</div>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small">Mata Pelajaran</div>
                    <div class="fw-semibold">{{ $jadwal->mapel->nama_mapel ?? '-' }}</div>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small">Guru</div>
                    <div class="fw-semibold">{{ $jadwal->guru->nama ?? '-' }}</div>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small">Tanggal</div>
                    <div class="fw-semibold">{{ $tanggal }}</div>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('absensi.store') }}" method="POST">
        @csrf

        <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">

        <div class="card table-card">
            <div class="card-header bg-white">
                <strong>Daftar Siswa</strong>
            </div>

            <div class="card-body">
                @if ($siswas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="60">No</th>
                                    <th>Nama Siswa</th>
                                    <th>NIS</th>
                                    <th width="180">Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($siswas as $siswa)
                                    @php
                                        $dataLama = $absensiLama->get($siswa->id);
                                        $statusLama = $dataLama->status ?? 'hadir';
                                        $keteranganLama = $dataLama->keterangan ?? '';
                                    @endphp

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <div class="fw-semibold">{{ $siswa->nama }}</div>
                                        </td>

                                        <td>{{ $siswa->nis }}</td>

                                        <td>
                                            <select name="status[{{ $siswa->id }}]" class="form-select">
                                                <option value="hadir" {{ $statusLama === 'hadir' ? 'selected' : '' }}>
                                                    Hadir
                                                </option>
                                                <option value="izin" {{ $statusLama === 'izin' ? 'selected' : '' }}>
                                                    Izin
                                                </option>
                                                <option value="sakit" {{ $statusLama === 'sakit' ? 'selected' : '' }}>
                                                    Sakit
                                                </option>
                                                <option value="alpha" {{ $statusLama === 'alpha' ? 'selected' : '' }}>
                                                    Alpha
                                                </option>
                                            </select>
                                        </td>

                                        <td>
                                            <input type="text"
                                                   name="keterangan[{{ $siswa->id }}]"
                                                   class="form-control"
                                                   value="{{ $keteranganLama }}"
                                                   placeholder="Keterangan opsional">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <a href="{{ route('absensi.index') }}" class="btn btn-outline-secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>
                            Simpan Absensi
                        </button>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-people fs-1 text-muted"></i>
                        <p class="text-muted mt-2 mb-0">
                            Belum ada siswa aktif pada kelas ini.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </form>
@else
    <div class="card table-card">
        <div class="card-body text-center py-5">
            <i class="bi bi-calendar-check fs-1 text-muted"></i>
            <p class="text-muted mt-2 mb-0">
                Pilih jadwal dan tanggal terlebih dahulu untuk mengisi absensi.
            </p>
        </div>
    </div>
@endif
@endsection