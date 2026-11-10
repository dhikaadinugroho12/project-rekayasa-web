<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS ADMIN -->
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .admin-sidebar {
            width: 250px;
            min-width: 250px;
            background-color: #343a40;
            color: white;
            padding: 25px 20px;
            min-height: 100vh;
        }

        .sidebar-title {
            text-align: center;
            font-size: 23px;
            font-weight: bold;
            padding-bottom: 25px;
            margin-bottom: 25px;
            border-bottom: 1px solid #555;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-menu a {
            display: block;
            padding: 12px 15px;
            color: #ddd;
            text-decoration: none;
            border-radius: 6px;
            font-size: 16px;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background-color: #495057;
            color: white;
        }

        .logout-form {
            margin-top: 8px;
        }

        .logout-button {
            width: 100%;
            padding: 12px 15px;
            text-align: left;
            color: #f8d7da;
            background: none;
            border: none;
            border-radius: 6px;
            font-size: 16px;
        }

        .logout-button:hover {
            background-color: #842029;
            color: white;
        }

        /* CONTENT */
        .admin-content {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .admin-header {
            background-color: white;
            padding: 18px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-header h5 {
            margin: 0;
            font-weight: 600;
        }

        .admin-header span {
            color: #555;
        }

        /* RESPONSIVE ADMIN */
        @media (max-width: 768px) {
            .admin-wrapper {
                flex-direction: column;
            }

            .admin-sidebar {
                width: 100%;
                min-width: 100%;
                min-height: auto;
            }

            .admin-content {
                padding: 15px;
            }
        }
    </style>

    <!-- CSS DARI HALAMAN -->
    @stack('styles')

</head>

<body>

    <div class="admin-wrapper">

        <!-- SIDEBAR -->
        <aside class="admin-sidebar">

            <div class="sidebar-title">
                ADMIN PANEL
            </div>

            <nav class="sidebar-menu">

                <a href="{{ route('admin.home') }}" class="{{ request()->routeIs('admin.home') ? 'active' : '' }}">
                    Dashboard
                </a>

                <a href="{{ route('admin.projects.index') }}"
                    class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                    Project
                </a>

                <!-- LOGOUT -->
                <form action="{{ route('actionLogout') }}" method="POST" class="logout-form">
                    @csrf

                    <button type="submit" class="logout-button">
                        Logout
                    </button>
                </form>

            </nav>

        </aside>

        <!-- KONTEN UTAMA -->
        <main class="admin-content">

            <div class="admin-header">
                <h5>@yield('title', 'Dashboard')</h5>

                <span>
                    Halo, {{ Auth::user()->name }}
                </span>
            </div>

            @yield('content')

        </main>

    </div>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
