<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan | LokaBuku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:       #2D5A27;
            --primary-light: #4A7C43;
            --bg-main:       #EEF2E6;
            --bg-card:       #E4EBD8;
            --text-dark:     #1C3A18;
            --text-muted:    #4D6347;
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

        .error-illustration {
            margin: 0 auto 28px;
            position: relative;
            width: 120px; height: 120px;
        }

        .book-icon {
            width: 90px; height: 90px;
            background: var(--bg-card);
            border: 2px solid #C2D4AE;
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto;
            animation: float 3s ease-in-out infinite;
        }

        .book-icon i { font-size: 40px; color: var(--primary); }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-10px); }
        }

        .question-mark {
            position: absolute;
            top: -8px; right: -8px;
            width: 32px; height: 32px;
            background: #fff3e0;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
            font-weight: 800;
            color: #e65100;
            border: 2px solid #ffe0b2;
            animation: bounce 1.5s ease infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50%       { transform: scale(1.15); }
        }

        .error-code {
            font-family: 'Lora', serif;
            font-size: 5rem;
            font-weight: 700;
            color: var(--primary);
            line-height: 1;
            opacity: .12;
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

        .url-path {
            display: inline-block;
            background: var(--bg-card);
            border: 1.5px solid #C2D4AE;
            border-radius: 8px;
            padding: 4px 14px;
            font-family: 'Courier New', monospace;
            font-size: .82rem;
            color: var(--text-muted);
            margin-bottom: 24px;
            word-break: break-all;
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
            text-decoration: none;
            margin-bottom: 28px;
        }
    </style>
</head>
<body>

<div class="error-card">
    <span class="error-code">404</span>

    <a href="{{ url('/') }}" class="brand-wrap">
        <img src="{{ asset('images/logo.png') }}" alt="LokaBuku" style="height:32px;object-fit:contain;">
    </a>

    <div class="error-illustration">
        <div class="book-icon">
            <i class="bi bi-journal-x"></i>
        </div>
        <div class="question-mark">?</div>
    </div>

    <h1 class="error-title">Halaman Tidak Ditemukan</h1>
    <p class="error-desc">
        Halaman yang kamu cari tidak ada atau sudah dipindahkan.
        Mungkin URL-nya salah atau halaman sudah dihapus.
    </p>

    <div class="url-path">{{ request()->path() }}</div>

    <div class="btn-wrap">
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="btn-primary">
                    <i class="bi bi-house"></i> Ke Dashboard
                </a>
            @else
                <a href="{{ route('peminjam.dashboard') }}" class="btn-primary">
                    <i class="bi bi-house"></i> Ke Dashboard
                </a>
            @endif
        @else
            <a href="{{ url('/') }}" class="btn-primary">
                <i class="bi bi-house"></i> Ke Beranda
            </a>
        @endauth
        <a href="javascript:history.back()" class="btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

</body>
</html>
