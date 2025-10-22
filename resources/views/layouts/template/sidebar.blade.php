<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo -->
        <a href="index.html" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ asset('assets/images/navix1.png') }}" alt="" height="22" />
            </span>
            <span class="logo-lg">
                <img src="{{ asset('assets/images/navix1.png') }}" alt="" height="17" />
            </span>
        </a>
        <!-- Light Logo -->
        <a href="index.html" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ asset('assets/images/navix1.png') }}" alt="" height="30" />
            </span>
            <span class="logo-lg">
                <img src="{{ asset('assets/images/navix1.png') }}" alt="" height="60" />
            </span>
        </a>
        <button type="button" class="btn btn-sm fs-20 header-item btn-vertical-sm-hover float-end p-0"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>

            <!-- Menu Utama -->
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu">Menu</span></li>

                <li class="nav-item">
                    <a href="/dashboard" class="nav-link d-flex align-items-center active rounded px-3 py-2 text-white"
                        style="background-color: rgba(255,255,255,0.15);">
                        <i class="ri-dashboard-2-line fs-5 me-2"></i>
                        <span>{{ __('Dashboard') }}</span>
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="/user"
                        class="nav-link d-flex align-items-center hover-bg-light rounded px-3 py-2 text-white">
                        <i class="ri-user-line fs-5 me-2"></i>
                        <span>{{ __('Users') }}</span>
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="/Device"
                        class="nav-link d-flex align-items-center hover-bg-light rounded px-3 py-2 text-white">
                        <i class="ri-computer-line fs-5 me-2"></i>
                        <span>{{ __('Device') }}</span>
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a class="nav-link d-flex align-items-center hover-bg-light rounded px-3 py-2 text-white"
                        href="#sidebarInventory" data-bs-toggle="collapse"
                        aria-expanded="{{ request()->is('Inventory*') || request()->is('categories*') ? 'true' : 'false' }}"
                        aria-controls="sidebarInventory">
                        <i class="ri-database-2-line fs-5 me-2"></i>
                        <span>{{ __('Inventory') }}</span>
                    </a>

                    <div class="menu-dropdown {{ request()->is('Inventory*') || request()->is('categories*') ? 'show' : '' }} collapse"
                        id="sidebarInventory">
                        <ul class="nav nav-sm flex-column ms-4">
                            <li class="nav-item">
                                <a href="{{ route('Inventory.index') }}"
                                    class="nav-link {{ request()->is('Inventory*') && !request()->is('Inventory/create') ? 'active' : '' }}">
                                    Daftar Barang
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('category.index') }}"
                                    class="nav-link {{ request()->is('categories*') ? 'active' : '' }}">
                                    Kategori
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item mb-2">
                    <a href="{{ route('reports.index') }}"
                        class="nav-link d-flex align-items-center hover-bg-light rounded px-3 py-2 text-white">
                        <i class="ri-bar-chart-line fs-5 me-2"></i>
                        <span>{{ __('Report') }}</span>
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="{{ route('Notifications.index') }}"
                        class="nav-link d-flex align-items-center hover-bg-light rounded px-3 py-2 text-white">
                        <i class="ri-notification-line fs-5 me-2"></i>
                        <span>{{ __('Notifications') }}</span>
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="{{ route('settings.index') }}"
                        class="nav-link d-flex align-items-center hover-bg-light rounded px-3 py-2 text-white">
                        <i class="ri-settings-3-line fs-5 me-2"></i>
                        <span>{{ __('settings') }}</span>
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                        @csrf
                        <button type="submit"
                            class="nav-link d-flex align-items-center hover-bg-light w-100 rounded border-0 bg-transparent px-3 py-2 text-start text-white">
                            <i class="ri-logout-box-r-line fs-5 me-2"></i>
                            <span>{{ __('Logout') }}</span>
                        </button>
                    </form>
                </li>
            </ul>

            <!-- Divider -->
            <hr class="sidebar-divider my-2">

            <!-- Profil Sidebar -->
            <a href="{{ route('userprofile.index') }}"
                class="btn material-shadow-none w-100 text-decoration-none px-0 text-start">
                <div class="d-flex align-items-center px-4 pt-3">
                    <!-- Foto Profil (kotak, tanpa bingkai) -->
                    <img src="{{ asset(Auth::user()->profile->picture_url) }}" alt="Foto Profil" class="avatar-img"
                        style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%;">

                    <div class="flex-grow-3 ms-3">
                        <div class="fw-semibold fs-6 mb-0 text-white">
                            {{ Auth::user()->profile->first_name ?? Auth::user()->name }}
                        </div>
                        <!-- Status Online -->
                        @if (Auth::check())
                            <span class="d-inline-block mt-1" style="font-size: 12px; color: #fff;">
                                🟢 Online
                            </span>
                        @endif
                    </div>
                </div>
            </a>
        </div>

        <div class="sidebar-background"></div>
    </div>

    <div class="vertical-overlay"></div>

    <style>
        .hover-bg-light:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        @media (max-width: 767.98px) {
            #sidebarMenu {
                display: none;
            }

            body.vertical-sidebar-enable #sidebarMenu {
                display: block;
                z-index: 1052;
            }
        }
    </style>
</div>
