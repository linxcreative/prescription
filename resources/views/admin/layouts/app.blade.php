<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Eye Hospital')) - Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">

    @stack('styles')

    <style>
        :root {
            --primary: #2563EB;
            --primary-dark: #1D4ED8;
            --sidebar-bg: #1e293b;
            --sidebar-hover: #334155;
            --sidebar-active: #2563EB;
            --sidebar-width: 260px;
            --sidebar-collapsed: 70px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f1f5f9;
            overflow-x: hidden;
        }

        #wrapper {
            display: flex;
            min-height: 100vh;
        }

        #sidebar-wrapper {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            height: 100vh;
            transition: width 0.3s ease;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1050;
            overflow-y: scroll;
            overflow-x: hidden;
        }

        #sidebar-wrapper::-webkit-scrollbar {
            width: 8px;
        }

        #sidebar-wrapper::-webkit-scrollbar-track {
            background: transparent;
        }

        #sidebar-wrapper::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.15);
            border-radius: 4px;
        }

        #sidebar-wrapper::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.3);
        }

        #sidebar-wrapper.toggled {
            width: var(--sidebar-collapsed);
        }

        @media (min-width: 769px) {
            #sidebar-wrapper.toggled .sidebar-brand span,
            #sidebar-wrapper.toggled .menu-text,
            #sidebar-wrapper.toggled .menu-arrow,
            #sidebar-wrapper.toggled .sub-menu {
                display: none;
            }

            #sidebar-wrapper.toggled .sidebar-brand i {
                font-size: 1.5rem;
            }

            #sidebar-wrapper.toggled .nav-link {
                justify-content: center;
                padding: 0.75rem 0;
            }

            #sidebar-wrapper.toggled .nav-link i {
                font-size: 1.25rem;
                margin: 0;
            }

            #sidebar-wrapper.toggled .sidebar-divider {
                margin: 0.5rem 0;
            }
        }

        .sidebar-brand {
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #fff;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            white-space: nowrap;
        }

        .sidebar-brand:hover {
            color: #fff;
        }

        .sidebar-brand i {
            font-size: 1.75rem;
            color: var(--primary);
            flex-shrink: 0;
        }

        .sidebar-divider {
            height: 1px;
            background: rgba(255,255,255,0.05);
            margin: 0.75rem 1rem;
        }

        .sidebar-heading {
            padding: 0.5rem 1.25rem;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.4);
            font-weight: 600;
            white-space: nowrap;
        }

        #sidebar-wrapper .nav-link {
            padding: 0.65rem 1.25rem;
            color: rgba(255,255,255,0.65);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.875rem;
            font-family: inherit;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
            border-top: none;
            border-right: none;
            border-bottom: none;
            background: none;
            white-space: nowrap;
            text-decoration: none;
            cursor: pointer;
            width: 100%;
            text-align: left;
        }

        #sidebar-wrapper .nav-link:hover {
            color: #fff;
            background: var(--sidebar-hover);
        }

        #sidebar-wrapper .nav-link.active {
            color: #fff;
            background: rgba(37, 99, 235, 0.15);
            border-left-color: var(--sidebar-active);
        }

        #sidebar-wrapper .nav-link i {
            font-size: 1.1rem;
            width: 1.25rem;
            text-align: center;
            flex-shrink: 0;
        }

        #sidebar-wrapper .nav-link .menu-arrow {
            margin-left: auto;
            font-size: 0.75rem;
            transition: transform 0.3s ease;
        }

        #sidebar-wrapper .nav-link[aria-expanded="true"] .menu-arrow {
            transform: rotate(90deg);
        }

        .sub-menu {
            background: rgba(0,0,0,0.15);
            padding: 0.25rem 0;
        }

        .sub-menu .nav-link {
            padding-left: 3.25rem;
            font-size: 0.825rem;
        }

        #page-content-wrapper {
            flex: 1;
            margin-left: var(--sidebar-width);
            transition: margin-left 0.3s ease;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        #sidebar-wrapper.toggled + #page-content-wrapper {
            margin-left: var(--sidebar-collapsed);
        }

        .top-navbar {
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            padding: 0.75rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1040;
        }

        .top-navbar .navbar-brand {
            font-weight: 600;
            color: #1e293b;
        }

        .top-navbar .search-box {
            position: relative;
            width: 300px;
        }

        .top-navbar .search-box input {
            padding-left: 2.5rem;
            border-radius: 0.5rem;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-size: 0.875rem;
        }

        .top-navbar .search-box input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            background: #fff;
        }

        .top-navbar .search-box i {
            position: absolute;
            left: 0.875rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .notification-badge {
            position: absolute;
            top: 0;
            right: 0;
            transform: translate(25%, -25%);
            font-size: 0.6rem;
            padding: 0.2em 0.45em;
        }

        .card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08), 0 1px 2px rgba(0,0,0,0.06);
            transition: box-shadow 0.2s ease;
        }

        .card:hover {
            box-shadow: 0 4px 6px rgba(0,0,0,0.07), 0 2px 4px rgba(0,0,0,0.06);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid #f1f5f9;
            padding: 1rem 1.25rem;
            font-weight: 600;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            border-bottom: 2px solid #e2e8f0;
            color: #475569;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
            padding: 0.75rem 1rem;
        }

        .table tbody td {
            padding: 0.75rem 1rem;
            vertical-align: middle;
            font-size: 0.875rem;
        }

        .badge {
            padding: 0.35em 0.65em;
            font-weight: 500;
            font-size: 0.75rem;
        }

        .badge.bg-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .badge.bg-confirmed {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge.bg-completed {
            background: #d1fae5;
            color: #065f46;
        }

        .badge.bg-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn {
            border-radius: 0.5rem;
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            font-weight: 500;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .footer {
            background: #fff;
            padding: 1rem 1.5rem;
            border-top: 1px solid #e2e8f0;
            font-size: 0.8125rem;
            color: #64748b;
            margin-top: auto;
        }

        .breadcrumb-item a {
            color: var(--primary);
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            text-decoration: underline;
        }

        .page-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0;
        }

        .avatar-sm {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }

        .avatar-xs {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            object-fit: cover;
        }

        @media (max-width: 768px) {
            #sidebar-wrapper {
                width: 0;
                margin-left: -260px;
            }

            #sidebar-wrapper.toggled {
                width: var(--sidebar-width);
                margin-left: 0;
            }

            #page-content-wrapper {
                margin-left: 0;
            }

            .top-navbar .search-box {
                width: 200px;
            }
        }

        @media print {
            #sidebar-wrapper,
            .top-navbar,
            .footer,
            .btn,
            .no-print {
                display: none !important;
            }

            #page-content-wrapper {
                margin-left: 0 !important;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #ddd;
            }
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            outline: none;
        }

        .select2-container--bootstrap-5 .select2-selection {
            border-radius: 0.5rem;
            border-color: #e2e8f0;
        }

        .select2-container--bootstrap-5 .select2-selection:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .apexcharts-tooltip {
            border-radius: 0.5rem !important;
            border: none !important;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1) !important;
        }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        @include('admin.partials.sidebar')

        <div id="page-content-wrapper">
            @include('admin.partials.navbar')

            <div class="container-fluid px-4 py-3">
                @include('admin.partials.breadcrumb')
                @include('admin.partials.alerts')
                @yield('content')
            </div>

            @include('admin.partials.footer')
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script>
        $(document).ready(function () {
            const sidebar = document.getElementById('sidebar-wrapper');
            const desktopSidebar = window.matchMedia('(min-width: 769px)');

            function closeSidebarSubmenus() {
                sidebar.querySelectorAll('.sub-menu.collapse.show').forEach(function (submenu) {
                    bootstrap.Collapse.getOrCreateInstance(submenu, { toggle: false }).hide();
                });
            }

            $('#sidebarToggle').on('click', function () {
                const isCollapsing = !sidebar.classList.contains('toggled');

                if (isCollapsing && desktopSidebar.matches) {
                    closeSidebarSubmenus();
                }

                sidebar.classList.toggle('toggled');
            });

            sidebar.addEventListener('click', function (event) {
                const trigger = event.target.closest('[data-bs-toggle="collapse"][data-bs-target]');

                if (trigger && sidebar.classList.contains('toggled') && desktopSidebar.matches) {
                    sidebar.classList.remove('toggled');
                }
            }, true);

            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (element) {
                new bootstrap.Tooltip(element);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
