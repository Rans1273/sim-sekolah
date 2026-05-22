<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Siswa;
use Illuminate\Http\Request;

class GuruAreaController extends Controller
{
    /**
     * Mengambil data guru berdasarkan akun login.
     */
    private function getGuruLogin()
    {
        return Guru::where('user_id', session('user_id'))->firstOrFail();
    }

    /**
     * Menampilkan jadwal mengajar guru.
     */
    public function jadwalMengajar(Request $request)
    {
        $guru = $this->getGuruLogin();

        $hari = $request->hari;

        $jadwals = Jadwal::with(['kelas', 'mapel', 'tahunAjaran'])
            ->where('guru_id', $guru->id)
            ->when($hari, function ($query, $hari) {
                $query->where('hari', $hari);
            })
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->paginate(10)
            ->appends([
                'hari' => $hari,
            ]);

        return view('guru_area.jadwal', compact('guru', 'jadwals', 'hari'));
    }

    /**
     * Menampilkan data siswa dari kelas yang diajar guru.
     */
    public function dataSiswa(Request $request)
    {
        $guru = $this->getGuruLogin();

        $kelasId = $request->kelas_id;
        $search = $request->search;

        $kelasDiajar = Jadwal::with('kelas')
            ->where('guru_id', $guru->id)
            ->get()
            ->pluck('kelas')
            ->filter()
            ->unique('id')
            ->values();

        $kelasIds = $kelasDiajar->pluck('id')->toArray();

        $siswas = Siswa::with('kelas')
            ->whereIn('kelas_id', $kelasIds)
            ->when($kelasId, function ($query, $kelasId) {
                $query->where('kelas_id', $kelasId);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('nis', 'like', '%' . $search . '%')
                        ->orWhere('nisn', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->appends([
                'kelas_id' => $kelasId,
                'search' => $search,
            ]);

        return view('guru_area.siswa', compact(
            'guru',
            'kelasDiajar',
            'kelasId',
            'search',
            'siswas'
        ));
    }

    /**
     * Detail siswa yang kelasnya diajar guru.
     */
    public function detailSiswa($id)
    {
        $guru = $this->getGuruLogin();

        $kelasIds = Jadwal::where('guru_id', $guru->id)
            ->pluck('kelas_id')
            ->unique()
            ->toArray();

        $siswa = Siswa::with(['kelas', 'absensis.jadwal.mapel'])
            ->whereIn('kelas_id', $kelasIds)
            ->findOrFail($id);

        return view('guru_area.siswa-detail', compact('guru', 'siswa'));
    }
}