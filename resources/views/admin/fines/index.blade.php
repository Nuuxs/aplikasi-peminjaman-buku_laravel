@extends('layouts.admin')

@section('title', 'Kelola Denda')
@section('page-title', 'Kelola Denda')
@section('page-subtitle', 'Pantau dan kelola denda keterlambatan anggota')

@push('styles')
<style>
    /* ===== STATS ROW ===== */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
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
        gap: 12px;
        transition: all .2s;
    }

    .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }

    .stat-icon {
        width: 42px; height: 42px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .stat-num {
        font-size: 20px;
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

    .fines-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .fines-table th {
        background: rgba(45,90,39,.05);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .7px;
        color: var(--text-muted);
        padding: 11px 18px;
        border-bottom: 1px solid var(--accent-dark);
        white-space: nowrap;
    }

    .fines-table td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--accent-dark);
        vertical-align: middle;
        color: var(--text-dark);
    }

    .fines-table tbody tr:last-child td { border-bottom: none; }
    .fines-table tbody tr:hover td { background: rgba(45,90,39,.02); }

    /* User cell */
    .user-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar-sm {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        display: flex; align-items: center; justify-content: center;
        font-size: 13px;
        font-weight: 700;
        color: #fff;
        flex-shrink: 0;
    }

    .user-name-text { font-weight: 600; font-size: 13px; }
    .user-code-text { font-size: 11px; color: var(--text-muted); }

    /* Amount */
    .amount-text {
        font-size: 14px;
        font-weight: 800;
        color: #c62828;
    }

    .amount-paid {
        color: #2e7d32;
    }

    .overdue-text {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    /* Badge */
    .badge-status {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-unpaid { background: #fce4ec; color: #c62828; }
    .badge-paid   { background: #e8f5e9; color: #2e7d32; }

    /* Action buttons */
    .btn-act {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        transition: all .18s;
        white-space: nowrap;
    }

    .btn-act-pay  { background: #e8f5e9; color: #2e7d32; }
    .btn-act-pay:hover { background: #2e7d32; color: #fff; }

    .btn-act-paid {
        background: var(--card-bg);
        color: var(--text-muted);
        cursor: default;
        border: 1px solid var(--accent-dark);
    }

    /* Empty state */
    .empty-row td {
        text-align: center;
        padding: 52px;
        color: var(--text-muted);
    }

    /* ===== MODAL ===== */
    .modal-loka .modal-content {
        border-radius: 20px;
        border: none;
        box-shadow: 0 20px 60px rgba(0,0,0,.15);
    }

    .modal-loka .modal-header {
        background: #2e7d32;
        border-radius: 20px 20px 0 0;
        padding: 16px 22px;
        border: none;
    }

    .modal-loka .modal-title { color: #fff; font-size: 14px; font-weight: 700; }
    .modal-loka .btn-close   { filter: brightness(0) invert(1); opacity: .7; }
    .modal-loka .modal-body  { padding: 24px; }
    .modal-loka .modal-footer {
        padding: 14px 22px;
        border-top: 1px solid var(--accent-dark);
        border-radius: 0 0 20px 20px;
    }

    .confirm-amount {
        text-align: center;
        padding: 20px;
        background: var(--body-bg);
        border-radius: 14px;
        margin: 16px 0;
    }

    .confirm-amount-label { font-size: 12px; color: var(--text-muted); margin-bottom: 6px; }
    .confirm-amount-value { font-size: 28px; font-weight: 800; color: #c62828; }

    .btn-modal-cancel {
        background: var(--card-bg); color: var(--text-dark);
        border: 1px solid var(--accent-dark); border-radius: 10px;
        padding: 8px 18px; font-size: 13px; font-weight: 600;
        font-family: inherit; cursor: pointer;
    }

    .btn-modal-pay {
        background: #2e7d32; color: #fff; border: none;
        border-radius: 10px; padding: 8px 22px;
        font-size: 13px; font-weight: 700;
        font-family: inherit; cursor: pointer;
    }

    @media (max-width: 1200px) {
        .stats-row { grid-template-columns: repeat(3, 1fr); }
    }

    @media (max-width: 768px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')

{{-- Stats Row --}}
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon" style="background:#f3e8ff;">
            <i class="bi bi-cash-coin" style="color:#6b21a8;"></i>
        </div>
        <div>
            <div class="stat-num">{{ $totalFines }}</div>
            <div class="stat-label">Total Denda</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#fce4ec;">
            <i class="bi bi-exclamation-circle" style="color:#c62828;"></i>
        </div>
        <div>
            <div class="stat-num">{{ $unpaidFines }}</div>
            <div class="stat-label">Belum Lunas</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#e8f5e9;">
            <i class="bi bi-check-circle" style="color:#2e7d32;"></i>
        </div>
        <div>
            <div class="stat-num">{{ $paidFines }}</div>
            <div class="stat-label">Sudah Lunas</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#fce4ec;">
            <i class="bi bi-wallet2" style="color:#c62828;"></i>
        </div>
        <div>
            <div class="stat-num" style="font-size:15px;">
                Rp {{ number_format($totalUnpaid, 0, ',', '.') }}
            </div>
            <div class="stat-label">Total Belum Lunas</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#e8f5e9;">
            <i class="bi bi-wallet" style="color:#2e7d32;"></i>
        </div>
        <div>
            <div class="stat-num" style="font-size:15px;">
                Rp {{ number_format($totalPaid, 0, ',', '.') }}
            </div>
            <div class="stat-label">Total Terkumpul</div>
        </div>
    </div>
</div>

{{-- Filter Bar --}}
<div class="filter-bar">
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" class="search-input" id="searchInput"
               placeholder="Cari nama anggota atau kode pinjam..."
               value="{{ request('search') }}">
    </div>

    <select class="filter-select" id="filterStatus" onchange="applyFilter()">
        <option value="">Semua Status</option>
        <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
        <option value="paid"   {{ request('status') === 'paid'   ? 'selected' : '' }}>Sudah Lunas</option>
    </select>

    @if(request('status') || request('search'))
        <a href="{{ route('admin.fines.index') }}"
           style="padding:9px 16px;background:var(--card-bg);border:1.5px solid var(--accent-dark);border-radius:10px;font-size:13px;font-weight:600;color:var(--text-muted);text-decoration:none;">
            <i class="bi bi-x-circle me-1"></i> Reset
        </a>
    @endif
</div>

{{-- Table --}}
<div class="table-card">
    <div class="table-card-header">
        <span class="table-card-title">
            Daftar Denda
            <span style="font-size:12px;color:var(--text-muted);font-weight:500;margin-left:6px;">
                ({{ $fines->total() }} data)
            </span>
        </span>
    </div>

    <div class="table-responsive">
        <table class="fines-table">
            <thead>
                <tr>
                    <th>Anggota</th>
                    <th>Kode Pinjam</th>
                    <th>Buku</th>
                    <th>Keterlambatan</th>
                    <th>Total Denda</th>
                    <th>Status</th>
                    <th>Tgl Lunas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fines as $fine)
                    <tr>
                        {{-- Anggota --}}
                        <td>
                            <div class="user-cell">
                                <div class="user-avatar-sm">
                                    {{ strtoupper(substr($fine->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="user-name-text">{{ $fine->user->name }}</div>
                                    <div class="user-code-text">{{ $fine->user->member_code ?? '-' }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Kode Pinjam --}}
                        <td>
                            <span style="font-family:'Courier New',monospace;font-weight:700;font-size:12px;">
                                {{ $fine->loan->loan_code ?? '-' }}
                            </span>
                        </td>

                        {{-- Buku --}}
                        <td style="max-width:160px;">
                            @foreach($fine->loan->loanDetails ?? [] as $detail)
                                <div style="font-size:12px;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    {{ $detail->book->title ?? '-' }}
                                </div>
                            @endforeach
                        </td>

                        {{-- Keterlambatan --}}
                        <td>
                            <div style="font-weight:700;color:#c62828;font-size:13px;">
                                {{ $fine->overdue_days }} hari
                            </div>
                            <div class="overdue-text">
                                Rp {{ number_format($fine->amount_per_day, 0, ',', '.') }}/hari
                            </div>
                        </td>

                        {{-- Total Denda --}}
                        <td>
                            <div class="amount-text {{ $fine->status === 'paid' ? 'amount-paid' : '' }}">
                                Rp {{ number_format($fine->total_amount, 0, ',', '.') }}
                            </div>
                        </td>

                        {{-- Status --}}
                        <td>
                            <span class="badge-status {{ $fine->status === 'paid' ? 'badge-paid' : 'badge-unpaid' }}">
                                {{ $fine->status === 'paid' ? 'Lunas' : 'Belum Lunas' }}
                            </span>
                        </td>

                        {{-- Tgl Lunas --}}
                        <td style="font-size:12px;">
                            {{ $fine->paid_date
                                ? \Carbon\Carbon::parse($fine->paid_date)->format('d M Y')
                                : '-' }}
                        </td>

                        {{-- Aksi --}}
                        <td>
                            @if($fine->status === 'unpaid')
                                <button class="btn-act btn-act-pay"
                                        onclick="openPayModal(
                                            {{ $fine->id }},
                                            '{{ $fine->user->name }}',
                                            '{{ number_format($fine->total_amount, 0, ',', '.') }}'
                                        )">
                                    <i class="bi bi-check-circle"></i> Tandai Lunas
                                </button>
                            @else
                                <span class="btn-act btn-act-paid">
                                    <i class="bi bi-check2-all"></i> Lunas
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="8">
                            <i class="bi bi-cash-stack" style="font-size:36px;display:block;margin-bottom:10px;color:#ccc;"></i>
                            Tidak ada data denda
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
@if($fines->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $fines->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
@endif

{{-- Modal Tandai Lunas --}}
<div class="modal fade modal-loka" id="modalPay" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Konfirmasi Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:13px;color:var(--text-muted);text-align:center;">
                    Tandai denda anggota <strong id="payMemberName"></strong> sebagai lunas?
                </p>
                <div class="confirm-amount">
                    <div class="confirm-amount-label">Total Denda</div>
                    <div class="confirm-amount-value">Rp <span id="payAmount"></span></div>
                </div>
                <p style="font-size:12px;color:var(--text-muted);text-align:center;">
                    Pastikan pembayaran sudah diterima sebelum mengkonfirmasi.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                <form id="formPay" method="POST" action="">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-modal-pay">
                        <i class="bi bi-check-circle me-1"></i> Ya, Lunas
                    </button>
                </form>
            </div>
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
        window.location.href = '{{ route("admin.fines.index") }}?' + params.toString();
    }

    function openPayModal(id, name, amount) {
        document.getElementById('payMemberName').textContent = name;
        document.getElementById('payAmount').textContent     = amount;
        document.getElementById('formPay').action            = `/admin/fines/${id}/pay`;
        new bootstrap.Modal(document.getElementById('modalPay')).show();
    }
</script>
@endpush
