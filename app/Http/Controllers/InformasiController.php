<?php

namespace App\Http\Controllers;

use App\Models\Informasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InformasiController extends Controller
{
    /**
     * Menampilkan daftar informasi.
     * Admin melihat semua data.
     * Guru dan siswa hanya melihat informasi publish.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $status = $request->status;

        $query = Informasi::with('user');

        if (session('user_role') !== 'admin') {
            $query->where('status', 'publish');
        }

        $informasis = $query
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', '%' . $search . '%')
                        ->orWhere('isi', 'like', '%' . $search . '%');
                });
            })
            ->when(session('user_role') === 'admin' && $status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->appends([
                'search' => $search,
                'status' => $status,
            ]);

        return view('informasi.index', compact(
            'informasis',
            'search',
            'status'
        ));
    }

    /**
     * Menampilkan form tambah informasi.
     */
    public function create()
    {
        if (session('user_role') !== 'admin') {
            abort(403, 'Hanya admin yang dapat menambah informasi.');
        }

        return view('informasi.create');
    }

    /**
     * Menyimpan informasi baru.
     */
    public function store(Request $request)
    {
        if (session('user_role') !== 'admin') {
            abort(403, 'Hanya admin yang dapat menyimpan informasi.');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:150',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'tanggal_publish' => 'nullable|date',
            'status' => 'required|in:draft,publish',
        ], [
            'judul.required' => 'Judul informasi wajib diisi.',
            'judul.max' => 'Judul maksimal 150 karakter.',
            'isi.required' => 'Isi informasi wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat JPG, JPEG, atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'tanggal_publish.date' => 'Tanggal publish tidak valid.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('gambar-informasi', 'public');
        }

        $validated['user_id'] = session('user_id');

        if ($validated['status'] === 'publish' && empty($validated['tanggal_publish'])) {
            $validated['tanggal_publish'] = date('Y-m-d');
        }

        Informasi::create($validated);

        return redirect()->route('informasi.index')
            ->with('success', 'Informasi sekolah berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail informasi.
     */
    public function show($id)
    {
        $informasi = Informasi::with('user')->findOrFail($id);

        if (session('user_role') !== 'admin' && $informasi->status !== 'publish') {
            abort(403, 'Informasi ini belum dipublikasikan.');
        }

        return view('informasi.show', compact('informasi'));
    }

    /**
     * Menampilkan form edit informasi.
     */
    public function edit($id)
    {
        if (session('user_role') !== 'admin') {
            abort(403, 'Hanya admin yang dapat mengedit informasi.');
        }

        $informasi = Informasi::findOrFail($id);

        return view('informasi.edit', compact('informasi'));
    }

    /**
     * Memperbarui informasi.
     */
    public function update(Request $request, $id)
    {
        if (session('user_role') !== 'admin') {
            abort(403, 'Hanya admin yang dapat memperbarui informasi.');
        }

        $informasi = Informasi::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:150',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'tanggal_publish' => 'nullable|date',
            'status' => 'required|in:draft,publish',
        ], [
            'judul.required' => 'Judul informasi wajib diisi.',
            'judul.max' => 'Judul maksimal 150 karakter.',
            'isi.required' => 'Isi informasi wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat JPG, JPEG, atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'tanggal_publish.date' => 'Tanggal publish tidak valid.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        if ($request->hasFile('gambar')) {
            if ($informasi->gambar && Storage::disk('public')->exists($informasi->gambar)) {
                Storage::disk('public')->delete($informasi->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('gambar-informasi', 'public');
        }

        if ($validated['status'] === 'publish' && empty($validated['tanggal_publish'])) {
            $validated['tanggal_publish'] = date('Y-m-d');
        }

        $informasi->update($validated);

        return redirect()->route('informasi.index')
            ->with('success', 'Informasi sekolah berhasil diperbarui.');
    }

    /**
     * Menghapus informasi.
     */
    public function destroy($id)
    {
        if (session('user_role') !== 'admin') {
            abort(403, 'Hanya admin yang dapat menghapus informasi.');
        }

        $informasi = Informasi::findOrFail($id);

        if ($informasi->gambar && Storage::disk('public')->exists($informasi->gambar)) {
            Storage::disk('public')->delete($informasi->gambar);
        }

        $informasi->delete();

        return redirect()->route('informasi.index')
            ->with('success', 'Informasi sekolah berhasil dihapus.');
    }
}