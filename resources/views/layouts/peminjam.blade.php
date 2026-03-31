<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — LOKABUKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green-dark:   #1e3d1a;
            --green-mid:    #2d5a27;
            --green-nav:    #3d7a35;
            --green-light:  #e8f5e2;
            --green-accent: #a8d5a2;
            --cream:        #f5f1e8;
            --cream-dark:   #e8e0d0;
            --cream-border: #ddd5c2;
            --body-bg:      #faf8f3;
            --text-dark:    #1a3318;
            --text-mid:     #3d5c38;
            --text-muted:   #6b8c65;
            --shadow-sm:    0 2px 8px rgba(30,61,26,.08);
            --shadow-md:    0 6px 24px rgba(30,61,26,.12);
            --shadow-lg:    0 12px 40px rgba(30,61,26,.16);
            --radius-card:  16px;
            --radius-btn:   10px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--body-bg);
            color: var(--text-dark);
            min-height: 100vh;
        }

        /* ===== NAVBAR ===== */
        .navbar-lokabuku {
            background: linear-gradient(135deg, var(--green-mid) 0%, var(--green-dark) 100%);
            padding: 0 28px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 16px rgba(0,0,0,.18);
        }

        .navbar-brand-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-icon-nav {
            width: 36px; height: 36px;
            background: rgba(255,255,255,.15);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 17px;
            backdrop-filter: blur(4px);
        }

        .brand-text-nav {
            font-family: 'Lora', serif;
            font-size: 20px;
            font-weight: 700;
            color: #fff;
            letter-spacing: .5px;
        }

        .navbar-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link-item {
            padding: 8px 18px;
            border-radius: var(--radius-btn);
            font-size: 13px;
            font-weight: 600;
            color: rgba(255,255,255,.75);
            text-decoration: none;
            transition: all .2s;
            border: 1px solid transparent;
        }

        .nav-link-item:hover {
            color: #fff;
            background: rgba(255,255,255,.12);
        }

        .nav-link-item.active {
            background: rgba(255,255,255,.2);
            color: #fff;
            border-color: rgba(255,255,255,.2);
        }

        .nav-link-item.btn-profile {
            background: var(--green-nav);
            color: #fff;
            border-color: rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link-item.btn-profile:hover { background: #4a9040; }

        .nav-hamburger {
            display: none;
            background: none;
            border: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
        }

        .mobile-nav-menu {
            display: none;
            position: fixed;
            top: 64px; left: 0; right: 0;
            background: var(--green-dark);
            padding: 12px 20px 16px;
            z-index: 999;
            box-shadow: 0 6px 20px rgba(0,0,0,.2);
            flex-direction: column;
            gap: 6px;
        }

        .mobile-nav-menu.open { display: flex; }
        .mobile-nav-menu .nav-link-item { display: block; padding: 11px 16px; }

        /* ===== PAGE WRAPPER ===== */
        .page-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            padding: 36px 24px 60px;
        }

        /* ===== FLASH ALERTS ===== */
        .alert-loka {
            border-radius: 12px;
            border: none;
            font-size: 0.87rem;
            padding: 12px 16px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .navbar-links { display: none; }
            .nav-hamburger { display: block; }
            .page-wrapper { padding: 24px 16px 50px; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar-lokabuku">
    <a href="{{ route('peminjam.dashboard') }}" class="navbar-brand-wrap">
        <img src="{{ asset('images/logo.png') }}" alt="LokaBuku" style="height:36px;object-fit:contain;">
    </a>

    <div class="navbar-links">
        <a href="{{ route('peminjam.books.index') }}"
        class="nav-link-item {{ request()->routeIs('peminjam.books.*') ? 'active' : '' }}">
            Katalog Buku
        </a>
        <a href="{{ route('peminjam.dashboard') }}"
        class="nav-link-item {{ request()->routeIs('peminjam.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>
        <a href="{{ route('peminjam.fines.index') }}"
        class="nav-link-item {{ request()->routeIs('peminjam.fines.*') ? 'active' : '' }}"
        style="display:flex;align-items:center;gap:5px;">
            Denda
            @php
                $myUnpaidFines = \App\Models\Fine::where('user_id', auth()->id())
                                    ->where('status','unpaid')->count();
            @endphp
            @if($myUnpaidFines > 0)
                <span style="background:#c62828;color:#fff;border-radius:20px;padding:1px 8px;font-size:10px;font-weight:700;">
                    {{ $myUnpaidFines }}
                </span>
            @endif
        </a>
        <div class="dropdown">
            <a href="#" class="nav-link-item btn-profile dropdown-toggle"
            data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle"></i>
                {{ Auth::user()->name }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end mt-1"
                style="border-radius:12px;border:none;box-shadow:0 8px 24px rgba(0,0,0,.12);min-width:180px;">
                <li>
                    <a class="dropdown-item" href="{{ route('peminjam.profile') }}"
                    style="font-size:13px;font-weight:600;color:#1a3318;">
                        <i class="bi bi-person-gear me-2"></i>Edit Profil
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item"
                                style="font-size:13px;font-weight:600;color:#c62828;">
                            <i class="bi bi-box-arrow-left me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <button class="nav-hamburger" id="navHamburger">
        <i class="bi bi-list"></i>
    </button>
</nav>

{{-- Mobile Nav --}}
<div class="mobile-nav-menu" id="mobileNav">
    <a href="{{ route('peminjam.books.index') }}" class="nav-link-item">Katalog Buku</a>
    <a href="{{ route('peminjam.dashboard') }}" class="nav-link-item">Dashboard</a>
    <a href="{{ route('peminjam.fines.index') }}" class="nav-link-item">Denda</a>
    <a href="{{ route('peminjam.profile') }}" class="nav-link-item">Edit Profil</a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="nav-link-item"
                style="background:none;border:none;color:rgba(255,255,255,.75);font-family:inherit;width:100%;text-align:left;cursor:pointer;">
            <i class="bi bi-box-arrow-left me-2"></i>Logout
        </button>
    </form>
</div>

{{-- PAGE WRAPPER --}}
<div class="page-wrapper">

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-loka alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-loka alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')

</div>{{-- /page-wrapper --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Mobile nav toggle
    const hamburger = document.getElementById('navHamburger');
    const mobileNav = document.getElementById('mobileNav');
    hamburger.addEventListener('click', () => {
        mobileNav.classList.toggle('open');
        hamburger.innerHTML = mobileNav.classList.contains('open')
            ? '<i class="bi bi-x-lg"></i>'
            : '<i class="bi bi-list"></i>';
    });
</script>

@stack('scripts')
</body>
</html>
