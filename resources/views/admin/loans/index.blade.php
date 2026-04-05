@extends('layouts.admin')

@section('title', 'Kelola Peminjaman')
@section('page-title', 'Kelola Peminjaman')
@section('page-subtitle', 'Kelola semua permintaan peminjaman buku')

@push('styles')
<style>
    /* ===== STATS ROW ===== */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: var(--card-bg);
        border: 1px solid var(--accent-dark);
        border-radius: 14px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        cursor: pointer;
        transition: all .2s;
        text-decoration: none;
    }

    .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
    .stat-card.active-filter { box-shadow: 0 0 0 2px var(--primary); }

    .stat-icon {
        width: 42px; height: 42px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .stat-num {
        font-size: 24px;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1;
    }

    .stat-label {
        font-size: 11px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: .6px;
        margin-top: 2px;
    }

    /* ===== FILTER BAR ===== */
    .filter-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .search-wrap {
        flex: 1;
        min-width: 220px;
        position: relative;
    }

    .search-wrap i {
        position: absolute;
        left: 14px; top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 14px;
        pointer-events: none;
    }

    .search-input {
        width: 100%;
        background: #fff;
        border: 1.5px solid var(--accent-dark);
        border-radius: 10px;
        padding: 9px 14px 9px 38px;
        font-size: 13px;
        font-family: inherit;
        color: var(--text-dark);
        outline: none;
        transition: border-color .2s;
    }

    .search-input:focus { border-color: var(--primary); }

    .filter-select {
        background: #fff;
        border: 1.5px solid var(--accent-dark);
        border-radius: 10px;
        padding: 9px 14px;
        font-size: 13px;
        font-family: inherit;
        color: var(--text-dark);
        outline: none;
        cursor: pointer;
        min-width: 150px;
    }

    .filter-select:focus { border-color: var(--primary); }

    /* ===== TABLE ===== */
    .table-card {
        background: var(--card-bg);
        border: 1px solid var(--accent-dark);
        border-radius: 16px;
        overflow: hidden;
    }

    .table-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--accent-dark);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .table-card-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .table-responsive { overflow-x: auto; }

    .loans-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .loans-table th {
        background: rgba(45,90,39,.05);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .7px;
        color: var(--text-muted);
        padding: 11px 16px;
        border-bottom: 1px solid var(--accent-dark);
        white-space: nowrap;
    }

    .loans-table td {
        padding: 13px 16px;
        border-bottom: 1px solid var(--accent-dark);
        vertical-align: middle;
        color: var(--text-dark);
    }

    .loans-table tbody tr:last-child td { border-bottom: none; }
    .loans-table tbody tr:hover td { background: rgba(45,90,39,.02); }

    /* User info cell */
    .user-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar-sm {
        width: 32px; height: 32px;
        background: var(--primary-light);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px;
        color: var(--primary-dark);
        flex-shrink: 0;
    }

    .user-name { font-weight: 600; font-size: 13px; }
    .user-code { font-size: 11px; color: var(--text-muted); }

    /* Book cell */
    .book-cell-title {
        font-weight: 600;
        font-size: 13px;
        max-width: 160px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .book-cell-copy {
        font-size: 11px;
        color: var(--text-muted);
        font-family: 'Courier New', monospace;
    }

    /* Badge */
    .badge-status {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-pending   { background: #e3f2fd; color: #1565c0; }
    .badge-approved  { background: #fff3e0; color: #e65100; }
    .badge-returned  { background: #e8f5e9; color: #2e7d32; }
    .badge-overdue   { background: #fce4ec; color: #c62828; }
    .badge-rejected  { background: #f5f5f5; color: #616161; }

    /* Action buttons */
    .action-wrap { display: flex; gap: 6px; flex-wrap: wrap; }

    .btn-act {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border: none;
        border-radius: 8px;
        padding: 5px 11px;
        font-size: 11px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        text-decoration: none;
        transition: all .18s;
        white-space: nowrap;
    }

    .btn-act-approve  { background: #e8f5e9; color: #2e7d32; }
    .btn-act-approve:hover  { background: #2e7d32; color: #fff; }

    .btn-act-reject   { background: #fce4ec; color: #c62828; }
    .btn-act-reject:hover   { background: #c62828; color: #fff; }

    .btn-act-return   { background: #fff3e0; color: #e65100; }
    .btn-act-return:hover   { background: #e65100; color: #fff; }

    .btn-act-detail   { background: var(--primary-light); color: var(--primary-dark); }
    .btn-act-detail:hover   { background: var(--primary); color: #fff; }

    /* Overdue warning */
    .overdue-days {
        font-size: 11px;
        color: #c62828;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 3px;
        margin-top: 2px;
    }

    /* Empty state */
    .empty-row td {
        text-align: center;
        padding: 48px;
        color: var(--text-muted);
    }

    /* Modal */
    .modal-loka .modal-content { border-radius: 20px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,.15); }
    .modal-loka .modal-header  { background: #c62828; border-radius: 20px 20px 0 0; padding: 16px 22px; border: none; }
    .modal-loka .modal-title   { color: #fff; font-size: 14px; font-weight: 700; }
    .modal-loka .btn-close     { filter: brightness(0) invert(1); opacity: .7; }
    .modal-loka .modal-body    { padding: 22px; }
    .modal-loka .modal-footer  { padding: 14px 22px; border-top: 1px solid var(--accent-dark); border-radius: 0 0 20px 20px; }

    .form-label-loka { font-size: 12px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px; display: block; }
    .form-control-loka {
        width: 100%; background: var(--body-bg); border: 1.5px solid var(--accent-dark);
        border-radius: 10px; padding: 10px 14px; font-size: 13px; font-family: inherit;
        color: var(--text-dark); outline: none; transition: border-color .2s;
    }
    .form-control-loka:focus { border-color: var(--primary); }

    .btn-modal-cancel {
        background: var(--card-bg); color: var(--text-dark); border: 1px solid var(--accent-dark);
        border-radius: 10px; padding: 8px 18px; font-size: 13px; font-weight: 600;
        font-family: inherit; cursor: pointer;
    }

    .btn-modal-reject {
        background: #c62828; color: #fff; border: none; border-radius: 10px;
        padding: 8px 20px; font-size: 13px; font-weight: 700; font-family: inherit; cursor: pointer;
    }

    @media (max-width: 992px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 576px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')

{{-- Stats Row --}}
<div class="stats-row">
    <a href="{{ route('admin.loans.index', ['status' => 'pending']) }}"
       class="stat-card {{ request('status') === 'pending' ? 'active-filter' : '' }}">
        <div class="stat-icon" style="background:#e3f2fd;">
            <i class="bi bi-hourglass-split" style="color:#1565c0;"></i>
        </div>
        <div>
            <div class="stat-num">{{ $stats['pending'] }}</div>
            <div class="stat-label">Menunggu</div>
        </div>
    </a>

    <a href="{{ route('admin.loans.index', ['status' => 'approved']) }}"
       class="stat-card {{ request('status') === 'approved' ? 'active-filter' : '' }}">
        <div class="stat-icon" style="background:#fff3e0;">
            <i class="bi bi-bookmark-check" style="color:#e65100;"></i>
        </div>
        <div>
            <div class="stat-num">{{ $stats['approved'] }}</div>
            <div class="stat-label">Dipinjam</div>
        </div>
    </a>

    <a href="{{ route('admin.loans.index', ['status' => 'overdue']) }}"
       class="stat-card {{ request('status') === 'overdue' ? 'active-filter' : '' }}">
        <div class="stat-icon" style="background:#fce4ec;">
            <i class="bi bi-exclamation-triangle" style="color:#c62828;"></i>
        </div>
        <div>
            <div class="stat-num">{{ $stats['overdue'] }}</div>
            <div class="stat-label">Terlambat</div>
        </div>
    </a>

    <a href="{{ route('admin.loans.index', ['status' => 'returned']) }}"
       class="stat-card {{ request('status') === 'returned' ? 'active-filter' : '' }}">
        <div class="stat-icon" style="background:#e8f5e9;">
            <i class="bi bi-check-circle" style="color:#2e7d32;"></i>
        </div>
        <div>
            <div class="stat-num">{{ $stats['returned'] }}</div>
            <div class="stat-label">Dikembalikan</div>
        </div>
    </a>
</div>

{{-- Filter Bar --}}
<div class="filter-bar">
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" class="search-input" id="searchInput"
               placeholder="Cari kode pinjam atau nama anggota..."
               value="{{ request('search') }}">
    </div>

    <select class="filter-select" id="filterStatus" onchange="applyFilter()">
        <option value="">Semua Status</option>
        <option value="pending"  {{ request('status') === 'pending'   ? 'selected' : '' }}>Menunggu</option>
        <option value="approved" {{ request('status') === 'approved'  ? 'selected' : '' }}>Dipinjam</option>
        <option value="overdue"  {{ request('status') === 'overdue'   ? 'selected' : '' }}>Terlambat</option>
        <option value="returned" {{ request('status') === 'returned'  ? 'selected' : '' }}>Dikembalikan</option>
        <option value="rejected" {{ request('status') === 'rejected'  ? 'selected' : '' }}>Ditolak</option>
    </select>

    @if(request('status') || request('search'))
        <a href="{{ route('admin.loans.index') }}"
           style="padding:9px 16px;background:var(--card-bg);border:1.5px solid var(--accent-dark);border-radius:10px;font-size:13px;font-weight:600;color:var(--text-muted);text-decoration:none;">
            <i class="bi bi-x-circle me-1"></i> Reset
        </a>
    @endif
</div>

{{-- Table --}}
<div class="table-card">
    <div class="table-card-header">
        <span class="table-card-title">
            Daftar Peminjaman
            <span style="font-size:12px;color:var(--text-muted);font-weight:500;margin-left:6px;">
                ({{ $loans->total() }} data)
            </span>
        </span>
    </div>

    <div class="table-responsive">
        <table class="loans-table">
            <thead>
                <tr>
                    <th>Kode Pinjam</th>
                    <th>Anggota</th>
                    <th>Buku / Eksemplar</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                    @php
                        $dueDate    = \Carbon\Carbon::parse($loan->due_date);
                        $today      = now();
                        $overdueDays = $today->gt($dueDate) && in_array($loan->status, ['approved','overdue'])
                            ? (int) $dueDate->diffInDays($today) : 0;
                    @endphp
                    <tr>
                        {{-- Kode --}}
                        <td>
                            <span style="font-family:'Courier New',monospace;font-weight:700;font-size:12px;">
                                {{ $loan->loan_code }}
                            </span>
                        </td>

                        {{-- Anggota --}}
                        <td>
                            <div class="user-cell">
                                <div class="user-avatar-sm">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <div>
                                    <div class="user-name">{{ $loan->user->name }}</div>
                                    <div class="user-code">{{ $loan->user->member_code ?? '-' }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Buku --}}
                        <td>
                            @foreach($loan->loanDetails as $detail)
                                <div class="book-cell-title">{{ $detail->book->title ?? '-' }}</div>
                                <div class="book-cell-copy">
                                    {{ $detail->bookCopy->copy_code ?? '-' }}
                                    @if($detail->bookCopy?->rack_code)
                                        · Rak {{ $detail->bookCopy->rack_code }}
                                    @endif
                                </div>
                            @endforeach
                        </td>

                        {{-- Tgl Pinjam --}}
                        <td style="white-space:nowrap;font-size:12px;">
                            {{ \Carbon\Carbon::parse($loan->loan_date)->format('d M Y') }}
                        </td>

                        {{-- Jatuh Tempo --}}
                        <td style="white-space:nowrap;">
                            <div style="font-size:12px;{{ $overdueDays > 0 ? 'color:#c62828;font-weight:600;' : '' }}">
                                {{ $dueDate->format('d M Y') }}
                            </div>
                            @if($overdueDays > 0)
                                <div class="overdue-days">
                                    <i class="bi bi-exclamation-triangle-fill" style="font-size:10px;"></i>
                                    +{{ (int) $overdueDays }} hari
                                </div>
                            @endif
                        </td>

                        {{-- Status --}}
                        <td>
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
                            <span class="badge-status {{ $s['class'] }}">{{ $s['label'] }}</span>
                        </td>

                        {{-- Aksi --}}
                        <td>
                            <div class="action-wrap">
                                <a href="{{ route('admin.loans.show', $loan->id) }}"
                                   class="btn-act btn-act-detail">
                                    <i class="bi bi-eye"></i> Detail
                                </a>

                                @if($loan->status === 'pending')
                                    <form method="POST" action="{{ route('admin.loans.approve', $loan->id) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-act btn-act-approve">
                                            <i class="bi bi-check-lg"></i> Setujui
                                        </button>
                                    </form>
                                    <button class="btn-act btn-act-reject"
                                            onclick="openRejectModal({{ $loan->id }}, '{{ $loan->loan_code }}')">
                                        <i class="bi bi-x-lg"></i> Tolak
                                    </button>
                                @endif

                                @if(in_array($loan->status, ['approved', 'overdue']))
                                    <form method="POST" action="{{ route('admin.loans.return', $loan->id) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-act btn-act-return">
                                            <i class="bi bi-arrow-return-left"></i> Kembalikan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="7">
                            <i class="bi bi-inbox" style="font-size:36px;display:block;margin-bottom:10px;color:#ccc;"></i>
                            Tidak ada data peminjaman
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
@if($loans->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $loans->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
@endif

{{-- Modal Tolak --}}
<div class="modal fade modal-loka" id="modalReject" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-x-circle me-2"></i>Tolak Peminjaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formReject" method="POST" action="">
                @csrf @method('PATCH')
                <div class="modal-body">
                    <p style="font-size:13px;color:var(--text-muted);margin-bottom:16px;">
                        Tolak peminjaman <strong id="rejectLoanCode"></strong>?
                    </p>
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

@endsection

@push('scripts')
<script>
    // Search debounce
    let timer;
    document.getElementById('searchInput').addEventListener('input', function() {
        clearTimeout(timer);
        timer = setTimeout(() => applyFilter(), 400);
    });

    function applyFilter() {
        const search = document.getElementById('searchInput').value;
        const status = document.getElementById('filterStatus').value;
        const params = new URLSearchParams();
        if (search) params.set('search', search);
        if (status) params.set('status', status);
        window.location.href = '{{ route("admin.loans.index") }}?' + params.toString();
    }

    function openRejectModal(id, code) {
        document.getElementById('rejectLoanCode').textContent = '#' + code;
        document.getElementById('formReject').action = `/admin/loans/${id}/reject`;
        new bootstrap.Modal(document.getElementById('modalReject')).show();
    }
</script>
@endpush

