<aside class="app-sidebar bg-dark-subtle" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <img src="{{ asset('assets/img/AdminLTELogo.png') }}" class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light">E Learning Kampus</span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" data-accordion="false"
                id="sidebarMenu">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                @role('dosen')
                    <li class="nav-item">
                        <a href="{{ route('courses.index') }}"
                            class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-book"></i>
                            <p>Mata Kuliah</p>
                        </a>
                    </li>
                @endrole

                @role('mahasiswa')
                    <li class="nav-item">
                        <a href="{{ route('courses.index') }}"
                            class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-book"></i>
                            <p>Mata Kuliah</p>
                        </a>
                    </li>
                @endrole

                <li class="nav-item">
                    <a href="{{ route('materies.index') }}"
                        class="nav-link {{ request()->routeIs('materies.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-file-earmark-text"></i>
                        <p>Materi</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('assignments.index') }}"
                        class="nav-link {{ request()->routeIs('assignments.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-clipboard-check"></i>
                        <p>Tugas</p>
                    </a>
                </li>

                @role('dosen')
                    <li class="nav-item">
                        <a href="{{ route('reports.index') }}"
                            class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-graph-up"></i>
                            <p>Laporan</p>
                        </a>
                    </li>
                @endrole

                <li class="nav-item">
                    <a href="{{ route('discussions.index') }}"
                        class="nav-link {{ request()->routeIs('discussions.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-chat-dots"></i>
                        <p>Diskusi</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
