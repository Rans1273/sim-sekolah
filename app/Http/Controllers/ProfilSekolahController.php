<?php

namespace App\Http\Controllers;

use App\Models\ProfilSekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilSekolahController extends Controller
{
    /**
     * Menampilkan profil sekolah.
     */
    public function index()
    {
        $profil = ProfilSekolah::first();

        if (!$profil) {
            $profil = ProfilSekolah::create([
                'nama_sekolah' => 'Nama Sekolah',
                'npsn' => null,
                'alamat' => null,
                'telepon' => null,
                'email' => null,
                'website' => null,
                'kepala_sekolah' => null,
                'logo' => null,
                'visi' => null,
                'misi' => null,
            ]);
        }

        return view('profil.index', compact('profil'));
    }

    /**
     * Menampilkan form edit profil sekolah.
     */
    public function edit()
    {
        if (session('user_role') !== 'admin') {
            abort(403, 'Hanya admin yang dapat mengedit profil sekolah.');
        }

        $profil = ProfilSekolah::first();

        if (!$profil) {
            $profil = ProfilSekolah::create([
                'nama_sekolah' => 'Nama Sekolah',
                'npsn' => null,
                'alamat' => null,
                'telepon' => null,
                'email' => null,
                'website' => null,
                'kepala_sekolah' => null,
                'logo' => null,
                'visi' => null,
                'misi' => null,
            ]);
        }

        return view('profil.edit', compact('profil'));
    }

    /**
     * Memperbarui profil sekolah.
     */
    public function update(Request $request)
    {
        if (session('user_role') !== 'admin') {
            abort(403, 'Hanya admin yang dapat memperbarui profil sekolah.');
        }

        $profil = ProfilSekolah::first();

        if (!$profil) {
            $profil = new ProfilSekolah();
        }

        $validated = $request->validate([
            'nama_sekolah' => 'required|string|max:150',
            'npsn' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'website' => 'nullable|string|max:100',
            'kepala_sekolah' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
        ], [
            'nama_sekolah.required' => 'Nama sekolah wajib diisi.',
            'nama_sekolah.max' => 'Nama sekolah maksimal 150 karakter.',
            'email.email' => 'Format email tidak valid.',
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.mimes' => 'Logo harus berformat JPG, JPEG, atau PNG.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        if ($request->hasFile('logo')) {
            if ($profil->logo && Storage::disk('public')->exists($profil->logo)) {
                Storage::disk('public')->delete($profil->logo);
            }

            $validated['logo'] = $request->file('logo')->store('logo-sekolah', 'public');
        }

        $profil->fill($validated);
        $profil->save();

        return redirect()->route('profil.index')
            ->with('success', 'Profil sekolah berhasil diperbarui.');
    }
}