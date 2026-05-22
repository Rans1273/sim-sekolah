<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        if (session()->has('user_id')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Memproses login manual.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()
                ->withInput()
                ->with('error', 'Email tidak ditemukan.');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()
                ->withInput()
                ->with('error', 'Password salah.');
        }

        if ($user->status !== 'aktif') {
            return back()
                ->withInput()
                ->with('error', 'Akun Anda sedang nonaktif. Silakan hubungi admin.');
        }

        session([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'user_role' => $user->role,
            'login_status' => true,
        ]);

        if ($user->role === 'admin') {
            return redirect()->route('dashboard.admin')
                ->with('success', 'Selamat datang, Admin.');
        }

        if ($user->role === 'guru') {
            return redirect()->route('dashboard.guru')
                ->with('success', 'Selamat datang, Guru.');
        }

        if ($user->role === 'siswa') {
            return redirect()->route('dashboard.siswa')
                ->with('success', 'Selamat datang, Siswa.');
        }

        return redirect()->route('dashboard');
    }

    /**
     * Logout manual.
     */
    public function logout(Request $request)
    {
        $request->session()->forget([
            'user_id',
            'user_name',
            'user_email',
            'user_role',
            'login_status',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}