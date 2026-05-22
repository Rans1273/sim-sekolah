<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MapelController extends Controller
{
    /**
     * Menampilkan daftar mata pelajaran.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $mapels = Mapel::query()
            ->when($search, function ($query, $search) {
                $query->where('kode_mapel', 'like', '%' . $search . '%')
                    ->orWhere('nama_mapel', 'like', '%' . $search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(10)
            ->appends([
                'search' => $search,
            ]);

        return view('mapel.index', compact('mapels', 'search'));
    }

    /**
     * Menampilkan form tambah mata pelajaran.
     */
    public function create()
    {
        return view('mapel.create');
    }

    /**
     * Menyimpan data mata pelajaran baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => 'required|string|max:50|unique:mapels,kode_mapel',
            'nama_mapel' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ], [
            'kode_mapel.required' => 'Kode mata pelajaran wajib diisi.',
            'kode_mapel.unique' => 'Kode mata pelajaran sudah digunakan.',
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
        ]);

        Mapel::create($validated);

        return redirect()->route('mapel.index')
            ->with('success', 'Data mata pelajaran berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail mata pelajaran.
     */
    public function show($id)
    {
        $mapel = Mapel::withCount('jadwals')->findOrFail($id);

        return view('mapel.show', compact('mapel'));
    }

    /**
     * Menampilkan form edit mata pelajaran.
     */
    public function edit($id)
    {
        $mapel = Mapel::findOrFail($id);

        return view('mapel.edit', compact('mapel'));
    }

    /**
     * Memperbarui data mata pelajaran.
     */
    public function update(Request $request, $id)
    {
        $mapel = Mapel::findOrFail($id);

        $validated = $request->validate([
            'kode_mapel' => [
                'required',
                'string',
                'max:50',
                Rule::unique('mapels', 'kode_mapel')->ignore($mapel->id),
            ],
            'nama_mapel' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ], [
            'kode_mapel.required' => 'Kode mata pelajaran wajib diisi.',
            'kode_mapel.unique' => 'Kode mata pelajaran sudah digunakan.',
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
        ]);

        $mapel->update($validated);

        return redirect()->route('mapel.index')
            ->with('success', 'Data mata pelajaran berhasil diperbarui.');
    }

    /**
     * Menghapus data mata pelajaran.
     */
    public function destroy($id)
    {
        $mapel = Mapel::withCount('jadwals')->findOrFail($id);

        if ($mapel->jadwals_count > 0) {
            return redirect()->route('mapel.index')
                ->with('error', 'Mata pelajaran tidak dapat dihapus karena sudah digunakan pada jadwal.');
        }

        $mapel->delete();

        return redirect()->route('mapel.index')
            ->with('success', 'Data mata pelajaran berhasil dihapus.');
    }
}