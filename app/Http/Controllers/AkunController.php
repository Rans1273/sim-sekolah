<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Guru;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AkunController extends Controller
{
    /**
     * Menampilkan daftar akun.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $role = $request->role;

        $users = User::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('role', 'like', '%' . $search . '%')
                        ->orWhere('status', 'like', '%' . $search . '%');
                });
            })
            ->when($role, function ($query, $role) {
                $query->where('role', $role);
            })
            ->latest()
            ->paginate(10)
            ->appends([
                'search' => $search,
                'role' => $role,
            ]);

        return view('akun.index', compact('users', 'search', 'role'));
    }

    /**
     * Menampilkan form tambah akun.
     */
    public function create()
    {
        $gurus = Guru::whereNull('user_id')
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        $siswas = Siswa::whereNull('user_id')
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('akun.create', compact('gurus', 'siswas'));
    }

    /**
     * Menyimpan akun baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,guru,siswa',
            'status' => 'required|in:aktif,nonaktif',
            'guru_id' => 'nullable|exists:gurus,id',
            'siswa_id' => 'nullable|exists:siswas,id',
        ], [
            'name.required' => 'Nama akun wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
            'status.required' => 'Status wajib dipilih.',
            'guru_id.exists' => 'Data guru tidak valid.',
            'siswa_id.exists' => 'Data siswa tidak valid.',
        ]);

        if ($validated['role'] === 'guru' && empty($validated['guru_id'])) {
            return back()
                ->withInput()
                ->with('error', 'Untuk role guru, data guru wajib dipilih.');
        }

        if ($validated['role'] === 'siswa' && empty($validated['siswa_id'])) {
            return back()
                ->withInput()
                ->with('error', 'Untuk role siswa, data siswa wajib dipilih.');
        }

        if ($validated['role'] === 'admin') {
            $validated['guru_id'] = null;
            $validated['siswa_id'] = null;
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => $validated['status'],
        ]);

        if ($validated['role'] === 'guru') {
            Guru::where('id', $validated['guru_id'])->update([
                'user_id' => $user->id,
            ]);
        }

        if ($validated['role'] === 'siswa') {
            Siswa::where('id', $validated['siswa_id'])->update([
                'user_id' => $user->id,
            ]);
        }

        return redirect()->route('akun.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail akun.
     */
    public function show($id)
    {
        $user = User::with(['guru', 'siswa'])->findOrFail($id);

        return view('akun.show', compact('user'));
    }

    /**
     * Menampilkan form edit akun.
     */
    public function edit($id)
    {
        $user = User::with(['guru', 'siswa'])->findOrFail($id);

        $gurus = Guru::where(function ($query) use ($user) {
                $query->whereNull('user_id')
                    ->orWhere('user_id', $user->id);
            })
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        $siswas = Siswa::where(function ($query) use ($user) {
                $query->whereNull('user_id')
                    ->orWhere('user_id', $user->id);
            })
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('akun.edit', compact('user', 'gurus', 'siswas'));
    }

    /**
     * Memperbarui akun.
     */
    public function update(Request $request, $id)
    {
        $user = User::with(['guru', 'siswa'])->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => 'required|in:admin,guru,siswa',
            'status' => 'required|in:aktif,nonaktif',
            'guru_id' => 'nullable|exists:gurus,id',
            'siswa_id' => 'nullable|exists:siswas,id',
        ], [
            'name.required' => 'Nama akun wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
            'status.required' => 'Status wajib dipilih.',
            'guru_id.exists' => 'Data guru tidak valid.',
            'siswa_id.exists' => 'Data siswa tidak valid.',
        ]);

        if ($validated['role'] === 'guru' && empty($validated['guru_id'])) {
            return back()
                ->withInput()
                ->with('error', 'Untuk role guru, data guru wajib dipilih.');
        }

        if ($validated['role'] === 'siswa' && empty($validated['siswa_id'])) {
            return back()
                ->withInput()
                ->with('error', 'Untuk role siswa, data siswa wajib dipilih.');
        }

        Guru::where('user_id', $user->id)->update([
            'user_id' => null,
        ]);

        Siswa::where('user_id', $user->id)->update([
            'user_id' => null,
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => $validated['status'],
        ]);

        if ($validated['role'] === 'guru') {
            Guru::where('id', $validated['guru_id'])->update([
                'user_id' => $user->id,
            ]);
        }

        if ($validated['role'] === 'siswa') {
            Siswa::where('id', $validated['siswa_id'])->update([
                'user_id' => $user->id,
            ]);
        }

        return redirect()->route('akun.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    /**
     * Menghapus akun.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id == session('user_id')) {
            return redirect()->route('akun.index')
                ->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        Guru::where('user_id', $user->id)->update([
            'user_id' => null,
        ]);

        Siswa::where('user_id', $user->id)->update([
            'user_id' => null,
        ]);

        $user->delete();

        return redirect()->route('akun.index')
            ->with('success', 'Akun berhasil dihapus.');
    }

    /**
     * Mengaktifkan atau menonaktifkan akun.
     */
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        if ($user->id == session('user_id')) {
            return redirect()->route('akun.index')
                ->with('error', 'Akun yang sedang digunakan tidak dapat dinonaktifkan.');
        }

        $user->update([
            'status' => $user->status === 'aktif' ? 'nonaktif' : 'aktif',
        ]);

        return redirect()->route('akun.index')
            ->with('success', 'Status akun berhasil diperbarui.');
    }

    /**
     * Menampilkan form reset password.
     */
    public function resetPasswordForm($id)
    {
        $user = User::findOrFail($id);

        return view('akun.reset-password', compact('user'));
    }

    /**
     * Memproses reset password.
     */
    public function resetPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('akun.index')
            ->with('success', 'Password akun berhasil direset.');
    }
}