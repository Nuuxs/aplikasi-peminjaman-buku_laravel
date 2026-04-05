@extends('layouts.peminjam')

@section('title', 'Profil Saya')

@push('styles')
<style>
    .profile-wrap {
        max-width: 680px;
        margin: 0 auto;
    }

    /* ===== HEADING ===== */
    .page-heading {
        text-align: center;
        margin-bottom: 32px;
    }

    .page-heading h1 {
        font-family: 'Lora', serif;
        font-size: clamp(24px, 4vw, 34px);
        font-weight: 700;
        color: var(--green-mid);
    }

    .page-heading p {
        font-size: 13px;
        color: var(--text-muted);
        margin-top: 6px;
    }

    /* ===== PROFILE AVATAR CARD ===== */
    .avatar-card {
        background: linear-gradient(135deg, var(--green-mid) 0%, var(--green-dark) 100%);
        border-radius: 20px;
        padding: 28px 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }

    .avatar-card::before {
        content: '';
        position: absolute;
        top: -30px; right: -30px;
        width: 130px; height: 130px;
        background: rgba(255,255,255,.06);
        border-radius: 50%;
    }

    .avatar-card::after {
        content: '';
        position: absolute;
        bottom: -40px; left: 30px;
        width: 100px; height: 100px;
        background: rgba(255,255,255,.04);
        border-radius: 50%;
    }

    .avatar-circle {
        width: 72px; height: 72px;
        background: rgba(255,255,255,.2);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 30px;
        color: #fff;
        flex-shrink: 0;
        border: 2.5px solid rgba(255,255,255,.3);
    }

    .avatar-info-name {
        font-size: 18px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 4px;
    }

    .avatar-info-email {
        font-size: 13px;
        color: rgba(255,255,255,.7);
        margin-bottom: 6px;
    }

    .avatar-info-code {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,.15);
        color: #fff;
        border-radius: 20px;
        padding: 3px 12px;
        font-size: 11px;
        font-weight: 600;
    }

    /* ===== STATUS CARD ===== */
    .status-card {
        border-radius: 14px;
        padding: 14px 18px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 13px;
        font-weight: 500;
    }

    .status-card.incomplete {
        background: #fff8e1;
        border: 1.5px solid #ffe082;
        color: #856404;
    }

    .status-card.complete {
        background: #e8f5e9;
        border: 1.5px solid #a5d6a7;
        color: #2e7d32;
    }

    .status-card i { font-size: 20px; flex-shrink: 0; }

    /* ===== FORM CARD ===== */
    .form-card {
        background: var(--cream);
        border: 1.5px solid var(--cream-border);
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 16px;
    }

    .form-card-header {
        padding: 16px 22px;
        border-bottom: 1px solid var(--cream-border);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-card-icon {
        width: 36px; height: 36px;
        background: var(--green-light);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: var(--green-mid);
        font-size: 16px;
        flex-shrink: 0;
    }

    .form-card-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .form-card-subtitle {
        font-size: 11px;
        color: var(--text-muted);
        margin-top: 1px;
    }

    .form-card-body { padding: 22px; }

    /* ===== FORM ELEMENTS ===== */
    .form-group { margin-bottom: 18px; }

    .form-label-loka {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 7px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .form-label-loka .required {
        color: #e74c3c;
        margin-left: 2px;
    }

    .form-control-loka {
        width: 100%;
        background: #fff;
        border: 1.5px solid var(--cream-border);
        border-radius: 12px;
        padding: 11px 14px;
        font-size: 14px;
        font-family: inherit;
        color: var(--text-dark);
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .form-control-loka:focus {
        border-color: var(--green-mid);
        box-shadow: 0 0 0 3px rgba(45,90,39,.1);
    }

    .form-control-loka::placeholder { color: #bbc8b7; }

    .form-control-loka:disabled {
        background: #f5f5f5;
        color: var(--text-muted);
        cursor: not-allowed;
    }

    textarea.form-control-loka {
        resize: vertical;
        min-height: 90px;
    }

    .form-hint {
        font-size: 11px;
        color: var(--text-muted);
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .form-error {
        font-size: 11px;
        color: #e74c3c;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* ===== PROGRESS BAR ===== */
    .profile-progress-wrap { margin-bottom: 20px; }

    .progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 6px;
    }

    .progress-bar-wrap {
        height: 8px;
        background: var(--cream-dark);
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-bar-fill {
        height: 100%;
        border-radius: 10px;
        background: linear-gradient(90deg, var(--green-mid), #5aac50);
        transition: width .6s ease;
    }

    /* ===== SUBMIT BUTTON ===== */
    .btn-save {
        width: 100%;
        background: var(--green-mid);
        color: #fff;
        border: none;
        border-radius: 14px;
        padding: 13px;
        font-size: 14px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        transition: background .2s, transform .15s, box-shadow .2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-bottom: 24px;
    }

    .btn-save:hover {
        background: var(--green-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(45,90,39,.25);
    }

    .btn-save.btn-password {
        background: #1565c0;
    }

    .btn-save.btn-password:hover {
        background: #0d47a1;
        box-shadow: 0 8px 24px rgba(21,101,192,.25);
    }

    /* Divider */
    .section-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 8px 0 24px;
        color: var(--text-muted);
        font-size: 12px;
        font-weight: 600;
    }

    .section-divider::before,
    .section-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--cream-border);
    }

    /* ===== ANIMATIONS ===== */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .anim   { animation: fadeInUp .4s ease both; }
    .anim-1 { animation-delay: .05s; }
    .anim-2 { animation-delay: .10s; }
    .anim-3 { animation-delay: .15s; }
    .anim-4 { animation-delay: .20s; }
    .anim-5 { animation-delay: .25s; }
</style>
@endpush

@section('content')

<div class="profile-wrap">

    {{-- Page Heading --}}
    <div class="page-heading anim anim-1">
        <h1>Profil Saya</h1>
        <p>Lengkapi data dirimu untuk dapat meminjam buku</p>
    </div>

    {{-- Avatar Card --}}
    <div class="avatar-card anim anim-1">
        <div class="avatar-circle">
            <i class="bi bi-person-fill"></i>
        </div>
        <div>
            <div class="avatar-info-name">{{ $user->name }}</div>
            <div class="avatar-info-email">{{ $user->email }}</div>
            @if($user->member_code)
                <span class="avatar-info-code">
                    <i class="bi bi-credit-card-2-front" style="font-size:11px;"></i>
                    {{ $user->member_code }}
                </span>
            @endif
        </div>
    </div>

    {{-- Profile Completeness --}}
    @php
        $fields     = ['name', 'phone', 'address'];
        $filled     = collect($fields)->filter(fn($f) => !empty(trim($user->$f ?? '')))->count();
        $percent    = round(($filled / count($fields)) * 100);
        $isComplete = $filled === count($fields);
    @endphp

    <div class="profile-progress-wrap anim anim-2">
        <div class="progress-label">
            <span>Kelengkapan Profil</span>
            <span>{{ $percent }}%</span>
        </div>
        <div class="progress-bar-wrap">
            <div class="progress-bar-fill" style="width: {{ $percent }}%"></div>
        </div>
    </div>

    {{-- Status Alert --}}
    @if(!$isComplete)
        <div class="status-card incomplete anim anim-2">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                <strong>Profil belum lengkap!</strong><br>
                Lengkapi nomor telepon dan alamat untuk dapat meminjam buku.
            </div>
        </div>
    @else
        <div class="status-card complete anim anim-2">
            <i class="bi bi-check-circle-fill"></i>
            <div>
                <strong>Profil sudah lengkap!</strong><br>
                Kamu sudah bisa meminjam buku di katalog kami.
            </div>
        </div>
    @endif

    {{-- ══════════════════════════
         FORM 1: DATA DIRI
    ══════════════════════════ --}}
    <form method="POST" action="{{ route('peminjam.profile.update') }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="form_type" value="profile">

        <div class="form-card anim anim-3">
            <div class="form-card-header">
                <div class="form-card-icon"><i class="bi bi-person-fill"></i></div>
                <div>
                    <div class="form-card-title">Data Diri</div>
                    <div class="form-card-subtitle">Informasi dasar akun kamu</div>
                </div>
            </div>
            <div class="form-card-body">

                {{-- Nama --}}
                <div class="form-group">
                    <label class="form-label-loka">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control-loka"
                           value="{{ old('name', $user->name) }}"
                           placeholder="Masukkan nama lengkap" required>
                    @error('name')
                        <div class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                {{-- Email (readonly) --}}
                <div class="form-group">
                    <label class="form-label-loka">Email</label>
                    <input type="email" class="form-control-loka" value="{{ $user->email }}" disabled>
                    <div class="form-hint"><i class="bi bi-info-circle"></i> Email tidak dapat diubah</div>
                </div>

                {{-- Kode Anggota (readonly) --}}
                @if($user->member_code)
                <div class="form-group">
                    <label class="form-label-loka">Kode Anggota</label>
                    <input type="text" class="form-control-loka" value="{{ $user->member_code }}" disabled>
                </div>
                @endif

                {{-- No. Telepon --}}
                <div class="form-group">
                    <label class="form-label-loka">Nomor Telepon <span class="required">*</span></label>
                    <input type="text" name="phone" class="form-control-loka"
                           value="{{ old('phone', $user->phone) }}"
                           placeholder="Contoh: 08123456789" required>
                    @error('phone')
                        <div class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label-loka">Alamat Lengkap <span class="required">*</span></label>
                    <textarea name="address" class="form-control-loka"
                              placeholder="Masukkan alamat lengkap..." required>{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <div class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        <button type="submit" class="btn-save anim anim-4">
            <i class="bi bi-person-check"></i> Simpan Data Diri
        </button>
    </form>

    {{-- Divider --}}
    <div class="section-divider anim anim-4">
        <i class="bi bi-shield-lock"></i> Keamanan Akun
    </div>

    {{-- ══════════════════════════
         FORM 2: GANTI PASSWORD
    ══════════════════════════ --}}
    <form method="POST" action="{{ route('peminjam.profile.update') }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="form_type" value="password">

        <div class="form-card anim anim-4">
            <div class="form-card-header">
                <div class="form-card-icon"><i class="bi bi-shield-lock-fill"></i></div>
                <div>
                    <div class="form-card-title">Ganti Password</div>
                    <div class="form-card-subtitle">Buat password baru untuk keamanan akunmu</div>
                </div>
            </div>
            <div class="form-card-body">

                <div class="form-group">
                    <label class="form-label-loka">Password Baru <span class="required">*</span></label>
                    <div style="position:relative;">
                        <input type="password" name="password" id="passwordInput"
                               class="form-control-loka" placeholder="Minimal 8 karakter"
                               style="padding-right:44px;" required>
                        <button type="button" onclick="togglePassword('passwordInput', this)"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:16px;">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label-loka">Konfirmasi Password Baru <span class="required">*</span></label>
                    <div style="position:relative;">
                        <input type="password" name="password_confirmation" id="passwordConfirmInput"
                               class="form-control-loka" placeholder="Ulangi password baru"
                               style="padding-right:44px;" required>
                        <button type="button" onclick="togglePassword('passwordConfirmInput', this)"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:16px;">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <button type="submit" class="btn-save btn-password anim anim-5">
            <i class="bi bi-shield-check"></i> Simpan Password
        </button>
    </form>

</div>

@endsection

@push('scripts')
<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon  = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }
</script>
@endpush
