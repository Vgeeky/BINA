@php $user = auth()->user(); @endphp
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route($user->dashboardRoute()) }}">
        <div class="sidebar-brand-icon">
            <i class="fas fa-hands-helping"></i>
        </div>
        <div class="sidebar-brand-text mx-3">BK Terpadu</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route($user->dashboardRoute()) }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>{{ $user->hasRole('ortu', 'siswa') ? 'Beranda' : 'Dashboard' }}</span>
        </a>
    </li>

    @if($user->hasRole('siswa'))
        <hr class="sidebar-divider">
        <div class="sidebar-heading">Menu Siswa</div>
        <li class="nav-item {{ request()->routeIs('siswa.data') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('siswa.data') }}"><i class="fas fa-fw fa-id-card"></i><span>Data Pribadi</span></a>
        </li>
        <li class="nav-item {{ request()->routeIs('siswa.perkembangan.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('siswa.perkembangan.index') }}"><i class="fas fa-fw fa-seedling"></i><span>Perkembangan Saya</span></a>
        </li>
        <li class="nav-item {{ request()->routeIs('siswa.asesmen.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('siswa.asesmen.index') }}"><i class="fas fa-fw fa-clipboard-check"></i><span>Asesmen Diri</span></a>
        </li>
        <li class="nav-item {{ request()->routeIs('siswa.materi.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('siswa.materi.index') }}"><i class="fas fa-fw fa-book-reader"></i><span>Materi &amp; Latihan</span></a>
        </li>
    @endif

    @if($user->hasRole('admin', 'guru'))
        <hr class="sidebar-divider">
        <div class="sidebar-heading">Bimbingan &amp; Konseling</div>

        <li class="nav-item {{ request()->routeIs('bk.students.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('bk.students.index') }}">
                <i class="fas fa-fw fa-book"></i>
                <span>Buku Himpunan Data</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('bk.journals.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('bk.journals.index') }}">
                <i class="fas fa-fw fa-clipboard-list"></i>
                <span>Jurnal Konseling</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('bk.perkembangan.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('bk.perkembangan.index') }}">
                <i class="fas fa-fw fa-seedling"></i>
                <span>Perkembangan Siswa</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('bk.materi.*', 'bk.soal.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('bk.materi.index') }}">
                <i class="fas fa-fw fa-chalkboard-teacher"></i>
                <span>Materi Bimbingan</span>
            </a>
        </li>
    @endif

    @if($user->hasRole('admin'))
        <hr class="sidebar-divider">
        <div class="sidebar-heading">Administrasi</div>

        <li class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.users.index') }}">
                <i class="fas fa-fw fa-user"></i>
                <span>Manajemen User</span>
            </a>
        </li>
    @endif
</ul>
<!-- End of Sidebar -->
