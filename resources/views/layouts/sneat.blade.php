<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-assets-path="{{ asset('sneat') }}/">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=5.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'OrgShirt')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

    {{-- Bootstrap 5 fallback + Boxicons/Sneat verified assets --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('sneat/vendor/fonts/iconify/iconify.css') }}" />
    <link rel="stylesheet" href="{{ asset('sneat/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('sneat/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <style>
        body {
            background-color: #f5f5f9;
            font-family: 'Public Sans', system-ui, -apple-system, sans-serif;
        }
        .sneat-card {
            border: 0;
            border-radius: 0.5rem;
            box-shadow: 0 2px 6px 0 rgba(67, 89, 113, 0.12);
            background-color: #ffffff;
        }
        .stat-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 0.375rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        .receipt-thumb {
            width: 56px;
            height: 56px;
            object-fit: cover;
            border-radius: 0.375rem;
            border: 1px solid #dbe3ec;
            cursor: pointer;
        }
        .layout-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }
        .layout-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }
        .layout-menu {
            width: 260px;
            min-width: 260px;
            background: #ffffff;
            box-shadow: 0 0.125rem 0.375rem rgba(161, 172, 184, 0.3);
            z-index: 1030;
        }
        .layout-page {
            flex: 1 1 auto;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .app-brand {
            display: flex;
            align-items: center;
            padding: 1.15rem 1.25rem;
            border-bottom: 1px solid #eceef1;
        }
        .menu-inner {
            list-style: none;
            margin: 0;
            padding: 0.75rem;
        }
        .menu-item {
            margin-bottom: 0.2rem;
        }
        .menu-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.6rem 0.85rem;
            border-radius: 0.375rem;
            color: #566a7f;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
        }
        .menu-link:hover,
        .menu-item.active > .menu-link {
            background-color: rgba(105, 108, 255, 0.12);
            color: #696cff;
        }
        .menu-header {
            padding: 0.9rem 0.85rem 0.35rem;
            color: #a1acb8;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .bg-label-primary { background-color: rgba(105, 108, 255, 0.16) !important; color: #696cff !important; }
        .bg-label-success { background-color: rgba(113, 221, 55, 0.16) !important; color: #56a820 !important; }
        .bg-label-warning { background-color: rgba(255, 171, 0, 0.16) !important; color: #c48400 !important; }
        .bg-label-info    { background-color: rgba(3, 195, 236, 0.16) !important; color: #028fb0 !important; }
        .bg-label-secondary { background-color: rgba(133, 146, 163, 0.16) !important; color: #5f6e82 !important; }
        .btn-primary {
            background-color: #696cff;
            border-color: #696cff;
        }
        .btn-primary:hover {
            background-color: #5f61e6;
            border-color: #5f61e6;
        }
        .text-primary { color: #696cff !important; }
        @media (max-width: 1199.98px) {
            .layout-menu {
                position: fixed;
                top: 0;
                bottom: 0;
                left: -260px;
                transition: left 0.2s ease;
            }
            .layout-menu.show {
                left: 0;
            }
        }
        @media print {
            .layout-menu,
            .layout-navbar,
            .content-footer,
            .no-print,
            .modal {
                display: none !important;
            }
            .layout-page,
            .content-wrapper,
            .container-xxl {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            .sneat-card {
                box-shadow: none !important;
                border: 1px solid #e2e8f0 !important;
            }
        }
    </style>
    @stack('styles')

    <script src="{{ asset('sneat/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('sneat/js/config.js') }}"></script>
</head>
<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            @if (!empty($hideSidebar))
                <div class="container-xxl flex-grow-1 py-4">
                    @yield('content')
                </div>
            @else
                <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                    <div class="app-brand">
                        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center text-decoration-none">
                            <i class="bx bx-store text-primary fs-3"></i>
                            <span class="fw-bolder fs-5 ms-2 text-dark">OrgShirt Admin</span>
                        </a>
                        <button type="button" class="btn btn-sm btn-link text-muted ms-auto d-xl-none p-0" onclick="document.getElementById('layout-menu').classList.remove('show')" aria-label="Close Menu">
                            <i class="bx bx-chevron-left fs-4"></i>
                        </button>
                    </div>
                    <ul class="menu-inner">
                        @yield('sidebar')
                    </ul>
                </aside>

                <div class="layout-page">
                    <nav class="layout-navbar navbar navbar-expand-xl bg-white border-bottom px-3 px-xl-4 py-2 no-print" id="layout-navbar">
                        <div class="d-flex align-items-center justify-content-between w-100">
                            @yield('topbar')
                        </div>
                    </nav>

                    <div class="content-wrapper flex-grow-1">
                        <div class="container-xxl flex-grow-1 py-4">
                            @yield('content')
                        </div>
                        <footer class="content-footer bg-white border-top py-3 px-4">
                            <div class="container-xxl d-flex flex-wrap justify-content-between align-items-center small text-muted">
                                <div>OrgShirt &middot; UI based on Sneat (ThemeSelection, MIT License)</div>
                                <div>Campus Organization Apparel System</div>
                            </div>
                        </footer>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script src="{{ asset('sneat/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('sneat/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('sneat/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('sneat/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('sneat/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('sneat/js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>