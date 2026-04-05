<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LokaBuku — Kelola Perpustakaan Dengan Mudah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary:       #2D5A27;
            --primary-light: #4A7C43;
            --primary-pale:  #D4E8CC;
            --bg-main:       #EEF2E6;
            --bg-navbar:     #C8D9B8;
            --bg-card:       #E4EBD8;
            --border-card:   #C2D4AE;
            --text-dark:     #1C3A18;
            --text-muted:    #4D6347;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-main);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* ─── NAVBAR ─── */
        .navbar-loka {
            background: var(--bg-navbar);
            border-bottom: 1.5px solid #B2C9A0;
            padding: 0 clamp(20px, 5vw, 72px);
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .brand-wrap { display: flex; align-items: center; text-decoration: none; }

        .btn-masuk {
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 28px;
            font-size: .88rem;
            font-weight: 700;
            font-family: inherit;
            text-decoration: none;
            transition: background .2s, transform .15s;
        }

        .btn-masuk:hover { background: var(--primary-light); color: #fff; transform: translateY(-1px); }

        /* ─── HERO ─── */
        .hero-section {
            min-height: calc(100vh - 64px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px clamp(20px, 5vw, 72px);
            gap: clamp(40px, 6vw, 100px);
        }

        .hero-left { flex: 1; max-width: 480px; animation: fadeUp .7s ease both; }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--primary-pale);
            color: var(--primary);
            font-size: .75rem;
            font-weight: 700;
            border-radius: 20px;
            padding: 5px 14px;
            margin-bottom: 20px;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .hero-title {
            font-family: 'Lora', serif;
            font-size: clamp(2.4rem, 5vw, 3.8rem);
            font-weight: 700;
            color: var(--primary);
            line-height: 1.1;
            margin-bottom: 10px;
        }

        .hero-title span { font-style: italic; color: var(--primary-light); }

        .hero-subtitle {
            font-size: clamp(.95rem, 1.5vw, 1.1rem);
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 16px;
            line-height: 1.5;
        }

        .hero-desc {
            font-size: .9rem;
            color: var(--text-muted);
            line-height: 1.85;
            margin-bottom: 32px;
        }

        .hero-actions { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }

        .btn-mulai {
            background: var(--primary);
            color: #fff;
            border-radius: 10px;
            padding: 13px 32px;
            font-size: .92rem;
            font-weight: 700;
            font-family: inherit;
            text-decoration: none;
            transition: background .2s, transform .15s, box-shadow .2s;
        }

        .btn-mulai:hover {
            background: var(--primary-light);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(45,90,39,.25);
        }

        .btn-login-link {
            font-size: .88rem;
            font-weight: 600;
            color: var(--text-muted);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: color .2s;
        }

        .btn-login-link:hover { color: var(--primary); }

        /* ─── CAROUSEL ─── */
        .hero-right {
            flex: 1;
            max-width: 400px;
            position: relative;
            padding-bottom: 40px;
            animation: fadeUp .7s .15s ease both;
        }

        .books-stage {
            position: relative;
            height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .book-card {
            position: absolute;
            border-radius: 14px;
            overflow: hidden;
            transition: all .5s cubic-bezier(.34,1.56,.64,1);
            cursor: pointer;
        }

        .book-card img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .book-card.center  { width: 180px; height: 258px; z-index: 3; box-shadow: 0 20px 50px rgba(45,90,39,.28); }
        .book-card.left    { width: 120px; height: 175px; z-index: 2; transform: translateX(-120px) scale(.92); filter: brightness(.82); }
        .book-card.right   { width: 120px; height: 175px; z-index: 2; transform: translateX(120px) scale(.92); filter: brightness(.82); }
        .book-card.far-left  { width: 95px; height: 150px; z-index: 1; transform: translateX(-210px) scale(.8); opacity: .45; }
        .book-card.far-right { width: 95px; height: 150px; z-index: 1; transform: translateX(210px) scale(.8); opacity: .45; }

        .carousel-btn {
            position: absolute;
            top: 50%; transform: translateY(-50%);
            width: 34px; height: 34px;
            background: var(--primary);
            border: none; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(45,90,39,.25);
            transition: background .2s;
            z-index: 10;
        }

        .carousel-btn:hover { background: var(--primary-light); }
        .carousel-btn i { color: #fff; font-size: 13px; }
        .btn-prev { left: -18px; }
        .btn-next { right: -18px; }

        .carousel-dots {
            position: absolute;
            bottom: 0; left: 50%;
            transform: translateX(-50%);
            display: flex; gap: 6px;
        }

        .dot {
            width: 8px; height: 8px;
            border-radius: 4px;
            background: var(--primary);
            opacity: .25;
            border: none; cursor: pointer;
            transition: opacity .3s, width .3s;
            padding: 0;
        }

        .dot.active { opacity: 1; width: 22px; }

        /* ─── STATS ─── */
        .stats-section {
            background: var(--primary);
            padding: 36px clamp(20px,5vw,72px);
            display: flex;
            justify-content: center;
            gap: clamp(40px, 8vw, 100px);
            flex-wrap: wrap;
        }

        .stat-item { text-align: center; }
        .stat-num { display: block; font-size: 2rem; font-weight: 800; color: #fff; line-height: 1.1; }
        .stat-label { font-size: .78rem; color: rgba(255,255,255,.65); font-weight: 500; margin-top: 4px; }

        /* ─── SECTION COMMON ─── */
        .section-wrap { padding: 80px clamp(20px,5vw,72px); }
        .section-wrap.alt { background: #fff; }

        .section-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--primary-pale);
            color: var(--primary);
            font-size: .72rem;
            font-weight: 700;
            border-radius: 20px;
            padding: 4px 12px;
            margin-bottom: 12px;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .section-title {
            font-family: 'Lora', serif;
            font-size: clamp(1.6rem, 3vw, 2.2rem);
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 12px;
            line-height: 1.25;
        }

        .section-desc {
            font-size: .9rem;
            color: var(--text-muted);
            line-height: 1.8;
            max-width: 560px;
        }

        /* ─── FITUR UNGGULAN ─── */
        .feature-card {
            background: #fff;
            border: 1.5px solid var(--border-card);
            border-radius: 18px;
            padding: 30px 26px;
            height: 100%;
            transition: transform .25s, box-shadow .25s;
            position: relative;
            overflow: hidden;
        }

        .feature-card::after {
            content: '';
            position: absolute;
            bottom: -20px; right: -20px;
            width: 80px; height: 80px;
            background: rgba(45,90,39,.04);
            border-radius: 50%;
        }

        .feature-card:hover { transform: translateY(-6px); box-shadow: 0 18px 44px rgba(45,90,39,.13); }

        .feat-icon {
            width: 52px; height: 52px;
            background: var(--primary);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 18px;
        }

        .feat-icon i { color: #fff; font-size: 22px; }
        .feature-card h5 { font-size: 1rem; font-weight: 700; color: var(--text-dark); margin-bottom: 10px; }
        .feature-card p { font-size: .85rem; color: var(--text-muted); line-height: 1.7; margin: 0; }

        /* ─── HOW IT WORKS ─── */
        .step-card {
            text-align: center;
            padding: 10px;
        }

        .step-number {
            width: 56px; height: 56px;
            background: var(--primary);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            font-weight: 800;
            color: #fff;
            margin: 0 auto 18px;
            position: relative;
        }

        .step-number::after {
            content: '';
            position: absolute;
            top: 50%; left: 100%;
            width: 100%;
            height: 2px;
            background: var(--border-card);
        }

        .step-card:last-child .step-number::after { display: none; }

        .step-icon-wrap {
            width: 80px; height: 80px;
            background: var(--bg-card);
            border: 2px solid var(--border-card);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
            font-size: 32px;
            color: var(--primary);
            transition: background .2s, transform .2s;
        }

        .step-card:hover .step-icon-wrap {
            background: var(--primary);
            color: #fff;
            transform: translateY(-4px);
        }

        .step-title { font-size: .95rem; font-weight: 700; color: var(--text-dark); margin-bottom: 8px; }
        .step-desc  { font-size: .83rem; color: var(--text-muted); line-height: 1.65; }

        /* ─── VISI MISI ─── */
        .visi-card {
            background: var(--primary);
            border-radius: 20px;
            padding: 36px 32px;
            color: #fff;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .visi-card::before {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 160px; height: 160px;
            background: rgba(255,255,255,.06);
            border-radius: 50%;
        }

        .visi-card::after {
            content: '';
            position: absolute;
            bottom: -50px; left: -20px;
            width: 120px; height: 120px;
            background: rgba(255,255,255,.04);
            border-radius: 50%;
        }

        .visi-card-icon {
            width: 48px; height: 48px;
            background: rgba(255,255,255,.15);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            margin-bottom: 18px;
            position: relative;
            z-index: 1;
        }

        .visi-card-title {
            font-family: 'Lora', serif;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
        }

        .visi-card-desc {
            font-size: .88rem;
            color: rgba(255,255,255,.8);
            line-height: 1.75;
            position: relative;
            z-index: 1;
        }

        .misi-card {
            background: #fff;
            border: 1.5px solid var(--border-card);
            border-radius: 20px;
            padding: 36px 32px;
            height: 100%;
        }

        .misi-title {
            font-family: 'Lora', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .misi-title i {
            width: 40px; height: 40px;
            background: var(--primary-pale);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: var(--primary);
            font-size: 18px;
            flex-shrink: 0;
        }

        .misi-list { list-style: none; padding: 0; margin: 0; }

        .misi-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid var(--border-card);
            font-size: .88rem;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .misi-list li:last-child { border-bottom: none; }

        .misi-list li i {
            color: var(--primary);
            font-size: 16px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        /* ─── KOLEKSI BUKU ─── */
        .book-showcase-card {
            background: #fff;
            border: 1.5px solid var(--border-card);
            border-radius: 16px;
            overflow: hidden;
            transition: transform .25s, box-shadow .25s;
        }

        .book-showcase-card:hover { transform: translateY(-5px); box-shadow: 0 16px 40px rgba(45,90,39,.13); }

        .book-cover-showcase {
            aspect-ratio: 3/4;
            overflow: hidden;
            background: linear-gradient(135deg, #ddd5c2, #cec4b0);
            display: flex; align-items: center; justify-content: center;
            font-size: 40px;
            color: #b0a590;
        }

        .book-cover-showcase img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .book-showcase-info { padding: 14px 16px; }
        .book-showcase-cat  { font-size: .7rem; font-weight: 700; color: var(--primary); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 5px; }
        .book-showcase-title { font-size: .9rem; font-weight: 700; color: var(--text-dark); margin-bottom: 3px; }
        .book-showcase-author { font-size: .78rem; color: var(--text-muted); }

        /* ─── CTA SECTION ─── */
        .cta-section {
            background: linear-gradient(135deg, var(--primary) 0%, #1a3318 100%);
            padding: 80px clamp(20px,5vw,72px);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -60px; left: -60px;
            width: 300px; height: 300px;
            background: rgba(255,255,255,.04);
            border-radius: 50%;
        }

        .cta-section::after {
            content: '';
            position: absolute;
            bottom: -80px; right: -40px;
            width: 250px; height: 250px;
            background: rgba(255,255,255,.03);
            border-radius: 50%;
        }

        .cta-title {
            font-family: 'Lora', serif;
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 700;
            color: #fff;
            margin-bottom: 14px;
            position: relative;
            z-index: 1;
        }

        .cta-desc {
            font-size: .95rem;
            color: rgba(255,255,255,.7);
            margin-bottom: 36px;
            max-width: 480px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.75;
            position: relative;
            z-index: 1;
        }

        .cta-btns {
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        .btn-cta-primary {
            background: #fff;
            color: var(--primary);
            border-radius: 10px;
            padding: 13px 36px;
            font-size: .92rem;
            font-weight: 700;
            font-family: inherit;
            text-decoration: none;
            transition: background .2s, transform .15s;
        }

        .btn-cta-primary:hover { background: var(--primary-pale); color: var(--primary); transform: translateY(-2px); }

        .btn-cta-secondary {
            background: transparent;
            color: rgba(255,255,255,.85);
            border: 1.5px solid rgba(255,255,255,.3);
            border-radius: 10px;
            padding: 13px 32px;
            font-size: .92rem;
            font-weight: 600;
            font-family: inherit;
            text-decoration: none;
            transition: all .2s;
        }

        .btn-cta-secondary:hover { background: rgba(255,255,255,.1); color: #fff; border-color: rgba(255,255,255,.5); }

        /* ─── FOOTER ─── */
        .footer-loka {
            background: var(--bg-navbar);
            border-top: 1.5px solid #B2C9A0;
            padding: 32px clamp(20px,5vw,72px) 24px;
        }

        .footer-top {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            margin-bottom: 28px;
            padding-bottom: 28px;
            border-bottom: 1px solid var(--border-card);
        }

        .footer-brand { flex: 1; min-width: 200px; }
        .footer-brand-desc { font-size: .83rem; color: var(--text-muted); line-height: 1.7; margin-top: 10px; max-width: 260px; }

        .footer-links { flex: 1; min-width: 140px; }
        .footer-links-title { font-size: .8rem; font-weight: 700; color: var(--text-dark); text-transform: uppercase; letter-spacing: .6px; margin-bottom: 12px; }
        .footer-links ul { list-style: none; padding: 0; }
        .footer-links ul li { margin-bottom: 8px; }
        .footer-links ul li a { font-size: .83rem; color: var(--text-muted); text-decoration: none; transition: color .2s; }
        .footer-links ul li a:hover { color: var(--primary); }

        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .footer-copy { font-size: .78rem; color: var(--text-muted); }

        /* ─── ANIMATIONS ─── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .reveal { opacity: 0; transform: translateY(32px); transition: opacity .6s ease, transform .6s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 900px) {
            .hero-section { flex-direction: column; padding: 48px 24px; min-height: auto; gap: 48px; }
            .hero-left, .hero-right { max-width: 100%; }
            .hero-left { text-align: center; }
            .hero-actions { justify-content: center; }
            .step-number::after { display: none; }
        }

        @media (max-width: 576px) {
            .book-card.far-left, .book-card.far-right { display: none; }
            .books-stage { height: 280px; }
            .book-card.center { width: 160px; height: 230px; }
            .book-card.left, .book-card.right { width: 100px; height: 150px; }
            .section-wrap { padding: 56px 20px; }
            .footer-top { flex-direction: column; gap: 24px; }
            .footer-bottom { justify-content: center; text-align: center; }
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar-loka">
    <a href="{{ url('/') }}" class="brand-wrap">
        <img src="{{ asset('images/logo2.png') }}" alt="LokaBuku" style="height:36px;object-fit:contain;">
    </a>
    <a href="{{ route('login') }}" class="btn-masuk">Masuk</a>
</nav>

{{-- HERO --}}
<section class="hero-section">
    <div class="hero-left">
        <span class="hero-eyebrow">
            <i class="bi bi-stars"></i> Sistem Perpustakaan Digital
        </span>
        <h1 class="hero-title">
            Kelola Perpustakaan<br>
            <span>Dengan Mudah</span>
        </h1>
        <p class="hero-subtitle">Akses katalog, pinjam buku, dan pantau koleksi dari mana saja.</p>
        <p class="hero-desc">
            Platform perpustakaan digital yang modern dan efisien. Dirancang untuk memudahkan pengelolaan buku, anggota, dan peminjaman secara terpadu.
        </p>
        <div class="hero-actions">
            <a href="{{ route('register') }}" class="btn-mulai">Mulai Sekarang</a>
            <a href="{{ route('login') }}" class="btn-login-link">
                Sudah punya akun? <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="hero-right">
        <div style="position:relative;">
            <div class="books-stage" id="booksStage"></div>
            <button class="carousel-btn btn-prev" id="btnPrev"><i class="bi bi-chevron-left"></i></button>
            <button class="carousel-btn btn-next" id="btnNext"><i class="bi bi-chevron-right"></i></button>
        </div>
        <div class="carousel-dots" id="carouselDots"></div>
    </div>
</section>

{{-- STATS --}}
<div class="stats-section">
    <div class="stat-item">
        <span class="stat-num">1.000+</span>
        <span class="stat-label">Koleksi Buku</span>
    </div>
    <div class="stat-item">
        <span class="stat-num">500+</span>
        <span class="stat-label">Anggota Aktif</span>
    </div>
    <div class="stat-item">
        <span class="stat-num">7 Hari</span>
        <span class="stat-label">Durasi Peminjaman</span>
    </div>
    <div class="stat-item">
        <span class="stat-num">99%</span>
        <span class="stat-label">Kepuasan Anggota</span>
    </div>
</div>

{{-- FITUR UNGGULAN --}}
<section class="section-wrap">
    <div class="text-center mb-5 reveal">
        <span class="section-tag"><i class="bi bi-grid-3x3-gap"></i> Fitur</span>
        <h2 class="section-title">Fitur Unggulan LokaBuku</h2>
        <p class="section-desc mx-auto">Semua yang kamu butuhkan untuk mengelola perpustakaan modern dalam satu platform.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-12 col-md-4 reveal">
            <div class="feature-card">
                <div class="feat-icon"><i class="bi bi-journal-text"></i></div>
                <h5>Katalog Digital</h5>
                <p>Telusuri ribuan koleksi buku dengan fitur pencarian cepat, filter kategori, dan informasi ketersediaan stok secara real-time.</p>
            </div>
        </div>
        <div class="col-12 col-md-4 reveal">
            <div class="feature-card">
                <div class="feat-icon"><i class="bi bi-arrow-left-right"></i></div>
                <h5>Peminjaman Mudah</h5>
                <p>Proses peminjaman praktis dengan kode eksemplar unik. Ketahui letak rak buku dan ambil sendiri tanpa antri di meja petugas.</p>
            </div>
        </div>
        <div class="col-12 col-md-4 reveal">
            <div class="feature-card">
                <div class="feat-icon"><i class="bi bi-file-earmark-bar-graph"></i></div>
                <h5>Laporan & Denda</h5>
                <p>Kelola denda keterlambatan secara otomatis dan ekspor laporan aktivitas perpustakaan lengkap dalam format PDF kapan saja.</p>
            </div>
        </div>
    </div>
</section>

{{-- CARA KERJA --}}
<section class="section-wrap alt">
    <div class="text-center mb-5 reveal">
        <span class="section-tag"><i class="bi bi-signpost-2"></i> Alur</span>
        <h2 class="section-title">Cara Kerja LokaBuku</h2>
        <p class="section-desc mx-auto">Proses peminjaman buku yang sederhana dan transparan dari awal hingga akhir.</p>
    </div>

    <div class="row g-4 reveal">
        <div class="col-6 col-md-3">
            <div class="step-card">
                <div class="step-icon-wrap">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <div class="step-title">Daftar Akun</div>
                <div class="step-desc">Buat akun anggota dan lengkapi data diri untuk mendapatkan kode anggota unik.</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="step-card">
                <div class="step-icon-wrap">
                    <i class="bi bi-search"></i>
                </div>
                <div class="step-title">Cari Buku</div>
                <div class="step-desc">Telusuri katalog buku yang tersedia, cek stok dan letak rak secara langsung.</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="step-card">
                <div class="step-icon-wrap">
                    <i class="bi bi-bookmark-check-fill"></i>
                </div>
                <div class="step-title">Ajukan Pinjam</div>
                <div class="step-desc">Pilih eksemplar buku, ajukan peminjaman, dan tunggu persetujuan dari admin.</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="step-card">
                <div class="step-icon-wrap">
                    <i class="bi bi-arrow-return-left"></i>
                </div>
                <div class="step-title">Kembalikan</div>
                <div class="step-desc">Kembalikan buku sebelum jatuh tempo untuk menghindari denda keterlambatan.</div>
            </div>
        </div>
    </div>
</section>

{{-- VISI MISI --}}
<section class="section-wrap">
    <div class="text-center mb-5 reveal">
        <span class="section-tag"><i class="bi bi-eye"></i> Tentang Kami</span>
        <h2 class="section-title">Visi & Misi LokaBuku</h2>
        <p class="section-desc mx-auto">Berkomitmen menghadirkan layanan perpustakaan digital yang inklusif dan mudah diakses oleh semua kalangan.</p>
    </div>

    <div class="row g-4 reveal">
        <div class="col-12 col-md-5">
            <div class="visi-card">
                <div class="visi-card-icon"><i class="bi bi-eye-fill"></i></div>
                <div class="visi-card-title">Visi</div>
                <div class="visi-card-desc">
                    Menjadi platform perpustakaan digital terpercaya yang menghubungkan masyarakat dengan ilmu pengetahuan melalui teknologi modern, sehingga budaya membaca semakin berkembang dan mudah diakses oleh semua kalangan.
                </div>
            </div>
        </div>
        <div class="col-12 col-md-7">
            <div class="misi-card">
                <div class="misi-title">
                    <i class="bi bi-bullseye"></i>
                    Misi
                </div>
                <ul class="misi-list">
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        Menyediakan sistem pengelolaan perpustakaan yang modern, efisien, dan mudah digunakan oleh admin maupun anggota.
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        Memudahkan proses peminjaman buku dengan sistem kode eksemplar dan informasi letak rak yang jelas.
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        Mendorong budaya membaca melalui kemudahan akses katalog buku secara digital kapan saja dan di mana saja.
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        Meningkatkan transparansi pengelolaan perpustakaan melalui laporan dan data statistik yang akurat.
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        Memberikan pengalaman layanan perpustakaan yang menyenangkan dan bebas hambatan bagi seluruh pengguna.
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- KOLEKSI BUKU --}}
<section class="section-wrap alt">
    <div class="text-center mb-5 reveal">
        <span class="section-tag"><i class="bi bi-collection-fill"></i> Koleksi</span>
        <h2 class="section-title">Koleksi Buku Pilihan</h2>
        <p class="section-desc mx-auto">Dari fiksi, sains, teknologi, hingga sejarah — temukan buku favoritmu di katalog kami.</p>
    </div>

    <div class="row g-3 reveal">
        @php
            $showcaseBooks = [
                ['cover' => 'https://covers.openlibrary.org/b/id/8739161-L.jpg', 'title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'cat' => 'Fiksi'],
                ['cover' => 'https://covers.openlibrary.org/b/id/9255566-L.jpg', 'title' => 'Bumi Manusia', 'author' => 'Pramoedya A.T.', 'cat' => 'Sastra'],
                ['cover' => 'https://covers.openlibrary.org/b/id/8739084-L.jpg', 'title' => 'Sapiens', 'author' => 'Yuval Noah Harari', 'cat' => 'Sejarah'],
                ['cover' => 'https://covers.openlibrary.org/b/id/10522270-L.jpg', 'title' => 'Atomic Habits', 'author' => 'James Clear', 'cat' => 'Pengembangan Diri'],
                ['cover' => 'https://covers.openlibrary.org/b/id/8325935-L.jpg', 'title' => 'The Alchemist', 'author' => 'Paulo Coelho', 'cat' => 'Fiksi'],
                ['cover' => 'https://covers.openlibrary.org/b/id/10110415-L.jpg', 'title' => 'Harry Potter', 'author' => 'J.K. Rowling', 'cat' => 'Fantasi'],
            ];
        @endphp

        @foreach($showcaseBooks as $b)
            <div class="col-6 col-md-4 col-lg-2">
                <div class="book-showcase-card">
                    <div class="book-cover-showcase">
                        <img src="{{ $b['cover'] }}" alt="{{ $b['title'] }}"
                             onerror="this.style.display='none'">
                    </div>
                    <div class="book-showcase-info">
                        <div class="book-showcase-cat">{{ $b['cat'] }}</div>
                        <div class="book-showcase-title">{{ $b['title'] }}</div>
                        <div class="book-showcase-author">{{ $b['author'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="text-center mt-5 reveal">
        <a href="{{ route('login') }}" class="btn-mulai">
            <i class="bi bi-journals me-2"></i>Lihat Semua Koleksi
        </a>
    </div>
</section>

{{-- CTA --}}
<section class="cta-section reveal">
    <h2 class="cta-title">Siap Bergabung dengan LokaBuku?</h2>
    <p class="cta-desc">
        Daftarkan diri sekarang dan nikmati kemudahan meminjam buku kapan saja, di mana saja. Gratis untuk semua anggota perpustakaan.
    </p>
    <div class="cta-btns">
        <a href="{{ route('register') }}" class="btn-cta-primary">
            <i class="bi bi-person-plus me-1"></i> Daftar Sekarang
        </a>
        <a href="{{ route('login') }}" class="btn-cta-secondary">
            <i class="bi bi-box-arrow-in-right me-1"></i> Login
        </a>
    </div>
</section>

{{-- FOOTER --}}
<footer class="footer-loka">
    <div class="footer-top">
        <div class="footer-brand">
            <img src="{{ asset('images/logo2.png') }}" alt="LokaBuku" style="height:32px;object-fit:contain;margin-bottom:10px;">
            <div class="footer-brand-desc">
                Platform perpustakaan digital yang modern untuk memudahkan pengelolaan buku dan peminjaman secara terpadu.
            </div>
        </div>
        <div class="footer-links">
            <div class="footer-links-title">Menu</div>
            <ul>
                <li><a href="{{ route('login') }}">Masuk</a></li>
                <li><a href="{{ route('register') }}">Daftar</a></li>
            </ul>
        </div>
        <div class="footer-links">
            <div class="footer-links-title">Fitur</div>
            <ul>
                <li><a href="#">Katalog Buku</a></li>
                <li><a href="#">Peminjaman</a></li>
                <li><a href="#">Laporan PDF</a></li>
            </ul>
        </div>
        <div class="footer-links">
            <div class="footer-links-title">Kontak</div>
            <ul>
                <li><a href="#">lokabuku@email.com</a></li>
                <li><a href="#">Yogyakarta, Indonesia</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p class="footer-copy">&copy; {{ date('Y') }} LokaBuku. Semua hak dilindungi.</p>
        
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Carousel
    const books = [
        { cover: 'https://covers.openlibrary.org/b/id/8739161-L.jpg' },
        { cover: 'https://covers.openlibrary.org/b/id/9255566-L.jpg' },
        { cover: 'https://covers.openlibrary.org/b/id/8739084-L.jpg' },
        { cover: 'https://covers.openlibrary.org/b/id/10522270-L.jpg' },
        { cover: 'https://covers.openlibrary.org/b/id/8325935-L.jpg' },
        { cover: 'https://covers.openlibrary.org/b/id/10110415-L.jpg' },
    ];

    const fallbackColors = ['#3D6B38','#2D5A27','#5A8C52','#4A7C43','#6B9E5E','#355F30'];
    let current = 0;
    const total = books.length;
    const stage    = document.getElementById('booksStage');
    const dotsWrap = document.getElementById('carouselDots');

    const cards = books.map((b, i) => {
        const div = document.createElement('div');
        div.className = 'book-card';
        const img = document.createElement('img');
        img.src = b.cover;
        img.alt = 'Buku ' + (i + 1);
        img.onerror = function() {
            this.style.display = 'none';
            div.style.background = fallbackColors[i % fallbackColors.length];
        };
        div.appendChild(img);
        div.addEventListener('click', () => { current = i; render(); });
        stage.appendChild(div);
        return div;
    });

    const dots = books.map((_, i) => {
        const btn = document.createElement('button');
        btn.className = 'dot';
        btn.addEventListener('click', () => { current = i; render(); });
        dotsWrap.appendChild(btn);
        return btn;
    });

    function getPos(index) {
        const diff = (index - current + total) % total;
        if (diff === 0)       return 'center';
        if (diff === 1)       return 'right';
        if (diff === total-1) return 'left';
        if (diff === 2)       return 'far-right';
        if (diff === total-2) return 'far-left';
        return 'hidden';
    }

    function render() {
        cards.forEach((card, i) => {
            const pos = getPos(i);
            card.className = 'book-card ' + pos;
            card.style.opacity = pos === 'hidden' ? '0' : '';
        });
        dots.forEach((dot, i) => dot.classList.toggle('active', i === current));
    }

    document.getElementById('btnPrev').addEventListener('click', () => { current = (current - 1 + total) % total; render(); });
    document.getElementById('btnNext').addEventListener('click', () => { current = (current + 1) % total; render(); });
    setInterval(() => { current = (current + 1) % total; render(); }, 3500);
    render();

    // Scroll reveal
    const reveals = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => entry.target.classList.add('visible'), i * 80);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    reveals.forEach(el => observer.observe(el));
</script>
</body>
</html>
