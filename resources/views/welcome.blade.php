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

        .brand-wrap {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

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

        .btn-masuk:hover {
            background: var(--primary-light);
            color: #fff;
            transform: translateY(-1px);
        }

        /* ─── HERO ─── */
        .hero-section {
            min-height: calc(100vh - 64px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px clamp(20px, 5vw, 72px);
            gap: clamp(40px, 6vw, 100px);
        }

        .hero-left {
            flex: 1;
            max-width: 480px;
            animation: fadeUp .7s ease both;
        }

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

        .hero-title span {
            font-style: italic;
            color: var(--primary-light);
        }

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

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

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

        /* ─── HERO RIGHT / CAROUSEL ─── */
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
        .book-card.right   { width: 120px; height: 175px; z-index: 2; transform: translateX(120px)  scale(.92); filter: brightness(.82); }
        .book-card.far-left  { width: 95px;  height: 150px; z-index: 1; transform: translateX(-210px) scale(.8); opacity: .45; }
        .book-card.far-right { width: 95px;  height: 150px; z-index: 1; transform: translateX(210px)  scale(.8); opacity: .45; }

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

        .stat-num {
            display: block;
            font-size: 2rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.1;
        }

        .stat-label {
            font-size: .78rem;
            color: rgba(255,255,255,.65);
            font-weight: 500;
            margin-top: 4px;
        }

        /* ─── FEATURES ─── */
        .features-section {
            padding: 80px clamp(20px,5vw,72px) 90px;
        }

        .section-label {
            text-align: center;
            margin-bottom: 48px;
        }

        .section-label h2 {
            font-family: 'Lora', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .section-label p {
            font-size: .88rem;
            color: var(--text-muted);
        }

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

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 44px rgba(45,90,39,.13);
        }

        .feat-icon {
            width: 52px; height: 52px;
            background: var(--primary);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 18px;
        }

        .feat-icon i { color: #fff; font-size: 22px; }

        .feature-card h5 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        .feature-card p {
            font-size: .85rem;
            color: var(--text-muted);
            line-height: 1.7;
            margin: 0;
        }

        /* ─── FOOTER ─── */
        .footer-loka {
            background: var(--bg-navbar);
            border-top: 1.5px solid #B2C9A0;
            padding: 20px clamp(20px,5vw,72px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .footer-copy {
            font-size: .8rem;
            color: var(--text-muted);
        }

        /* ─── ANIMATIONS ─── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .feature-card { animation: fadeUp .5s ease both; }
        .feature-card:nth-child(1) { animation-delay: .05s; }
        .feature-card:nth-child(2) { animation-delay: .15s; }
        .feature-card:nth-child(3) { animation-delay: .25s; }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 900px) {
            .hero-section { flex-direction: column; padding: 48px 24px; min-height: auto; gap: 48px; }
            .hero-left, .hero-right { max-width: 100%; }
            .hero-left { text-align: center; }
            .hero-actions { justify-content: center; }
        }

        @media (max-width: 576px) {
            .book-card.far-left, .book-card.far-right { display: none; }
            .books-stage { height: 280px; }
            .book-card.center { width: 160px; height: 230px; }
            .book-card.left, .book-card.right { width: 100px; height: 150px; }
            .footer-loka { justify-content: center; text-align: center; }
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

    {{-- Kiri --}}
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

    {{-- Kanan: Carousel --}}
    <div class="hero-right">
        <div style="position:relative;">
            <div class="books-stage" id="booksStage"></div>
            <button class="carousel-btn btn-prev" id="btnPrev">
                <i class="bi bi-chevron-left"></i>
            </button>
            <button class="carousel-btn btn-next" id="btnNext">
                <i class="bi bi-chevron-right"></i>
            </button>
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
        <span class="stat-num">99%</span>
        <span class="stat-label">Kepuasan Anggota</span>
    </div>
</div>

{{-- FITUR UNGGULAN --}}
<section class="features-section">
    <div class="section-label">
        <h2>Fitur Unggulan</h2>
        <p>Semua yang kamu butuhkan untuk mengelola perpustakaan modern</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-12 col-md-4">
            <div class="feature-card">
                <div class="feat-icon"><i class="bi bi-journal-text"></i></div>
                <h5>Katalog Digital</h5>
                <p>Telusuri ribuan koleksi buku dengan fitur pencarian cepat, filter kategori, dan informasi ketersediaan stok secara real-time.</p>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="feature-card">
                <div class="feat-icon"><i class="bi bi-arrow-left-right"></i></div>
                <h5>Peminjaman Mudah</h5>
                <p>Proses peminjaman dan pengembalian buku yang cepat dan praktis. Pantau status, kode eksemplar, serta letak rak buku secara mandiri.</p>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="feature-card">
                <div class="feat-icon"><i class="bi bi-file-earmark-bar-graph"></i></div>
                <h5>Laporan & Denda</h5>
                <p>Kelola denda keterlambatan secara otomatis dan ekspor laporan aktivitas perpustakaan lengkap dalam format PDF kapan saja.</p>
            </div>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer class="footer-loka">
    <a href="{{ url('/') }}" class="brand-wrap">
        <img src="{{ asset('images/logo2.png') }}" alt="LokaBuku" style="height:28px;object-fit:contain;">
    </a>
    <p class="footer-copy">&copy; {{ date('Y') }} LokaBuku. Semua hak dilindungi.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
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
        if (diff === 0)        return 'center';
        if (diff === 1)        return 'right';
        if (diff === total-1)  return 'left';
        if (diff === 2)        return 'far-right';
        if (diff === total-2)  return 'far-left';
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
</script>
</body>
</html>
