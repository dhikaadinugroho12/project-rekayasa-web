<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Panel')</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- DataTables CSS --}}
    <link rel="stylesheet" href="{{ asset('DataTables/datatables.min.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background-color: #f8f9fa;
            margin: 0;
        }

        .admin-sidebar {
            width: 250px;
            background-color: #343a40;
            color: #fff;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
        }

        .admin-sidebar .nav-link {
            color: #fff;
            padding: 12px 20px;
            display: block;
        }

        .admin-sidebar .nav-link:hover {
            background-color: #495057;
            color: #fff;
        }

        .admin-content {
            margin-left: 250px;
            padding: 30px;
            min-width: 0;
        }

        .admin-content .table {
            width: 100%;
            background-color: #fff;
        }

        .admin-content .table th,
        .admin-content .table td {
            vertical-align: middle;
            padding: 12px;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .admin-content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="admin-sidebar shadow">
        <h4 class="text-center fw-bold text-white pb-3 border-bottom border-secondary">
            Admin Panel
        </h4>

        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.home') }}">
                    Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.projects.index') }}">
                    Project
                </a>
            </li>
        </ul>
    </div>

    <div class="admin-content">
        <div
            class="d-flex justify-content-between align-items-center
                    pb-3 mb-4 border-bottom bg-white p-3 rounded shadow-sm">
            <h3 class="fw-bold mb-0">@yield('title', 'Dashboard')</h3>
            <span class="text-muted fw-semibold">Halo, Administrator</span>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    {{-- jQuery --}}
    <script src="{{ asset('DataTables/jquery-3.6.1.js') }}"></script>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- DataTables JS --}}
    <script src="{{ asset('DataTables/datatables.min.js') }}"></script>

    @stack('scripts')
</body>

</html>
