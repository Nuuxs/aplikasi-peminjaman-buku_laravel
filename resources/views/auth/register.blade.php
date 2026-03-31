<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — LokaBuku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green-dark:  #1e3d1a;
            --green-mid:   #2d5a27;
            --green-light: #e8f5e2;
            --body-bg:     #EEF2E6;
            --text-dark:   #1a3318;
            --text-muted:  #6b8c65;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--body-bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: -120px; left: -120px;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(45,90,39,.12) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -100px; right: -100px;
            width: 350px; height: 350px;
            background: radial-gradient(circle, rgba(45,90,39,.1) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .auth-card {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 24px 64px rgba(30,61,26,.13);
            padding: 40px 40px 36px;
            width: 100%;
            max-width: 440px;
            animation: fadeInUp .5s ease both;
            position: relative;
            z-index: 1;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .logo-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            margin-bottom: 28px;
        }

        .logo-icon {
            width: 40px; height: 40px;
            background: var(--green-mid);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: 18px;
        }

        .logo-name {
            font-family: 'Lora', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--green-mid);
            letter-spacing: .5px;
        }

        .auth-tabs {
            display: flex;
            background: #f0f4e8;
            border-radius: 12px;
            padding: 5px;
            margin-bottom: 28px;
            position: relative;
        }

        .tab-slider {
            position: absolute;
            top: 5px; bottom: 5px;
            left: 5px;
            width: calc(50% - 5px);
            background: var(--green-mid);
            border-radius: 9px;
            transition: transform .35s cubic-bezier(.4,0,.2,1);
            box-shadow: 0 2px 8px rgba(45,90,39,.25);
            z-index: 0;
        }

        .auth-tab {
            flex: 1;
            text-align: center;
            padding: 11px 16px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-muted);
            text-decoration: none;
            border: none;
            background: transparent;
            cursor: pointer;
            position: relative;
            z-index: 1;
            transition: color .2s;
            font-family: inherit;
        }

        .auth-tab.active { color: #fff; }
        .auth-tab:not(.active):hover { color: var(--green-mid); }

        .form-heading { margin-bottom: 22px; }

        .form-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .form-subtitle {
            font-size: 13px;
            color: var(--text-muted);
        }

        .form-group { margin-bottom: 16px; }

        .form-label-loka {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 7px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .input-wrap { position: relative; }

        .input-icon {
            position: absolute;
            left: 13px; top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 15px;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            background: #f7faf4;
            border: 1.5px solid #d4e4c8;
            border-radius: 11px;
            padding: 11px 14px 11px 40px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text-dark);
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .form-input:focus {
            border-color: var(--green-mid);
            box-shadow: 0 0 0 3px rgba(45,90,39,.1);
            background: #fff;
        }

        .form-input.is-invalid {
            border-color: #dc3545;
            box-shadow: 0 0 0 3px rgba(220,53,69,.1);
        }

        .form-input::placeholder { color: #b0c8a8; }

        .invalid-msg {
            font-size: 12px;
            color: #dc3545;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .toggle-pw {
            position: absolute;
            right: 13px; top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 15px;
            padding: 0;
            transition: color .2s;
        }

        .toggle-pw:hover { color: var(--green-mid); }
        .form-input.has-toggle { padding-right: 40px; }

        /* Password strength */
        .pw-strength {
            margin-top: 6px;
            display: none;
        }

        .pw-strength-bar {
            height: 4px;
            border-radius: 4px;
            background: #e0e0e0;
            overflow: hidden;
            margin-bottom: 4px;
        }

        .pw-strength-fill {
            height: 100%;
            border-radius: 4px;
            transition: width .3s, background .3s;
        }

        .pw-strength-label {
            font-size: 11px;
            font-weight: 600;
        }

        .btn-submit {
            width: 100%;
            background: var(--green-mid);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 13px;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: background .2s, transform .15s, box-shadow .2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 6px;
            margin-bottom: 16px;
        }

        .btn-submit:hover {
            background: var(--green-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(45,90,39,.28);
        }

        .btn-submit:disabled {
            opacity: .7;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            text-decoration: none;
            transition: color .2s;
        }

        .back-link:hover { color: var(--green-mid); }

        .spinner {
            width: 18px; height: 18px;
            border: 2px solid rgba(255,255,255,.4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .7s linear infinite;
            display: none;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 480px) {
            .auth-card { padding: 32px 24px 28px; }
            .form-title { font-size: 20px; }
        }
    </style>
</head>
<body>

<div class="auth-card">

    {{-- Logo --}}
    <a href="{{ url('/') }}" class="logo-wrap">
        <img src="{{ asset('images/logo2.png') }}" alt="LokaBuku" style="height:36px;object-fit:contain;">
    </a>

    {{-- Tabs --}}
    <div class="auth-tabs">
        <div class="tab-slider" id="tabSlider"></div>
        <a href="{{ route('login') }}"
           class="auth-tab {{ request()->routeIs('login') ? 'active' : '' }}"
           id="tabLogin">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
        </a>
        <a href="{{ route('register') }}"
           class="auth-tab {{ request()->routeIs('register') ? 'active' : '' }}"
           id="tabRegister">
            <i class="bi bi-person-plus me-1"></i> Daftar
        </a>
    </div>

    {{-- Heading --}}
    <div class="form-heading">
        <h2 class="form-title">Buat Akun Baru</h2>
        <p class="form-subtitle">Daftarkan diri sebagai anggota perpustakaan</p>
    </div>

    {{-- Form --}}
    <form method="POST" action="{{ route('register') }}" id="registerForm">
        @csrf

        {{-- Nama --}}
        <div class="form-group">
            <label class="form-label-loka" for="name">Nama Lengkap</label>
            <div class="input-wrap">
                <i class="bi bi-person input-icon"></i>
                <input type="text" id="name" name="name"
                       class="form-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       required autofocus autocomplete="name">
            </div>
            @error('name')
                <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="form-group">
            <label class="form-label-loka" for="email">Email</label>
            <div class="input-wrap">
                <i class="bi bi-envelope input-icon"></i>
                <input type="email" id="email" name="email"
                       class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com"
                       required autocomplete="username">
            </div>
            @error('email')
                <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        {{-- Password --}}
        <div class="form-group">
            <label class="form-label-loka" for="password">Password</label>
            <div class="input-wrap">
                <i class="bi bi-lock input-icon"></i>
                <input type="password" id="password" name="password"
                       class="form-input has-toggle {{ $errors->has('password') ? 'is-invalid' : '' }}"
                       placeholder="Minimal 8 karakter"
                       required autocomplete="new-password"
                       oninput="checkStrength(this.value)">
                <button type="button" class="toggle-pw" onclick="togglePassword('password', this)">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
            @enderror
            {{-- Password Strength --}}
            <div class="pw-strength" id="pwStrength">
                <div class="pw-strength-bar">
                    <div class="pw-strength-fill" id="pwFill"></div>
                </div>
                <span class="pw-strength-label" id="pwLabel"></span>
            </div>
        </div>

        {{-- Konfirmasi Password --}}
        <div class="form-group">
            <label class="form-label-loka" for="password_confirmation">Konfirmasi Password</label>
            <div class="input-wrap">
                <i class="bi bi-shield-lock input-icon"></i>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="form-input has-toggle"
                       placeholder="Ulangi password"
                       required autocomplete="new-password">
                <button type="button" class="toggle-pw" onclick="togglePassword('password_confirmation', this)">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn-submit" id="submitBtn">
            <span id="btnText">Daftar Sekarang</span>
            <div class="spinner" id="btnSpinner"></div>
        </button>

        {{-- Back --}}
        <a href="{{ url('/') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Tab slider
    const slider   = document.getElementById('tabSlider');
    const tabLogin = document.getElementById('tabLogin');

    function updateSlider() {
        if (tabLogin.classList.contains('active')) {
            slider.style.transform = 'translateX(0)';
        } else {
            slider.style.transform = 'translateX(100%)';
        }
    }

    updateSlider();

    // Toggle password
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon  = btn.querySelector('i');
        if (input.type === 'password') {
            input.type     = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type     = 'password';
            icon.className = 'bi bi-eye';
        }
    }

    // Password strength checker
    function checkStrength(val) {
        const wrap  = document.getElementById('pwStrength');
        const fill  = document.getElementById('pwFill');
        const label = document.getElementById('pwLabel');

        if (!val) { wrap.style.display = 'none'; return; }
        wrap.style.display = 'block';

        let score = 0;
        if (val.length >= 8)            score++;
        if (/[A-Z]/.test(val))          score++;
        if (/[0-9]/.test(val))          score++;
        if (/[^A-Za-z0-9]/.test(val))   score++;

        const levels = [
            { w: '25%',  bg: '#e74c3c', text: 'Lemah',   color: '#e74c3c' },
            { w: '50%',  bg: '#f39c12', text: 'Sedang',  color: '#f39c12' },
            { w: '75%',  bg: '#27ae60', text: 'Kuat',    color: '#27ae60' },
            { w: '100%', bg: '#2ecc71', text: 'Sangat Kuat', color: '#2ecc71' },
        ];

        const lvl        = levels[Math.max(0, score - 1)];
        fill.style.width  = lvl.w;
        fill.style.background = lvl.bg;
        label.textContent = lvl.text;
        label.style.color = lvl.color;
    }

    // Loading state
    document.getElementById('registerForm').addEventListener('submit', function() {
        const btn     = document.getElementById('submitBtn');
        const text    = document.getElementById('btnText');
        const spinner = document.getElementById('btnSpinner');
        btn.disabled          = true;
        text.textContent      = 'Memproses...';
        spinner.style.display = 'block';
    });
</script>
</body>
</html>
