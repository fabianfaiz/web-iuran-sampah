<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Iuran Sampah') - Desa Balongbesuk</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- AdminLTE & Bootstrap Local Assets -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dataTables.bootstrap4.min.css') }}">
    <style>
        :root {
            --primary: #1a6b3c;
            --primary-dark: #134f2d;
            --primary-light: #2e9e5b;
            --accent: #f5a623;
            --sidebar-bg: #1a2942;
            --sidebar-hover: #243451;
        }
        body { font-family: 'Inter', sans-serif; }
        .main-sidebar { background: var(--sidebar-bg) !important; }
        .main-sidebar .brand-link { background: var(--primary-dark) !important; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .main-sidebar .nav-sidebar .nav-item .nav-link { color: rgba(255,255,255,0.75) !important; border-radius: 8px; margin: 2px 8px; }
        .main-sidebar .nav-sidebar .nav-item .nav-link:hover,
        .main-sidebar .nav-sidebar .nav-item .nav-link.active { background: var(--primary) !important; color: #fff !important; }
        .main-sidebar .nav-sidebar .nav-item .nav-link .nav-icon { color: rgba(255,255,255,0.6) !important; }
        .main-sidebar .nav-sidebar .nav-item .nav-link.active .nav-icon { color: #fff !important; }
        .navbar-white { border-bottom: 2px solid var(--primary); }
        .brand-text { color: #fff !important; font-weight: 700; font-size: 1rem; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .card-header { border-radius: 12px 12px 0 0 !important; font-weight: 600; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .small-box { border-radius: 12px; overflow: hidden; }
        .small-box .inner h3 { font-size: 2rem; font-weight: 700; }
        .table th { font-weight: 600; font-size: .85rem; text-transform: uppercase; letter-spacing: 0.5px; }
        .badge { font-size: .8rem; padding: .35em .65em; }
        .content-wrapper { background: #f4f6f9; }
        .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }
        .page-link { color: var(--primary); }
        /* Utility polyfills for Bootstrap 5 classes in Bootstrap 4 */
        .me-1 { margin-right: 0.25rem !important; }
        .me-2 { margin-right: 0.5rem !important; }
        .me-3 { margin-right: 1rem !important; }
        .ms-1 { margin-left: 0.25rem !important; }
        .ms-2 { margin-left: 0.5rem !important; }
        .ms-3 { margin-left: 1rem !important; }
        .gap-1 { gap: 0.25rem !important; }
        .gap-2 { gap: 0.5rem !important; }
        .gap-3 { gap: 1rem !important; }
        .gap-4 { gap: 1.5rem !important; }
        @media print { .main-sidebar, .main-header, .content-header { display: none !important; } }

        /* Enhanced Responsive & Smooth Horizontal Scroll */
        html, body {
            max-width: 100vw;
            overflow-x: hidden;
        }
        .wrapper, .content-wrapper {
            overflow-x: hidden;
        }
        .table-responsive {
            display: block;
            width: 100%;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
            -ms-overflow-style: -ms-autohiding-scrollbar;
            scrollbar-width: thin;
        }
        .table-responsive::-webkit-scrollbar {
            height: 6px;
        }
        .table-responsive::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        .table-responsive::-webkit-scrollbar-thumb {
            background: var(--primary-light);
            border-radius: 4px;
        }
        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }
        @media (max-width: 575.98px) {
            .content-header h1 { font-size: 1.15rem !important; }
            .card-header { padding: 0.75rem !important; }
            .card-body { padding: 0.75rem !important; }
            .card-body.p-0 { padding: 0 !important; }
            .btn-sm { font-size: 0.8rem; padding: 0.25rem 0.5rem; }
        }

        /* Fixed / Sticky Top Navbar */
        .layout-navbar-fixed .main-header {
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.08);
        }
    </style>
    @stack('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
            <li class="nav-item d-none d-sm-inline-block">
                <span class="nav-link text-muted small">
                    <i class="fas fa-calendar-alt me-1"></i>{{ now()->translatedFormat('l, d F Y') }}
                </span>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                    <i class="fas fa-user-circle me-1"></i>
                    <span class="d-none d-md-inline">{{ auth()->user()?->name }}</span>
                    <small class="badge badge-success ml-1">{{ auth()->user()?->role_label }}</small>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item text-danger" type="submit">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="#" class="brand-link px-3">
            <i class="fas fa-trash-alt text-success me-2"></i>
            <span class="brand-text">Iuran Sampah</span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center px-3">
                <div class="image">
                    <div class="rounded-circle bg-success d-flex align-items-center justify-content-center" style="width:35px;height:35px">
                        <i class="fas fa-user text-white" style="font-size:14px"></i>
                    </div>
                </div>
                <div class="info ml-2">
                    <span class="d-block text-white" style="font-size:.85rem;font-weight:600">{{ auth()->user()?->name }}</span>
                    <small class="text-muted" style="font-size:.75rem">{{ auth()->user()?->role_label }}</small>
                </div>
            </div>
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    @include('layouts.sidebar-menu')
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content -->
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0" style="font-size:1.4rem;font-weight:700;color:#2d3748">
                            @yield('title', 'Dashboard')
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><i class="fas fa-home"></i></li>
                            <li class="breadcrumb-item active">@yield('title', 'Home')</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Terdapat kesalahan:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <footer class="main-footer text-sm">
        <strong>Sistem Iuran Sampah Perdes</strong> &copy; {{ date('Y') }} Desa Balongbesuk, Kab. Jombang.
        <div class="float-right d-none d-sm-inline-block">
            <b>Laravel</b> 12
        </div>
    </footer>
</div>

<!-- Scripts Local Assets -->
<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/adminlte.min.js') }}"></script>
<script src="{{ asset('js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('js/chart.umd.min.js') }}"></script>
<script>
    // Auto-dismiss alerts
    setTimeout(() => { $('.alert').fadeOut(); }, 5000);

    // Init DataTables
    $(document).ready(function() {
        if ($('.datatable').length) {
            $('.datatable').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                },
                responsive: true
            });
        }
    });
</script>
@stack('scripts')
</body>
</html>
