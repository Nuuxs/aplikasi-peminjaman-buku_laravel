@extends('layouts.admin')

@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')

@push('styles')
<style>
    /* ===== BACK ===== */
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--card-bg);
        border: 1px solid var(--accent-dark);
        border-radius: 10px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-dark);
        text-decoration: none;
        transition: all .2s;
        margin-bottom: 22px;
    }

    .btn-back:hover { background: var(--accent-dark); color: var(--text-dark); }

    /* ===== STATUS HEADER ===== */
    .status-header {
        border-radius: 18px;
        padding: 20px 24px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
    }

    .status-header.pending  { background: #e3f2fd; border: 1.5px solid #90caf9; }
    .status-header.approved { background: #fff3e0; border: 1.5px solid #ffcc80; }
    .status-header.returned { background: #e8f5e9; border: 1.5px solid #a5d6a7; }
    .status-header.overdue  { background: #fce4ec; border: 1.5px solid #f48fb1; }
    .status-header.rejected { background: #f5f5f5; border: 1.5px solid #e0e0e0; }

    .status-left { display: flex; align-items: center; gap: 14px; }

    .status-icon {
        width: 48px; height: 48px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .status-header.pending  .status-icon { background: #1565c0; color: #fff; }
    .status-header.approved .status-icon { background: #e65100; color: #fff; }
    .status-header.returned .status-icon { background: #2e7d32; color: #fff; }
    .status-header.overdue  .status-icon { background: #c62828; color: #fff; }
    .status-header.rejected .status-icon { background: #616161; color: #fff; }

    .status-text-main {
        font-size: 16px;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 3px;
    }

    .status-text-sub { font-size: 12px; color: var(--text-muted); }

    .loan-code-badge {
        font-family: 'Courier New', monospace;
        font-size: 13px;
        font-weight: 700;
        background: rgba(0,0,0,.07);
        border-radius: 8px;
        padding: 6px 14px;
        color: var(--text-dark);
    }

    /* ===== ACTION BUTTONS ===== */
    .action-bar {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .btn-act {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-size: 13px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        text-decoration: none;
        transition: all .2s;
    }

    .btn-approve { background: #e8f5e9; color: #2e7d32; }
    .btn-approve:hover { background: #2e7d32; color: #fff; transform: translateY(-1px); }

    .btn-reject  { background: #fce4ec; color: #c62828; }
    .btn-reject:hover  { background: #c62828; color: #fff; transform: translateY(-1px); }

    .btn-return  { background: #fff3e0; color: #e65100; }
    .btn-return:hover  { background: #e65100; color: #fff; transform: translateY(-1px); }

    /* ===== LAYOUT GRID ===== */
    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 16px;
    }

    /* ===== SECTION CARD ===== */
    .section-card {
        background: var(--card-bg);
        border: 1px solid var(--accent-dark);
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 16px;
    }

    .section-card.no-mb { margin-bottom: 0; }

    .section-header {
        padding: 14px 18px;
        border-bottom: 1px solid var(--accent-dark);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-icon {
        width: 30px; height: 30px;
        background: var(--primary-light);
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px;
        color: var(--primary-dark);
        flex-shrink: 0;
    }

    .section-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .section-body { padding: 18px; }

    /* ===== USER INFO ===== */
    .user-card {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 14px;
    }

    .user-avatar-lg {
        width: 52px; height: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        font-weight: 700;
        color: #fff;
        flex-shrink: 0;
    }

    .user-name-lg { font-size: 15px; font-weight: 700; color: var(--text-dark); }
    .user-email-lg { font-size: 12px; color: var(--text-muted); }
    .user-code-lg {
        font-size: 11px;
        font-family: 'Courier New', monospace;
        font-weight: 700;
        color: var(--primary);
        margin-top: 2px;
    }

    /* Info rows */
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid var(--accent-dark);
        font-size: 13px;
    }

    .info-row:last-child { border-bottom: none; padding-bottom: 0; }
    .info-row:first-child { padding-top: 0; }

    .info-row-label { color: var(--text-muted); font-weight: 500; }
    .info-row-value { font-weight: 600; color: var(--text-dark); text-align: right; }
    .info-row-value.danger  { color: #c62828; }
    .info-row-value.success { color: #2e7d32; }
    .info-row-value.mono    { font-family: 'Courier New', monospace; }

    /* ===== BOOK ITEM ===== */
    .book-item {
        display: flex;
        gap: 14px;
        padding: 14px;
        background: #fff;
        border: 1px solid var(--accent-dark);
        border-radius: 12px;
        margin-bottom: 10px;
    }

    .book-item:last-child { margin-bottom: 0; }

    .book-cover-sm {
        width: 60px; min-width: 60px;
        height: 84px;
        border-radius: 8px;
        overflow: hidden;
        background: linear-gradient(135deg, var(--accent-dark), #cec4b0);
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        color: var(--text-muted);
        box-shadow: 2px 2px 8px rgba(0,0,0,.1);
        flex-shrink: 0;
    }

    .book-cover-sm img { width: 100%; height: 100%; object-fit: cover; }

    .book-title-sm {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 5px;
    }

    .book-author-sm {
        font-size: 12px;
        color: var(--text-muted);
        margin-bottom: 8px;
    }

    .copy-tags { display: flex; gap: 6px; flex-wrap: wrap; }

    .copy-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: var(--primary-light);
        color: var(--primary-dark);
        border-radius: 8px;
        padding: 3px 10px;
        font-size: 11px;
        font-weight: 700;
    }

    /* ===== PROGRESS ===== */
    .progress-wrap {
        background: #fff;
        border: 1px solid var(--accent-dark);
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 14px;
    }

    .progress-label-row {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: var(--text-muted);
        font-weight: 600;
        margin-bottom: 8px;
    }

    .progress-track {
        height: 7px;
        background: var(--accent-dark);
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 10px;
    }

    .progress-fill.safe   { background: linear-gradient(90deg, #27ae60, #2ecc71); }
    .progress-fill.warn   { background: linear-gradient(90deg, #f39c12, #f1c40f); }
    .progress-fill.danger { background: linear-gradient(90deg, #e74c3c, #c0392b); }

    /* ===== FINE ===== */
    .fine-card {
        background: #fce4ec;
        border: 1.5px solid #f48fb1;
        border-radius: 12px;
        padding: 14px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .fine-amount { font-size: 20px; font-weight: 800; color: #c62828; }
    .fine-sub    { font-size: 11px; color: #e57373; margin-top: 2px; }

    .badge-paid   { background: #e8f5e9; color: #2e7d32; border-radius: 20px; padding: 4px 14px; font-size: 12px; font-weight: 700; }
    .badge-unpaid { background: #c62828; color: #fff; border-radius: 20px; padding: 4px 14px; font-size: 12px; font-weight: 700; }

    /* ===== TIMELINE ===== */
    .timeline { padding: 2px 0; }

    .timeline-item {
        display: flex;
        gap: 12px;
        padding-bottom: 16px;
        position: relative;
    }

    .timeline-item:last-child { padding-bottom: 0; }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: 13px; top: 28px; bottom: 0;
        width: 2px;
        background: var(--accent-dark);
    }

    .timeline-item:last-child::before { display: none; }

    .t-dot {
        width: 28px; height: 28px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
        z-index: 1;
    }

    .t-done    { background: #e8f5e9; color: #2e7d32; }
    .t-pending { background: #e3f2fd; color: #1565c0; }
    .t-waiting { background: var(--accent-dark); color: var(--text-muted); }
    .t-reject  { background: #fce4ec; color: #c62828; }

    .t-title { font-size: 13px; font-weight: 700; color: var(--text-dark); margin-bottom: 2px; padding-top: 4px; }
    .t-date  { font-size: 11px; color: var(--text-muted); }

    /* ===== MODAL ===== */
    .modal-loka .modal-content { border-radius: 20px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,.15); }
    .modal-loka .modal-header  { border-radius: 20px 20px 0 0; padding: 16px 22px; border: none; }
    .modal-loka .modal-title   { color: #fff; font-size: 14px; font-weight: 700; }
    .modal-loka .btn-close     { filter: brightness(0) invert(1); opacity: .7; }
    .modal-loka .modal-body    { padding: 22px; }
    .modal-loka .modal-footer  { padding: 14px 22px; border-top: 1px solid var(--accent-dark); border-radius: 0 0 20px 20px; }

    .form-label-loka { font-size: 12px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px; display: block; text-transform: uppercase; letter-spacing: .4px; }
    .form-control-loka {
        width: 100%; background: var(--body-bg); border: 1.5px solid var(--accent-dark);
        border-radius: 10px; padding: 10px 14px; font-size: 13px; font-family: inherit;
        color: var(--text-dark); outline: none; transition: border-color .2s;
    }
    .form-control-loka:focus { border-color: var(--primary); }

    .btn-modal-cancel { background: var(--card-bg); color: var(--text-dark); border: 1px solid var(--accent-dark); border-radius: 10px; padding: 8px 18px; font-size: 13px; font-weight: 600; font-family: inherit; cursor: pointer; }
    .btn-modal-approve { background: #2e7d32; color: #fff; border: none; border-radius: 10px; padding: 8px 20px; font-size: 13px; font-weight: 700; font-family: inherit; cursor: pointer; }
    .btn-modal-reject  { background: #c62828; color: #fff; border: none; border-radius: 10px; padding: 8px 20px; font-size: 13px; font-weight: 700; font-family: inherit; cursor: pointer; }
    .btn-modal-return  { background: #e65100; color: #fff; border: none; border-radius: 10px; padding: 8px 20px; font-size: 13px; font-weight: 700; font-family: inherit; cursor: pointer; }

    @media (max-width: 768px) {
        .detail-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

{{-- Back --}}
<a href="{{ route('admin.loans.index') }}" class="btn-back">
    <i class="bi bi-arrow-left"></i> Kembali ke Daftar Peminjaman
</a>

@php
    $dueDate    = \Carbon\Carbon::parse($loan->due_date);
    $loanDate   = \Carbon\Carbon::parse($loan->loan_date);
    $today      = now();
    $daysLeft   = $today->diffInDays($dueDate, false);
    $totalDays  = $loanDate->diffInDays($dueDate);
    $passedDays = $loanDate->diffInDays($today);
    $progress   = $totalDays > 0 ? min(100, ($passedDays / $totalDays) * 100) : 100;
    $progressClass = $daysLeft < 0 ? 'danger' : ($daysLeft <= 3 ? 'warn' : 'safe');

    $statusClass = match($loan->status) {
        'pending'  => 'pending',
        'approved' => $daysLeft < 0 ? 'overdue' : 'approved',
        'returned' => 'returned',
        'overdue'  => 'overdue',
        'rejected' => 'rejected',
        default    => 'pending',
    };

    $statusInfo = match($loan->status) {
        'pending'  => ['icon' => 'bi-hourglass-split',        'text' => 'Menunggu Persetujuan', 'sub' => 'Belum diproses admin'],
        'approved' => $daysLeft < 0
            ? ['icon' => 'bi-exclamation-triangle-fill', 'text' => 'Terlambat ' . abs((int)$daysLeft) . ' Hari', 'sub' => 'Segera konfirmasi pengembalian']
            : ['icon' => 'bi-bookmark-check-fill',       'text' => 'Sedang Dipinjam', 'sub' => 'Sisa ' . (int)$daysLeft . ' hari'],
        'returned' => ['icon' => 'bi-check-circle-fill',      'text' => 'Sudah Dikembalikan', 'sub' => 'Peminjaman selesai'],
        'overdue'  => ['icon' => 'bi-exclamation-triangle-fill', 'text' => 'Terlambat', 'sub' => 'Perlu konfirmasi pengembalian'],
        'rejected' => ['icon' => 'bi-x-circle-fill',          'text' => 'Ditolak', 'sub' => 'Peminjaman ditolak'],
        default    => ['icon' => 'bi-question-circle',         'text' => $loan->status, 'sub' => ''],
    };
@endphp

{{-- Status Header --}}
<div class="status-header {{ $statusClass }}">
    <div class="status-left">
        <div class="status-icon">
            <i class="bi {{ $statusInfo['icon'] }}"></i>
        </div>
        <div>
            <div class="status-text-main">{{ $statusInfo['text'] }}</div>
            <div class="status-text-sub">{{ $statusInfo['sub'] }}</div>
        </div>
    </div>
    <span class="loan-code-badge">{{ $loan->loan_code }}</span>
</div>

{{-- Action Bar --}}
@if($loan->status === 'pending')
    <div class="action-bar">
        <button class="btn-act btn-approve" data-bs-toggle="modal" data-bs-target="#modalApprove">
            <i class="bi bi-check-lg"></i> Setujui Peminjaman
        </button>
        <button class="btn-act btn-reject" data-bs-toggle="modal" data-bs-target="#modalReject">
            <i class="bi bi-x-lg"></i> Tolak Peminjaman
        </button>
    </div>
@elseif(in_array($loan->status, ['approved', 'overdue']))
    <div class="action-bar">
        <button class="btn-act btn-return" data-bs-toggle="modal" data-bs-target="#modalReturn">
            <i class="bi bi-arrow-return-left"></i> Konfirmasi Pengembalian
        </button>
    </div>
@endif

{{-- Progress (aktif) --}}
@if(in_array($loan->status, ['approved', 'overdue']))
    <div class="progress-wrap">
        <div class="progress-label-row">
            @if($daysLeft < 0)
                <span style="color:#c62828;font-weight:700;">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    Terlambat {{ abs((int)$daysLeft) }} hari
                </span>
                <span style="color:#c62828;">Segera konfirmasi pengembalian!</span>
            @else
                <span>Sisa waktu peminjaman</span>
                <span>{{ (int)$daysLeft }} hari lagi</span>
            @endif
        </div>
        <div class="progress-track">
            <div class="progress-fill {{ $progressClass }}" style="width:{{ $progress }}%;"></div>
        </div>
    </div>
@endif

{{-- Grid: Anggota + Info Peminjaman --}}
<div class="detail-grid">

    {{-- Info Anggota --}}
    <div class="section-card no-mb">
        <div class="section-header">
            <div class="section-icon"><i class="bi bi-person-fill"></i></div>
            <span class="section-title">Data Anggota</span>
        </div>
        <div class="section-body">
            <div class="user-card">
                <div class="user-avatar-lg">
                    {{ strtoupper(substr($loan->user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="user-name-lg">{{ $loan->user->name }}</div>
                    <div class="user-email-lg">{{ $loan->user->email }}</div>
                    <div class="user-code-lg">{{ $loan->user->member_code ?? 'Belum ada kode' }}</div>
                </div>
            </div>
            <div class="info-row">
                <span class="info-row-label">No. Telepon</span>
                <span class="info-row-value">{{ $loan->user->phone ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-row-label">Alamat</span>
                <span class="info-row-value" style="max-width:200px;text-align:right;">
                    {{ $loan->user->address ?? '-' }}
                </span>
            </div>
            <div class="info-row">
                <span class="info-row-label">Status Akun</span>
                <span class="info-row-value">
                    <span style="background:{{ $loan->user->is_active ? '#e8f5e9' : '#f5f5f5' }};color:{{ $loan->user->is_active ? '#2e7d32' : '#616161' }};border-radius:20px;padding:2px 10px;font-size:11px;">
                        {{ $loan->user->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </span>
            </div>
        </div>
    </div>

    {{-- Info Peminjaman --}}
    <div class="section-card no-mb">
        <div class="section-header">
            <div class="section-icon"><i class="bi bi-calendar-check"></i></div>
            <span class="section-title">Informasi Peminjaman</span>
        </div>
        <div class="section-body">
            <div class="info-row">
                <span class="info-row-label">Tanggal Pinjam</span>
                <span class="info-row-value">{{ $loanDate->format('d M Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-row-label">Batas Pengembalian</span>
                <span class="info-row-value {{ $daysLeft < 0 && $loan->status !== 'returned' ? 'danger' : '' }}">
                    {{ $dueDate->format('d M Y') }}
                </span>
            </div>
            @if($loan->return_date)
                <div class="info-row">
                    <span class="info-row-label">Tgl Dikembalikan</span>
                    <span class="info-row-value success">
                        {{ \Carbon\Carbon::parse($loan->return_date)->format('d M Y') }}
                    </span>
                </div>
            @endif
            <div class="info-row">
                <span class="info-row-label">Durasi</span>
                <span class="info-row-value">{{ $totalDays }} hari</span>
            </div>
            <div class="info-row">
                <span class="info-row-label">Jumlah Eksemplar</span>
                <span class="info-row-value">{{ $loan->loanDetails->count() }} buku</span>
            </div>
            @if($loan->approvedBy)
                <div class="info-row">
                    <span class="info-row-label">Disetujui Oleh</span>
                    <span class="info-row-value">{{ $loan->approvedBy->name }}</span>
                </div>
            @endif
        </div>
    </div>

</div>

{{-- Buku yang Dipinjam --}}
<div class="section-card">
    <div class="section-header">
        <div class="section-icon"><i class="bi bi-journals"></i></div>
        <span class="section-title">Buku yang Dipinjam</span>
    </div>
    <div class="section-body">
        @foreach($loan->loanDetails as $detail)
            @php $book = $detail->book; @endphp
            <div class="book-item">
                <div class="book-cover-sm">
                    @if($book?->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
                    @else
                        <i class="bi bi-book"></i>
                    @endif
                </div>
                <div style="flex:1;">
                    <div class="book-title-sm">{{ $book->title ?? '-' }}</div>
                    <div class="book-author-sm">{{ $book->author ?? '-' }} · {{ $book->category->name ?? '-' }}</div>
                    <div class="copy-tags">
                        @if($detail->bookCopy)
                            <span class="copy-tag">
                                <i class="bi bi-collection-fill" style="font-size:10px;"></i>
                                {{ $detail->bookCopy->copy_code }}
                            </span>
                            @if($detail->bookCopy->rack_code)
                                <span class="copy-tag">
                                    <i class="bi bi-geo-alt-fill" style="font-size:10px;"></i>
                                    Rak {{ $detail->bookCopy->rack_code }}
                                    @if($detail->bookCopy->rack_position)
                                        / {{ $detail->bookCopy->rack_position }}
                                    @endif
                                </span>
                            @endif
                            <span class="copy-tag" style="background:{{ $detail->bookCopy->condition === 'good' ? '#e8f5e9' : '#fce4ec' }};color:{{ $detail->bookCopy->condition === 'good' ? '#2e7d32' : '#c62828' }};">
                                <i class="bi bi-{{ $detail->bookCopy->condition === 'good' ? 'check-circle' : 'exclamation-circle' }}" style="font-size:10px;"></i>
                                {{ ucfirst($detail->bookCopy->condition) }}
                            </span>
                        @else
                            <span class="copy-tag" style="background:#f5f5f5;color:#616161;">
                                Kode eksemplar tidak tersedia
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- Denda --}}
@if($loan->fine)
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon" style="background:#fce4ec;">
                <i class="bi bi-cash-coin" style="color:#c62828;"></i>
            </div>
            <span class="section-title" style="color:#c62828;">Informasi Denda</span>
        </div>
        <div class="section-body">
            <div class="fine-card">
                <div>
                    <div class="fine-amount">Rp {{ number_format($loan->fine->total_amount, 0, ',', '.') }}</div>
                    <div class="fine-sub">
                        {{ $loan->fine->overdue_days }} hari ×
                        Rp {{ number_format($loan->fine->amount_per_day, 0, ',', '.') }}/hari ×
                        {{ $loan->loanDetails->count() }} eksemplar
                    </div>
                </div>
                @if($loan->fine->status === 'paid')
                    <span class="badge-paid">
                        <i class="bi bi-check-circle me-1"></i> Lunas
                        @if($loan->fine->paid_date)
                            · {{ \Carbon\Carbon::parse($loan->fine->paid_date)->format('d M Y') }}
                        @endif
                    </span>
                @else
                    <span class="badge-unpaid">
                        <i class="bi bi-exclamation-circle me-1"></i> Belum Lunas
                    </span>
                @endif
            </div>
        </div>
    </div>
@endif

{{-- Timeline --}}
<div class="section-card">
    <div class="section-header">
        <div class="section-icon"><i class="bi bi-clock-history"></i></div>
        <span class="section-title">Timeline Peminjaman</span>
    </div>
    <div class="section-body">
        <div class="timeline">
            <div class="timeline-item">
                <div class="t-dot t-done"><i class="bi bi-check-lg"></i></div>
                <div>
                    <div class="t-title">Permintaan Diajukan</div>
                    <div class="t-date">{{ $loan->created_at->format('d M Y, H:i') }}</div>
                </div>
            </div>

            @if(in_array($loan->status, ['approved', 'returned', 'overdue']))
                <div class="timeline-item">
                    <div class="t-dot t-done"><i class="bi bi-check-lg"></i></div>
                    <div>
                        <div class="t-title">Disetujui</div>
                        <div class="t-date">
                            Oleh: {{ $loan->approvedBy->name ?? 'Admin' }}
                        </div>
                    </div>
                </div>
            @elseif($loan->status === 'rejected')
                <div class="timeline-item">
                    <div class="t-dot t-reject"><i class="bi bi-x-lg"></i></div>
                    <div>
                        <div class="t-title" style="color:#c62828;">Ditolak</div>
                        <div class="t-date">{{ $loan->updated_at->format('d M Y, H:i') }}</div>
                    </div>
                </div>
            @else
                <div class="timeline-item">
                    <div class="t-dot t-pending"><i class="bi bi-hourglass-split"></i></div>
                    <div>
                        <div class="t-title">Menunggu Persetujuan</div>
                        <div class="t-date">Belum diproses</div>
                    </div>
                </div>
            @endif

            @if($loan->status === 'returned')
                <div class="timeline-item">
                    <div class="t-dot t-done"><i class="bi bi-check-lg"></i></div>
                    <div>
                        <div class="t-title">Buku Dikembalikan</div>
                        <div class="t-date">
                            {{ \Carbon\Carbon::parse($loan->return_date)->format('d M Y') }}
                            @if($loan->fine) · Ada denda @endif
                        </div>
                    </div>
                </div>
            @elseif(in_array($loan->status, ['approved', 'overdue']))
                <div class="timeline-item">
                    <div class="t-dot t-waiting"><i class="bi bi-arrow-return-left"></i></div>
                    <div>
                        <div class="t-title">Menunggu Pengembalian</div>
                        <div class="t-date">Batas: {{ $dueDate->format('d M Y') }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Catatan --}}
@if($loan->notes)
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon"><i class="bi bi-chat-text"></i></div>
            <span class="section-title">Catatan</span>
        </div>
        <div class="section-body">
            <p style="font-size:13px;color:var(--text-dark);line-height:1.7;font-style:italic;margin:0;">
                {{ $loan->notes }}
            </p>
        </div>
    </div>
@endif


{{-- Modal Setujui --}}
<div class="modal fade modal-loka" id="modalApprove" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#2e7d32;">
                <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Setujui Peminjaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-3">
                <i class="bi bi-check-circle" style="font-size:40px;color:#2e7d32;display:block;margin-bottom:12px;"></i>
                <p style="font-size:14px;color:var(--text-dark);">
                    Setujui peminjaman <strong>{{ $loan->loan_code }}</strong><br>
                    atas nama <strong>{{ $loan->user->name }}</strong>?
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                <form method="POST" action="{{ route('admin.loans.approve', $loan->id) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-modal-approve">
                        <i class="bi bi-check-lg me-1"></i> Ya, Setujui
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tolak --}}
<div class="modal fade modal-loka" id="modalReject" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#c62828;">
                <h5 class="modal-title"><i class="bi bi-x-circle me-2"></i>Tolak Peminjaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.loans.reject', $loan->id) }}">
                @csrf @method('PATCH')
                <div class="modal-body">
                    <div>
                        <label class="form-label-loka">Alasan Penolakan (Opsional)</label>
                        <input type="text" name="reject_reason" class="form-control-loka"
                               placeholder="Contoh: Stok tidak tersedia...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-modal-reject">
                        <i class="bi bi-x-lg me-1"></i> Ya, Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Kembalikan --}}
<div class="modal fade modal-loka" id="modalReturn" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#e65100;">
                <h5 class="modal-title"><i class="bi bi-arrow-return-left me-2"></i>Konfirmasi Pengembalian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-3">
                <i class="bi bi-arrow-return-left" style="font-size:40px;color:#e65100;display:block;margin-bottom:12px;"></i>
                <p style="font-size:14px;color:var(--text-dark);">
                    Konfirmasi pengembalian buku dari<br>
                    <strong>{{ $loan->user->name }}</strong>?
                </p>
                @if($daysLeft < 0)
                    <div style="background:#fce4ec;border:1.5px solid #f48fb1;border-radius:10px;padding:10px 14px;margin-top:12px;font-size:13px;color:#c62828;">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        Terlambat <strong>{{ abs((int)$daysLeft) }} hari</strong> —
                        denda <strong>Rp {{ number_format(abs((int)$daysLeft) * 1000 * $loan->loanDetails->count(), 0, ',', '.') }}</strong> akan dibuat otomatis.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                <form method="POST" action="{{ route('admin.loans.return', $loan->id) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-modal-return">
                        <i class="bi bi-check-lg me-1"></i> Ya, Konfirmasi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
