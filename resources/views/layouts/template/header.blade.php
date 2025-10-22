    <header id="page-topbar">
        <div class="layout-width">
            <div class="navbar-header">
                <div class="d-flex">
                    <!-- LOGO -->
                    <div class="navbar-brand-box horizontal-logo">
                        <a href="index.html" class="logo logo-dark">
                            <span class="logo-sm">
                                <img src="{{ asset('assets/images/navix1.png') }}" alt="" height="22" />
                            </span>
                            <span class="logo-lg">
                                <img src="{{ asset('assets/images/navix1.png') }}" alt="" height="17" />
                            </span>
                        </a>

                        <a href="index.html" class="logo logo-light">
                            <span class="logo-sm">
                                <img src="{{ asset('assets/images/navix1.png') }}" alt="" height="22" />
                            </span>
                            <span class="logo-lg">
                                <img src="{{ asset('assets/images/navix1.png') }}" alt="" height="17" />
                            </span>
                        </a>
                    </div>

                    <button type="button"
                        class="btn btn-sm fs-16 header-item vertical-menu-btn topnav-hamburger material-shadow-none px-3"
                        id="topnav-hamburger-icon">
                        <span class="hamburger-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                    </button>

                    <!-- App Search-->
                    <form class="app-search d-none d-md-block">
                        <div class="position-relative">
                            <input type="text" class="form-control" placeholder="Search..." autocomplete="off"
                                id="search-options" value="" />
                            <span class="mdi mdi-magnify search-widget-icon"></span>
                            <span class="mdi mdi-close-circle search-widget-icon search-widget-icon-close d-none"
                                id="search-close-options"></span>
                        </div>
                        <div class="dropdown-menu dropdown-menu-lg" id="search-dropdown">
                            <div data-simplebar style="max-height: 320px">
                                <!-- item-->
                                <div class="dropdown-header">
                                    <h6 class="text-overflow text-muted text-uppercase mb-0">
                                        Recent Searches
                                    </h6>
                                </div>

                                <div class="dropdown-item text-wrap bg-transparent">
                                    <a href="index.html" class="btn btn-soft-secondary btn-sm rounded-pill">how to setup
                                        <i class="mdi mdi-magnify ms-1"></i></a>
                                    <a href="index.html" class="btn btn-soft-secondary btn-sm rounded-pill">buttons <i
                                            class="mdi mdi-magnify ms-1"></i></a>
                                </div>
                                <!-- item-->
                                <div class="dropdown-header mt-2">
                                    <h6 class="text-overflow text-muted text-uppercase mb-1">
                                        Pages
                                    </h6>
                                </div>

                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item notify-item">
                                    <i class="ri-bubble-chart-line fs-18 text-muted me-2 align-middle"></i>
                                    <span>Analytics Dashboard</span>
                                </a>

                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item notify-item">
                                    <i class="ri-lifebuoy-line fs-18 text-muted me-2 align-middle"></i>
                                    <span>Help Center</span>
                                </a>

                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item notify-item">
                                    <i class="ri-user-settings-line fs-18 text-muted me-2 align-middle"></i>
                                    <span>My account settings</span>
                                </a>

                                <!-- item-->
                                <div class="dropdown-header mt-2">
                                    <h6 class="text-overflow text-muted text-uppercase mb-2">
                                        Members
                                    </h6>
                                </div>

                                <div class="notification-list">
                                    <!-- item -->
                                    <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                        <div class="d-flex">
                                            <img src="{{ asset('assets/images/users/avatar-2.jpg') }}"
                                                class="rounded-circle avatar-xs me-3" alt="user-pic" />
                                            <div class="flex-grow-1">
                                                <h6 class="m-0">Angela Bernier</h6>
                                                <span class="fs-11 text-muted mb-0">Manager</span>
                                            </div>
                                        </div>
                                    </a>
                                    <!-- item -->
                                    <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                        <div class="d-flex">
                                            <img src="{{ asset('assets/images/users/avatar-3.jpg') }}"
                                                class="rounded-circle avatar-xs me-3" alt="user-pic" />
                                            <div class="flex-grow-1">
                                                <h6 class="m-0">David Grasso</h6>
                                                <span class="fs-11 text-muted mb-0">Web Designer</span>
                                            </div>
                                        </div>
                                    </a>
                                    <!-- item -->
                                    <a href="javascript:void(0);" class="dropdown-item notify-item py-2">
                                        <div class="d-flex">
                                            <img src="{{ asset('assets/images/users/avatar-5.jpg') }}"
                                                class="rounded-circle avatar-xs me-3" alt="user-pic" />
                                            <div class="flex-grow-1">
                                                <h6 class="m-0">Mike Bunch</h6>
                                                <span class="fs-11 text-muted mb-0">React Developer</span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>

                            <div class="pb-1 pt-3 text-center">
                                <a href="pages-search-results.html" class="btn btn-primary btn-sm">View All Results <i
                                        class="ri-arrow-right-line ms-1"></i></a>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="d-flex align-items-center">
                    <div class="dropdown d-md-none topbar-head-dropdown header-item">
                        <button type="button"
                            class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
                            id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                            <i class="bx bx-search fs-22"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                            aria-labelledby="page-header-search-dropdown">
                            <form class="p-3">
                                <div class="form-group m-0">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Search ..."
                                            aria-label="Recipient's username" />
                                        <button class="btn btn-primary" type="submit">
                                            <i class="mdi mdi-magnify"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="dropdown topbar-head-dropdown header-item ms-1">
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0">
                            <div class="border-top-0 border-start-0 border-end-0 border border-dashed p-3">
                            </div>
                        </div>
                        <div class="dropdown topbar-head-dropdown header-item ms-1">
                            <div class="dropdown-menu dropdown-menu-xl dropdown-menu-end dropdown-menu-cart p-0"
                                aria-labelledby="page-header-cart-dropdown">
                                <div class="border-top-0 border-start-0 border-end-0 border border-dashed p-3">
                                    <div class="d-flex align-items-center">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- tombol fullscreen --}}
                    <div class="header-item d-none d-sm-flex ms-1">
                        <button type="button"
                            class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
                            data-toggle="fullscreen">
                            <i class="bx bx-fullscreen fs-22"></i>
                        </button>
                    </div>
                    {{-- tombol darkmode --}}
                    <div class="header-item d-none d-sm-flex ms-1">
                        <button type="button"
                            class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle light-dark-mode">
                            <i class="bx bx-moon fs-22"></i>
                        </button>
                    </div>
                    {{-- tombol bahasa --}}
                    <div class="dropdown topbar-head-dropdown header-item ms-1">
                        <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            {{-- Menampilkan bendera sesuai bahasa yang aktif --}}
                            @switch(Session::get('locale'))
                                @case('id')
                                    <img src="{{ asset('assets/images/flags/id.svg') }}" alt="Header Language" height="20"
                                        class="rounded">
                                @break

                                @case('jv')
                                    {{-- Ganti dengan gambar bendera Jawa jika ada --}}
                                    <span class="fs-16">JV</span>
                                @break

                                @case('de')
                                    <img src="{{ asset('assets/images/flags/de.svg') }}" alt="Header Language" height="20"
                                        class="rounded">
                                @break

                                @case('pt')
                                    <img src="{{ asset('assets/images/flags/pt.svg') }}" alt="Header Language" height="20"
                                        class="rounded">
                                @break

                                @case('es')
                                    <img src="{{ asset('assets/images/flags/es.svg') }}" alt="Header Language"
                                        height="20" class="rounded">
                                @break

                                @default
                                    <img src="{{ asset('assets/images/flags/us.svg') }}" alt="Header Language"
                                        height="20" class="rounded">
                            @endswitch
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a href="{{ route('language.switch', 'en') }}"
                                class="dropdown-item notify-item language py-2" data-lang="en" title="English">
                                <img src="{{ asset('assets/images/flags/us.svg') }}" alt="user-image"
                                    class="me-2 rounded" height="18">
                                <span class="align-middle">English</span>
                            </a>

                            <a href="{{ route('language.switch', 'id') }}" class="dropdown-item notify-item language"
                                data-lang="id" title="Indonesia">
                                <img src="{{ asset('assets/images/flags/id.svg') }}" alt="user-image"
                                    class="me-2 rounded" height="18">
                                <span class="align-middle">Indonesia</span>
                            </a>

                            <a href="{{ route('language.switch', 'jv') }}" class="dropdown-item notify-item language"
                                data-lang="jv" title="Jawa">
                                {{-- Ganti dengan gambar bendera Jawa jika ada --}}
                                <span class="me-2 rounded"
                                    style="width: 18px; display: inline-block; text-align: center;">JV</span>
                                <span class="align-middle">Jawa</span>
                            </a>

                            <a href="{{ route('language.switch', 'de') }}" class="dropdown-item notify-item language"
                                data-lang="de" title="German">
                                <img src="{{ asset('assets/images/flags/de.svg') }}" alt="user-image"
                                    class="me-2 rounded" height="18">
                                <span class="align-middle">German</span>
                            </a>

                            <a href="{{ route('language.switch', 'pt') }}" class="dropdown-item notify-item language"
                                data-lang="pt" title="Portuguese">
                                <img src="{{ asset('assets/images/flags/pt.svg') }}" alt="user-image"
                                    class="me-2 rounded" height="18">
                                <span class="align-middle">Portuguese</span>
                            </a>

                            <a href="{{ route('language.switch', 'es') }}" class="dropdown-item notify-item language"
                                data-lang="es" title="Spanish">
                                <img src="{{ asset('assets/images/flags/es.svg') }}" alt="user-image"
                                    class="me-2 rounded" height="18">
                                <span class="align-middle">Spanish</span>
                            </a>
                        </div>
                    </div>

                    <div class="dropdown topbar-head-dropdown header-item ms-1" id="notificationDropdown">
                        <button type="button"
                            class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
                            id="page-header-notifications-dropdown" data-bs-toggle="dropdown"
                            data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-bell fs-22"></i>
                            @if (isset($unreadNotifications) && $unreadNotifications->count() > 0)
                                <span
                                    class="position-absolute topbar-badge fs-10 translate-middle badge rounded-pill bg-danger">
                                    {{ $unreadNotifications->count() }}<span class="visually-hidden">unread
                                        messages</span>
                                </span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                            aria-labelledby="page-header-notifications-dropdown">
                            <div class="dropdown-head bg-primary bg-pattern rounded-top">
                                <div class="p-3">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="fs-16 fw-semibold m-0 text-white">
                                                Notifications
                                            </h6>
                                        </div>
                                        @if (isset($unreadNotifications) && $unreadNotifications->count() > 0)
                                            <div class="dropdown-tabs col-auto">
                                                <span class="badge bg-light text-body fs-13">
                                                    {{ $unreadNotifications->count() }} New
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="px-2 pt-2">
                                    <ul class="nav nav-tabs dropdown-tabs nav-tabs-custom" data-dropdown-tabs="true"
                                        id="notificationItemsTab" role="tablist">
                                        <li class="nav-item waves-effect waves-light">
                                            <a class="nav-link active" data-bs-toggle="tab" href="#all-noti-tab"
                                                role="tab" aria-selected="true">
                                                All (@if (isset($unreadNotifications))
                                                    {{ $unreadNotifications->count() }}
                                                @else
                                                    0
                                                @endif)
                                            </a>
                                        </li>
                                        <li class="nav-item waves-effect waves-light">
                                            <a class="nav-link" data-bs-toggle="tab" href="#alerts-tab"
                                                role="tab" aria-selected="false">
                                                Alerts
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="tab-content position-relative" id="notificationItemsTabContent">
                                <div class="tab-pane fade show active py-2 ps-2" id="all-noti-tab" role="tabpanel">
                                    {{-- Cari <div data-simplebar ...> dan ganti isinya dengan kode ini --}}
                                    <div data-simplebar style="max-height: 300px" class="pe-2">

                                        @forelse ($unreadNotifications as $notification)
                                            <div
                                                class="text-reset notification-item d-block dropdown-item position-relative">
                                                <div class="d-flex">
                                                    <div class="avatar-xs me-3">
                                                        <span
                                                            class="avatar-title bg-warning-subtle text-warning rounded-circle fs-16">
                                                            <i class="bx bx-error"></i> {{-- Icon peringatan --}}
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <a href="#" class="stretched-link">
                                                            {{-- Mengambil judul dari data notifikasi --}}
                                                            <h6 class="fs-14 fw-semibold mb-1 mt-0">
                                                                {{ $notification->data['device_name'] ?? 'Peringatan' }}
                                                            </h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            {{-- Mengambil pesan dari data notifikasi --}}
                                                            <p class="mb-1">
                                                                {{ $notification->data['message'] ?? 'Anda memiliki notifikasi baru.' }}
                                                            </p>
                                                        </div>
                                                        <p class="fs-11 fw-medium text-uppercase text-muted mb-0">
                                                            {{-- Menampilkan waktu notifikasi --}}
                                                            <span><i class="mdi mdi-clock-outline"></i>
                                                                {{ $notification->created_at->diffForHumans() }}</span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            {{-- Ini akan tampil jika tidak ada notifikasi --}}
                                            <div class="py-5 text-center">
                                                <div class="avatar-lg mx-auto mb-4">
                                                    <div
                                                        class="avatar-title bg-light-subtle text-primary fs-24 rounded-circle">
                                                        <i class="bx bx-bell-off"></i>
                                                    </div>
                                                </div>
                                                <h6 class="fs-18 fw-semibold">Tidak ada notifikasi baru</h6>
                                            </div>
                                        @endforelse

                                        {{-- Biarkan Tombol "View All" ini tetap ada untuk langkah selanjutnya --}}
                                        <div class="my-3 text-center">
                                            <a href="#" class="btn btn-soft-success waves-effect waves-light">
                                                Lihat Semua Notifikasi <i class="ri-arrow-right-line align-middle"></i>
                                            </a>
                                        </div>

                                    </div>
                                </div>
                                <div class="tab-pane fade p-4" id="alerts-tab" role="tabpanel"
                                    aria-labelledby="alerts-tab"></div>

                                <div class="notification-actions" id="notification-actions">
                                    <div class="d-flex text-muted justify-content-center">
                                        Select
                                        <div id="select-content" class="text-body fw-semibold px-1">
                                            0
                                        </div>
                                        Result
                                        <button type="button" class="btn btn-link link-danger ms-3 p-0"
                                            data-bs-toggle="modal" data-bs-target="#removeNotificationModal">
                                            Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
