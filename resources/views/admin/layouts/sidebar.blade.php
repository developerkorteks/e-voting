<div class="left-sidebar">
    <!-- LOGO -->
    <div class="brand">
        <a href="{{ route('admin.dashboard') }}" class="logo d-flex align-items-center justify-content-center gap-2">
            <span>
                <img src="{{ asset('landing/images/evote/logo.svg') }}" alt="E-Vote Logo" height="32">
            </span>
        </a>
    </div>

    <div class="sidebar-user-pro media border-end">
        <div class="position-relative mx-auto">
            <img src="{{ asset('admin-assets/images/users/user-4.jpg') }}" alt="Admin KPUM" class="rounded-circle thumb-md">
            <span class="online-icon position-absolute end-0"><i class="mdi mdi-record text-success"></i></span>
        </div>
        <div class="media-body ms-2 user-detail align-self-center">
            <h5 class="font-14 m-0 fw-bold">{{ auth()->user()->name ?? 'Admin KPUM' }}</h5>
            <p class="opacity-50 mb-0">{{ auth()->user()->email ?? 'Panitia Pemilihan' }}</p>
        </div>
    </div>

    <div class="menu-content h-100" data-simplebar>
        <div class="menu-body navbar-vertical">
            <div class="collapse navbar-collapse tab-content" id="sidebarCollapse">
                <ul class="navbar-nav tab-pane active" id="Main" role="tabpanel">
                    <li class="menu-label mt-0 text-primary font-12 fw-semibold">
                        E<span>-Voting</span><br>
                        <span class="font-10 text-secondary fw-normal">Panel Pengelola Pemilihan</span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="ti ti-dashboard menu-icon"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#sidebarPemilihan" data-bs-toggle="collapse" role="button"
                            aria-expanded="true" aria-controls="sidebarPemilihan">
                            <i class="ti ti-checkbox menu-icon"></i>
                            <span>Pemilihan</span>
                        </a>
                        <div class="collapse show" id="sidebarPemilihan">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin-rooms.*') ? 'active' : '' }}" href="{{ route('admin-rooms.index') }}">Room Pemilihan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin-candidates.*') ? 'active' : '' }}" href="{{ route('admin-candidates.index') }}">Kandidat / Paslon</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin-tokens.*') ? 'active' : '' }}" href="{{ route('admin-tokens.index') }}">Token / Room Key</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.results') ? 'active' : '' }}" href="{{ route('admin.results') }}">Rekap &amp; Grafik</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}" href="{{ route('admin.transactions.index') }}">History Transaksi</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="menu-label text-primary font-12 fw-semibold">P<span>ortal</span></li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}" target="_blank">
                            <i class="ti ti-external-link menu-icon"></i>
                            <span>Lihat Halaman Pemilih</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
