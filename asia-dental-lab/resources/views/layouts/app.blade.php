<!DOCTYPE html>
<html lang="id" class="{{ auth()->user()?->dark_mode ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Asia Dental Lab</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #1565C0;
            --primary-light: #1976D2;
            --primary-dark: #0D47A1;
            --accent: #42A5F5;
            --sidebar-width: 260px;
            --sidebar-bg: #0D47A1;
            --sidebar-text: rgba(255,255,255,0.85);
            --sidebar-active: rgba(255,255,255,0.15);
            --navbar-bg: #ffffff;
            --body-bg: #f0f4f8;
            --card-bg: #ffffff;
            --text-primary: #1a202c;
            --text-secondary: #4a5568;
            --border-color: #e2e8f0;
            --shadow: 0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.07), 0 2px 4px rgba(0,0,0,0.05);
        }
        .dark {
            --navbar-bg: #1a202c;
            --body-bg: #111827;
            --card-bg: #1f2937;
            --text-primary: #f9fafb;
            --text-secondary: #9ca3af;
            --border-color: #374151;
        }
        * { font-family: 'Inter', sans-serif; }
        body {
            background-color: var(--body-bg);
            color: var(--text-primary);
            min-height: 100vh;
            transition: background-color 0.3s, color 0.3s;
        }
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--primary-dark) 0%, var(--primary) 100%);
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
            overflow-y: auto;
            overflow-x: hidden;
        }
        .sidebar-brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .sidebar-brand-icon {
            width: 42px; height: 42px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
            flex-shrink: 0;
        }
        .sidebar-brand-text { color: white; }
        .sidebar-brand-text .title { font-weight: 700; font-size: 14px; line-height: 1.2; }
        .sidebar-brand-text .subtitle { font-size: 10px; opacity: 0.7; font-weight: 400; }
        .sidebar-menu { padding: 12px 0; flex: 1; }
        .sidebar-section-title {
            padding: 10px 20px 4px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.4);
        }
        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            border-radius: 8px;
            margin: 1px 8px;
            transition: all 0.2s;
            position: relative;
        }
        .sidebar-item:hover,
        .sidebar-item.active {
            background: var(--sidebar-active);
            color: white;
        }
        .sidebar-item.active::before {
            content: '';
            position: absolute;
            left: 0; top: 50%;
            transform: translateY(-50%);
            width: 3px; height: 20px;
            background: white;
            border-radius: 0 3px 3px 0;
            margin-left: -8px;
        }
        .sidebar-item .icon {
            width: 20px; height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }
        .sidebar-badge {
            margin-left: auto;
            background: rgba(255,255,255,0.25);
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 10px;
        }
        .sidebar-badge.danger { background: #ef4444; }
        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            border-radius: 8px;
            background: rgba(255,255,255,0.1);
        }
        .sidebar-user img {
            width: 34px; height: 34px;
            border-radius: 8px;
            object-fit: cover;
        }
        .sidebar-user-info .name { font-size: 12px; font-weight: 600; color: white; line-height: 1.2; }
        .sidebar-user-info .role { font-size: 10px; color: rgba(255,255,255,0.6); }

        /* Main content */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s;
        }
        /* Navbar */
        .top-navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: var(--navbar-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 0 24px;
            height: 60px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow);
            transition: background 0.3s;
        }
        .page-title { font-size: 16px; font-weight: 600; color: var(--text-primary); }
        .page-breadcrumb { font-size: 12px; color: var(--text-secondary); }
        .navbar-actions { margin-left: auto; display: flex; align-items: center; gap: 8px; }
        .navbar-btn {
            width: 36px; height: 36px;
            border-radius: 8px;
            border: none;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            cursor: pointer;
            position: relative;
            transition: background 0.2s;
        }
        .navbar-btn:hover { background: var(--body-bg); }
        .notification-badge {
            position: absolute;
            top: 4px; right: 4px;
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #ef4444;
            border: 2px solid var(--navbar-bg);
        }
        .content-area {
            padding: 24px;
        }
        /* Cards */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: var(--shadow);
            transition: background 0.3s;
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-header-title { font-size: 14px; font-weight: 600; color: var(--text-primary); margin: 0; }
        /* Stat Cards */
        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow);
            transition: transform 0.2s, box-shadow 0.2s;
            text-decoration: none;
            color: inherit;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); color: inherit; }
        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .stat-info .label { font-size: 12px; color: var(--text-secondary); font-weight: 500; margin-bottom: 4px; }
        .stat-info .value { font-size: 28px; font-weight: 700; color: var(--text-primary); line-height: 1; }
        .stat-info .trend { font-size: 11px; color: var(--text-secondary); margin-top: 4px; }
        /* Badge status */
        .badge-menunggu   { background: #e2e8f0; color: #4a5568; }
        .badge-diproses   { background: #dbeafe; color: #1d4ed8; }
        .badge-finishing  { background: #cffafe; color: #0e7490; }
        .badge-siap_dikirim { background: #fef3c7; color: #d97706; }
        .badge-sudah_dikirim { background: #ede9fe; color: #7c3aed; }
        .badge-sudah_diterima { background: #d1fae5; color: #059669; }
        .badge-revision   { background: #fee2e2; color: #dc2626; }
        .badge-cancelled  { background: #f1f5f9; color: #64748b; }
        .badge-urgent     { background: #fee2e2; color: #dc2626; }
        .badge-normal     { background: #f0f9ff; color: #0284c7; }
        /* Table */
        .data-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .data-table th {
            background: var(--body-bg);
            color: var(--text-secondary);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 10px 16px;
            border-bottom: 1px solid var(--border-color);
        }
        .data-table td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            font-size: 13.5px;
            color: var(--text-primary);
        }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tbody tr:hover td { background: var(--body-bg); }
        /* Forms */
        .form-control, .form-select {
            background: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-primary);
        }
        .form-control:focus, .form-select:focus {
            background: var(--card-bg);
            border-color: var(--primary);
            color: var(--text-primary);
            box-shadow: 0 0 0 3px rgba(21,101,192,0.1);
        }
        /* Alerts */
        .alert { border-radius: 10px; border: none; font-size: 13.5px; }
        /* Page header */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }
        .page-header h1 { font-size: 22px; font-weight: 700; color: var(--text-primary); margin: 0; }
        /* Timeline */
        .timeline { position: relative; padding-left: 24px; }
        .timeline::before {
            content: '';
            position: absolute;
            left: 8px; top: 0; bottom: 0;
            width: 2px;
            background: var(--border-color);
        }
        .timeline-item { position: relative; margin-bottom: 20px; }
        .timeline-dot {
            position: absolute;
            left: -24px; top: 4px;
            width: 16px; height: 16px;
            border-radius: 50%;
            border: 3px solid var(--card-bg);
            box-shadow: 0 0 0 2px var(--primary);
        }
        .timeline-dot.active { background: var(--primary); }
        .timeline-dot.completed { background: #10b981; box-shadow: 0 0 0 2px #10b981; }
        .timeline-time { font-size: 11px; color: var(--text-secondary); }
        .timeline-title { font-size: 13px; font-weight: 600; color: var(--text-primary); }
        .timeline-notes { font-size: 12px; color: var(--text-secondary); }
        /* Mobile */
        .sidebar-toggle { display: none; }
        .overlay { display: none; }
        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .sidebar-toggle { display: flex; }
            .overlay { display: block; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1039; opacity: 0; pointer-events: none; transition: opacity 0.3s; }
            .overlay.visible { opacity: 1; pointer-events: all; }
            .content-area { padding: 16px; }
        }
        /* Dark mode specific */
        .dark .data-table th { background: #111827; }
        .dark .form-control, .dark .form-select { background: #374151; border-color: #4b5563; color: #f9fafb; }
        .dark .form-control:focus, .dark .form-select:focus { background: #374151; color: #f9fafb; }
        .dark .top-navbar { background: #1f2937; }
        .dark .btn-light { background: #374151; color: #f9fafb; border-color: #4b5563; }
        .dark .dropdown-menu { background: #1f2937; border-color: #374151; }
        .dark .dropdown-item { color: #e5e7eb; }
        .dark .dropdown-item:hover { background: #374151; }
        /* Scrollbar */
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 2px; }
    </style>
    @stack('styles')
</head>
<body>
<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <div class="sidebar-brand-icon"><i class="fa-solid fa-tooth"></i></div>
        <div class="sidebar-brand-text">
            <div class="title">Asia Dental Lab</div>
            <div class="subtitle">Tracking System</div>
        </div>
    </a>

    <nav class="sidebar-menu">
        <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="icon"><i class="fa-solid fa-gauge-high"></i></span>
            Dashboard
        </a>

        <div class="sidebar-section-title">Produksi</div>
        <a href="{{ route('orders.index') }}" class="sidebar-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
            <span class="icon"><i class="fa-solid fa-clipboard-list"></i></span>
            Manajemen Order
            @php $pending = \App\Models\Order::where('status','menunggu')->count(); @endphp
            @if($pending > 0)
                <span class="sidebar-badge danger">{{ $pending }}</span>
            @endif
        </a>
        <a href="{{ route('orders.create') }}" class="sidebar-item">
            <span class="icon"><i class="fa-solid fa-plus"></i></span>
            Order Baru
        </a>

        <div class="sidebar-section-title">Pengiriman</div>
        <a href="{{ route('shipments.index') }}" class="sidebar-item {{ request()->routeIs('shipments.*') ? 'active' : '' }}">
            <span class="icon"><i class="fa-solid fa-truck"></i></span>
            Pengiriman
            @php $unshipped = \App\Models\Order::where('status','siap_dikirim')->count(); @endphp
            @if($unshipped > 0)
                <span class="sidebar-badge">{{ $unshipped }}</span>
            @endif
        </a>
        <a href="{{ route('verifications.index') }}" class="sidebar-item {{ request()->routeIs('verifications.*') ? 'active' : '' }}">
            <span class="icon"><i class="fa-solid fa-circle-check"></i></span>
            Verifikasi Penerimaan
        </a>

        <div class="sidebar-section-title">Tracking</div>
        <a href="{{ route('tracking.search') }}" class="sidebar-item {{ request()->routeIs('tracking.*') ? 'active' : '' }}">
            <span class="icon"><i class="fa-solid fa-magnifying-glass"></i></span>
            Cari Order
        </a>

        <div class="sidebar-section-title">Laporan</div>
        <a href="{{ route('reports.index') }}" class="sidebar-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <span class="icon"><i class="fa-solid fa-chart-bar"></i></span>
            Laporan
        </a>

        @if(auth()->user()->isAdmin() || auth()->user()->isManagement())
        <div class="sidebar-section-title">Administrasi</div>
        <a href="{{ route('admin.clinics.index') }}" class="sidebar-item {{ request()->routeIs('admin.clinics.*') ? 'active' : '' }}">
            <span class="icon"><i class="fa-solid fa-hospital"></i></span>
            Klinik
        </a>
        <a href="{{ route('admin.doctors.index') }}" class="sidebar-item {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}">
            <span class="icon"><i class="fa-solid fa-user-doctor"></i></span>
            Dokter
        </a>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.users.index') }}" class="sidebar-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <span class="icon"><i class="fa-solid fa-users"></i></span>
            Pengguna
        </a>
        @endif
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}">
            <div class="sidebar-user-info">
                <div class="name">{{ auth()->user()->name }}</div>
                <div class="role">{{ auth()->user()->role_label }}</div>
            </div>
        </div>
    </div>
</aside>

<!-- Overlay for mobile -->
<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- Main Wrapper -->
<div class="main-wrapper">
    <!-- Top Navbar -->
    <header class="top-navbar">
        <button class="navbar-btn sidebar-toggle" onclick="toggleSidebar()">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div>
            <div class="page-title">@yield('page-title', 'Dashboard')</div>
            @hasSection('breadcrumb')
            <div class="page-breadcrumb">@yield('breadcrumb')</div>
            @endif
        </div>

        <div class="navbar-actions">
            <!-- Dark Mode Toggle -->
            <button class="navbar-btn" onclick="toggleDarkMode()" title="Toggle Dark Mode">
                <i class="fa-solid {{ auth()->user()->dark_mode ? 'fa-sun' : 'fa-moon' }}"></i>
            </button>

            <!-- Notifications -->
            <button class="navbar-btn" onclick="window.location='{{ route('notifications') }}'">
                <i class="fa-solid fa-bell"></i>
                @if(auth()->user()->unreadNotifications->count() > 0)
                <span class="notification-badge"></span>
                @endif
            </button>

            <!-- User Dropdown -->
            <div class="dropdown">
                <button class="btn d-flex align-items-center gap-2 py-1 px-2 rounded-3 border-0" data-bs-toggle="dropdown">
                    <img src="{{ auth()->user()->avatar_url }}" style="width:30px;height:30px;border-radius:8px;object-fit:cover">
                    <span class="d-none d-md-inline" style="font-size:13px;font-weight:500;color:var(--text-primary)">{{ auth()->user()->name }}</span>
                    <i class="fa-solid fa-chevron-down" style="font-size:10px;color:var(--text-secondary)"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-1">
                    <li class="px-3 py-2">
                        <div style="font-size:13px;font-weight:600;color:var(--text-primary)">{{ auth()->user()->name }}</div>
                        <div style="font-size:12px;color:var(--text-secondary)">{{ auth()->user()->email }}</div>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li><a class="dropdown-item py-2" href="{{ route('password.change') }}"><i class="fa-solid fa-key me-2"></i> Ganti Password</a></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 text-danger">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Content Area -->
    <main class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                <i class="fa-solid fa-circle-xmark me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    sidebar.classList.toggle('open');
    overlay.classList.toggle('visible');
}

function toggleDarkMode() {
    fetch('{{ route("dashboard.dark-mode") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        document.documentElement.classList.toggle('dark', data.dark_mode);
        location.reload();
    });
}

// Auto dismiss alerts after 5 seconds
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(el => {
        const bsAlert = bootstrap.Alert.getInstance(el) || new bootstrap.Alert(el);
        bsAlert.close();
    });
}, 5000);

// Initialize Select2
$(document).ready(function() {
    $('.select2').select2({ theme: 'bootstrap-5', width: '100%' });
});

// CSRF Token setup for AJAX
$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});
</script>
@stack('scripts')
</body>
</html>
