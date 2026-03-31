@extends('layouts.peminjam')

@section('title', 'Denda Saya')

@push('styles')
<style>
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

    /* ===== STATS ROW ===== */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: var(--cream);
        border: 1.5px solid var(--cream-border);
        border-radius: 16px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: transform .2s, box-shadow .2s;
    }

    .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }

    .stat-icon {
        width: 46px; height: 46px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .stat-num {
        font-size: 22px;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1;
    }

    .stat-label {
        font-size: 11px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-top: 3px;
    }

    /* ===== ALERT UNPAID ===== */
    .alert-unpaid {
        background: #fce4ec;
        border: 1.5px solid #f48fb1;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .alert-unpaid i { font-size: 22px; color: #c62828; flex-shrink: 0; margin-top: 2px; }

    .alert-unpaid-title { font-size: 14px; font-weight: 700; color: #c62828; margin-bottom: 4px; }
    .alert-unpaid-desc  { font-size: 13px; color: #e57373; line-height: 1.6; }

    /* ===== FINE CARD ===== */
    .fine-card {
        background: var(--cream);
        border: 1.5px solid var(--cream-border);
        border-radius: 18px;
        overflow: hidden;
        margin-bottom: 16px;
        transition: box-shadow .2s;
    }

    .fine-card:hover { box-shadow: var(--shadow-md); }
    .fine-card.unpaid { border-left: 4px solid #c62828; }
    .fine-card.paid   { border-left: 4px solid #27ae60; opacity: .85; }

    /* Card Header */
    .fine-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--cream-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .fine-loan-code {
        font-family: 'Courier New', monospace;
        font-size: 13px;
        font-weight: 700;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .fine-loan-code i { color: var(--green-mid); font-size: 14px; }

    .badge-fine-status {
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .badge-fine-unpaid { background: #fce4ec; color: #c62828; }
    .badge-fine-paid   { background: #e8f5e9; color: #2e7d32; }

    /* Card Body */
    .fine-card-body {
        padding: 18px 20px;
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        align-items: flex-start;
    }

    /* Book info */
    .fine-book {
        display: flex;
        gap: 12px;
        align-items: center;
        flex: 1;
        min-width: 200px;
    }

    .fine-book-cover {
        width: 52px; min-width: 52px;
        height: 72px;
        border-radius: 8px;
        overflow: hidden;
        background: linear-gradient(135deg, var(--cream-dark), #d5cbba);
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        color: var(--text-muted);
        box-shadow: 2px 2px 8px rgba(0,0,0,.1);
        flex-shrink: 0;
    }

    .fine-book-cover img { width: 100%; height: 100%; object-fit: cover; }

    .fine-book-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 4px;
        line-height: 1.3;
    }

    .fine-book-meta {
        font-size: 12px;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* Fine details grid */
    .fine-details {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        min-width: 220px;
    }

    .fine-detail-item {
        background: #fff;
        border: 1px solid var(--cream-border);
        border-radius: 10px;
        padding: 10px 14px;
    }

    .fine-detail-label {
        font-size: 10px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 4px;
    }

    .fine-detail-value {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .fine-detail-value.danger  { color: #c62828; }
    .fine-detail-value.success { color: #2e7d32; }

    /* Total Amount */
    .fine-amount-wrap {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        justify-content: center;
        min-width: 140px;
    }

    .fine-amount-label {
        font-size: 11px;
        color: var(--text-muted);
        font-weight: 600;
        margin-bottom: 4px;
    }

    .fine-amount-value {
        font-size: 22px;
        font-weight: 800;
        color: #c62828;
    }

    .fine-amount-value.paid { color: #2e7d32; }

    .fine-paid-date {
        font-size: 11px;
        color: var(--text-muted);
        margin-top: 4px;
    }

    /* ===== PAYMENT INFO ===== */
    .payment-info-card {
        background: var(--green-light);
        border: 1.5px solid var(--green-accent);
        border-radius: 16px;
        padding: 18px 20px;
        margin-bottom: 24px;
        display: flex;
        gap: 14px;
        align-items: flex-start;
    }

    .payment-info-card i { font-size: 20px; color: var(--green-mid); flex-shrink: 0; margin-top: 2px; }
    .payment-info-title  { font-size: 13px; font-weight: 700; color: var(--green-mid); margin-bottom: 6px; }
    .payment-info-steps  { font-size: 12px; color: var(--text-muted); line-height: 1.8; }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        text-align: center;
        padding: 56px 20px;
        background: var(--cream);
        border: 1.5px solid var(--cream-border);
        border-radius: 18px;
    }

    .empty-state i {
        font-size: 52px;
        color: var(--cream-dark);
        display: block;
        margin-bottom: 14px;
    }

    .empty-state h5 {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-muted);
        margin-bottom: 6px;
    }

    .empty-state p { font-size: 13px; color: #aabba5; }

    /* ===== ANIMATIONS ===== */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .anim   { animation: fadeInUp .4s ease both; }
    .anim-1 { animation-delay: .05s; }
    .anim-2 { animation-delay: .10s; }
    .anim-3 { animation-delay: .15s; }

    @media (max-width: 768px) {
        .stats-row    { grid-template-columns: 1fr 1fr; }
        .fine-details { grid-template-columns: 1fr 1fr; }
        .fine-card-body { flex-direction: column; }
        .fine-amount-wrap { align-items: flex-start; }
    }

    @media (max-width: 480px) {
        .stats-row { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

{{-- Heading --}}
<div class="page-heading anim anim-1">
    <h1>Denda Saya</h1>
    <p>Pantau status denda keterlambatan pengembalian bukumu</p>
</div>

{{-- Stats --}}
<div class="stats-row anim anim-1">
    <div class="stat-card">
        <div class="stat-icon" style="background:#fce4ec;">
            <i class="bi bi-cash-coin" style="color:#c62828;"></i>
        </div>
        <div>
            <div class="stat-num" style="font-size:16px;color:#c62828;">
                Rp {{ number_format($totalUnpaid, 0, ',', '.') }}
            </div>
            <div class="stat-label">Total Belum Lunas</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#e8f5e9;">
            <i class="bi bi-check-circle" style="color:#2e7d32;"></i>
        </div>
        <div>
            <div class="stat-num" style="font-size:16px;color:#2e7d32;">
                Rp {{ number_format($totalPaid, 0, ',', '.') }}
            </div>
            <div class="stat-label">Total Sudah Lunas</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#fff3e0;">
            <i class="bi bi-receipt" style="color:#e65100;"></i>
        </div>
        <div>
            <div class="stat-num">{{ $totalFines }}</div>
            <div class="stat-label">Total Tagihan</div>
        </div>
    </div>
</div>

{{-- Alert jika ada denda belum lunas --}}
@if($unpaidFines > 0)
    <div class="alert-unpaid anim anim-2">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <div class="alert-unpaid-title">
                Kamu memiliki {{ $unpaidFines }} denda yang belum lunas!
            </div>
            <div class="alert-unpaid-desc">
                Total denda yang harus dibayar:
                <strong>Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</strong>.
                Segera hubungi petugas perpustakaan untuk melakukan pembayaran.
            </div>
        </div>
    </div>
@endif

{{-- Info Cara Bayar --}}
<div class="payment-info-card anim anim-2">
    <i class="bi bi-info-circle-fill"></i>
    <div>
        <div class="payment-info-title">Cara Membayar Denda</div>
        <div class="payment-info-steps">
            1. Datang langsung ke meja petugas perpustakaan<br>
            2. Sebutkan kode peminjaman kamu<br>
            3. Lakukan pembayaran sesuai nominal denda<br>
            4. Petugas akan menandai denda sebagai lunas
        </div>
    </div>
</div>

{{-- Daftar Denda --}}
<div class="anim anim-3">
    @forelse($fines as $fine)
        @php
            $book = $fine->loan->loanDetails->first()?->book;
        @endphp

        <div class="fine-card {{ $fine->status }}">

            {{-- Header --}}
            <div class="fine-card-header">
                <span class="fine-loan-code">
                    <i class="bi bi-receipt"></i>
                    {{ $fine->loan->loan_code ?? '-' }}
                </span>
                <span class="badge-fine-status {{ $fine->status === 'paid' ? 'badge-fine-paid' : 'badge-fine-unpaid' }}">
                    {{ $fine->status === 'paid' ? '✓ Lunas' : '⚠ Belum Lunas' }}
                </span>
            </div>

            {{-- Body --}}
            <div class="fine-card-body">

                {{-- Buku --}}
                <div class="fine-book">
                    <div class="fine-book-cover">
                        @if($book?->cover_image)
                            <img src="{{ asset($book->cover_image) }}" alt="{{ $book->title }}">
                        @else
                            <i class="bi bi-book"></i>
                        @endif
                    </div>
                    <div>
                        <div class="fine-book-title">{{ $book->title ?? '-' }}</div>
                        <div class="fine-book-meta">
                            <i class="bi bi-person-fill" style="font-size:10px;color:var(--green-mid);"></i>
                            {{ $book->author ?? '-' }}
                        </div>
                        <div class="fine-book-meta mt-1">
                            <i class="bi bi-calendar-x" style="font-size:10px;color:#c62828;"></i>
                            Jatuh tempo: {{ \Carbon\Carbon::parse($fine->loan->due_date)->format('d M Y') }}
                        </div>
                        @if($fine->status === 'paid' && $fine->paid_date)
                            <div class="fine-book-meta mt-1">
                                <i class="bi bi-check-circle-fill" style="font-size:10px;color:#2e7d32;"></i>
                                Dibayar: {{ \Carbon\Carbon::parse($fine->paid_date)->format('d M Y') }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Detail --}}
                <div class="fine-details">
                    <div class="fine-detail-item">
                        <div class="fine-detail-label">Keterlambatan</div>
                        <div class="fine-detail-value danger">{{ $fine->overdue_days }} hari</div>
                    </div>
                    <div class="fine-detail-item">
                        <div class="fine-detail-label">Tarif/Hari</div>
                        <div class="fine-detail-value">
                            Rp {{ number_format($fine->amount_per_day, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="fine-detail-item">
                        <div class="fine-detail-label">Jumlah Buku</div>
                        <div class="fine-detail-value">
                            {{ $fine->loan->loanDetails->count() }} eksemplar
                        </div>
                    </div>
                    <div class="fine-detail-item">
                        <div class="fine-detail-label">Status</div>
                        <div class="fine-detail-value {{ $fine->status === 'paid' ? 'success' : 'danger' }}">
                            {{ $fine->status === 'paid' ? 'Lunas' : 'Belum Lunas' }}
                        </div>
                    </div>
                </div>

                {{-- Total --}}
                <div class="fine-amount-wrap">
                    <div class="fine-amount-label">Total Denda</div>
                    <div class="fine-amount-value {{ $fine->status === 'paid' ? 'paid' : '' }}">
                        Rp {{ number_format($fine->total_amount, 0, ',', '.') }}
                    </div>
                    @if($fine->status === 'paid' && $fine->paid_date)
                        <div class="fine-paid-date">
                            <i class="bi bi-check-circle-fill text-success me-1"></i>
                            Lunas {{ \Carbon\Carbon::parse($fine->paid_date)->format('d M Y') }}
                        </div>
                    @elseif($fine->status === 'unpaid')
                        <div class="fine-paid-date" style="color:#c62828;font-weight:600;margin-top:6px;">
                            <i class="bi bi-clock me-1"></i>Segera bayar!
                        </div>
                    @endif
                </div>

            </div>
        </div>

    @empty
        <div class="empty-state">
            <i class="bi bi-emoji-smile"></i>
            <h5>Tidak Ada Denda! 🎉</h5>
            <p>Kamu tidak memiliki denda keterlambatan. Pertahankan terus!</p>
        </div>
    @endforelse
</div>

@endsection
