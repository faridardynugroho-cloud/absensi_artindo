<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ARTINDO Dashboard')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ================= GLOBAL / SHARED ================= */

        body {
            background: #07132b;
            color: white;
            overflow-x: hidden;
            font-family: sans-serif;
        }

        hr {
            border-color: rgba(255, 255, 255, 0.1);
        }

        /* Sidebar shell shared by admin & karyawan sidebars */

        .sidebar {
            width: 260px;
            height: 100vh;
            background: #0F172A;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            position: fixed;
        }

        .logo {
            font-size: 36px;
            font-weight: bold;
            color: #2ea8ff;
            padding: 30px;
        }

        .menu-item {
            padding: 14px 20px;
            margin: 8px 15px;
            border-radius: 10px;
            color: #b8c0d6;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: 0.3s;
        }

        .menu-item:hover,
        .menu-active {
            background: rgba(46, 168, 255, 0.15);
            color: #2ea8ff;
            border-right: 3px solid #2ea8ff;
        }

        .main-content {
            margin-left: 260px;
            padding: 25px 40px;
        }

        /* Topbar shared by every authenticated page */

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .search-box {
            width: 320px;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 10px 20px;
            color: white;
        }

        .search-box::placeholder {
            color: #9aa4bf;
        }

        .btn-custom {
            background: #72c8ff;
            border: none;
            color: #07132b;
            font-weight: 600;
            border-radius: 8px;
            padding: 10px 18px;
        }

        /* Page-specific styles are pushed in by each layout via @stack('styles')

        */
    </style>
    @stack('styles')
</head>

<body>
    @include('partials.desktop_mode_guard')

    @yield('content')

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>
