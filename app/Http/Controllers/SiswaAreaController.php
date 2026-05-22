<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class SiswaAreaController extends Controller
{
    /**
     * Mengambil data siswa berdasarkan akun login.
     */
    private function getSiswaLogin()
    {
        return Siswa::with('kelas')
            ->where('user_id', session('user_id'))
            ->firstOrFail();
    }

    /**
     * Menampilkan jadwal pelajaran siswa sesuai kelasnya.
     */
    public function jadwalPelajaran(Request $request)
    {
        $siswa = $this->getSiswaLogin();

        $hari = $request->hari;

        $jadwals = Jadwal::with(['guru', 'mapel', 'tahunAjaran'])
            ->where('kelas_id', $siswa->kelas_id)
            ->when($hari, function ($query, $hari) {
                $query->where('hari', $hari);
            })
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->paginate(10)
            ->appends([
                'hari' => $hari,
            ]);

        return view('siswa_area.jadwal', compact('siswa', 'jadwals', 'hari'));
    }
}