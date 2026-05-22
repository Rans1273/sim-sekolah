<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    /**
     * Menampilkan daftar absensi.
     * Admin melihat semua absensi.
     * Guru melihat absensi yang sesuai guru login.
     * Siswa diarahkan ke absensi pribadi.
     */
    public function index(Request $request)
    {
        if (session('user_role') === 'siswa') {
            return redirect()->route('absensi.saya');
        }

        $tanggal = $request->tanggal;
        $kelasId = $request->kelas_id;
        $status = $request->status;

        $kelas = Kelas::orderBy('nama_kelas')->get();

        $query = Absensi::with(['siswa', 'kelas', 'guru', 'jadwal.mapel', 'tahunAjaran']);

        if (session('user_role') === 'guru') {
            $guru = Guru::where('user_id', session('user_id'))->first();

            if ($guru) {
                $query->where('guru_id', $guru->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $absensis = $query
            ->when($tanggal, function ($query, $tanggal) {
                $query->whereDate('tanggal', $tanggal);
            })
            ->when($kelasId, function ($query, $kelasId) {
                $query->where('kelas_id', $kelasId);
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest('tanggal')
            ->paginate(10)
            ->appends([
                'tanggal' => $tanggal,
                'kelas_id' => $kelasId,
                'status' => $status,
            ]);

        return view('absensi.index', compact(
            'absensis',
            'kelas',
            'tanggal',
            'kelasId',
            'status'
        ));
    }

    /**
     * Menampilkan halaman input absensi.
     */
    public function create(Request $request)
    {
        $tanggal = $request->tanggal ?? date('Y-m-d');
        $jadwalId = $request->jadwal_id;

        $jadwals = Jadwal::with(['kelas', 'guru', 'mapel', 'tahunAjaran'])
            ->when(session('user_role') === 'guru', function ($query) {
                $guru = Guru::where('user_id', session('user_id'))->first();

                if ($guru) {
                    $query->where('guru_id', $guru->id);
                } else {
                    $query->whereRaw('1 = 0');
                }
            })
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->get();

        $jadwal = null;
        $siswas = collect();
        $absensiLama = collect();

        if ($jadwalId) {
            $jadwal = Jadwal::with(['kelas', 'guru', 'mapel', 'tahunAjaran'])
                ->findOrFail($jadwalId);

            if (session('user_role') === 'guru') {
                $guru = Guru::where('user_id', session('user_id'))->first();

                if (!$guru || $jadwal->guru_id !== $guru->id) {
                    abort(403, 'Anda tidak memiliki akses ke jadwal ini.');
                }
            }

            $siswas = Siswa::where('kelas_id', $jadwal->kelas_id)
                ->where('status', 'aktif')
                ->orderBy('nama')
                ->get();

            $absensiLama = Absensi::where('jadwal_id', $jadwal->id)
                ->whereDate('tanggal', $tanggal)
                ->get()
                ->keyBy('siswa_id');
        }

        return view('absensi.create', compact(
            'jadwals',
            'jadwal',
            'siswas',
            'absensiLama',
            'tanggal',
            'jadwalId'
        ));
    }

    /**
     * Menyimpan absensi siswa.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jadwal_id' => 'required|exists:jadwals,id',
            'tanggal' => 'required|date',
            'status' => 'required|array',
            'status.*' => 'required|in:hadir,izin,sakit,alpha',
            'keterangan' => 'nullable|array',
            'keterangan.*' => 'nullable|string',
        ], [
            'jadwal_id.required' => 'Jadwal wajib dipilih.',
            'jadwal_id.exists' => 'Jadwal tidak valid.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Tanggal tidak valid.',
            'status.required' => 'Status absensi wajib diisi.',
            'status.*.in' => 'Status absensi tidak valid.',
        ]);

        $jadwal = Jadwal::with(['kelas', 'guru', 'mapel', 'tahunAjaran'])
            ->findOrFail($validated['jadwal_id']);

        if (session('user_role') === 'guru') {
            $guru = Guru::where('user_id', session('user_id'))->first();

            if (!$guru || $jadwal->guru_id !== $guru->id) {
                abort(403, 'Anda tidak memiliki akses untuk mengisi absensi jadwal ini.');
            }
        }

        foreach ($validated['status'] as $siswaId => $status) {
            $siswa = Siswa::where('id', $siswaId)
                ->where('kelas_id', $jadwal->kelas_id)
                ->first();

            if (!$siswa) {
                continue;
            }

            Absensi::updateOrCreate(
                [
                    'siswa_id' => $siswa->id,
                    'tanggal' => $validated['tanggal'],
                    'jadwal_id' => $jadwal->id,
                ],
                [
                    'kelas_id' => $jadwal->kelas_id,
                    'guru_id' => $jadwal->guru_id,
                    'tahun_ajaran_id' => $jadwal->tahun_ajaran_id,
                    'status' => $status,
                    'keterangan' => $validated['keterangan'][$siswaId] ?? null,
                ]
            );
        }

        return redirect()->route('absensi.index')
            ->with('success', 'Absensi siswa berhasil disimpan.');
    }

    /**
     * Detail satu data absensi.
     */
    public function show($id)
    {
        $absensi = Absensi::with(['siswa', 'kelas', 'guru', 'jadwal.mapel', 'tahunAjaran'])
            ->findOrFail($id);

        if (session('user_role') === 'guru') {
            $guru = Guru::where('user_id', session('user_id'))->first();

            if (!$guru || $absensi->guru_id !== $guru->id) {
                abort(403, 'Anda tidak memiliki akses ke data absensi ini.');
            }
        }

        if (session('user_role') === 'siswa') {
            $siswa = Siswa::where('user_id', session('user_id'))->first();

            if (!$siswa || $absensi->siswa_id !== $siswa->id) {
                abort(403, 'Anda tidak memiliki akses ke data absensi ini.');
            }
        }

        return view('absensi.show', compact('absensi'));
    }

    /**
     * Menghapus data absensi.
     * Hanya admin yang boleh menghapus.
     */
    public function destroy($id)
    {
        if (session('user_role') !== 'admin') {
            abort(403, 'Hanya admin yang dapat menghapus data absensi.');
        }

        $absensi = Absensi::findOrFail($id);
        $absensi->delete();

        return redirect()->route('absensi.index')
            ->with('success', 'Data absensi berhasil dihapus.');
    }

    /**
     * Halaman absensi pribadi siswa.
     */
    public function saya(Request $request)
    {
        if (session('user_role') !== 'siswa') {
            abort(403, 'Halaman ini hanya untuk siswa.');
        }

        $siswa = Siswa::with('kelas')
            ->where('user_id', session('user_id'))
            ->firstOrFail();

        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $absensis = Absensi::with(['jadwal.mapel', 'guru', 'tahunAjaran'])
            ->where('siswa_id', $siswa->id)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->appends([
                'bulan' => $bulan,
                'tahun' => $tahun,
            ]);

        $rekap = [
            'hadir' => Absensi::where('siswa_id', $siswa->id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->where('status', 'hadir')
                ->count(),

            'izin' => Absensi::where('siswa_id', $siswa->id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->where('status', 'izin')
                ->count(),

            'sakit' => Absensi::where('siswa_id', $siswa->id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->where('status', 'sakit')
                ->count(),

            'alpha' => Absensi::where('siswa_id', $siswa->id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->where('status', 'alpha')
                ->count(),
        ];

        return view('absensi.saya', compact(
            'siswa',
            'absensis',
            'rekap',
            'bulan',
            'tahun'
        ));
    }
}