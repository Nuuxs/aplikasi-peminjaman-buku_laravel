<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak | LokaBuku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:   #2D5A27;
            --primary-light: #4A7C43;
            --bg-main:   #EEF2E6;
            --bg-card:   #E4EBD8;
            --text-dark: #1C3A18;
            --text-muted:#4D6347;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-main);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        /* Decorative blobs */
        body::before {
            content: '';
            position: fixed;
            top: -100px; left: -100px;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(45,90,39,.1) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -100px; right: -100px;
            width: 350px; height: 350px;
            background: radial-gradient(circle, rgba(45,90,39,.08) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .error-card {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 24px 64px rgba(30,61,26,.12);
            padding: 48px 40px;
            max-width: 480px;
            width: 100%;
            text-align: center;
            animation: fadeInUp .5s ease both;
            position: relative;
            z-index: 1;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .error-icon-wrap {
            width: 90px; height: 90px;
            background: #fce4ec;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            animation: pulse 2s ease infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50%       { transform: scale(1.06); }
        }

        .error-icon-wrap i {
            font-size: 40px;
            color: #c62828;
        }

        .error-code {
            font-family: 'Lora', serif;
            font-size: 5rem;
            font-weight: 700;
            color: var(--primary);
            line-height: 1;
            margin-bottom: 8px;
            opacity: .15;
            position: absolute;
            top: 20px; right: 28px;
        }

        .error-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        .error-desc {
            font-size: .9rem;
            color: var(--text-muted);
            line-height: 1.75;
            margin-bottom: 32px;
        }

        .btn-wrap {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 11px 28px;
            font-size: .88rem;
            font-weight: 700;
            font-family: inherit;
            text-decoration: none;
            transition: background .2s, transform .15s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-primary:hover {
            background: var(--primary-light);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: var(--bg-card);
            color: var(--text-dark);
            border: 1.5px solid #C2D4AE;
            border-radius: 10px;
            padding: 11px 24px;
            font-size: .88rem;
            font-weight: 600;
            font-family: inherit;
            text-decoration: none;
            transition: background .2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-secondary:hover { background: #D4E0C4; color: var(--text-dark); }

        .brand-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            margin-bottom: 28px;
        }

        .brand-icon {
            width: 32px; height: 32px;
            background: var(--primary);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
        }

        .brand-icon i { color: #fff; font-size: 15px; }
        .brand-name { font-weight: 800; color: var(--primary); font-size: .95rem; letter-spacing: .5px; }
    </style>
</head>
<body>

<div class="error-card">
    <span class="error-code">403</span>

    <a href="{{ url('/') }}" class="brand-wrap">
        <img src="{{ asset('images/logo.png') }}" alt="LokaBuku" style="height:32px;object-fit:contain;">
    </a>

    <div class="error-icon-wrap">
        <i class="bi bi-shield-lock-fill"></i>
    </div>

    <h1 class="error-title">Akses Ditolak</h1>
    <p class="error-desc">
        Kamu tidak memiliki izin untuk mengakses halaman ini.
        Pastikan kamu login dengan akun yang sesuai.
    </p>

    <div class="btn-wrap">
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="btn-primary">
                    <i class="bi bi-grid"></i> Ke Dashboard
                </a>
            @else
                <a href="{{ route('peminjam.dashboard') }}" class="btn-primary">
                    <i class="bi bi-house"></i> Ke Dashboard
                </a>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn-primary">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
        @endauth
        <a href="javascript:history.back()" class="btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

</body>
</html>
