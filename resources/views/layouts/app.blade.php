<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIM Sekolah')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fb;
            font-family: Arial, Helvetica, sans-serif;
        }

        .app-wrapper {
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #ffffff;
            border-right: 1px solid #e5e7eb;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
        }

        .sidebar-brand {
            height: 64px;
            display: flex;
            align-items: center;
            padding: 0 20px;
            border-bottom: 1px solid #e5e7eb;
            font-weight: bold;
            color: #0d6efd;
        }

        .sidebar-menu {
            padding: 16px;
        }

        .sidebar-menu .nav-link {
            color: #4b5563;
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 4px;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-menu .nav-link:hover {
            background-color: #f1f5f9;
            color: #0d6efd;
        }

        .sidebar-menu .nav-link.active {
            background-color: #0d6efd;
            color: #ffffff;
        }

        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .top-navbar {
            height: 64px;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .content-area {
            flex: 1;
            padding: 24px;
        }

        .footer {
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            padding: 14px 24px;
            font-size: 14px;
            color: #6b7280;
        }

        .stat-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
        }

        .table-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
        }

        .btn {
            border-radius: 10px;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
        }

        .card {
            border-radius: 16px;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
            }

            .content-area {
                padding: 16px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="app-wrapper">

    @include('layouts.sidebar')

    <div class="main-content">

        @include('layouts.navbar')

        <main class="content-area">
            @include('components.alert')

            @yield('content')
        </main>

        @include('layouts.footer')

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>