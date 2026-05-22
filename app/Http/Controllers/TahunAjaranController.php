<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TahunAjaranController extends Controller
{
    /**
     * Menampilkan daftar tahun ajaran.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $tahunAjarans = TahunAjaran::query()
            ->when($search, function ($query, $search) {
                $query->where('tahun', 'like', '%' . $search . '%')
                    ->orWhere('semester', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%');
            })
            ->orderByRaw("FIELD(status, 'aktif', 'nonaktif')")
            ->latest()
            ->paginate(10)
            ->appends([
                'search' => $search,
            ]);

        return view('tahun_ajaran.index', compact('tahunAjarans', 'search'));
    }

    /**
     * Menampilkan form tambah tahun ajaran.
     */
    public function create()
    {
        return view('tahun_ajaran.create');
    }

    /**
     * Menyimpan tahun ajaran baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun' => [
                'required',
                'string',
                'max:20',
                Rule::unique('tahun_ajarans')->where(function ($query) use ($request) {
                    return $query->where('semester', $request->semester);
                }),
            ],
            'semester' => 'required|in:Ganjil,Genap',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'tahun.required' => 'Tahun ajaran wajib diisi.',
            'tahun.unique' => 'Tahun ajaran dengan semester tersebut sudah ada.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.in' => 'Semester tidak valid.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        if ($validated['status'] === 'aktif') {
            TahunAjaran::where('status', 'aktif')->update([
                'status' => 'nonaktif',
            ]);
        }

        TahunAjaran::create($validated);

        return redirect()->route('tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit tahun ajaran.
     */
    public function edit($id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);

        return view('tahun_ajaran.edit', compact('tahunAjaran'));
    }

    /**
     * Memperbarui tahun ajaran.
     */
    public function update(Request $request, $id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);

        $validated = $request->validate([
            'tahun' => [
                'required',
                'string',
                'max:20',
                Rule::unique('tahun_ajarans')->where(function ($query) use ($request) {
                    return $query->where('semester', $request->semester);
                })->ignore($tahunAjaran->id),
            ],
            'semester' => 'required|in:Ganjil,Genap',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'tahun.required' => 'Tahun ajaran wajib diisi.',
            'tahun.unique' => 'Tahun ajaran dengan semester tersebut sudah ada.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.in' => 'Semester tidak valid.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        if ($validated['status'] === 'aktif') {
            TahunAjaran::where('id', '!=', $tahunAjaran->id)
                ->where('status', 'aktif')
                ->update([
                    'status' => 'nonaktif',
                ]);
        }

        $tahunAjaran->update($validated);

        return redirect()->route('tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    /**
     * Menghapus tahun ajaran.
     */
    public function destroy($id)
    {
        $tahunAjaran = TahunAjaran::withCount(['jadwals', 'absensis'])->findOrFail($id);

        if ($tahunAjaran->jadwals_count > 0 || $tahunAjaran->absensis_count > 0) {
            return redirect()->route('tahun-ajaran.index')
                ->with('error', 'Tahun ajaran tidak dapat dihapus karena sudah digunakan pada jadwal atau absensi.');
        }

        $tahunAjaran->delete();

        return redirect()->route('tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil dihapus.');
    }

    /**
     * Mengaktifkan tahun ajaran.
     */
    public function aktifkan($id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);

        TahunAjaran::where('status', 'aktif')->update([
            'status' => 'nonaktif',
        ]);

        $tahunAjaran->update([
            'status' => 'aktif',
        ]);

        return redirect()->route('tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil diaktifkan.');
    }
}