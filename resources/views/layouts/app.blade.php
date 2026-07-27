<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kasir Take One')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #198754;
            --primary-dark: #146c43;
            --primary-light: #d1e7dd;
            --sidebar-width: 260px;
            --sidebar-collapsed: 70px;
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f4f6f9;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: #fff;
            border-right: 1px solid #e9ecef;
            z-index: 1040;
            transition: all 0.3s ease;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
        }

        .sidebar-brand {
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #e9ecef;
        }

        .sidebar-brand .brand-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--primary), #20c997);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .sidebar-brand h5 {
            margin: 0;
            font-weight: 700;
            color: #212529;
            font-size: 1rem;
        }

        .sidebar-brand small {
            color: #6c757d;
            font-size: 0.72rem;
        }

        .sidebar-menu {
            padding: 15px 10px;
            list-style: none;
            margin: 0;
        }

        .sidebar-menu .menu-label {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            color: #adb5bd;
            padding: 10px 15px 5px;
            letter-spacing: 1px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 15px;
            color: #495057;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 2px;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-menu a:hover {
            background-color: var(--primary-light);
            color: var(--primary);
        }

        .sidebar-menu a.active {
            background: linear-gradient(135deg, var(--primary), #20c997);
            color: #fff;
            box-shadow: 0 4px 15px rgba(25, 135, 84, 0.3);
        }

        .sidebar-menu a i {
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* Navbar */
        .top-navbar {
            background: #fff;
            padding: 12px 25px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }

        .top-navbar .page-title {
            font-weight: 600;
            color: #212529;
            font-size: 1.1rem;
            margin: 0;
        }

        .top-navbar .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary), #20c997);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .page-content {
            padding: 25px;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            transition: all 0.2s ease;
        }

        .card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .stat-card {
            border-radius: 12px;
            padding: 20px;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: -20px;
            right: -20px;
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 12px;
        }

        .stat-card .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .stat-card .stat-label {
            font-size: 0.8rem;
            opacity: 0.9;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), #20c997);
            border: none;
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 20px;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark), #198754);
            box-shadow: 0 4px 15px rgba(25, 135, 84, 0.3);
        }

        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
            border-radius: 8px;
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            border-color: var(--primary);
        }

        /* Table */
        .table {
            border-radius: 12px;
            overflow: hidden;
        }

        .table thead th {
            background: #f8f9fa;
            font-weight: 600;
            font-size: 0.85rem;
            color: #495057;
            border-bottom: 2px solid #e9ecef;
            padding: 12px 15px;
        }

        .table tbody td {
            padding: 12px 15px;
            vertical-align: middle;
            font-size: 0.88rem;
        }

        /* Badge */
        .badge {
            border-radius: 6px;
            font-weight: 500;
            padding: 5px 10px;
        }

        /* Form Controls */
        .form-control, .form-select {
            border-radius: 8px;
            border: 1.5px solid #dee2e6;
            padding: 10px 14px;
            font-size: 0.88rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.15);
        }

        .form-label {
            font-weight: 500;
            font-size: 0.88rem;
            color: #495057;
        }

        /* Modal */
        .modal-content {
            border: none;
            border-radius: 14px;
        }

        .modal-header {
            border-bottom: 1px solid #e9ecef;
            padding: 18px 24px;
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            border-top: 1px solid #e9ecef;
            padding: 15px 24px;
        }

        /* Sidebar toggle for mobile */
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.3rem;
            color: #495057;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1035;
        }

        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main-content {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: block;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        @yield('styles')
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="bi bi-cup-hot-fill"></i>
            </div>
            <div>
                <h5>Kasir Take One</h5>
                <small>Point of Sale</small>
            </div>
        </div>

        <ul class="sidebar-menu">
            @if(auth()->user()->isAdmin())
                <li class="menu-label">Menu Utama</li>
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="menu-label">Master Data</li>
                <li>
                    <a href="{{ route('admin.kategori.index') }}" class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                        <i class="bi bi-tags-fill"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.produk.index') }}" class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam-fill"></i>
                        <span>Produk</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.topping.index') }}" class="{{ request()->routeIs('admin.topping.*') ? 'active' : '' }}">
                        <i class="bi bi-plus-circle-fill"></i>
                        <span>Topping</span>
                    </a>
                </li>

                <li class="menu-label">Transaksi</li>
                <li>
                    <a href="{{ route('kasir.transaksi') }}" class="{{ request()->routeIs('kasir.transaksi') ? 'active' : '' }}">
                        <i class="bi bi-cart-check-fill"></i>
                        <span>Kasir / POS</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.transaksi.riwayat') }}" class="{{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i>
                        <span>Riwayat Transaksi</span>
                    </a>
                </li>

                <li class="menu-label">Laporan</li>
                <li>
                    <a href="{{ route('admin.laporan.index') }}" class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart-line-fill"></i>
                        <span>Laporan Penjualan</span>
                    </a>
                </li>

                <li class="menu-label">Pengaturan</li>
                <li>
                    <a href="{{ route('admin.pengguna.index') }}" class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i>
                        <span>Manajemen User</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('profil.index') }}" class="{{ request()->routeIs('profil.*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear"></i>
                        <span>Profil Saya</span>
                    </a>
                </li>
            @else
                <li class="menu-label">Menu Kasir</li>
                <li>
                    <a href="{{ route('kasir.transaksi') }}" class="{{ request()->routeIs('kasir.transaksi') ? 'active' : '' }}">
                        <i class="bi bi-cart-check-fill"></i>
                        <span>Transaksi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('kasir.transaksi.riwayat') }}" class="{{ request()->routeIs('kasir.transaksi.riwayat') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i>
                        <span>Riwayat Transaksi</span>
                    </a>
                </li>
                <li class="menu-label">Pengaturan</li>
                <li>
                    <a href="{{ route('profil.index') }}" class="{{ request()->routeIs('profil.*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear"></i>
                        <span>Profil Saya</span>
                    </a>
                </li>
            @endif

            <li style="margin-top: 20px;">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="background:none;border:none;width:100%;text-align:left;display:flex;align-items:center;gap:12px;padding:10px 15px;color:#dc3545;border-radius:10px;font-size:0.88rem;font-weight:500;cursor:pointer;">
                        <i class="bi bi-box-arrow-left"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div style="display:flex;align-items:center;gap:10px;">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <h6 class="page-title">@yield('page-title', 'Dashboard')</h6>
            </div>
            <div class="user-info">
                <div>
                    <div style="font-weight:600;font-size:0.85rem;color:#212529;text-align:right;">{{ auth()->user()->nama }}</div>
                    <div style="font-size:0.72rem;color:#6c757d;text-align:right;">{{ ucfirst(auth()->user()->peran) }}</div>
                </div>
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div class="page-content">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Sidebar toggle
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('sidebarToggle');

        if (toggle) {
            toggle.addEventListener('click', () => {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            });
        }

        if (overlay) {
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            });
        }

        // SweetAlert for flash messages
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#198754',
            });
        @endif
    </script>
    @stack('scripts')
</body>
</html>
