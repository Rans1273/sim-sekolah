<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    /**
     * Menampilkan daftar kelas.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $kelas = Kelas::with(['waliKelas', 'siswas'])
            ->when($search, function ($query, $search) {
                $query->where('nama_kelas', 'like', '%' . $search . '%')
                    ->orWhere('tingkat', 'like', '%' . $search . '%')
                    ->orWhere('keterangan', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(10)
            ->appends([
                'search' => $search,
            ]);

        return view('kelas.index', compact('kelas', 'search'));
    }

    /**
     * Menampilkan form tambah kelas.
     */
    public function create()
    {
        $gurus = Guru::where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('kelas.create', compact('gurus'));
    }

    /**
     * Menyimpan data kelas baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas',
            'tingkat' => 'nullable|string|max:20',
            'wali_kelas_id' => 'nullable|exists:gurus,id',
            'keterangan' => 'nullable|string',
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique' => 'Nama kelas sudah digunakan.',
            'wali_kelas_id.exists' => 'Wali kelas tidak valid.',
        ]);

        Kelas::create($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kelas beserta daftar siswa.
     */
    public function show($id)
    {
        $kelas = Kelas::with(['waliKelas', 'siswas'])
            ->findOrFail($id);

        return view('kelas.show', compact('kelas'));
    }

    /**
     * Menampilkan form edit kelas.
     */
    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);

        $gurus = Guru::where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('kelas.edit', compact('kelas', 'gurus'));
    }

    /**
     * Memperbarui data kelas.
     */
    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $validated = $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kelas', 'nama_kelas')->ignore($kelas->id),
            ],
            'tingkat' => 'nullable|string|max:20',
            'wali_kelas_id' => 'nullable|exists:gurus,id',
            'keterangan' => 'nullable|string',
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique' => 'Nama kelas sudah digunakan.',
            'wali_kelas_id.exists' => 'Wali kelas tidak valid.',
        ]);

        $kelas->update($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    /**
     * Menghapus data kelas.
     */
    public function destroy($id)
    {
        $kelas = Kelas::withCount('siswas')->findOrFail($id);

        if ($kelas->siswas_count > 0) {
            return redirect()->route('kelas.index')
                ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa.');
        }

        $kelas->delete();

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}