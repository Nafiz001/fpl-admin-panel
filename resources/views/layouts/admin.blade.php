<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Prism.js for SQL syntax highlighting -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism.min.css" rel="stylesheet">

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

        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: fixed;
            top: 56px; /* Account for navbar height */
            left: 0;
            width: 16.666667%; /* col-md-3 width, but using col-lg-2 which is 16.67% */
            height: calc(100vh - 56px); /* Full height minus navbar */
            overflow-y: auto;
            z-index: 1020; /* Consistent z-index */
        }
        .main-content {
            min-height: 100vh;
            background-color: #f8f9fa;
            margin-left: 56px; /* col-md-3 width */
            margin-top: 56px; /* navbar height */
            padding: 20px;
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
            .main-content {
                margin-left: 0;
                margin-top: 0;
            }
        }
        .sql-display {
            background-color: #2d3748;
            color: #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            margin: 10px 0;
            font-family: 'Courier New', monospace;
            border-left: 4px solid #4299e1;
        }
        .result-table {
            max-height: 400px;
            overflow-y: auto;
        }
        .nav-link.active {
            background-color: rgba(255,255,255,0.2) !important;
        }
        .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
        }
        .btn-execute {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            color: white;
        }
        .btn-execute:hover {
            background: linear-gradient(45deg, #218838, #1a9b7e);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-database"></i> FPL Admin Panel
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
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar text-white p-3">
                    <div class="text-center mb-4">
                        <h4><i class="fas fa-database"></i> Admin Panel</h4>
                        <small class="text-light">Database Operations</small>
                    </div>

                    <nav class="nav flex-column">
                        <a class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i> Admin Dashboard
                        </a>

                        <hr class="text-white-50">
                        <small class="text-white-50 mb-2">DATA DEFINITION (DDL)</small>

                        <a class="nav-link text-white {{ request()->routeIs('admin.ddl.create-table') ? 'active' : '' }}" href="{{ route('admin.ddl.create-table') }}">
                            <i class="fas fa-table me-2"></i> Create Table
                        </a>
                        <a class="nav-link text-white {{ request()->routeIs('admin.ddl.alter-table') ? 'active' : '' }}" href="{{ route('admin.ddl.alter-table') }}">
                            <i class="fas fa-edit me-2"></i> Alter Table
                        </a>
                        <a class="nav-link text-white {{ request()->routeIs('admin.ddl.drop-table') ? 'active' : '' }}" href="{{ route('admin.ddl.drop-table') }}">
                            <i class="fas fa-trash me-2"></i> Drop Table
                        </a>

                        <hr class="text-white-50">
                        <small class="text-white-50 mb-2">DATA MANIPULATION (DML)</small>

                        <a class="nav-link text-white {{ request()->routeIs('admin.dml.insert') ? 'active' : '' }}" href="{{ route('admin.dml.insert') }}">
                            <i class="fas fa-plus-circle me-2"></i> Insert Data
                        </a>
                        <a class="nav-link text-white {{ request()->routeIs('admin.dml.update') ? 'active' : '' }}" href="{{ route('admin.dml.update') }}">
                            <i class="fas fa-pen me-2"></i> Update Data
                        </a>
                        <a class="nav-link text-white {{ request()->routeIs('admin.dml.delete') ? 'active' : '' }}" href="{{ route('admin.dml.delete') }}">
                            <i class="fas fa-minus-circle me-2"></i> Delete Data
                        </a>

                        <hr class="text-white-50">
                        <small class="text-white-50 mb-2">DATABASE INFO</small>

                        <a class="nav-link text-white {{ request()->routeIs('admin.table-structure.*') ? 'active' : '' }}" href="{{ route('admin.table-structure.index') }}">
                            <i class="fas fa-table me-2"></i> Table Structure
                        </a>

                        <hr class="text-white-50">
                        <small class="text-white-50 mb-2">QUERIES & ANALYSIS</small>

                        <a class="nav-link text-white {{ request()->routeIs('admin.query.select') ? 'active' : '' }}" href="{{ route('admin.query.select') }}">
                            <i class="fas fa-search me-2"></i> SELECT Queries
                        </a>
                        <a class="nav-link text-white {{ request()->routeIs('admin.query.joins') ? 'active' : '' }}" href="{{ route('admin.query.joins') }}">
                            <i class="fas fa-link me-2"></i> JOIN Operations
                        </a>
                        <a class="nav-link text-white {{ request()->routeIs('admin.query.aggregates') ? 'active' : '' }}" href="{{ route('admin.query.aggregates') }}">
                            <i class="fas fa-calculator me-2"></i> Aggregate Functions
                        </a>
                        <a class="nav-link text-white {{ request()->routeIs('admin.query.subqueries') ? 'active' : '' }}" href="{{ route('admin.query.subqueries') }}">
                            <i class="fas fa-layer-group me-2"></i> Subqueries
                        </a>

                        <hr class="text-white-50">
                        <small class="text-white-50 mb-2">ADVANCED OPERATIONS</small>

                        <a class="nav-link text-white {{ request()->routeIs('admin.advanced.views') ? 'active' : '' }}" href="{{ route('admin.advanced.views') }}">
                            <i class="fas fa-eye me-2"></i> Views
                        </a>
                        <a class="nav-link text-white {{ request()->routeIs('admin.ddl.constraints') ? 'active' : '' }}" href="{{ route('admin.ddl.constraints') }}">
                            <i class="fas fa-lock me-2"></i> Constraints
                        </a>
                        <a class="nav-link text-white {{ request()->routeIs('admin.advanced.set-operations') ? 'active' : '' }}" href="{{ route('admin.advanced.set-operations') }}">
                            <i class="fas fa-intersection me-2"></i> Set Operations
                        </a>

                        <hr class="text-white-50">

                        <a class="nav-link text-white {{ request()->routeIs('admin.history') ? 'active' : '' }}" href="{{ route('admin.history') }}">
                            <i class="fas fa-history me-2"></i> SQL History
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="mb-0">@yield('title', 'Database Administration')</h2>
                            <small class="text-muted">@yield('subtitle', 'Manage your database operations')</small>
                        </div>
                        <div>
                            <span class="badge bg-primary"><i class="fas fa-database me-1"></i> {{ config('database.connections.mysql.database') }}</span>
                        </div>
                    </div>

                    <!-- Flash Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Main Content Area -->
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Prism.js for syntax highlighting -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-core.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/autoloader/prism-autoloader.min.js"></script>

    <script>
        // Auto-highlight SQL code blocks
        document.addEventListener('DOMContentLoaded', function() {
            Prism.highlightAll();
        });

        // Copy SQL to clipboard functionality
        function copySQL(element) {
            const sqlText = element.getAttribute('data-sql');
            navigator.clipboard.writeText(sqlText).then(function() {
                const originalText = element.innerHTML;
                element.innerHTML = '<i class="fas fa-check"></i> Copied!';
                setTimeout(function() {
                    element.innerHTML = originalText;
                }, 1000);
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
