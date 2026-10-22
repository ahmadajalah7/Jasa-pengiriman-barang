
<div class="sidebar-inner d-flex flex-column justify-content-between px-3 py-4">

    {{-- LOGO --}}
    <div>
        <div class="text-center mb-3">
            <a href="{{ route(Auth::user()->role->title . '.dashboard') }}">
                <img
                    src="{{ asset('assets/images/logo/logo.png') }}"
                    alt="Logo"
                    class="img-fluid mx-auto d-block"
                    style="width:140px; max-width:100%;"
                >
            </a>
            <hr class="sidebar-divider">
        </div>

        @php
            $role = Auth::user()->role->title;
        @endphp

        <ul class="menu list-unstyled">

            {{-- OWNER --}}
            @if($role === 'owner')
                <li class="sidebar-title">MENU OWNER</li>

                <li class="sidebar-item">
                    <a href="{{ route('owner.dashboard') }}"
                       class="sidebar-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                        <i data-feather="home"></i>
                        <span>Dashboard Owner</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('owner.laporan') }}"
                       class="sidebar-link {{ request()->routeIs('owner.laporan') ? 'active' : '' }}">
                        <i data-feather="bar-chart-2"></i>
                        <span>Laporan</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('owner.profile') }}"
                       class="sidebar-link {{ request()->routeIs('owner.profile') ? 'active' : '' }}">
                        <i data-feather="user"></i>
                        <span>Profil</span>
                    </a>
                </li>

            {{-- ADMIN --}}
            @elseif($role === 'admin')
                <li class="sidebar-title">MENU ADMIN</li>

                <li class="sidebar-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i data-feather="home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item has-sub">
                    <a href="#" class="sidebar-link toggle-submenu">
                        <i data-feather="database"></i>
                        <span>Data Master</span>
                        <i data-feather="chevron-down" class="submenu-arrow"></i>
                    </a>

                    <ul class="submenu list-unstyled">
                        <li>
                            <a href="{{ route('kelola') }}">
                                <i data-feather="grid"></i>
                                <span>Category</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('status') }}">
                                <i data-feather="tag"></i>
                                <span>Status</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('user') }}">
                                <i data-feather="users"></i>
                                <span>Data Users</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('tarif') }}">
                                <i data-feather="dollar-sign"></i>
                                <span>Data Tarif</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('barang') }}" class="sidebar-link">
                        <i data-feather="box"></i>
                        <span>Kelola Barang</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('admin.transaction') }}" class="sidebar-link">
                        <i data-feather="shuffle"></i>
                        <span>Transaction</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('admin.tracking') }}" class="sidebar-link">
                        <i data-feather="map-pin"></i>
                        <span>Tracking Driver</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('admin.laporan.index') }}" class="sidebar-link">
                        <i data-feather="bar-chart-2"></i>
                        <span>Laporan</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('admin.profile') }}" class="sidebar-link">
                        <i data-feather="user"></i>
                        <span>Profil</span>
                    </a>
                </li>

            {{-- PELANGGAN --}}
            @elseif($role === 'pelanggan')
                <li class="sidebar-title">MENU PELANGGAN</li>

                <li class="sidebar-item">
                    <a href="{{ route('landing.profil') }}"
                       target="_blank"
                       class="sidebar-link">
                        <i data-feather="globe"></i>
                        <span>Home</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('pelanggan.dashboard') }}"
                       class="sidebar-link {{ request()->routeIs('pelanggan.dashboard') ? 'active' : '' }}">
                        <i data-feather="home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('pelanggan.barang.index') }}" class="sidebar-link">
                        <i data-feather="box"></i>
                        <span>Barang</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('pelanggan.transaction.index') }}" class="sidebar-link">
                        <i data-feather="shuffle"></i>
                        <span>Transaction</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('pelanggan.tracking') }}" class="sidebar-link">
                        <i data-feather="map-pin"></i>
                        <span>Tracking Pengiriman</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('pelanggan.profile') }}" class="sidebar-link">
                        <i data-feather="user"></i>
                        <span>Profil</span>
                    </a>
                </li>

            {{-- DRIVER --}}
            @elseif($role === 'driver')
                <li class="sidebar-title">MENU DRIVER</li>

                <li class="sidebar-item">
                    <a href="{{ route('driver.dashboard') }}"
                       class="sidebar-link {{ request()->routeIs('driver.dashboard') ? 'active' : '' }}">
                        <i data-feather="home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('driver.barang.diproses') }}" class="sidebar-link">
                        <i data-feather="send"></i>
                        <span>Tugas Pengiriman</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('driver.riwayat') }}" class="sidebar-link">
                        <i data-feather="clock"></i>
                        <span>Riwayat Transaksi</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('driver.profile') }}" class="sidebar-link">
                        <i data-feather="user"></i>
                        <span>Profil</span>
                    </a>
                </li>
            @endif

        </ul>
    </div>

    {{-- LOGOUT --}}
    <div class="sidebar-logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-link logout-button">
                <i data-feather="log-out"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>

</div>

<style>
    .sidebar-inner {
        width: 100%;
        min-height: 100%;
        box-sizing: border-box;
        background: #111827;
        color: #fff;
    }

    .sidebar-inner .menu {
        width: 100%;
        margin: 0;
        padding: 0;
    }

    .sidebar-inner .sidebar-title {
        color: #9ca3af;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1px;
        margin: 12px 0;
        padding: 0 10px;
    }

    .sidebar-inner .sidebar-item {
        margin-bottom: 6px;
        list-style: none;
    }

    .sidebar-inner .sidebar-link {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        box-sizing: border-box;
        padding: 12px;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #f9fafb !important;
        text-decoration: none;
        font-family: inherit;
        font-size: 15px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .sidebar-inner .sidebar-link span {
        flex: 1;
    }

    .sidebar-inner .sidebar-link svg {
        width: 19px;
        height: 19px;
        flex-shrink: 0;
    }

    .sidebar-inner .sidebar-link:hover,
    .sidebar-inner .sidebar-link.active {
        background-color: #1d4ed8;
        color: #fff !important;
    }

    .sidebar-inner .sidebar-divider {
        border-color: rgba(255, 255, 255, 0.25);
        margin: 16px 0;
    }

    .sidebar-inner .submenu {
        display: none;
        padding: 5px 0 5px 18px;
        margin: 0;
    }

    .sidebar-inner .has-sub.open .submenu {
        display: block;
    }

    .sidebar-inner .submenu a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        border-radius: 6px;
        color: #e5e7eb !important;
        font-size: 14px;
        text-decoration: none;
    }

    .sidebar-inner .submenu a:hover {
        background: rgba(255, 255, 255, 0.12);
    }

    .sidebar-inner .submenu-arrow {
        width: 15px !important;
        height: 15px !important;
    }

    .sidebar-inner .sidebar-logout {
        margin-top: 24px;
        padding-top: 12px;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
    }

    .sidebar-inner .sidebar-logout form {
        width: 100%;
    }

    .sidebar-inner .logout-button {
        font: inherit;
    }

    @media (max-width: 768px) {
        .sidebar-inner {
            min-height: 100%;
            padding-bottom: 24px;
        }

        .sidebar-inner .sidebar-link {
            padding: 13px 12px;
            font-size: 15px;
        }
    }
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".sidebar-inner .toggle-submenu")
        .forEach(function (link) {
            link.addEventListener("click", function (event) {
                event.preventDefault();

                var parent = this.closest(".has-sub");

                if (!parent) {
                    return;
                }

                document.querySelectorAll(".sidebar-inner .has-sub")
                    .forEach(function (item) {
                        if (item !== parent) {
                            item.classList.remove("open");
                        }
                    });

                parent.classList.toggle("open");
            });
        });

    if (typeof feather !== "undefined") {
        feather.replace();
    }
});
</script>
