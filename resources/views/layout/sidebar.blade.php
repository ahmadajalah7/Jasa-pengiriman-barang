<div class="sidebar d-flex flex-column justify-content-between px-3 py-4"
     style="background:#111827;min-height:100vh;width:100%;overflow-y:auto;">

    {{-- ===== Logo ===== --}}
    <div>
        <div class="text-center mb-3">
            <a href="{{ route(Auth::user()->role->title . '.dashboard') }}">
                <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo"
                     class="img-fluid mx-auto d-block" style="width:140px;">
            </a>
            <hr class="border-white opacity-10 mx-2">
        </div>

        {{-- ===== MENU LIST ===== --}}
        <ul class="menu list-unstyled">
            @php $role = Auth::user()->role->title; @endphp


            {{-- ================= owner ================= --}}
                @if($role === 'owner')
                    <li class="sidebar-title text-uppercase fw-bold text-light small">Menu Owner</li>

                    <li class="sidebar-item mb-2">
                        <a href="{{ route('owner.dashboard') }}"
                        class="sidebar-link d-flex align-items-center gap-2 text-light {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                            <i data-feather="home"></i><span>Dashboard Owner</span>
                        </a>
                    </li>

                    <li class="sidebar-item mb-2">
                        <a href="{{ route('owner.laporan') }}"
                        class="sidebar-link d-flex align-items-center gap-2 text-light {{ request()->routeIs('owner.laporan') ? 'active' : '' }}">
                            <i data-feather="bar-chart-2"></i><span>Laporan</span>
                        </a>
                    </li>

                    <li class="sidebar-item mb-2">
                        <a href="{{ route('owner.profile') }}"
                        class="sidebar-link d-flex align-items-center gap-2 text-light {{ request()->routeIs('owner.profile') ? 'active' : '' }}">
                            <i data-feather="user"></i><span>Profil</span>
                        </a>
                    </li>
                @endif


            {{-- ================= ADMIN ================= --}}
           @if($role === 'admin')
                <li class="sidebar-title text-uppercase fw-bold text-light small">Menu</li>

                {{-- Menu Home / Profil Perusahaan --}}

                <li class="sidebar-item mb-2">
                    <a href="{{ route('admin.dashboard') }}"
                    class="sidebar-link d-flex align-items-center gap-2 text-light {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i data-feather="home"></i><span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item has-sub mb-2">
                    <a href="#" class="sidebar-link d-flex align-items-center gap-2 text-light toggle-submenu">
                        <i data-feather="database"></i><span>Data Master</span>
                    </a>
                    <ul class="submenu ps-4 mt-1">
                        <li class="submenu-item mb-1"><a href="{{ route('kelola') }}" class="text-light d-flex gap-2"><i data-feather="grid" class="me-1"></i>Category</a></li>
                        <li class="submenu-item mb-1"><a href="{{ route('status') }}" class="text-light d-flex gap-2"><i data-feather="tag" class="me-1"></i>Status</a></li>
                        <li class="submenu-item mb-1"><a href="{{ route('user') }}" class="text-light d-flex gap-2"><i data-feather="users" class="me-1"></i>Data Users</a></li>
                        <li class="submenu-item mb-1"><a href="{{ route('tarif') }}" class="text-light d-flex gap-2"><i data-feather="dollar-sign" class="me-1"></i>Data Tarif</a></li>
                    </ul>
                    <hr>
                </li>

                <li class="sidebar-item mb-2"><a href="{{ route('barang') }}" class="sidebar-link d-flex align-items-center gap-2 text-light"><i data-feather="box"></i><span>Kelola Barang</span></a><hr></li>
                <li class="sidebar-item mb-2"><a href="{{ route('admin.transaction') }}" class="sidebar-link d-flex align-items-center gap-2 text-light"><i data-feather="shuffle"></i><span>Transaction</span></a><hr></li>
                <li class="sidebar-item mb-2"><a href="{{ route('admin.tracking') }}" class="sidebar-link d-flex align-items-center gap-2 text-light"><i data-feather="map-pin"></i><span>Tracking Driver</span></a><hr></li>
                <li class="sidebar-item mb-2"><a href="{{ route('admin.laporan.index') }}" class="sidebar-link d-flex align-items-center gap-2 text-light"><i data-feather="bar-chart-2"></i><span>Laporan</span></a><hr></li>
                <li class="sidebar-item mb-2"><a href="{{ route('admin.profile') }}" class="sidebar-link d-flex align-items-center gap-2 text-light"><i data-feather="user"></i><span>Profil</span></a><hr></li>



            {{-- ================= PELANGGAN ================= --}}
            @elseif($role === 'pelanggan')
                <li class="sidebar-title text-uppercase fw-bold text-light small">Menu</li>

                <li class="sidebar-item mb-2">
                    <a href="{{ route('landing.profil') }}" target="_blank" class="sidebar-link d-flex align-items-center gap-2 text-light">
                        <i data-feather="globe"></i>
                        <span>Home</span>
                    </a>
                    <hr>
                </li>

                <li class="sidebar-item mb-2">
                    <a href="{{ route('pelanggan.dashboard') }}"
                       class="sidebar-link d-flex align-items-center gap-2 text-light {{ request()->routeIs('pelanggan.dashboard') ? 'active' : '' }}">
                        <i data-feather="home"></i><span>Dashboard</span>
                    </a><hr>
                </li>

                <li class="sidebar-item mb-2">
                    <a href="{{ route('pelanggan.barang.index') }}"
                       class="sidebar-link d-flex align-items-center gap-2 text-light">
                        <i data-feather="box"></i><span>Barang</span>
                    </a><hr>
                </li>

                <li class="sidebar-item mb-2">
                    <a href="{{ route('pelanggan.transaction.index') }}"
                       class="sidebar-link d-flex align-items-center gap-2 text-light">
                        <i data-feather="shuffle"></i><span>Transaction</span>
                    </a><hr>
                </li>

                <li class="sidebar-item mb-2">
                    <a href="{{ route('pelanggan.tracking') }}"
                     class="sidebar-link d-flex align-items-center gap-2 text-light">
                     <i data-feather="map-pin"></i><span>Tracking Pengiriman</span></a><hr>
                </li>

                <li class="sidebar-item mb-2">
                    <a href="{{ route('pelanggan.profile') }}"
                       class="sidebar-link d-flex align-items-center gap-2 text-light">
                        <i data-feather="user"></i><span>Profil</span>
                    </a><hr>
                </li>

            {{-- ================= DRIVER ================= --}}
            @elseif($role === 'driver')
                <li class="sidebar-title text-uppercase fw-bold text-light small">Menu</li>

                <li class="sidebar-item mb-2">
                    <a href="{{ route('driver.dashboard') }}"
                       class="sidebar-link d-flex align-items-center gap-2 text-light {{ request()->routeIs('driver.dashboard') ? 'active' : '' }}">
                        <i data-feather="home"></i><span>Dashboard</span>
                    </a><hr>
                </li>

                <li class="sidebar-item mb-2">
                    <a href="{{ route('driver.barang.diproses') }}"
                       class="sidebar-link d-flex align-items-center gap-2 text-light">
                        <i data-feather="send"></i><span>Tugas Pengiriman</span>
                    </a><hr>
                </li>                                                  

                <li class="sidebar-item mb-2">
                    <a href="{{ route('driver.riwayat') }}"
                       class="sidebar-link d-flex align-items-center gap-2 text-light">
                        <i data-feather="clock"></i><span>Riwayat Transaksi</span>
                    </a><hr>
                </li>

                <li class="sidebar-item mb-2">
                    <a href="{{ route('driver.profile') }}"
                       class="sidebar-link d-flex align-items-center gap-2 text-light">
                        <i data-feather="user"></i><span>Profil</span>
                    </a><hr>
                </li>
            @endif
        </ul>
    </div>

    {{-- ===== Logout Button ===== --}}
    <div class="px-2">
        <a href="#" class="sidebar-link text-white d-flex align-items-center gap-2"
        onclick="event.preventDefault();document.getElementById('logout-form').submit();">
            <i data-feather="log-out"></i><span>Logout</span>
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>
</div>

{{-- ===== Sidebar Style & JS ===== --}}
<style>
    .sidebar-link {
        padding: 0.65rem 1rem;
        border-radius: 0.5rem;
        font-weight: 500;
        font-size: 18px;
        transition: all 0.3s ease;
    }

    .sidebar-link:hover {
        background-color: #2563eb;
        color: #fff !important;
        transform: translateX(4px);
    }

    .sidebar-link.active {
        background-color: #1d4ed8;
        color: #fff !important;
    }

    .submenu a {
        font-size: 16px;
        border-radius: 0.375rem;
    }

    .submenu a:hover {
        background-color: rgba(255,255,255,0.1);
        padding-left: 1.5rem;
    }

    .sidebar-title {
        font-size: 14px;
        opacity: 0.8;
        margin-bottom: 0.75rem;
        margin-left: 0.25rem;
    }

    .sidebar hr {
        border-top: 1px solid rgba(255,255,255,0.1);
        margin: 0.5rem 0;
    }

    .sidebar-item.has-sub ul.submenu {
        display: none;
    }

    .sidebar-item.has-sub.open ul.submenu {
        display: block;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".toggle-submenu").forEach(function (el) {
            el.addEventListener("click", function (e) {
                e.preventDefault();
                const parent = this.closest(".has-sub");
                parent.classList.toggle("open");

                document.querySelectorAll(".sidebar-item.has-sub").forEach(item => {
                    if (item !== parent) item.classList.remove("open");
                });
            });
        });

        feather.replace(); // Feather icons
    });
</script>
