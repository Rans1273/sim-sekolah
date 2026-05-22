@extends('layouts.app')

@section('title', 'Jadwal Mingguan')
@section('page-title', 'Jadwal Mingguan')
@section('page-description', 'Lihat jadwal pelajaran dalam tampilan mingguan.')

@section('page-action')
    <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali
    </a>
@endsection

@section('content')
@include('components.page-header')

<div class="card table-card mb-3">
    <div class="card-header bg-white">
        <form action="{{ route('jadwal.mingguan') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <select name="kelas_id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach ($kelas as $item)
                        <option value="{{ $item->id }}" {{ (string) $kelasId === (string) $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i>
                    Tampilkan
                </button>
            </div>

            <div class="col-md-auto">
                <a href="{{ route('jadwal.mingguan') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    @foreach ($hariList as $hari)
        <div class="col-lg-6">
            <div class="card table-card h-100">
                <div class="card-header bg-white">
                    <strong>{{ $hari }}</strong>
                </div>

                <div class="card-body">
                    @if (isset($jadwals[$hari]) && $jadwals[$hari]->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Jam</th>
                                        <th>Kelas</th>
                                        <th>Mapel</th>
                                        <th>Guru</th>
                                        <th>Ruang</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($jadwals[$hari] as $jadwal)
                                        <tr>
                                            <td>
                                                {{ substr($jadwal->jam_mulai, 0, 5) }}
                                                -
                                                {{ substr($jadwal->jam_selesai, 0, 5) }}
                                            </td>

                                            <td>{{ $jadwal->kelas->nama_kelas ?? '-' }}</td>
                                            <td>{{ $jadwal->mapel->nama_mapel ?? '-' }}</td>
                                            <td>{{ $jadwal->guru->nama ?? '-' }}</td>
                                            <td>{{ $jadwal->ruangan ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-calendar-x fs-1 text-muted"></i>
                            <p class="text-muted mt-2 mb-0">
                                Tidak ada jadwal.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection