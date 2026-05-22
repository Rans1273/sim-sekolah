<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Informasi;
use App\Models\Jadwal;
use App\Models\Absensi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Mengarahkan user ke dashboard sesuai role.
     */
    public function index()
    {
        if (session('user_role') === 'admin') {
            return redirect()->route('dashboard.admin');
        }

        if (session('user_role') === 'guru') {
            return redirect()->route('dashboard.guru');
        }

        if (session('user_role') === 'siswa') {
            return redirect()->route('dashboard.siswa');
        }

        return redirect()->route('login')
            ->with('error', 'Role tidak dikenali.');
    }

    /**
     * Dashboard admin.
     */
    public function admin()
    {
        $data = [
            'jumlahGuru' => Guru::count(),
            'jumlahSiswa' => Siswa::count(),
            'jumlahKelas' => Kelas::count(),
            'jumlahMapel' => Mapel::count(),
            'jumlahInformasi' => Informasi::count(),
            'absensiHariIni' => Absensi::whereDate('tanggal', date('Y-m-d'))->count(),
            'jadwalHariIni' => Jadwal::with(['kelas', 'guru', 'mapel'])
                ->where('hari', $this->hariIndonesia())
                ->get(),
        ];

        return view('dashboard.admin', $data);
    }

    /**
     * Dashboard guru.
     */
    public function guru()
    {
        $guru = Guru::where('user_id', session('user_id'))->first();

        $jadwalMengajar = collect();
        $jumlahKelasDiajar = 0;

        if ($guru) {
            $jadwalMengajar = Jadwal::with(['kelas', 'mapel'])
                ->where('guru_id', $guru->id)
                ->where('hari', $this->hariIndonesia())
                ->get();

            $jumlahKelasDiajar = Jadwal::where('guru_id', $guru->id)
                ->distinct('kelas_id')
                ->count('kelas_id');
        }

        $informasiTerbaru = Informasi::where('status', 'publish')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.guru', compact(
            'guru',
            'jadwalMengajar',
            'jumlahKelasDiajar',
            'informasiTerbaru'
        ));
    }

    /**
     * Dashboard siswa.
     */
    public function siswa()
    {
        $siswa = Siswa::with('kelas')
            ->where('user_id', session('user_id'))
            ->first();

        $jadwalHariIni = collect();
        $absensiHariIni = null;

        if ($siswa) {
            $jadwalHariIni = Jadwal::with(['mapel', 'guru'])
                ->where('kelas_id', $siswa->kelas_id)
                ->where('hari', $this->hariIndonesia())
                ->get();

            $absensiHariIni = Absensi::where('siswa_id', $siswa->id)
                ->whereDate('tanggal', date('Y-m-d'))
                ->first();
        }

        $informasiTerbaru = Informasi::where('status', 'publish')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.siswa', compact(
            'siswa',
            'jadwalHariIni',
            'absensiHariIni',
            'informasiTerbaru'
        ));
    }

    /**
     * Mengubah nama hari dari bahasa Inggris ke Indonesia.
     */
    private function hariIndonesia()
    {
        $hariInggris = date('l');

        $hari = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];

        return $hari[$hariInggris] ?? null;
    }
}