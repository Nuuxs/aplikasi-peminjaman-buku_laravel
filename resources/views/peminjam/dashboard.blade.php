@extends('layouts.peminjam')

@section('title', 'Dashboard')

@push('styles')
<style>
    /* ===== PAGE HEADING ===== */
    .page-heading {
        text-align: center;
        margin-bottom: 36px;
    }

    .page-heading h1 {
        font-family: 'Lora', serif;
        font-size: clamp(28px, 5vw, 42px);
        font-weight: 700;
        color: var(--green-mid);
        line-height: 1.1;
    }

    .page-heading p {
        font-size: 14px;
        color: var(--text-muted);
        margin-top: 6px;
    }

    /* ===== STAT CARDS ===== */
    .stat-card {
        background: var(--cream);
        border: 1px solid var(--cream-border);
        border-radius: var(--radius-card);
        padding: 22px 22px 18px;
        height: 100%;
        transition: transform .3s ease, box-shadow .3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card::after {
        content: '';
        position: absolute;
        bottom: -24px; right: -24px;
        width: 90px; height: 90px;
        background: rgba(45,90,39,.04);
        border-radius: 50%;
    }

    .stat-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); }

    .stat-icon {
        width: 44px; height: 44px;
        background: var(--green-light);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        color: var(--green-mid);
        margin-bottom: 14px;
    }

    .stat-label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .8px;
        color: var(--text-muted);
        margin-bottom: 4px;
    }

    .stat-value {
        font-size: 36px;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1;
        font-variant-numeric: tabular-nums;
    }

    .stat-sub {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* ===== CTA CARD ===== */
    .cta-card {
        background: linear-gradient(135deg, var(--green-mid) 0%, var(--green-dark) 100%);
        border-radius: var(--radius-card);
        padding: 24px 24px 20px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .cta-card::before {
        content: '';
        position: absolute;
        top: -30px; right: -30px;
        width: 120px; height: 120px;
        background: rgba(255,255,255,.07);
        border-radius: 50%;
    }

    .cta-card::after {
        content: '';
        position: absolute;
        bottom: -40px; left: -20px;
        width: 100px; height: 100px;
        background: rgba(255,255,255,.05);
        border-radius: 50%;
    }

    .cta-title {
        font-family: 'Lora', serif;
        font-size: 18px;
        font-weight: 600;
        color: #fff;
        margin-bottom: 6px;
    }

    .cta-desc {
        font-size: 13px;
        color: rgba(255,255,255,.65);
        line-height: 1.5;
    }

    .cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 18px;
        padding: 10px 20px;
        background: #fff;
        color: var(--green-dark);
        border-radius: var(--radius-btn);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all .2s;
        align-self: flex-start;
        position: relative;
        z-index: 1;
    }

    .cta-btn:hover {
        background: var(--green-light);
        color: var(--green-dark);
        transform: translateX(4px);
    }

    /* ===== SECTION HEADER ===== */
    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .section-title {
        font-size: 17px;
        font-weight: 700;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title i { color: var(--green-mid); font-size: 18px; }

    .filter-tabs { display: flex; gap: 6px; flex-wrap: wrap; }

    .filter-tab {
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid var(--cream-border);
        background: var(--cream);
        color: var(--text-muted);
        cursor: pointer;
        transition: all .2s;
    }

    .filter-tab:hover, .filter-tab.active {
        background: var(--green-mid);
        color: #fff;
        border-color: var(--green-mid);
    }

    /* ===== LOAN CARD ===== */
    .loan-card {
        background: var(--cream);
        border: 1px solid var(--cream-border);
        border-radius: var(--radius-card);
        padding: 20px;
        margin-bottom: 14px;
        transition: box-shadow .25s, border-color .25s;
        position: relative;
    }

    .loan-card:hover { box-shadow: var(--shadow-md); border-color: var(--green-accent); }
    .loan-card.overdue     { border-left: 4px solid #e74c3c; }
    .loan-card.returned    { border-left: 4px solid #27ae60; opacity: .85; }
    .loan-card.active-loan { border-left: 4px solid var(--green-mid); }

    .book-cover {
        width: 80px; min-width: 80px;
        height: 110px;
        background: linear-gradient(135deg, var(--cream-dark) 0%, #d5cbba 100%);
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        color: var(--text-muted);
        font-size: 28px;
        box-shadow: 3px 3px 10px rgba(0,0,0,.1);
        overflow: hidden;
        flex-shrink: 0;
    }

    .book-cover img { width: 100%; height: 100%; object-fit: cover; border-radius: 8px; }

    .book-meta-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px 16px;
        flex: 1;
    }

    .meta-item { display: flex; align-items: flex-start; gap: 8px; }

    .meta-icon {
        width: 30px; height: 30px;
        background: var(--green-light);
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px;
        color: var(--green-mid);
        flex-shrink: 0;
    }

    .meta-label {
        font-size: 11px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: .6px;
    }

    .meta-value {
        font-size: 13px;
        font-weight: 500;
        color: var(--text-dark);
        margin-top: 1px;
    }

    .book-title-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid var(--cream-border);
    }

    .book-title-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: .6px;
    }

    .book-title-text {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .loan-dates {
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 12px;
        color: var(--text-muted);
        flex-wrap: wrap;
    }

    .loan-dates span { display: flex; align-items: center; gap: 4px; }
    .loan-dates .overdue-text { color: #e74c3c; font-weight: 600; }

    .badge-status {
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-dipinjam     { background: #fff3e0; color: #e65100; }
    .badge-dikembalikan { background: #e8f5e9; color: #2e7d32; }
    .badge-terlambat    { background: #fce4ec; color: #c62828; }
    .badge-pending      { background: #e3f2fd; color: #1565c0; }

    /* Progress bar */
    .due-progress-wrap { margin-top: 8px; }

    .due-progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        color: var(--text-muted);
        margin-bottom: 4px;
    }

    .due-progress {
        height: 5px;
        border-radius: 10px;
        background: var(--cream-dark);
        overflow: hidden;
    }

    .due-progress-bar {
        height: 100%;
        border-radius: 10px;
        transition: width .6s ease;
    }

    .due-progress-bar.safe   { background: #27ae60; }
    .due-progress-bar.warn   { background: #f39c12; }
    .due-progress-bar.danger { background: #e74c3c; }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 48px 20px;
        color: var(--text-muted);
    }

    .empty-state i {
        font-size: 48px;
        color: var(--cream-dark);
        display: block;
        margin-bottom: 12px;
    }

    /* Animations */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .anim   { animation: fadeInUp .45s ease both; }
    .anim-1 { animation-delay: .05s; }
    .anim-2 { animation-delay: .10s; }
    .anim-3 { animation-delay: .15s; }
    .anim-4 { animation-delay: .20s; }
    .anim-5 { animation-delay: .30s; }

    @media (max-width: 768px) {
        .book-meta-grid { grid-template-columns: repeat(2, 1fr); }
        .book-cover { width: 64px; min-width: 64px; height: 90px; }
    }

    @media (max-width: 480px) {
        .stat-value { font-size: 28px; }
    }
</style>
@endpush

@section('content')

{{-- Page Heading --}}
<div class="page-heading anim anim-1">
    <h1>Dashboard</h1>
    <p>Halo, {{ Auth::user()->name }}! Berikut ringkasan peminjamanmu. 👋</p>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-4 anim anim-2">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-bookmark-fill"></i></div>
            <div class="stat-label">Sedang Dipinjam</div>
            <div class="stat-value" data-count="{{ $activeLoans }}">{{ $activeLoans }}</div>
            <div class="stat-sub">
                <i class="bi bi-arrow-right-circle text-warning"></i> Aktif saat ini
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-4 anim anim-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-label">Sudah Dikembalikan</div>
            <div class="stat-value" data-count="{{ $returnedLoans }}">{{ $returnedLoans }}</div>
            <div class="stat-sub">
                <i class="bi bi-check2-all text-success"></i> Riwayat selesai
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-4 anim anim-4">
        <div class="cta-card">
            <div>
                <div class="cta-title">Cari Buku Terbaru</div>
                <div class="cta-desc">Jelajahi koleksi perpustakaan kami dan temukan bacaan favoritmu.</div>
            </div>
            <a href="{{ route('peminjam.books.index') }}" class="cta-btn">
                Lihat Katalog <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

{{-- Riwayat Peminjaman --}}
<div class="anim anim-5">
    <div class="section-header">
        <div class="section-title">
            <i class="bi bi-clock-history"></i> Riwayat Peminjaman
        </div>
        <div class="filter-tabs">
            <button class="filter-tab active" data-filter="all">Semua</button>
            <button class="filter-tab" data-filter="active">Aktif</button>
            <button class="filter-tab" data-filter="returned">Dikembalikan</button>
            <button class="filter-tab" data-filter="overdue">Terlambat</button>
        </div>
    </div>

    @forelse($loans as $loan)
        @php
            $book       = $loan->loanDetails->first()->book ?? null;
            $dueDate    = \Carbon\Carbon::parse($loan->due_date);
            $loanDate   = \Carbon\Carbon::parse($loan->loan_date);
            $today      = now();
            $totalDays  = $loanDate->diffInDays($dueDate);
            $passedDays = $loanDate->diffInDays($today);
            $progress   = $totalDays > 0 ? min(100, ($passedDays / $totalDays) * 100) : 100;
            $daysLeft   = $today->diffInDays($dueDate, false);

            $cardClass  = match($loan->status) {
                'approved' => $daysLeft < 0 ? 'overdue' : 'active-loan',
                'returned' => 'returned',
                'overdue'  => 'overdue',
                default    => 'active-loan',
            };

            $filterAttr = match($loan->status) {
                'approved' => $daysLeft < 0 ? 'overdue' : 'active',
                'returned' => 'returned',
                'overdue'  => 'overdue',
                default    => 'active',
            };

            $progressClass = $daysLeft < 0 ? 'danger' : ($daysLeft <= 3 ? 'warn' : 'safe');
        @endphp

        <div class="loan-card {{ $cardClass }}" data-status="{{ $filterAttr }}">
            <div class="d-flex gap-3">
                {{-- Cover --}}
                <div class="book-cover">
                    @if($book && $book->cover_image)
                        <img src="{{ asset($book->cover_image) }}" alt="{{ $book->title }}">
                    @else
                        <i class="bi bi-book"></i>
                    @endif
                </div>

                {{-- Meta Grid --}}
                <div class="book-meta-grid">
                    <div class="meta-item">
                        <div class="meta-icon"><i class="bi bi-person-fill"></i></div>
                        <div>
                            <div class="meta-label">Penulis</div>
                            <div class="meta-value">{{ $book->author ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-icon"><i class="bi bi-upc-scan"></i></div>
                        <div>
                            <div class="meta-label">ISBN</div>
                            <div class="meta-value">{{ $book->isbn ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-icon"><i class="bi bi-qr-code"></i></div>
                        <div>
                            <div class="meta-label">Kode Pinjam</div>
                            <div class="meta-value">{{ $loan->loan_code }}</div>
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-icon"><i class="bi bi-building"></i></div>
                        <div>
                            <div class="meta-label">Penerbit</div>
                            <div class="meta-value">{{ $book->publisher ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-icon"><i class="bi bi-calendar3"></i></div>
                        <div>
                            <div class="meta-label">Tahun Terbit</div>
                            <div class="meta-value">{{ $book->published_year ?? '-' }}</div>
                        </div>
                    </div>

                    @php $detail = $loan->loanDetails->first(); @endphp

                <div class="meta-item">
                    <div class="meta-icon"><i class="bi bi-tag-fill"></i></div>
                    <div>
                        <div class="meta-label">Kategori</div>
                        <div class="meta-value">{{ $book->category->name ?? '-' }}</div>
                    </div>
                </div>

                <div class="meta-item">
                    <div class="meta-icon"><i class="bi bi-collection-fill"></i></div>
                    <div>
                        <div class="meta-label">Kode Eksemplar</div>
                        <div class="meta-value">
                            {{ $detail->bookCopy->copy_code ?? '-' }}
                        </div>
                    </div>
                </div>

                <div class="meta-item">
                    <div class="meta-icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <div>
                        <div class="meta-label">Letak Buku</div>
                        <div class="meta-value">
                            @if($detail->bookCopy?->rack_code)
                                Rak {{ $detail->bookCopy->rack_code }}
                                @if($detail->bookCopy->rack_position)
                                    / {{ $detail->bookCopy->rack_position }}
                                @endif
                            @else
                                -
                            @endif
                        </div>
                    </div>
                </div>

                </div>
            </div>

            {{-- Progress Bar --}}
            @if(in_array($loan->status, ['approved', 'overdue']))
                <div class="due-progress-wrap">
                    <div class="due-progress-label">
                        @if($daysLeft < 0)
                            <span class="text-danger fw-semibold">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                Terlambat {{ abs((int)$daysLeft) }} hari
                            </span>
                            <span class="text-danger">Segera kembalikan!</span>
                        @else
                            <span>Sisa waktu peminjaman</span>
                            <span>{{ (int)$daysLeft }} hari lagi</span>
                        @endif
                    </div>
                    <div class="due-progress">
                        <div class="due-progress-bar {{ $progressClass }}" style="width: {{ $progress }}%"></div>
                    </div>
                </div>
            @endif

            {{-- Title Row --}}
            <div class="book-title-row">
                <div>
                    <div class="book-title-label">Judul</div>
                    <div class="book-title-text">{{ $book->title ?? '-' }}</div>
                </div>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <a href="{{ route('peminjam.loans.show', $loan->id) }}"
                        style="display:inline-flex;align-items:center;gap:5px;background:var(--green-light);color:var(--green-mid);border-radius:20px;padding:5px 14px;font-size:12px;font-weight:700;text-decoration:none;transition:all .2s;">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                    <div class="loan-dates">
                        <span><i class="bi bi-calendar-check"></i> Pinjam: {{ $loanDate->format('d M Y') }}</span>
                        @if($loan->status === 'returned')
                            <span><i class="bi bi-calendar-check"></i> Kembali: {{ \Carbon\Carbon::parse($loan->return_date)->format('d M Y') }}</span>
                        @else
                            <span class="{{ $daysLeft < 0 ? 'overdue-text' : '' }}">
                                <i class="bi bi-calendar-x"></i> Jatuh tempo: {{ $dueDate->format('d M Y') }}
                            </span>
                        @endif
                    </div>
                    @php
                        $statusLabel = match($loan->status) {
                            'approved' => $daysLeft < 0 ? ['class'=>'badge-terlambat','label'=>'Terlambat'] : ['class'=>'badge-dipinjam','label'=>'Sedang Dipinjam'],
                            'returned' => ['class'=>'badge-dikembalikan','label'=>'Dikembalikan'],
                            'overdue'  => ['class'=>'badge-terlambat','label'=>'Terlambat'],
                            'pending'  => ['class'=>'badge-pending','label'=>'Menunggu'],
                            default    => ['class'=>'badge-pending','label'=>$loan->status],
                        };
                    @endphp
                    <span class="badge-status {{ $statusLabel['class'] }}">{{ $statusLabel['label'] }}</span>
                </div>
            </div>
        </div>

    @empty
        <div class="empty-state">
            <i class="bi bi-journal-x"></i>
            <p>Belum ada riwayat peminjaman.</p>
            <a href="{{ route('peminjam.books.index') }}" style="color:var(--green-mid);font-weight:600;font-size:13px;">
                Mulai pinjam buku →
            </a>
        </div>
    @endforelse

</div>

@endsection

@push('scripts')
<script>
    // Filter tabs
    document.querySelectorAll('.filter-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            const filter = this.dataset.filter;
            document.querySelectorAll('.loan-card').forEach(card => {
                card.style.display = (filter === 'all' || card.dataset.status === filter) ? '' : 'none';
            });
        });
    });

    // Counter animation
    function animateCounter(el) {
        const target = parseInt(el.dataset.count);
        if (isNaN(target)) return;
        const step = target / (900 / 16);
        let current = 0;
        const timer = setInterval(() => {
            current += step;
            if (current >= target) { current = target; clearInterval(timer); }
            el.textContent = Math.floor(current);
        }, 16);
    }

    window.addEventListener('load', () => {
        document.querySelectorAll('.stat-value[data-count]').forEach(el => animateCounter(el));
    });
</script>
@endpush
