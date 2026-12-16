<li class="nav-item">
    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
    </a>
</li>

<li class="nav-header" style="color:rgba(255,255,255,.4);font-size:.7rem">MASTER DATA</li>
<li class="nav-item">
    <a href="{{ route('admin.rw.index') }}" class="nav-link {{ request()->routeIs('admin.rw.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-map-marked-alt"></i><p>Data RW</p>
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('admin.rt.index') }}" class="nav-link {{ request()->routeIs('admin.rt.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i><p>Data RT</p>
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('admin.warga.index') }}" class="nav-link {{ request()->routeIs('admin.warga.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-users"></i><p>Data Warga</p>
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('admin.kategori-tarif.index') }}" class="nav-link {{ request()->routeIs('admin.kategori-tarif.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-tags"></i><p>Kategori & Tarif</p>
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('admin.periode.index') }}" class="nav-link {{ request()->routeIs('admin.periode.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-calendar-alt"></i><p>Periode</p>
    </a>
</li>

<li class="nav-header" style="color:rgba(255,255,255,.4);font-size:.7rem">PENGELOLAAN</li>
<li class="nav-item">
    <a href="{{ route('admin.iuran.index') }}" class="nav-link {{ request()->routeIs('admin.iuran.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-money-check-alt"></i><p>Input Iuran</p>
    </a>
</li>

<li class="nav-header" style="color:rgba(255,255,255,.4);font-size:.7rem">LAPORAN</li>
<li class="nav-item">
    <a href="{{ route('admin.laporan.iuran') }}" class="nav-link {{ request()->routeIs('admin.laporan.iuran') ? 'active' : '' }}">
        <i class="nav-icon fas fa-file-invoice-dollar"></i><p>Laporan Iuran</p>
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('admin.laporan.per-rt') }}" class="nav-link {{ request()->routeIs('admin.laporan.per-rt*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-print"></i><p>Cetak Tarikan RT</p>
    </a>
</li>

<li class="nav-header" style="color:rgba(255,255,255,.4);font-size:.7rem">AKUN</li>
<li class="nav-item">
    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-user-cog"></i><p>Manajemen User</p>
    </a>
</li>

