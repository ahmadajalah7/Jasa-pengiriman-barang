
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - PT Albantany Trans Logistik</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo/logo.png') }}">

    <!-- Fonts & CSS -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/simple-datatables/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon">

    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            height: auto;
            font-family: 'Nunito', sans-serif;
            background-color: #f3f4f6;
            overflow-x: hidden;
            overflow-y: auto;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
            height: auto;
            overflow: visible;
        }

        .sidebar {
            flex-shrink: 0;
            width: 260px;
            background-color: #111827;
            overflow-y: auto;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            min-height: 100vh;
            overflow: visible;
            padding: 1.5rem;
            background-color: #f9fafb;
        }

        /* Tombol menu HP */
        .mobile-menu-btn {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 1rem;
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            background-color: #1A4AA8;
            color: #fff;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .mobile-menu-btn i {
            font-size: 20px;
        }

        /* Lapisan gelap di belakang sidebar */
        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 768px) {
            .wrapper {
                display: block;
                min-height: 100vh;
            }

            .main-content {
                width: 100%;
                min-height: 100vh;
                padding: 1rem;
                box-sizing: border-box;
            }

            .mobile-menu-btn {
                display: inline-flex;
            }

            .sidebar {
                display: block;
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                z-index: 1051;
                width: 260px;
                max-width: 85vw;
                height: 100%;
                height: 100dvh;
                overflow-y: auto;
                transform: translateX(-100%);
                transition: transform 0.25s ease;
                visibility: hidden;
            }

            .sidebar.active {
                transform: translateX(0);
                visibility: visible;
            }

            .sidebar-overlay.active {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 1050;
                background: rgba(0, 0, 0, 0.5);
            }

            body.sidebar-open {
                overflow: hidden;
            }
        }
    </style>
</head>

<body>
    @auth
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
    @endauth

    <div class="wrapper">
        @auth
            <div class="sidebar" id="mobileSidebar">
                @include('layout.sidebar')
            </div>
        @endauth

        <div class="main-content">

            @auth
                <button
                    type="button"
                    class="mobile-menu-btn"
                    id="sidebarToggle"
                    aria-label="Buka menu navigasi"
                    aria-controls="mobileSidebar"
                    aria-expanded="false"
                >
                    <i class="bi bi-list"></i>
                    <span>Menu Navigasi</span>
                </button>
            @endauth

            @yield('content')
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/simple-datatables/simple-datatables.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (typeof feather !== "undefined") {
                feather.replace();
            }

            const sidebar = document.getElementById("mobileSidebar");
            const toggle = document.getElementById("sidebarToggle");
            const overlay = document.getElementById("sidebarOverlay");

            if (!sidebar || !toggle || !overlay) {
                return;
            }

            function openSidebar() {
                sidebar.classList.add("active");
                overlay.classList.add("active");
                document.body.classList.add("sidebar-open");
                toggle.setAttribute("aria-expanded", "true");
            }

            function closeSidebar() {
                sidebar.classList.remove("active");
                overlay.classList.remove("active");
                document.body.classList.remove("sidebar-open");
                toggle.setAttribute("aria-expanded", "false");
            }

            toggle.addEventListener("click", function () {
                if (sidebar.classList.contains("active")) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });

            overlay.addEventListener("click", closeSidebar);

            sidebar.querySelectorAll("a").forEach(function (link) {
                link.addEventListener("click", function () {
                    if (window.innerWidth <= 768) {
                        closeSidebar();
                    }
                });
            });

            document.addEventListener("keydown", function (event) {
                if (event.key === "Escape") {
                    closeSidebar();
                }
            });

            window.addEventListener("resize", function () {
                if (window.innerWidth > 768) {
                    closeSidebar();
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
