<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sipegawai Dashboard') | Sipegawai</title>

    <!-- Google Font: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- AdminLTE v4 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/css/adminlte.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f4f6f9;
        }
        .sidebar-brand {
            background-color: #343a40;
            color: #fff !important;
            font-weight: 600;
        }
        .sidebar-menu .nav-link.active {
            background-color: #0d6efd !important;
            color: #fff !important;
        }
        .nav-sidebar .nav-item {
            margin-bottom: 2px;
        }
        .main-header {
            border-bottom: 1px solid #dee2e6;
        }
    </style>
    @yield('styles')
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <!-- Header / Navbar -->
        <nav class="app-header navbar navbar-expand bg-body shadow-sm">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5 me-1"></i>
                            <span class="d-none d-md-inline">{{ Auth::user() ? Auth::user()->username : 'Guest' }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end shadow-sm">
                            <li class="user-header bg-primary text-white text-center p-3">
                                <i class="bi bi-person-circle fs-1"></i>
                                <p class="mb-0 mt-2 font-weight-bold">
                                    {{ Auth::user() ? Auth::user()->username : 'Guest' }}
                                </p>
                                <small class="text-white-50">
                                    {{ Auth::user() && Auth::user()->pegawai ? Auth::user()->pegawai->nama_lengkap : 'System Administrator' }}
                                </small>
                                @if(Auth::user())
                                    <span class="badge mt-1 {{ Auth::user()->isAdmin() ? 'bg-danger' : 'bg-info' }}">
                                        <i class="bi {{ Auth::user()->isAdmin() ? 'bi-shield-check' : 'bi-eye' }} me-1"></i>
                                        {{ Auth::user()->isAdmin() ? 'Administrator' : 'User' }}
                                    </span>
                                @endif
                            </li>
                            <li class="user-footer bg-light p-2 text-end">
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-box-arrow-right"></i> Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Sidebar -->
        <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="{{ route('dashboard') }}" class="brand-link text-decoration-none p-3 d-flex align-items-center">
                    <i class="bi bi-building fs-4 me-2 text-primary"></i>
                    <span class="brand-text font-weight-light">SIPegawai</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-3">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-header text-uppercase text-white-50 px-3 mt-3 mb-1" style="font-size: 0.8rem;">Kepegawaian</li>
                        <li class="nav-item">
                            <a href="{{ route('pegawai.index') }}" class="nav-link {{ Route::is('pegawai.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-people"></i>
                                <p>Data Pegawai</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('jabatan.index') }}" class="nav-link {{ Route::is('jabatan.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-briefcase"></i>
                                <p>Jabatan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('jabatan_pegawai.index') }}" class="nav-link {{ Route::is('jabatan_pegawai.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-diagram-3"></i>
                                <p>Jabatan Pegawai</p>
                            </a>
                        </li>
                        @if(Auth::user()->isAdmin())
                        <li class="nav-header text-uppercase text-white-50 px-3 mt-3 mb-1" style="font-size: 0.8rem;">Sistem</li>
                        <li class="nav-item">
                            <a href="{{ route('users.index') }}" class="nav-link {{ Route::is('users.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-person-gear"></i>
                                <p>Manajemen User</p>
                            </a>
                        </li>
                        @endif
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="app-main p-4">
            <div class="container-fluid">
                <!-- Notifications -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="app-footer text-center py-3 bg-white border-top">
            <div class="container-fluid">
                <small class="text-muted">&copy; {{ date('Y') }} Sipegawai. All rights reserved.</small>
            </div>
        </footer>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AdminLTE v4 JS -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/js/adminlte.min.js"></script>
    
    @yield('scripts')
</body>
</html>
