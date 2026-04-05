<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — LOKABUKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:wght@500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #2d5a27;
            --sidebar-hover: #3d7a35;
            --sidebar-active: #4a9040;
            --sidebar-width: 240px;
            --primary: #3d7a35;
            --primary-dark: #2d5a27;
            --primary-light: #e8f5e2;
            --accent: #f0ebe0;
            --accent-dark: #e0d8c8;
            --card-bg: #f5f1e8;
            --text-dark: #1a3318;
            --text-muted: #5a7a55;
            --body-bg: #faf8f3;
            --shadow-sm: 0 2px 8px rgba(45, 90, 39, 0.08);
            --shadow-md: 0 4px 20px rgba(45, 90, 39, 0.12);
            --shadow-lg: 0 8px 32px rgba(45, 90, 39, 0.16);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--body-bg);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #2d5a27 0%, #1e3d1a 100%);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 24px rgba(0,0,0,0.15);
        }

        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-icon {
            width: 38px; height: 38px;
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff;
            backdrop-filter: blur(4px);
        }

        .brand-name {
            font-family: 'Lora', serif;
            font-size: 20px;
            font-weight: 600;
            color: #fff;
            letter-spacing: 0.5px;
        }

        .brand-subtitle {
            font-size: 11px;
            color: rgba(255,255,255,0.5);
            margin-top: 2px;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            flex: 1;
            padding: 20px 12px;
            overflow-y: auto;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 700;
            color: rgba(255,255,255,0.35);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 0 8px;
            margin: 8px 0 6px;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 10px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 4px;
            position: relative;
        }

        .nav-item-link i {
            font-size: 17px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .nav-item-link:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
            transform: translateX(3px);
        }

        .nav-item-link.active {
            background: rgba(255,255,255,0.18);
            color: #fff;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .nav-item-link.active::before {
            content: '';
            position: absolute;
            left: 0; top: 20%; bottom: 20%;
            width: 3px;
            background: #a8d5a2;
            border-radius: 0 3px 3px 0;
        }

        .nav-badge {
            margin-left: auto;
            font-size: 10px;
            padding: 3px 7px;
            border-radius: 20px;
            font-weight: 600;
        }

        .nav-badge-neutral {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }

        .nav-badge-warning {
            background: rgba(255,150,50,0.3);
            color: #ffc87a;
        }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            background: rgba(255,255,255,0.08);
            margin-bottom: 8px;
        }

        .admin-avatar {
            width: 34px; height: 34px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 16px;
            flex-shrink: 0;
        }

        .admin-name {
            font-size: 13px;
            font-weight: 600;
            color: #fff;
        }

        .admin-role {
            font-size: 11px;
            color: rgba(255,255,255,0.5);
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 9px 14px;
            border-radius: 10px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.7);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: rgba(220,53,69,0.25);
            border-color: rgba(220,53,69,0.4);
            color: #ff9a9a;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background: rgba(250,248,243,0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--accent-dark);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 22px;
            color: var(--text-dark);
            cursor: pointer;
            padding: 4px;
        }

        .page-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .page-subtitle {
            font-size: 12px;
            color: var(--text-muted);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-btn {
            width: 38px; height: 38px;
            border-radius: 10px;
            border: 1px solid var(--accent-dark);
            background: var(--card-bg);
            color: var(--text-dark);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.2s;
            text-decoration: none;
            position: relative;
        }

        .topbar-btn:hover {
            background: var(--primary-light);
            border-color: var(--primary);
            color: var(--primary);
        }

        .notif-badge {
            position: absolute;
            top: 6px; right: 6px;
            width: 8px; height: 8px;
            background: #e74c3c;
            border-radius: 50%;
            border: 1.5px solid var(--body-bg);
        }

        /* ===== PAGE CONTENT ===== */
        .page-content {
            padding: 28px;
        }

        /* ===== FLASH ALERTS ===== */
        .alert-loka {
            border-radius: 12px;
            border: none;
            font-size: 0.87rem;
            padding: 12px 16px;
            margin: 16px 28px 0;
        }

        /* ===== SIDEBAR OVERLAY ===== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .main-content { margin-left: 0; }
            .sidebar-toggle { display: flex; align-items: center; }
            .page-content { padding: 20px 16px; }
            .alert-loka { margin: 12px 16px 0; }
        }

        @media (max-width: 576px) {
            .topbar { padding: 12px 16px; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- Sidebar Overlay (mobile) --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>

{{-- ===== SIDEBAR ===== --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-logo">
            <div>
                <img src="{{ asset('images/logo.png') }}" alt="LokaBuku" style="height:36px;object-fit:contain;">
                <div class="brand-subtitle">Admin Panel</div>
            </div>
        </a>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>

        <a href="{{ route('admin.dashboard') }}"
           class="nav-item-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.members.index') }}"
           class="nav-item-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>User</span>
            @php $totalMembers = \App\Models\User::where('role','peminjam')->count(); @endphp
            @if($totalMembers > 0)
                <span class="nav-badge nav-badge-neutral">{{ $totalMembers }}</span>
            @endif
        </a>

        <a href="{{ route('admin.books.index') }}"
           class="nav-item-link {{ request()->routeIs('admin.books.*') || request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="bi bi-book-fill"></i>
            <span>Kelola Buku</span>
        </a>

        <a href="{{ route('admin.loans.index') }}"
           class="nav-item-link {{ request()->routeIs('admin.loans.*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i>
            <span>Peminjam</span>
            @php $pendingLoans = \App\Models\Loan::where('status','pending')->count(); @endphp
            @if($pendingLoans > 0)
                <span class="nav-badge nav-badge-warning">{{ $pendingLoans }}</span>
            @endif
        </a>

        <a href="{{ route('admin.fines.index') }}"
           class="nav-item-link {{ request()->routeIs('admin.fines.*') ? 'active' : '' }}">
            <i class="bi bi-cash-coin"></i>
            <span>Denda</span>
        </a>

        <a href="{{ route('admin.reports.index') }}"
           class="nav-item-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <span>Laporan</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="admin-info">
            <div class="admin-avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <div>
                <div class="admin-name">{{ Auth::user()->name }}</div>
                <div class="admin-role">Administrator</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-left"></i> Log Out
            </button>
        </form>
    </div>
</aside>

{{-- ===== MAIN CONTENT ===== --}}
<div class="main-content">

    {{-- Topbar --}}
    <header class="topbar">
        <div class="topbar-left">
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <div class="page-title">@yield('page-title', 'Dashboard')</div>
                <div class="page-subtitle">@yield('page-subtitle', '')</div>
            </div>
        </div>
        {{-- <div class="topbar-right">
            <a href="#" class="topbar-btn">
                <i class="bi bi-bell"></i>
                @if(isset($pendingLoans) && $pendingLoans > 0)
                    <span class="notif-badge"></span>
                @endif
            </a>
            <a href="#" class="topbar-btn">
                <i class="bi bi-gear"></i>
            </a>
        </div> --}}
    </header>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-loka alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-loka alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Page Content --}}
    <div class="page-content">
        @yield('content')
    </div>

</div>{{-- /main-content --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Sidebar toggle (mobile)
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar       = document.getElementById('sidebar');
    const overlay       = document.getElementById('sidebarOverlay');

    function openSidebar()  {
        sidebar.classList.add('open');
        overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('open');
        document.body.style.overflow = '';
    }

    sidebarToggle.addEventListener('click', () => {
        sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
    });
    overlay.addEventListener('click', closeSidebar);

    // Close sidebar on nav click (mobile)
    document.querySelectorAll('.nav-item-link').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 992) closeSidebar();
        });
    });
</script>

@stack('scripts')
</body>
</html>
