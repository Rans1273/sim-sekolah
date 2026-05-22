<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\Mapel;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    /**
     * Menampilkan daftar jadwal pelajaran.
     */
    public function index(Request $request)
    {
        $kelasId = $request->kelas_id;
        $guruId = $request->guru_id;
        $hari = $request->hari;

        $kelas = Kelas::orderBy('nama_kelas')->get();
        $gurus = Guru::where('status', 'aktif')->orderBy('nama')->get();

        $jadwals = Jadwal::with(['kelas', 'guru', 'mapel', 'tahunAjaran'])
            ->when($kelasId, function ($query, $kelasId) {
                $query->where('kelas_id', $kelasId);
            })
            ->when($guruId, function ($query, $guruId) {
                $query->where('guru_id', $guruId);
            })
            ->when($hari, function ($query, $hari) {
                $query->where('hari', $hari);
            })
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->paginate(10)
            ->appends([
                'kelas_id' => $kelasId,
                'guru_id' => $guruId,
                'hari' => $hari,
            ]);

        return view('jadwal.index', compact(
            'jadwals',
            'kelas',
            'gurus',
            'kelasId',
            'guruId',
            'hari'
        ));
    }

    /**
     * Menampilkan form tambah jadwal.
     */
    public function create()
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $gurus = Guru::where('status', 'aktif')->orderBy('nama')->get();
        $mapels = Mapel::orderBy('nama_mapel')->get();
        $tahunAjarans = TahunAjaran::orderByDesc('status')->orderBy('tahun')->get();

        return view('jadwal.create', compact(
            'kelas',
            'gurus',
            'mapels',
            'tahunAjarans'
        ));
    }

    /**
     * Menyimpan jadwal baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'guru_id' => 'required|exists:gurus,id',
            'mapel_id' => 'required|exists:mapels,id',
            'tahun_ajaran_id' => 'nullable|exists:tahun_ajarans,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruangan' => 'nullable|string|max:50',
        ], [
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas tidak valid.',
            'guru_id.required' => 'Guru wajib dipilih.',
            'guru_id.exists' => 'Guru tidak valid.',
            'mapel_id.required' => 'Mata pelajaran wajib dipilih.',
            'mapel_id.exists' => 'Mata pelajaran tidak valid.',
            'tahun_ajaran_id.exists' => 'Tahun ajaran tidak valid.',
            'hari.required' => 'Hari wajib dipilih.',
            'hari.in' => 'Hari tidak valid.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid.',
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        if ($this->cekBentrokKelas($validated)) {
            return back()
                ->withInput()
                ->with('error', 'Jadwal bentrok. Kelas tersebut sudah memiliki jadwal pada hari dan jam yang sama.');
        }

        if ($this->cekBentrokGuru($validated)) {
            return back()
                ->withInput()
                ->with('error', 'Jadwal bentrok. Guru tersebut sudah mengajar pada hari dan jam yang sama.');
        }

        Jadwal::create($validated);

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail jadwal.
     */
    public function show($id)
    {
        $jadwal = Jadwal::with(['kelas', 'guru', 'mapel', 'tahunAjaran'])
            ->findOrFail($id);

        return view('jadwal.show', compact('jadwal'));
    }

    /**
     * Menampilkan form edit jadwal.
     */
    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);

        $kelas = Kelas::orderBy('nama_kelas')->get();
        $gurus = Guru::where('status', 'aktif')->orderBy('nama')->get();
        $mapels = Mapel::orderBy('nama_mapel')->get();
        $tahunAjarans = TahunAjaran::orderByDesc('status')->orderBy('tahun')->get();

        return view('jadwal.edit', compact(
            'jadwal',
            'kelas',
            'gurus',
            'mapels',
            'tahunAjarans'
        ));
    }

    /**
     * Memperbarui jadwal.
     */
    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'guru_id' => 'required|exists:gurus,id',
            'mapel_id' => 'required|exists:mapels,id',
            'tahun_ajaran_id' => 'nullable|exists:tahun_ajarans,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruangan' => 'nullable|string|max:50',
        ], [
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'guru_id.required' => 'Guru wajib dipilih.',
            'mapel_id.required' => 'Mata pelajaran wajib dipilih.',
            'hari.required' => 'Hari wajib dipilih.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        if ($this->cekBentrokKelas($validated, $jadwal->id)) {
            return back()
                ->withInput()
                ->with('error', 'Jadwal bentrok. Kelas tersebut sudah memiliki jadwal pada hari dan jam yang sama.');
        }

        if ($this->cekBentrokGuru($validated, $jadwal->id)) {
            return back()
                ->withInput()
                ->with('error', 'Jadwal bentrok. Guru tersebut sudah mengajar pada hari dan jam yang sama.');
        }

        $jadwal->update($validated);

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal pelajaran berhasil diperbarui.');
    }

    /**
     * Menghapus jadwal.
     */
    public function destroy($id)
    {
        $jadwal = Jadwal::withCount('absensis')->findOrFail($id);

        if ($jadwal->absensis_count > 0) {
            return redirect()->route('jadwal.index')
                ->with('error', 'Jadwal tidak dapat dihapus karena sudah memiliki data absensi.');
        }

        $jadwal->delete();

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }

    /**
     * Menampilkan jadwal dalam bentuk mingguan.
     */
    public function mingguan(Request $request)
    {
        $kelasId = $request->kelas_id;

        $kelas = Kelas::orderBy('nama_kelas')->get();

        $hariList = [
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu',
        ];

        $jadwals = Jadwal::with(['kelas', 'guru', 'mapel'])
            ->when($kelasId, function ($query, $kelasId) {
                $query->where('kelas_id', $kelasId);
            })
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('hari');

        return view('jadwal.mingguan', compact(
            'kelas',
            'kelasId',
            'hariList',
            'jadwals'
        ));
    }

    /**
     * Cek bentrok jadwal kelas.
     */
    private function cekBentrokKelas(array $data, $ignoreId = null)
    {
        return Jadwal::where('kelas_id', $data['kelas_id'])
            ->where('hari', $data['hari'])
            ->when($ignoreId, function ($query, $ignoreId) {
                $query->where('id', '!=', $ignoreId);
            })
            ->where(function ($query) use ($data) {
                $query->whereBetween('jam_mulai', [$data['jam_mulai'], $data['jam_selesai']])
                    ->orWhereBetween('jam_selesai', [$data['jam_mulai'], $data['jam_selesai']])
                    ->orWhere(function ($q) use ($data) {
                        $q->where('jam_mulai', '<=', $data['jam_mulai'])
                            ->where('jam_selesai', '>=', $data['jam_selesai']);
                    });
            })
            ->exists();
    }

    /**
     * Cek bentrok jadwal guru.
     */
    private function cekBentrokGuru(array $data, $ignoreId = null)
    {
        return Jadwal::where('guru_id', $data['guru_id'])
            ->where('hari', $data['hari'])
            ->when($ignoreId, function ($query, $ignoreId) {
                $query->where('id', '!=', $ignoreId);
            })
            ->where(function ($query) use ($data) {
                $query->whereBetween('jam_mulai', [$data['jam_mulai'], $data['jam_selesai']])
                    ->orWhereBetween('jam_selesai', [$data['jam_mulai'], $data['jam_selesai']])
                    ->orWhere(function ($q) use ($data) {
                        $q->where('jam_mulai', '<=', $data['jam_mulai'])
                            ->where('jam_selesai', '>=', $data['jam_selesai']);
                    });
            })
            ->exists();
    }
}