<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - FPL Admin Panel</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --fpl-primary: #00ff87;
            --fpl-secondary: #37003c;
            --fpl-background: #04f5ff;
        }

        .navbar-brand {
            font-weight: bold;
            color: var(--fpl-secondary) !important;
        }

        .nav-link.active {
            background-color: var(--fpl-primary) !important;
            color: var(--fpl-secondary) !important;
            border-radius: 5px;
        }

        .card-header {
            background-color: var(--fpl-secondary);
            color: white;
        }

        .btn-fpl {
            background-color: var(--fpl-primary);
            border-color: var(--fpl-primary);
            color: var(--fpl-secondary);
            font-weight: bold;
        }

        .btn-fpl:hover {
            background-color: #00cc6a;
            border-color: #00cc6a;
            color: var(--fpl-secondary);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 255, 135, 0.1);
        }

        .position-gk { background-color: #f8d7da; }
        .position-def { background-color: #d1ecf1; }
        .position-mid { background-color: #d4edda; }
        .position-fwd { background-color: #fff3cd; }

        .player-card {
            transition: transform 0.2s;
            cursor: pointer;
        }

        .player-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .sql-log {
            background-color: #f8f9fa;
            border-left: 4px solid var(--fpl-primary);
            padding: 10px;
            margin: 10px 0;
            font-family: 'Courier New', monospace;
            font-size: 12px;
        }

        .sidebar {
            background-color: var(--fpl-secondary);
            min-height: 100vh;
            position: fixed;
            top: 56px; /* Account for navbar height */
            left: 0;
            width: 16.666667%; /* col-md-2 width */
            height: calc(100vh - 56px); /* Full height minus navbar */
            overflow-y: auto;
            z-index: 1020; /* Below navbar but above content */
        }

        .sidebar .nav-link {
            color: white;
            padding: 10px 20px;
            border-radius: 0;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .sidebar .nav-link.active {
            background-color: var(--fpl-primary);
            color: var(--fpl-secondary);
        }

        /* Fixed navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            background-color: white !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Adjust main content to account for fixed navbar and sidebar */
        .main-content-wrapper {
            margin-left: 16.666667%; /* col-md-2 width */
            margin-top: 56px; /* navbar height */
            padding-top: 20px;
        }

        /* Responsive adjustments */
        @media (max-width: 767.98px) {
            .navbar {
                position: static;
                box-shadow: none;
            }
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
                min-height: auto;
                top: auto;
            }
            .main-content-wrapper {
                margin-left: 0;
                margin-top: 0;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('fpl.dashboard') }}">
                <i class="fas fa-futbol"></i> FPL Admin Panel
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('fpl.*') ? 'active' : '' }}" href="{{ route('fpl.dashboard') }}">
                            <i class="fas fa-chart-line"></i> FPL Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-database"></i> SQL Admin
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.history') }}">
                            <i class="fas fa-history"></i> Query History
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 p-0">
                <nav class="sidebar">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <h6 class="text-light p-3 mb-0 border-bottom">FPL Features</h6>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('fpl.dashboard') ? 'active' : '' }}" href="{{ route('fpl.dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('fpl.players*') ? 'active' : '' }}" href="{{ route('fpl.players') }}">
                                <i class="fas fa-users"></i> Players
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('fpl.teams*') ? 'active' : '' }}" href="{{ route('fpl.teams') }}">
                                <i class="fas fa-shield-alt"></i> Teams
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('fpl.my-team') ? 'active' : '' }}" href="{{ route('fpl.my-team') }}">
                                <i class="fas fa-futbol"></i> My Team
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('fpl.fixtures') ? 'active' : '' }}" href="{{ route('fpl.fixtures') }}">
                                <i class="fas fa-calendar"></i> Fixtures
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('fpl.matches') ? 'active' : '' }}" href="{{ route('fpl.matches') }}">
                                <i class="fas fa-history"></i> Results
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('fpl.points') ? 'active' : '' }}" href="{{ route('fpl.points') }}">
                                <i class="fas fa-trophy"></i> Points
                            </a>
                        </li>

                        <li class="nav-item">
                            <h6 class="text-light p-3 mb-0 border-bottom border-top">Database Admin</h6>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-database"></i> SQL Console
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.history') ? 'active' : '' }}" href="{{ route('admin.history') }}">
                                <i class="fas fa-history"></i> Query History
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content-wrapper">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        // Set CSRF token for AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
