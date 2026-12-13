<div class="topbar">
    <nav class="navbar-custom" id="navbar-custom">
        <ul class="list-unstyled topbar-nav float-end mb-0">
            <li class="dropdown">
                <a class="nav-link dropdown-toggle nav-user" data-bs-toggle="dropdown" href="#" role="button"
                    aria-haspopup="false" aria-expanded="false">
                    <div class="d-flex align-items-center">
                        <img src="{{ asset('admin-assets/images/users/user-4.jpg') }}" alt="profile-user" class="rounded-circle me-2 thumb-sm" />
                        <div>
                            <small class="d-none d-md-block font-11">Administrator</small>
                            <span class="d-none d-md-block fw-semibold font-12">
                                {{ auth()->user()->name ?? 'Panitia KPUM' }} <i class="mdi mdi-chevron-down"></i>
                            </span>
                        </div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                        <i class="ti ti-dashboard font-16 me-1 align-text-bottom"></i> Dashboard
                    </a>
                    <a class="dropdown-item" href="{{ route('home') }}" target="_blank">
                        <i class="ti ti-world font-16 me-1 align-text-bottom"></i> Halaman Pemilih
                    </a>
                    <div class="dropdown-divider mb-0"></div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="ti ti-power font-16 me-1 align-text-bottom"></i> Keluar
                        </button>
                    </form>
                </div>
            </li>
        </ul>

        <ul class="list-unstyled topbar-nav mb-0">
            <li>
                <button class="nav-link button-menu-mobile nav-icon" id="togglemenu" type="button">
                    <i class="ti ti-menu-2"></i>
                </button>
            </li>
        </ul>
    </nav>
</div>
