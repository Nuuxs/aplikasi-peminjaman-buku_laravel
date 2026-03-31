@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang kembali, Admin 👋')

@push('styles')
<style>
    /* ===== STAT CARDS ===== */
    .stat-card {
        background: var(--card-bg);
        border-radius: 16px;
        padding: 22px 22px 18px;
        border: 1px solid var(--accent-dark);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        height: 100%;
    }

    .stat-card::after {
        content: '';
        position: absolute;
        bottom: -20px; right: -20px;
        width: 80px; height: 80px;
        background: rgba(45,90,39,0.05);
        border-radius: 50%;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-light);
    }

    .stat-icon-wrap {
        width: 44px; height: 44px;
        background: var(--primary-light);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        color: var(--primary-dark);
        margin-bottom: 14px;
    }

    .stat-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 4px;
    }

    .stat-value {
        font-size: 32px;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1;
        font-variant-numeric: tabular-nums;
    }

    .stat-trend {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        font-weight: 500;
        margin-top: 8px;
    }

    .stat-trend.up      { color: #2e7d32; }
    .stat-trend.neutral { color: var(--text-muted); }

    /* ===== TIPS CARD ===== */
    .tips-card {
        background: var(--card-bg);
        border-radius: 16px;
        padding: 24px 26px;
        border: 1px solid var(--accent-dark);
        box-shadow: var(--shadow-sm);
    }

    .tips-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 6px;
    }

    .tips-icon {
        width: 36px; height: 36px;
        background: var(--primary-light);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: var(--primary-dark);
        font-size: 16px;
    }

    .tips-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .tips-subtitle {
        font-size: 12px;
        color: var(--text-muted);
        margin-bottom: 18px;
        padding-left: 46px;
    }

    .tips-list { list-style: none; padding: 0; margin: 0; }

    .tips-list li {
        display: flex;
        gap: 14px;
        padding: 12px 0;
        border-bottom: 1px solid var(--accent-dark);
        align-items: flex-start;
    }

    .tips-list li:last-child { border-bottom: none; }

    .tips-number {
        width: 26px; height: 26px;
        background: var(--primary-dark);
        color: #fff;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px;
        font-weight: 700;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .tips-item-title {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .tips-item-desc {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    /* ===== TABLE CARD ===== */
    .content-card {
        background: var(--card-bg);
        border-radius: 16px;
        border: 1px solid var(--accent-dark);
        overflow: hidden;
    }

    .card-header-custom {
        padding: 18px 22px;
        border-bottom: 1px solid var(--accent-dark);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-title-custom {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .btn-view-all {
        font-size: 12px;
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 8px;
        border: 1px solid var(--primary-light);
        background: var(--primary-light);
        transition: all 0.2s;
    }

    .btn-view-all:hover {
        background: var(--primary);
        color: #fff;
        border-color: var(--primary);
    }

    .table-custom { margin: 0; font-size: 13px; }

    .table-custom th {
        background: rgba(45,90,39,0.05);
        font-weight: 600;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--text-muted);
        padding: 10px 18px;
        border-bottom: 1px solid var(--accent-dark);
        border-top: none;
    }

    .table-custom td {
        padding: 12px 18px;
        border-color: var(--accent-dark);
        vertical-align: middle;
        color: var(--text-dark);
    }

    .table-custom tbody tr:last-child td { border-bottom: none; }
    .table-custom tbody tr:hover td { background: rgba(45,90,39,0.03); }

    .badge-status {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-tersedia  { background: #e8f5e9; color: #2e7d32; }
    .badge-dipinjam  { background: #fff3e0; color: #e65100; }
    .badge-terlambat { background: #fce4ec; color: #c62828; }
    .badge-pending   { background: #e3f2fd; color: #1565c0; }

    /* ===== ANIMATIONS ===== */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .stat-card { animation: fadeInUp 0.4s ease both; }
    .stat-card:nth-child(1) { animation-delay: 0.05s; }
    .stat-card:nth-child(2) { animation-delay: 0.10s; }
    .stat-card:nth-child(3) { animation-delay: 0.15s; }
    .stat-card:nth-child(4) { animation-delay: 0.20s; }
    .tips-card, .content-card { animation: fadeInUp 0.4s ease 0.25s both; }

    @media (max-width: 576px) {
        .stat-value { font-size: 26px; }
    }
</style>
@endpush

@section('content')

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon-wrap"><i class="bi bi-book-half"></i></div>
            <div class="stat-label">Total Buku</div>
            <div class="stat-value">{{ $totalBooks }}</div>
            <div class="stat-trend up">
                <i class="bi bi-arrow-up-short"></i> +5 bulan ini
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon-wrap"><i class="bi bi-check2-circle"></i></div>
            <div class="stat-label">Buku Tersedia</div>
            <div class="stat-value">{{ $availableStock }}</div>
            <div class="stat-trend neutral">
                <i class="bi bi-dash"></i> Stok eksemplar
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon-wrap"><i class="bi bi-bookmark-check-fill"></i></div>
            <div class="stat-label">Sedang Dipinjam</div>
            <div class="stat-value">{{ $activeLoans }}</div>
            <div class="stat-trend up">
                <i class="bi bi-arrow-up-short"></i> +{{ $loansThisWeek }} minggu ini
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon-wrap"><i class="bi bi-people-fill"></i></div>
            <div class="stat-label">Total Anggota</div>
            <div class="stat-value">{{ $totalMembers }}</div>
            <div class="stat-trend up">
                <i class="bi bi-arrow-up-short"></i> +{{ $newMembers }} baru
            </div>
        </div>
    </div>
</div>

{{-- Row: Tips + Recent Peminjaman --}}
<div class="row g-3">

    {{-- Tips Admin --}}
    <div class="col-12 col-lg-5">
        <div class="tips-card h-100">
            <div class="tips-header">
                <div class="tips-icon"><i class="bi bi-lightbulb-fill"></i></div>
                <div class="tips-title">Tips Admin</div>
            </div>
            <div class="tips-subtitle">Panduan cepat mengelola Lokabuku</div>

            <ul class="tips-list">
                <li>
                    <div class="tips-number">1</div>
                    <div>
                        <div class="tips-item-title">Tambah Buku Baru</div>
                        <div class="tips-item-desc">
                            Klik menu <a href="{{ route('admin.books.index') }}" style="color:var(--primary);font-weight:600;">"Kelola Buku"</a>
                            untuk menambah koleksi baru ke perpustakaan.
                        </div>
                    </div>
                </li>
                <li>
                    <div class="tips-number">2</div>
                    <div>
                        <div class="tips-item-title">Kelola Peminjaman</div>
                        <div class="tips-item-desc">
                            Pantau status peminjaman dan konfirmasi pengembalian di menu
                            <a href="{{ route('admin.loans.index') }}" style="color:var(--primary);font-weight:600;">"Peminjam"</a>.
                        </div>
                    </div>
                </li>
                <li>
                    <div class="tips-number">3</div>
                    <div>
                        <div class="tips-item-title">Manajemen User</div>
                        <div class="tips-item-desc">
                            Tambah atau nonaktifkan akun anggota perpustakaan di menu
                            <a href="{{ route('admin.members.index') }}" style="color:var(--primary);font-weight:600;">"User"</a>.
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>

    {{-- Peminjaman Terbaru --}}
    <div class="col-12 col-lg-7">
        <div class="content-card h-100">
            <div class="card-header-custom">
                <span class="card-title-custom">Peminjaman Terbaru</span>
                <a href="{{ route('admin.loans.index') }}" class="btn-view-all">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentLoans as $loan)
                        <tr>
                            <td>{{ $loan->user->name }}</td>
                            <td>{{ $loan->loanDetails->first()->book->title ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($loan->loan_date)->format('d M Y') }}</td>
                            <td>
                                @php
                                    $statusMap = [
                                        'pending'  => ['class' => 'badge-pending',   'label' => 'Menunggu'],
                                        'approved' => ['class' => 'badge-dipinjam',  'label' => 'Dipinjam'],
                                        'returned' => ['class' => 'badge-tersedia',  'label' => 'Dikembalikan'],
                                        'overdue'  => ['class' => 'badge-terlambat', 'label' => 'Terlambat'],
                                        'rejected' => ['class' => 'badge-terlambat', 'label' => 'Ditolak'],
                                    ];
                                    $s = $statusMap[$loan->status] ?? ['class'=>'badge-pending','label'=>$loan->status];
                                @endphp
                                <span class="badge-status {{ $s['class'] }}">{{ $s['label'] }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4" style="color:var(--text-muted);font-size:13px;">
                                <i class="bi bi-inbox me-2"></i>Belum ada peminjaman
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    // Counter animation
    function animateCounter(el) {
        const raw    = el.textContent.replace(/\./g, '').replace(/,/g, '');
        const target = parseInt(raw);
        if (isNaN(target)) return;
        const duration = 1000;
        const step     = target / (duration / 16);
        let current    = 0;
        const timer    = setInterval(() => {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            el.textContent = Math.floor(current).toLocaleString('id-ID');
        }, 16);
    }

    window.addEventListener('load', () => {
        document.querySelectorAll('.stat-value').forEach(el => animateCounter(el));
    });
</script>
@endpush
