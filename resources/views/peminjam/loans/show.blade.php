@extends('layouts.peminjam')

@section('title', 'Detail Peminjaman')

@push('styles')
<style>
    .detail-wrap {
        max-width: 800px;
        margin: 0 auto;
    }

    /* ===== BACK ===== */
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--cream);
        border: 1.5px solid var(--cream-border);
        border-radius: 10px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-dark);
        text-decoration: none;
        transition: all .2s;
        margin-bottom: 22px;
    }

    .btn-back:hover { background: var(--cream-dark); color: var(--text-dark); }

    /* ===== STATUS HEADER ===== */
    .status-header {
        border-radius: 20px;
        padding: 22px 26px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
    }

    .status-header.pending  { background: linear-gradient(135deg, #e3f2fd, #bbdefb); border: 1.5px solid #90caf9; }
    .status-header.approved { background: linear-gradient(135deg, #fff3e0, #ffe0b2); border: 1.5px solid #ffcc80; }
    .status-header.returned { background: linear-gradient(135deg, #e8f5e9, #c8e6c9); border: 1.5px solid #a5d6a7; }
    .status-header.overdue  { background: linear-gradient(135deg, #fce4ec, #f8bbd0); border: 1.5px solid #f48fb1; }
    .status-header.rejected { background: linear-gradient(135deg, #f5f5f5, #eeeeee); border: 1.5px solid #e0e0e0; }

    .status-left { display: flex; align-items: center; gap: 14px; }

    .status-icon {
        width: 52px; height: 52px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .status-header.pending  .status-icon { background: #1565c0; color: #fff; }
    .status-header.approved .status-icon { background: #e65100; color: #fff; }
    .status-header.returned .status-icon { background: #2e7d32; color: #fff; }
    .status-header.overdue  .status-icon { background: #c62828; color: #fff; }
    .status-header.rejected .status-icon { background: #616161; color: #fff; }

    .status-text-main {
        font-size: 17px;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 3px;
    }

    .status-text-sub {
        font-size: 12px;
        color: var(--text-muted);
    }

    .loan-code-badge {
        font-family: 'Courier New', monospace;
        font-size: 13px;
        font-weight: 700;
        background: rgba(0,0,0,.06);
        border-radius: 8px;
        padding: 6px 14px;
        color: var(--text-dark);
    }

    /* ===== SECTION CARD ===== */
    .section-card {
        background: var(--cream);
        border: 1.5px solid var(--cream-border);
        border-radius: 18px;
        overflow: hidden;
        margin-bottom: 16px;
    }

    .section-header {
        padding: 14px 20px;
        border-bottom: 1px solid var(--cream-border);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-icon {
        width: 32px; height: 32px;
        background: var(--green-light);
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px;
        color: var(--green-mid);
        flex-shrink: 0;
    }

    .section-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .section-body { padding: 20px; }

    /* ===== BOOK ITEM ===== */
    .book-item {
        display: flex;
        gap: 16px;
        align-items: flex-start;
        padding: 16px;
        background: #fff;
        border: 1.5px solid var(--cream-border);
        border-radius: 14px;
        margin-bottom: 12px;
    }

    .book-item:last-child { margin-bottom: 0; }

    .book-cover-sm {
        width: 70px; min-width: 70px;
        height: 96px;
        border-radius: 8px;
        overflow: hidden;
        background: linear-gradient(135deg, var(--cream-dark), #d5cbba);
        display: flex; align-items: center; justify-content: center;
        font-size: 24px;
        color: var(--text-muted);
        box-shadow: 2px 2px 8px rgba(0,0,0,.1);
        flex-shrink: 0;
    }

    .book-cover-sm img { width: 100%; height: 100%; object-fit: cover; }

    .book-details { flex: 1; }

    .book-title-sm {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 6px;
    }

    .book-meta-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
    }

    .book-meta-tag {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        color: var(--text-muted);
    }

    .book-meta-tag i { font-size: 11px; color: var(--green-mid); }

    .copy-info {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--green-light);
        border-radius: 8px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 600;
        color: var(--green-mid);
    }

    /* ===== INFO GRID ===== */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .info-item {
        background: #fff;
        border: 1.5px solid var(--cream-border);
        border-radius: 12px;
        padding: 12px 16px;
    }

    .info-label {
        font-size: 10px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .info-value.danger { color: #c62828; }
    .info-value.success { color: #2e7d32; }

    /* ===== PROGRESS BAR ===== */
    .progress-section {
        background: #fff;
        border: 1.5px solid var(--cream-border);
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 12px;
    }

    .progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: var(--text-muted);
        margin-bottom: 8px;
        font-weight: 600;
    }

    .progress-track {
        height: 8px;
        background: var(--cream-dark);
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 10px;
        transition: width .6s ease;
    }

    .progress-fill.safe   { background: linear-gradient(90deg, #27ae60, #2ecc71); }
    .progress-fill.warn   { background: linear-gradient(90deg, #f39c12, #f1c40f); }
    .progress-fill.danger { background: linear-gradient(90deg, #e74c3c, #c0392b); }

    /* ===== FINE CARD ===== */
    .fine-card {
        background: #fce4ec;
        border: 1.5px solid #f48fb1;
        border-radius: 14px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .fine-amount {
        font-size: 22px;
        font-weight: 800;
        color: #c62828;
    }

    .fine-label {
        font-size: 12px;
        color: #e57373;
        margin-top: 2px;
    }

    .fine-badge-paid {
        background: #e8f5e9;
        color: #2e7d32;
        border-radius: 20px;
        padding: 5px 16px;
        font-size: 12px;
        font-weight: 700;
    }

    .fine-badge-unpaid {
        background: #c62828;
        color: #fff;
        border-radius: 20px;
        padding: 5px 16px;
        font-size: 12px;
        font-weight: 700;
    }

    /* ===== TIMELINE ===== */
    .timeline { padding: 4px 0; }

    .timeline-item {
        display: flex;
        gap: 14px;
        padding-bottom: 18px;
        position: relative;
    }

    .timeline-item:last-child { padding-bottom: 0; }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 32px;
        bottom: 0;
        width: 2px;
        background: var(--cream-border);
    }

    .timeline-item:last-child::before { display: none; }

    .timeline-dot {
        width: 32px; height: 32px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
        z-index: 1;
    }

    .dot-done    { background: #e8f5e9; color: #2e7d32; }
    .dot-pending { background: #e3f2fd; color: #1565c0; }
    .dot-waiting { background: var(--cream-dark); color: var(--text-muted); }

    .timeline-content { padding-top: 5px; }

    .timeline-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 2px;
    }

    .timeline-date {
        font-size: 11px;
        color: var(--text-muted);
    }

    /* ===== NOTES ===== */
    .notes-box {
        background: #fff;
        border: 1.5px solid var(--cream-border);
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 13px;
        color: var(--text-dark);
        line-height: 1.7;
        font-style: italic;
    }

    @media (max-width: 576px) {
        .info-grid { grid-template-columns: 1fr; }
        .status-header { flex-direction: column; align-items: flex-start; }
    }
</style>
@endpush

@section('content')

<div class="detail-wrap">

    {{-- Back Button --}}
    <a href="{{ route('peminjam.dashboard') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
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
            'pending'  => ['icon' => 'bi-hourglass-split', 'text' => 'Menunggu Persetujuan', 'sub' => 'Permintaan sedang ditinjau oleh admin'],
            'approved' => $daysLeft < 0
                ? ['icon' => 'bi-exclamation-triangle-fill', 'text' => 'Terlambat ' . abs((int)$daysLeft) . ' Hari', 'sub' => 'Segera kembalikan buku!']
                : ['icon' => 'bi-bookmark-check-fill', 'text' => 'Sedang Dipinjam', 'sub' => 'Sisa ' . (int)$daysLeft . ' hari lagi'],
            'returned' => ['icon' => 'bi-check-circle-fill', 'text' => 'Sudah Dikembalikan', 'sub' => 'Terima kasih sudah mengembalikan tepat waktu'],
            'overdue'  => ['icon' => 'bi-exclamation-triangle-fill', 'text' => 'Terlambat', 'sub' => 'Segera hubungi admin'],
            'rejected' => ['icon' => 'bi-x-circle-fill', 'text' => 'Ditolak', 'sub' => $loan->notes ?? 'Permintaan peminjaman ditolak'],
            default    => ['icon' => 'bi-question-circle', 'text' => $loan->status, 'sub' => ''],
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

    {{-- Progress Bar (hanya untuk yang aktif) --}}
    @if(in_array($loan->status, ['approved', 'overdue']))
        <div class="progress-section">
            <div class="progress-label">
                @if($daysLeft < 0)
                    <span style="color:#c62828;font-weight:700;">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        Terlambat {{ abs((int)$daysLeft) }} hari
                    </span>
                    <span style="color:#c62828;">Segera kembalikan!</span>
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
                            <img src="{{ asset($book->cover_image) }}" alt="{{ $book->title }}">
                        @else
                            <i class="bi bi-book"></i>
                        @endif
                    </div>
                    <div class="book-details">
                        <div class="book-title-sm">{{ $book->title ?? '-' }}</div>
                        <div class="book-meta-row">
                            <span class="book-meta-tag">
                                <i class="bi bi-person-fill"></i>{{ $book->author ?? '-' }}
                            </span>
                            <span class="book-meta-tag">
                                <i class="bi bi-building"></i>{{ $book->publisher ?? '-' }}
                            </span>
                            <span class="book-meta-tag">
                                <i class="bi bi-tag-fill"></i>{{ $book->category->name ?? '-' }}
                            </span>
                        </div>
                        <div style="display:flex;gap:8px;flex-wrap:wrap;">
                            @if($detail->bookCopy)
                                <span class="copy-info">
                                    <i class="bi bi-collection-fill" style="font-size:11px;"></i>
                                    {{ $detail->bookCopy->copy_code }}
                                </span>
                                @if($detail->bookCopy->rack_code)
                                    <span class="copy-info">
                                        <i class="bi bi-geo-alt-fill" style="font-size:11px;"></i>
                                        Rak {{ $detail->bookCopy->rack_code }}
                                        @if($detail->bookCopy->rack_position)
                                            / {{ $detail->bookCopy->rack_position }}
                                        @endif
                                    </span>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Info Peminjaman --}}
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon"><i class="bi bi-calendar-check"></i></div>
            <span class="section-title">Informasi Peminjaman</span>
        </div>
        <div class="section-body">
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Tanggal Pinjam</div>
                    <div class="info-value">{{ $loanDate->format('d M Y') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Batas Pengembalian</div>
                    <div class="info-value {{ $daysLeft < 0 && $loan->status !== 'returned' ? 'danger' : '' }}">
                        {{ $dueDate->format('d M Y') }}
                    </div>
                </div>
                @if($loan->return_date)
                    <div class="info-item">
                        <div class="info-label">Tanggal Dikembalikan</div>
                        <div class="info-value success">
                            {{ \Carbon\Carbon::parse($loan->return_date)->format('d M Y') }}
                        </div>
                    </div>
                @endif
                <div class="info-item">
                    <div class="info-label">Durasi Peminjaman</div>
                    <div class="info-value">{{ $totalDays }} hari</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Peminjam</div>
                    <div class="info-value">{{ $loan->user->name }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Kode Anggota</div>
                    <div class="info-value" style="font-family:'Courier New',monospace;">
                        {{ $loan->user->member_code ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Denda (jika ada) --}}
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
                        <div class="fine-label">
                            {{ $loan->fine->overdue_days }} hari × Rp {{ number_format($loan->fine->amount_per_day, 0, ',', '.') }}/hari
                            × {{ $loan->loanDetails->count() }} eksemplar
                        </div>
                    </div>
                    @if($loan->fine->status === 'paid')
                        <span class="fine-badge-paid">
                            <i class="bi bi-check-circle me-1"></i> Lunas
                        </span>
                    @else
                        <span class="fine-badge-unpaid">
                            <i class="bi bi-exclamation-circle me-1"></i> Belum Lunas
                        </span>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Timeline Status --}}
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon"><i class="bi bi-clock-history"></i></div>
            <span class="section-title">Timeline Peminjaman</span>
        </div>
        <div class="section-body">
            <div class="timeline">
                {{-- Diajukan --}}
                <div class="timeline-item">
                    <div class="timeline-dot dot-done">
                        <i class="bi bi-check-lg"></i>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-title">Permintaan Diajukan</div>
                        <div class="timeline-date">{{ $loan->created_at->format('d M Y, H:i') }}</div>
                    </div>
                </div>

                {{-- Disetujui / Ditolak --}}
                @if(in_array($loan->status, ['approved', 'returned', 'overdue']))
                    <div class="timeline-item">
                        <div class="timeline-dot dot-done">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Disetujui Admin</div>
                            <div class="timeline-date">{{ $loan->updated_at->format('d M Y, H:i') }}</div>
                        </div>
                    </div>
                @elseif($loan->status === 'rejected')
                    <div class="timeline-item">
                        <div class="timeline-dot" style="background:#fce4ec;color:#c62828;">
                            <i class="bi bi-x-lg"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title" style="color:#c62828;">Ditolak Admin</div>
                            <div class="timeline-date">{{ $loan->updated_at->format('d M Y, H:i') }}</div>
                        </div>
                    </div>
                @else
                    <div class="timeline-item">
                        <div class="timeline-dot dot-pending">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Menunggu Persetujuan</div>
                            <div class="timeline-date">Sedang diproses admin</div>
                        </div>
                    </div>
                @endif

                {{-- Dikembalikan --}}
                @if($loan->status === 'returned')
                    <div class="timeline-item">
                        <div class="timeline-dot dot-done">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Buku Dikembalikan</div>
                            <div class="timeline-date">
                                {{ \Carbon\Carbon::parse($loan->return_date)->format('d M Y') }}
                            </div>
                        </div>
                    </div>
                @elseif(in_array($loan->status, ['approved', 'overdue']))
                    <div class="timeline-item">
                        <div class="timeline-dot dot-waiting">
                            <i class="bi bi-arrow-return-left"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Menunggu Pengembalian</div>
                            <div class="timeline-date">Batas: {{ $dueDate->format('d M Y') }}</div>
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
                <div class="notes-box">{{ $loan->notes }}</div>
            </div>
        </div>
    @endif

</div>

@endsection
