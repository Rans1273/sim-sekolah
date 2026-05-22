<aside class="sidebar d-none d-lg-block">
    <div class="sidebar-brand">
        <i class="bi bi-mortarboard-fill me-2"></i>
        SIM Sekolah
    </div>

    <div class="sidebar-menu">
        <div class="small text-uppercase text-muted fw-bold mb-2 px-2">
            Menu Utama
        </div>

        <nav class="nav flex-column">

            @if (session('user_role') === 'admin')
                <a href="{{ route('dashboard.admin') }}"
                   class="nav-link {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                <a href="{{ route('guru.index') }}"
                class="nav-link {{ request()->is('guru*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i>
                    Data Guru
                </a>

                <a href="{{ route('siswa.index') }}"
                class="nav-link {{ request()->is('siswa*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    Data Siswa
                </a>

                <a href="{{ route('kelas.index') }}"
                class="nav-link {{ request()->is('kelas*') ? 'active' : '' }}">
                    <i class="bi bi-building"></i>
                    Data Kelas
                </a>

                <a href="{{ route('mapel.index') }}"
                class="nav-link {{ request()->is('mapel*') ? 'active' : '' }}">
                    <i class="bi bi-book"></i>
                    Mata Pelajaran
                </a>

                <a href="{{ route('jadwal.index') }}"
                class="nav-link {{ request()->is('jadwal*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-week"></i>
                    Jadwal Pelajaran
                </a>

                <a href="{{ route('absensi.index') }}"
                class="nav-link {{ request()->is('absensi*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i>
                    Absensi
                </a>

                <a href="{{ route('informasi.index') }}"
                class="nav-link {{ request()->is('informasi*') ? 'active' : '' }}">
                    <i class="bi bi-megaphone"></i>
                    Informasi Sekolah
                </a>

                <a href="{{ route('profil.index') }}"
                class="nav-link {{ request()->is('profil-sekolah*') ? 'active' : '' }}">
                    <i class="bi bi-bank"></i>
                    Profil Sekolah
                </a>

                <a href="{{ route('tahun-ajaran.index') }}"
                class="nav-link {{ request()->is('tahun-ajaran*') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-range"></i>
                    Tahun Ajaran
                </a>

                <a href="{{ route('akun.index') }}"
                class="nav-link {{ request()->is('akun*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i>
                    Manajemen Akun
                </a>
            @endif

            @if (session('user_role') === 'guru')
                <a href="{{ route('dashboard.guru') }}"
                class="nav-link {{ request()->routeIs('dashboard.guru') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                <a href="{{ route('guru.jadwal') }}"
                class="nav-link {{ request()->is('jadwal-mengajar*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-week"></i>
                    Jadwal Mengajar
                </a>

                <a href="{{ route('guru.siswa') }}"
                class="nav-link {{ request()->is('data-siswa*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    Data Siswa
                </a>

                <a href="{{ route('absensi.index') }}"
                class="nav-link {{ request()->is('absensi*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i>
                    Absensi
                </a>

                <a href="{{ route('informasi.index') }}"
                class="nav-link {{ request()->is('informasi*') ? 'active' : '' }}">
                    <i class="bi bi-megaphone"></i>
                    Informasi
                </a>

                <a href="{{ route('profil.index') }}"
                class="nav-link {{ request()->is('profil-sekolah*') ? 'active' : '' }}">
                    <i class="bi bi-bank"></i>
                    Profil Sekolah
                </a>
            @endif

            @if (session('user_role') === 'siswa')
                <a href="{{ route('dashboard.siswa') }}"
                    class="nav-link {{ request()->routeIs('dashboard.siswa') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                <a href="{{ route('siswa.jadwal') }}"
                class="nav-link {{ request()->is('jadwal-pelajaran*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-week"></i>
                    Jadwal Pelajaran
                </a>

                <a href="{{ route('absensi.saya') }}"
                class="nav-link {{ request()->is('absensi-saya*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i>
                    Absensi Saya
                </a>

                <a href="#"
                <a href="{{ route('informasi.index') }}"
                class="nav-link {{ request()->is('informasi*') ? 'active' : '' }}">
                    <i class="bi bi-megaphone"></i>
                    Informasi
                </a>
                <a href="{{ route('profil.index') }}"
                class="nav-link {{ request()->is('profil-sekolah*') ? 'active' : '' }}">
                    <i class="bi bi-bank"></i>
                    Profil Sekolah
                </a>
            @endif

        </nav>

        <hr>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100">
                <i class="bi bi-box-arrow-right me-1"></i>
                Logout
            </button>
        </form>
    </div>
</aside>