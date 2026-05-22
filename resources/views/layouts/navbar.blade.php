<nav class="top-navbar d-flex align-items-center px-3 px-lg-4">
    <div class="d-flex align-items-center w-100">

        <button class="btn btn-outline-primary d-lg-none me-2"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileSidebar">
            <i class="bi bi-list"></i>
        </button>

        <div>
            <div class="fw-bold">
                @yield('page-title', 'Dashboard')
            </div>
            <div class="small text-muted d-none d-md-block">
                Sistem Informasi Manajemen Sekolah
            </div>
        </div>

        <div class="ms-auto dropdown">
            <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2"
                    type="button"
                    data-bs-toggle="dropdown">
                <span class="badge text-bg-primary">
                    {{ strtoupper(substr(session('user_name'), 0, 1)) }}
                </span>
                <span class="d-none d-md-inline">
                    {{ session('user_name') }}
                </span>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li class="dropdown-header">
                    {{ session('user_email') }}<br>
                    <span class="text-muted">{{ ucfirst(session('user_role')) }}</span>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</nav>

<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title text-primary fw-bold">
            <i class="bi bi-mortarboard-fill me-2"></i>
            SIM Sekolah
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <nav class="nav flex-column">

            @if (session('user_role') === 'admin')
                <a href="{{ route('dashboard.admin') }}"
                    class="nav-link {{ request()->routeIs('dashboard.admin') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>

                <a href="{{ route('guru.index') }}"
                class="nav-link {{ request()->is('guru*') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-person-badge me-2"></i>
                    Data Guru
                </a>

                <a href="{{ route('siswa.index') }}"
                class="nav-link {{ request()->is('siswa*') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-people me-2"></i>
                    Data Siswa
                </a>

                <a href="{{ route('kelas.index') }}"
                class="nav-link {{ request()->is('kelas*') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-building me-2"></i>
                    Data Kelas
                </a>

                <a href="{{ route('mapel.index') }}"
                class="nav-link {{ request()->is('mapel*') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-book me-2"></i>
                    Mata Pelajaran
                </a>

                <a href="{{ route('jadwal.index') }}"
                class="nav-link {{ request()->is('jadwal*') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-calendar-week me-2"></i>
                    Jadwal Pelajaran
                </a>

                <a href="{{ route('absensi.saya') }}"
                class="nav-link {{ request()->is('absensi-saya*') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-clipboard-check me-2"></i>
                    Absensi Saya
                </a>

                <a href="{{ route('informasi.index') }}"
                class="nav-link {{ request()->is('informasi*') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-megaphone me-2"></i>
                    Informasi
                </a>
                                
                <a href="{{ route('profil.index') }}"
                class="nav-link {{ request()->is('profil-sekolah*') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-bank me-2"></i>
                    Profil Sekolah
                </a>

                <a href="{{ route('tahun-ajaran.index') }}"
                class="nav-link {{ request()->is('tahun-ajaran*') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-calendar2-range me-2"></i>
                    Tahun Ajaran
                </a>

                <a href="{{ route('akun.index') }}"
                class="nav-link {{ request()->is('akun*') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-person-gear me-2"></i>
                    Manajemen Akun
                </a>
            @endif

            @if (session('user_role') === 'guru')
                <a href="{{ route('dashboard.guru') }}"
                   class="nav-link {{ request()->routeIs('dashboard.guru') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>

                <a href="{{ route('guru.jadwal') }}"
                class="nav-link {{ request()->is('jadwal-mengajar*') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-calendar-week me-2"></i>
                    Jadwal Mengajar
                </a>

                <a href="{{ route('guru.siswa') }}"
                class="nav-link {{ request()->is('data-siswa*') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-people me-2"></i>
                    Data Siswa
                </a>

                <a href="#" class="nav-link text-dark">
                    <i class="bi bi-clipboard-check me-2"></i>
                    Absensi
                </a>

                <a href="#" class="nav-link text-dark">
                    <i class="bi bi-megaphone me-2"></i>
                    Informasi
                </a>
                <a href="{{ route('profil.index') }}"
                class="nav-link {{ request()->is('profil-sekolah*') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-bank me-2"></i>
                    Profil Sekolah
                </a>
            @endif

            @if (session('user_role') === 'siswa')
                <a href="{{ route('dashboard.siswa') }}"
                   class="nav-link {{ request()->routeIs('dashboard.siswa') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>

                <a href="{{ route('siswa.jadwal') }}"
                class="nav-link {{ request()->is('jadwal-pelajaran*') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-calendar-week me-2"></i>
                    Jadwal Pelajaran
                </a>

                <a href="#" class="nav-link text-dark">
                    <i class="bi bi-clipboard-check me-2"></i>
                    Absensi Saya
                </a>

                <a href="#" class="nav-link text-dark">
                    <i class="bi bi-megaphone me-2"></i>
                    Informasi
                </a>
                <a href="{{ route('profil.index') }}"
                class="nav-link {{ request()->is('profil-sekolah*') ? 'active bg-primary text-white rounded' : 'text-dark' }}">
                    <i class="bi bi-bank me-2"></i>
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
</div>