@extends('layouts.admin')

@section('title', 'Laporan')
@section('page-title', 'Laporan')
@section('page-subtitle', 'Ringkasan aktivitas perpustakaan')

@push('styles')
<style>
    /* ===== FILTER BAR ===== */
    .filter-card {
        background: var(--card-bg);
        border: 1px solid var(--accent-dark);
        border-radius: 16px;
        padding: 18px 22px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-end;
        gap: 14px;
        flex-wrap: wrap;
    }

    .filter-group { display: flex; flex-direction: column; gap: 6px; }
    .filter-label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .5px; }

    .filter-input {
        background: #fff;
        border: 1.5px solid var(--accent-dark);
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 13px;
        font-family: inherit;
        color: var(--text-dark);
        outline: none;
        transition: border-color .2s;
    }

    .filter-input:focus { border-color: var(--primary); }

    .btn-filter {
        background: var(--primary);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 9px 20px;
        font-size: 13px;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        transition: background .2s;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-filter:hover { background: var(--primary-dark); }

    .btn-export {
        background: #c62828;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 9px 20px;
        font-size: 13px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        transition: background .2s;
        display: flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        margin-left: auto;
    }

    .btn-export:hover { background: #b71c1c; color: #fff; }

    /* ===== STATS GRID ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: var(--card-bg);
        border: 1px solid var(--accent-dark);
        border-radius: 14px;
        padding: 18px;
        transition: all .2s;
        position: relative;
        overflow: hidden;
    }

    .stat-card::after {
        content: '';
        position: absolute;
        bottom: -20px; right: -20px;
        width: 70px; height: 70px;
        background: rgba(45,90,39,.04);
        border-radius: 50%;
    }

    .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }

    .stat-icon {
        width: 40px; height: 40px;
        border-radius: 11px;
        display: flex; align-items: center; justify-content: center;
        font-size: 17px;
        margin-bottom: 12px;
    }

    .stat-label {
        font-size: 11px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: .6px;
        margin-bottom: 4px;
    }

    .stat-num {
        font-size: 28px;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1;
    }

    .stat-sub {
        font-size: 11px;
        color: var(--text-muted);
        margin-top: 6px;
    }

    /* ===== CONTENT CARDS ===== */
    .content-card {
        background: var(--card-bg);
        border: 1px solid var(--accent-dark);
        border-radius: 16px;
        overflow: hidden;
        height: 100%;
    }

    .card-header-custom {
        padding: 16px 20px;
        border-bottom: 1px solid var(--accent-dark);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-title-custom {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .card-title-custom i { color: var(--primary); }

    /* ===== CHART BARS ===== */
    .chart-wrap { padding: 20px; }

    .chart-bars {
        display: flex;
        align-items: flex-end;
        gap: 8px;
        height: 120px;
        margin-bottom: 8px;
    }

    .chart-bar-item {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        height: 100%;
        justify-content: flex-end;
    }

    .chart-bar {
        width: 100%;
        border-radius: 6px 6px 0 0;
        min-height: 4px;
        transition: height .6s ease;
        position: relative;
    }

    .chart-bar:hover::after {
        content: attr(data-value);
        position: absolute;
        top: -24px;
        left: 50%;
        transform: translateX(-50%);
        background: var(--text-dark);
        color: #fff;
        border-radius: 6px;
        padding: 2px 8px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .chart-bar-label {
        font-size: 10px;
        color: var(--text-muted);
        font-weight: 600;
        text-align: center;
        white-space: nowrap;
    }

    /* ===== TABLE ===== */
    .report-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .report-table th {
        background: rgba(45,90,39,.05);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .6px;
        color: var(--text-muted);
        padding: 10px 16px;
        border-bottom: 1px solid var(--accent-dark);
        white-space: nowrap;
    }

    .report-table td {
        padding: 11px 16px;
        border-bottom: 1px solid var(--accent-dark);
        vertical-align: middle;
        color: var(--text-dark);
    }

    .report-table tbody tr:last-child td { border-bottom: none; }
    .report-table tbody tr:hover td { background: rgba(45,90,39,.02); }

    /* Badge */
    .badge-status {
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-pending  { background: #e3f2fd; color: #1565c0; }
    .badge-approved { background: #fff3e0; color: #e65100; }
    .badge-returned { background: #e8f5e9; color: #2e7d32; }
    .badge-overdue  { background: #fce4ec; color: #c62828; }
    .badge-rejected { background: #f5f5f5; color: #616161; }

    /* Popular books rank */
    .rank-num {
        width: 24px; height: 24px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 11px;
        font-weight: 800;
        flex-shrink: 0;
    }

    @media (max-width: 1200px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 576px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')

{{-- Filter Card --}}
<form method="GET" action="{{ route('admin.reports.index') }}">
    <div class="filter-card">
        <div class="filter-group">
            <span class="filter-label">Dari Tanggal</span>
            <input type="date" name="start_date" class="filter-input"
                   value="{{ $startDate->format('Y-m-d') }}">
        </div>
        <div class="filter-group">
            <span class="filter-label">Sampai Tanggal</span>
            <input type="date" name="end_date" class="filter-input"
                   value="{{ $endDate->format('Y-m-d') }}">
        </div>
        <button type="submit" class="btn-filter">
            <i class="bi bi-funnel"></i> Filter
        </button>

        {{-- Export PDF --}}
        <a href="{{ route('admin.reports.export-pdf', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}"
           class="btn-export">
            <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
    </div>
</form>

{{-- Periode Label --}}
<div style="font-size:13px;color:var(--text-muted);margin-bottom:20px;">
    <i class="bi bi-calendar-range me-1"></i>
    Menampilkan data periode:
    <strong style="color:var(--text-dark);">
        {{ $startDate->format('d M Y') }} — {{ $endDate->format('d M Y') }}
    </strong>
</div>

{{-- Stats Grid --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:#e3f2fd;">
            <i class="bi bi-journal-text" style="color:#1565c0;"></i>
        </div>
        <div class="stat-label">Total Peminjaman</div>
        <div class="stat-num">{{ $totalLoans }}</div>
        <div class="stat-sub">Periode ini</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#e8f5e9;">
            <i class="bi bi-check-circle" style="color:#2e7d32;"></i>
        </div>
        <div class="stat-label">Dikembalikan</div>
        <div class="stat-num">{{ $returnedLoans }}</div>
        <div class="stat-sub">Dari {{ $approvedLoans }} disetujui</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#fce4ec;">
            <i class="bi bi-exclamation-triangle" style="color:#c62828;"></i>
        </div>
        <div class="stat-label">Terlambat</div>
        <div class="stat-num">{{ $overdueLoans }}</div>
        <div class="stat-sub">Perlu perhatian</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#fff3e0;">
            <i class="bi bi-cash-coin" style="color:#e65100;"></i>
        </div>
        <div class="stat-label">Total Denda</div>
        <div class="stat-num" style="font-size:18px;">
            Rp {{ number_format($totalFineAmount, 0, ',', '.') }}
        </div>
        <div class="stat-sub">Terkumpul: Rp {{ number_format($paidFineAmount, 0, ',', '.') }}</div>
    </div>
</div>

{{-- Charts Row --}}
<div class="row g-3 mb-3">
    {{-- Grafik Peminjaman --}}
    <div class="col-12 col-lg-6">
        <div class="content-card">
            <div class="card-header-custom">
                <span class="card-title-custom">
                    <i class="bi bi-bar-chart-line"></i> Tren Peminjaman (6 Bulan)
                </span>
            </div>
            <div class="chart-wrap">
                @php
                    $maxLoan = max(array_column($loanMonthly, 'count')) ?: 1;
                @endphp
                <div class="chart-bars">
                    @foreach($loanMonthly as $item)
                        <div class="chart-bar-item">
                            <div class="chart-bar"
                                 style="height:{{ ($item['count'] / $maxLoan) * 100 }}%;background:linear-gradient(180deg,#4a9040,#2d5a27);"
                                 data-value="{{ $item['count'] }}">
                            </div>
                        </div>
                    @endforeach
                </div>
                <div style="display:flex;gap:8px;">
                    @foreach($loanMonthly as $item)
                        <div style="flex:1;text-align:center;font-size:10px;color:var(--text-muted);font-weight:600;">
                            {{ $item['label'] }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik Denda --}}
    <div class="col-12 col-lg-6">
        <div class="content-card">
            <div class="card-header-custom">
                <span class="card-title-custom">
                    <i class="bi bi-graph-up"></i> Tren Denda (6 Bulan)
                </span>
            </div>
            <div class="chart-wrap">
                @php
                    $maxFine = max(array_column($fineMonthly, 'amount')) ?: 1;
                @endphp
                <div class="chart-bars">
                    @foreach($fineMonthly as $item)
                        <div class="chart-bar-item">
                            <div class="chart-bar"
                                 style="height:{{ ($item['amount'] / $maxFine) * 100 }}%;background:linear-gradient(180deg,#e57373,#c62828);"
                                 data-value="Rp {{ number_format($item['amount'], 0, ',', '.') }}">
                            </div>
                        </div>
                    @endforeach
                </div>
                <div style="display:flex;gap:8px;">
                    @foreach($fineMonthly as $item)
                        <div style="flex:1;text-align:center;font-size:10px;color:var(--text-muted);font-weight:600;">
                            {{ $item['label'] }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tables Row --}}
<div class="row g-3 mb-3">
    {{-- Buku Terpopuler --}}
    <div class="col-12 col-lg-5">
        <div class="content-card">
            <div class="card-header-custom">
                <span class="card-title-custom">
                    <i class="bi bi-star-fill"></i> Buku Terpopuler
                </span>
            </div>
            <table class="report-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul Buku</th>
                        <th>Dipinjam</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($popularBooks as $i => $book)
                        <tr>
                            <td>
                                <div class="rank-num"
                                     style="background:{{ $i === 0 ? '#fff3e0' : ($i === 1 ? '#f5f5f5' : ($i === 2 ? '#fce4ec' : 'var(--primary-light)')) }};
                                            color:{{ $i === 0 ? '#e65100' : ($i === 1 ? '#616161' : ($i === 2 ? '#c62828' : 'var(--primary)')) }};">
                                    {{ $i + 1 }}
                                </div>
                            </td>
                            <td>
                                <div style="font-weight:600;font-size:13px;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    {{ $book->title }}
                                </div>
                                <div style="font-size:11px;color:var(--text-muted);">{{ $book->author }}</div>
                            </td>
                            <td>
                                <span style="font-weight:700;color:var(--primary);">{{ $book->borrow_count }}x</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="text-align:center;padding:24px;color:var(--text-muted);font-size:13px;">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Anggota Teraktif --}}
    <div class="col-12 col-lg-7">
        <div class="content-card">
            <div class="card-header-custom">
                <span class="card-title-custom">
                    <i class="bi bi-person-hearts"></i> Anggota Teraktif
                </span>
            </div>
            <table class="report-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Anggota</th>
                        <th>Total Pinjam</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activeMembers as $i => $member)
                        <tr>
                            <td>
                                <div class="rank-num"
                                     style="background:var(--primary-light);color:var(--primary);">
                                    {{ $i + 1 }}
                                </div>
                            </td>
                            <td>
                                <div style="font-weight:600;font-size:13px;">{{ $member->name }}</div>
                                <div style="font-size:11px;color:var(--text-muted);">{{ $member->email }}</div>
                            </td>
                            <td>
                                <span style="font-weight:700;color:var(--primary);">{{ $member->loan_count }}x</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="text-align:center;padding:24px;color:var(--text-muted);font-size:13px;">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Peminjaman Terbaru --}}
<div class="content-card">
    <div class="card-header-custom">
        <span class="card-title-custom">
            <i class="bi bi-clock-history"></i> Peminjaman Terbaru (10 Terakhir)
        </span>
    </div>
    <div class="table-responsive">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Kode Pinjam</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentLoans as $loan)
                    @php
                        $statusMap = [
                            'pending'  => ['class' => 'badge-pending',  'label' => 'Menunggu'],
                            'approved' => ['class' => 'badge-approved', 'label' => 'Dipinjam'],
                            'returned' => ['class' => 'badge-returned', 'label' => 'Dikembalikan'],
                            'overdue'  => ['class' => 'badge-overdue',  'label' => 'Terlambat'],
                            'rejected' => ['class' => 'badge-rejected', 'label' => 'Ditolak'],
                        ];
                        $s = $statusMap[$loan->status] ?? ['class' => 'badge-pending', 'label' => $loan->status];
                    @endphp
                    <tr>
                        <td style="font-family:'Courier New',monospace;font-weight:700;font-size:12px;">
                            {{ $loan->loan_code }}
                        </td>
                        <td style="font-weight:600;font-size:13px;">{{ $loan->user->name }}</td>
                        <td style="font-size:12px;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            {{ $loan->loanDetails->first()?->book?->title ?? '-' }}
                        </td>
                        <td style="font-size:12px;white-space:nowrap;">
                            {{ \Carbon\Carbon::parse($loan->loan_date)->format('d M Y') }}
                        </td>
                        <td style="font-size:12px;white-space:nowrap;">
                            {{ \Carbon\Carbon::parse($loan->due_date)->format('d M Y') }}
                        </td>
                        <td><span class="badge-status {{ $s['class'] }}">{{ $s['label'] }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:32px;color:var(--text-muted);font-size:13px;">
                            Belum ada data peminjaman
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
