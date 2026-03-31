<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan LokaBuku</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1a3318;
            background: #fff;
        }

        /* ===== HEADER ===== */
        .header {
            background: linear-gradient(135deg, #2d5a27, #1e3d1a);
            padding: 20px 28px;
            margin-bottom: 20px;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 8px;
        }

        .brand {
            color: #fff;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .brand-sub {
            color: rgba(255,255,255,.65);
            font-size: 10px;
            margin-top: 2px;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .report-title {
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            text-align: right;
        }

        .report-period {
            color: rgba(255,255,255,.75);
            font-size: 10px;
            text-align: right;
            margin-top: 3px;
        }

        .header-divider {
            border: none;
            border-top: 1px solid rgba(255,255,255,.2);
            margin: 10px 0;
        }

        .header-meta {
            color: rgba(255,255,255,.6);
            font-size: 9px;
            text-align: right;
        }

        /* ===== STATS ===== */
        .stats-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 20px 20px;
            width: calc(100% - 40px);
        }

        .stats-table td {
            width: 25%;
            padding: 12px 14px;
            border: 1px solid #e0d8c8;
            background: #f5f1e8;
            vertical-align: top;
        }

        .stat-label {
            font-size: 9px;
            color: #5a7a55;
            text-transform: uppercase;
            letter-spacing: .6px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 18px;
            font-weight: 700;
            color: #1a3318;
        }

        .stat-value-sm {
            font-size: 13px;
            font-weight: 700;
            color: #1a3318;
        }

        /* ===== SECTION ===== */
        .section {
            margin: 0 20px 20px;
        }

        .section-title {
            font-size: 12px;
            font-weight: 700;
            color: #2d5a27;
            border-bottom: 2px solid #2d5a27;
            padding-bottom: 5px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* ===== TABLE ===== */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        .data-table th {
            background: #2d5a27;
            color: #fff;
            padding: 7px 10px;
            text-align: left;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .data-table td {
            padding: 7px 10px;
            border-bottom: 1px solid #e8e0d0;
            vertical-align: middle;
        }

        .data-table tbody tr:nth-child(even) td {
            background: #faf8f3;
        }

        /* Badge */
        .badge {
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: 700;
        }

        .badge-pending  { background: #e3f2fd; color: #1565c0; }
        .badge-approved { background: #fff3e0; color: #e65100; }
        .badge-returned { background: #e8f5e9; color: #2e7d32; }
        .badge-overdue  { background: #fce4ec; color: #c62828; }
        .badge-rejected { background: #f5f5f5; color: #616161; }
        .badge-paid     { background: #e8f5e9; color: #2e7d32; }
        .badge-unpaid   { background: #fce4ec; color: #c62828; }

        /* ===== FOOTER ===== */
        .footer {
            margin: 20px 20px 0;
            padding-top: 10px;
            border-top: 1px solid #e0d8c8;
            display: flex;
            justify-content: space-between;
            font-size: 9px;
            color: #5a7a55;
        }

        /* Page break */
        .page-break { page-break-after: always; }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #5a7a55;
            font-style: italic;
        }
    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <div class="header-top">
            <div>
                <div class="brand">📚 LOKABUKU</div>
                <div class="brand-sub">Sistem Perpustakaan Digital</div>
            </div>
            <div>
                <div class="report-title">LAPORAN PERPUSTAKAAN</div>
                <div class="report-period">
                    Periode: {{ $startDate->format('d M Y') }} — {{ $endDate->format('d M Y') }}
                </div>
            </div>
        </div>
        <hr class="header-divider">
        <div class="header-meta">
            Digenerate pada: {{ now()->format('d M Y, H:i') }} WIB &nbsp;|&nbsp;
            Admin: {{ auth()->user()->name }}
        </div>
    </div>

    {{-- STATS --}}
    <table class="stats-table">
        <tr>
            <td>
                <div class="stat-label">Total Peminjaman</div>
                <div class="stat-value">{{ $stats['total_loans'] }}</div>
            </td>
            <td>
                <div class="stat-label">Dikembalikan</div>
                <div class="stat-value">{{ $stats['returned'] }}</div>
            </td>
            <td>
                <div class="stat-label">Terlambat</div>
                <div class="stat-value" style="color:#c62828;">{{ $stats['overdue'] }}</div>
            </td>
            <td>
                <div class="stat-label">Anggota Baru</div>
                <div class="stat-value">{{ $stats['new_members'] }}</div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div class="stat-label">Total Denda</div>
                <div class="stat-value-sm" style="color:#c62828;">
                    Rp {{ number_format($stats['total_fines'], 0, ',', '.') }}
                </div>
            </td>
            <td>
                <div class="stat-label">Denda Lunas</div>
                <div class="stat-value-sm" style="color:#2e7d32;">
                    Rp {{ number_format($stats['paid_fines'], 0, ',', '.') }}
                </div>
            </td>
            <td>
                <div class="stat-label">Denda Belum Lunas</div>
                <div class="stat-value-sm" style="color:#c62828;">
                    Rp {{ number_format($stats['unpaid_fines'], 0, ',', '.') }}
                </div>
            </td>
        </tr>
    </table>

    {{-- BUKU TERPOPULER --}}
    <div class="section">
        <div class="section-title">🏆 Buku Terpopuler</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="45%">Judul Buku</th>
                    <th width="25%">Penulis</th>
                    <th width="15%">Kategori</th>
                    <th width="10%">Dipinjam</th>
                </tr>
            </thead>
            <tbody>
                @forelse($popularBooks as $i => $book)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category->name ?? '-' }}</td>
                        <td><strong>{{ $book->borrow_count }}x</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="no-data">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="page-break"></div>

    {{-- DETAIL PEMINJAMAN --}}
    <div class="section">
        <div class="section-title">📋 Detail Peminjaman</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th width="18%">Kode Pinjam</th>
                    <th width="20%">Anggota</th>
                    <th width="25%">Buku</th>
                    <th width="13%">Tgl Pinjam</th>
                    <th width="13%">Jatuh Tempo</th>
                    <th width="11%">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                    @php
                        $statusMap = [
                            'pending'  => ['class' => 'badge-pending',  'label' => 'Menunggu'],
                            'approved' => ['class' => 'badge-approved', 'label' => 'Dipinjam'],
                            'returned' => ['class' => 'badge-returned', 'label' => 'Kembali'],
                            'overdue'  => ['class' => 'badge-overdue',  'label' => 'Terlambat'],
                            'rejected' => ['class' => 'badge-rejected', 'label' => 'Ditolak'],
                        ];
                        $s = $statusMap[$loan->status] ?? ['class' => 'badge-pending', 'label' => $loan->status];
                    @endphp
                    <tr>
                        <td>{{ $loan->loan_code }}</td>
                        <td>{{ $loan->user->name }}</td>
                        <td>{{ $loan->loanDetails->first()?->book?->title ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($loan->loan_date)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($loan->due_date)->format('d/m/Y') }}</td>
                        <td><span class="badge {{ $s['class'] }}">{{ $s['label'] }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="no-data">Tidak ada data peminjaman</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- DETAIL DENDA --}}
    @if($fines->count() > 0)
        <div class="section" style="margin-top:20px;">
            <div class="section-title">💰 Detail Denda</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="22%">Anggota</th>
                        <th width="18%">Kode Pinjam</th>
                        <th width="15%">Keterlambatan</th>
                        <th width="20%">Total Denda</th>
                        <th width="12%">Status</th>
                        <th width="13%">Tgl Lunas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fines as $fine)
                        <tr>
                            <td>{{ $fine->user->name }}</td>
                            <td>{{ $fine->loan->loan_code ?? '-' }}</td>
                            <td>{{ $fine->overdue_days }} hari</td>
                            <td><strong>Rp {{ number_format($fine->total_amount, 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="badge {{ $fine->status === 'paid' ? 'badge-paid' : 'badge-unpaid' }}">
                                    {{ $fine->status === 'paid' ? 'Lunas' : 'Belum' }}
                                </span>
                            </td>
                            <td>
                                {{ $fine->paid_date
                                    ? \Carbon\Carbon::parse($fine->paid_date)->format('d/m/Y')
                                    : '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- FOOTER --}}
    <div class="footer">
        <span>LokaBuku — Sistem Perpustakaan Digital</span>
        <span>Laporan periode {{ $startDate->format('d M Y') }} s/d {{ $endDate->format('d M Y') }}</span>
        <span>Halaman 1</span>
    </div>

</body>
</html>
