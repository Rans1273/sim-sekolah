<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\TahunAjaran;
use App\Models\Jadwal;
use App\Models\Absensi;
use App\Models\Informasi;
use App\Models\ProfilSekolah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DataAwalSeeder extends Seeder
{
    /**
     * Jalankan seeder data awal.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Membuat Akun Admin
        |--------------------------------------------------------------------------
        */
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 2. Membuat Akun Guru
        |--------------------------------------------------------------------------
        */
        $userGuru = User::create([
            'name' => 'Budi Santoso',
            'email' => 'guru@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'guru',
            'status' => 'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 3. Membuat Data Guru
        |--------------------------------------------------------------------------
        */
        $guru = Guru::create([
            'user_id' => $userGuru->id,
            'nama' => 'Budi Santoso',
            'nip' => '1987654321001',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '1985-05-10',
            'alamat' => 'Jl. Pendidikan No. 1',
            'no_hp' => '081234567890',
            'email' => 'guru@gmail.com',
            'foto' => null,
            'status' => 'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 4. Membuat Data Kelas
        |--------------------------------------------------------------------------
        */
        $kelas = Kelas::create([
            'nama_kelas' => 'X IPA 1',
            'tingkat' => 'X',
            'wali_kelas_id' => $guru->id,
            'keterangan' => 'Kelas X IPA 1 Tahun Ajaran Aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 5. Membuat Akun Siswa
        |--------------------------------------------------------------------------
        */
        $userSiswa = User::create([
            'name' => 'Andi Pratama',
            'email' => 'siswa@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'siswa',
            'status' => 'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 6. Membuat Data Siswa
        |--------------------------------------------------------------------------
        */
        $siswa = Siswa::create([
            'user_id' => $userSiswa->id,
            'kelas_id' => $kelas->id,
            'nis' => '10001',
            'nisn' => '0098765432',
            'nama' => 'Andi Pratama',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Makassar',
            'tanggal_lahir' => '2010-02-15',
            'alamat' => 'Jl. Sekolah No. 2',
            'no_hp' => '082345678901',
            'email' => 'siswa@gmail.com',
            'foto' => null,
            'status' => 'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 7. Membuat Data Mata Pelajaran
        |--------------------------------------------------------------------------
        */
        $mapelMatematika = Mapel::create([
            'kode_mapel' => 'MTK',
            'nama_mapel' => 'Matematika',
            'deskripsi' => 'Mata pelajaran Matematika',
        ]);

        $mapelIndonesia = Mapel::create([
            'kode_mapel' => 'BIN',
            'nama_mapel' => 'Bahasa Indonesia',
            'deskripsi' => 'Mata pelajaran Bahasa Indonesia',
        ]);

        $mapelInggris = Mapel::create([
            'kode_mapel' => 'BIG',
            'nama_mapel' => 'Bahasa Inggris',
            'deskripsi' => 'Mata pelajaran Bahasa Inggris',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 8. Membuat Tahun Ajaran Aktif
        |--------------------------------------------------------------------------
        */
        $tahunAjaran = TahunAjaran::create([
            'tahun' => '2025/2026',
            'semester' => 'Ganjil',
            'status' => 'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 9. Membuat Jadwal Pelajaran
        |--------------------------------------------------------------------------
        */
        $jadwal = Jadwal::create([
            'kelas_id' => $kelas->id,
            'guru_id' => $guru->id,
            'mapel_id' => $mapelMatematika->id,
            'tahun_ajaran_id' => $tahunAjaran->id,
            'hari' => 'Senin',
            'jam_mulai' => '07:30:00',
            'jam_selesai' => '09:00:00',
            'ruangan' => 'Ruang 10',
        ]);

        Jadwal::create([
            'kelas_id' => $kelas->id,
            'guru_id' => $guru->id,
            'mapel_id' => $mapelIndonesia->id,
            'tahun_ajaran_id' => $tahunAjaran->id,
            'hari' => 'Selasa',
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:30:00',
            'ruangan' => 'Ruang 10',
        ]);

        Jadwal::create([
            'kelas_id' => $kelas->id,
            'guru_id' => $guru->id,
            'mapel_id' => $mapelInggris->id,
            'tahun_ajaran_id' => $tahunAjaran->id,
            'hari' => 'Rabu',
            'jam_mulai' => '10:30:00',
            'jam_selesai' => '12:00:00',
            'ruangan' => 'Ruang 10',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 10. Membuat Data Absensi Contoh
        |--------------------------------------------------------------------------
        */
        Absensi::create([
            'siswa_id' => $siswa->id,
            'kelas_id' => $kelas->id,
            'guru_id' => $guru->id,
            'jadwal_id' => $jadwal->id,
            'tahun_ajaran_id' => $tahunAjaran->id,
            'tanggal' => date('Y-m-d'),
            'status' => 'hadir',
            'keterangan' => null,
        ]);

        /*
        |--------------------------------------------------------------------------
        | 11. Membuat Informasi Sekolah
        |--------------------------------------------------------------------------
        */
        Informasi::create([
            'user_id' => $admin->id,
            'judul' => 'Selamat Datang di Sistem Informasi Manajemen Sekolah',
            'isi' => 'Sistem ini digunakan untuk membantu pengelolaan data sekolah secara digital.',
            'gambar' => null,
            'tanggal_publish' => date('Y-m-d'),
            'status' => 'publish',
        ]);

        Informasi::create([
            'user_id' => $admin->id,
            'judul' => 'Pengumuman Awal Tahun Ajaran',
            'isi' => 'Kegiatan belajar mengajar tahun ajaran baru dimulai sesuai jadwal yang telah ditentukan.',
            'gambar' => null,
            'tanggal_publish' => date('Y-m-d'),
            'status' => 'publish',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 12. Membuat Profil Sekolah
        |--------------------------------------------------------------------------
        */
        ProfilSekolah::create([
            'nama_sekolah' => 'SMA Negeri Contoh',
            'npsn' => '12345678',
            'alamat' => 'Jl. Pendidikan No. 10, Makassar',
            'telepon' => '0411-123456',
            'email' => 'info@smancontoh.sch.id',
            'website' => 'https://smancontoh.sch.id',
            'kepala_sekolah' => 'Drs. Ahmad Hidayat',
            'logo' => null,
            'visi' => 'Menjadi sekolah unggul, berkarakter, berprestasi, dan berwawasan teknologi.',
            'misi' => 'Menyelenggarakan pendidikan yang berkualitas, membentuk peserta didik yang berakhlak mulia, dan mengembangkan potensi siswa secara optimal.',
        ]);
    }
}