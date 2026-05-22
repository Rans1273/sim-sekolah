@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')
@section('page-title', 'Jadwal Pelajaran')
@section('page-description', 'Kelola jadwal pelajaran berdasarkan kelas, guru, dan hari.')

@section('page-action')
    <div class="d-flex gap-2">
        <a href="{{ route('jadwal.mingguan') }}" class="btn btn-outline-primary">
            <i class="bi bi-calendar3 me-1"></i>
            Jadwal Mingguan
        </a>

        <a href="{{ route('jadwal.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Jadwal
        </a>
    </div>
@endsection

@section('content')
@include('components.page-header')

<div class="card table-card">
    <div class="card-header bg-white">
        <form action="{{ route('jadwal.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="kelas_id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach ($kelas as $item)
                        <option value="{{ $item->id }}" {{ (string) $kelasId === (string) $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <select name="guru_id" class="form-select">
                    <option value="">Semua Guru</option>
                    @foreach ($gurus as $guru)
                        <option value="{{ $guru->id }}" {{ (string) $guruId === (string) $guru->id ? 'selected' : '' }}>
                            {{ $guru->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <select name="hari" class="form-select">
                    <option value="">Semua Hari</option>
                    @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $itemHari)
                        <option value="{{ $itemHari }}" {{ $hari === $itemHari ? 'selected' : '' }}>
                            {{ $itemHari }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i>
                    Filter
                </button>
            </div>

            <div class="col-md-auto">
                <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Kelas</th>
                        <th>Guru</th>
                        <th>Mapel</th>
                        <th>Ruangan</th>
                        <th>Tahun Ajaran</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($jadwals as $jadwal)
                        <tr>
                            <td>{{ $jadwals->firstItem() + $loop->index }}</td>

                            <td>
                                <span class="badge text-bg-primary">
                                    {{ $jadwal->hari }}
                                </span>
                            </td>

                            <td>
                                {{ substr($jadwal->jam_mulai, 0, 5) }}
                                -
                                {{ substr($jadwal->jam_selesai, 0, 5) }}
                            </td>

                            <td>{{ $jadwal->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $jadwal->guru->nama ?? '-' }}</td>
                            <td>{{ $jadwal->mapel->nama_mapel ?? '-' }}</td>
                            <td>{{ $jadwal->ruangan ?? '-' }}</td>

                            <td>
                                @if ($jadwal->tahunAjaran)
                                    {{ $jadwal->tahunAjaran->tahun }}
                                    -
                                    {{ $jadwal->tahunAjaran->semester }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="{{ route('jadwal.show', $jadwal->id) }}"
                                       class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>

                                    <a href="{{ route('jadwal.edit', $jadwal->id) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('jadwal.destroy', $jadwal->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-calendar-x fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">
                                    Data jadwal pelajaran belum tersedia.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $jadwals->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection