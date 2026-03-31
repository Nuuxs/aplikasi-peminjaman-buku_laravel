@extends('layouts.admin')

@section('title', 'Detail Buku')
@section('page-title', 'Detail Buku')

@push('styles')
<style>
    /* ===== BACK BUTTON ===== */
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

    /* ===== MAIN CARD ===== */
    .book-main-card {
        background: var(--card-bg);
        border: 1.5px solid var(--accent-dark);
        border-radius: 20px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .book-main-inner {
        display: flex;
        gap: 24px;
        align-items: flex-start;
    }

    /* Cover */
    .book-cover-wrap {
        width: 140px;
        min-width: 140px;
        height: 196px;
        border-radius: 12px;
        overflow: hidden;
        background: linear-gradient(135deg, #ddd5c2, #cec4b0);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        color: #b0a590;
        box-shadow: 4px 4px 16px rgba(0,0,0,.12);
        flex-shrink: 0;
    }

    .book-cover-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Info */
    .book-info-wrap { flex: 1; }

    .book-title-main {
        font-size: 20px;
        font-weight: 800;
        color: var(--primary-dark);
        margin-bottom: 6px;
        line-height: 1.3;
    }

    .book-category-chip {
        display: inline-block;
        background: var(--primary-light);
        color: var(--primary-dark);
        font-size: 11px;
        font-weight: 700;
        border-radius: 20px;
        padding: 3px 12px;
        margin-bottom: 16px;
    }

    /* Meta grid */
    .meta-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 16px;
    }

    .meta-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .meta-icon {
        width: 34px; height: 34px;
        background: var(--primary-light);
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 15px;
        color: var(--primary-dark);
        flex-shrink: 0;
    }

    .meta-label {
        font-size: 10px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 2px;
    }

    .meta-value {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-dark);
    }

    /* Status badges */
    .status-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-top: 14px;
        border-top: 1px solid var(--accent-dark);
        flex-wrap: wrap;
    }

    .badge-available   { background: #e8f5e9; color: #2e7d32; }
    .badge-unavailable { background: #fce4ec; color: #c62828; }

    .book-badge {
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .stock-info {
        font-size: 13px;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .stock-info strong { color: var(--text-dark); }

    /* ===== ACTION BUTTONS ===== */
    .action-row {
        display: flex;
        gap: 10px;
        margin-top: 14px;
        flex-wrap: wrap;
    }

    .btn-loka {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
        border-radius: 10px;
        padding: 9px 20px;
        font-size: 13px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        text-decoration: none;
        transition: all .2s;
    }

    .btn-loka-edit    { background: var(--primary-light); color: var(--primary-dark); }
    .btn-loka-edit:hover    { background: var(--primary); color: #fff; }

    .btn-loka-delete  { background: #fce4ec; color: #c62828; }
    .btn-loka-delete:hover  { background: #c62828; color: #fff; }

    /* ===== SECTION CARDS ===== */
    .section-card {
        background: var(--card-bg);
        border: 1.5px solid var(--accent-dark);
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .section-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--accent-dark);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .section-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--primary-dark);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title i { font-size: 16px; }

    .section-body { padding: 20px; }

    /* ===== DESCRIPTION ===== */
    .desc-text {
        font-size: 13px;
        color: var(--text-dark);
        line-height: 1.8;
        text-align: justify;
    }

    /* ===== COPIES TABLE ===== */
    .copies-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .copies-table th {
        background: rgba(45,90,39,.06);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .6px;
        color: var(--text-muted);
        padding: 10px 14px;
        border-bottom: 1px solid var(--accent-dark);
        white-space: nowrap;
    }

    .copies-table td {
        padding: 11px 14px;
        border-bottom: 1px solid var(--accent-dark);
        vertical-align: middle;
    }

    .copies-table tbody tr:last-child td { border-bottom: none; }
    .copies-table tbody tr:hover td { background: rgba(45,90,39,.02); }

    .copy-code-text {
        font-family: 'Courier New', monospace;
        font-weight: 700;
        font-size: 13px;
        color: var(--primary-dark);
    }

    /* Copy status badge */
    .badge-copy {
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-copy-available { background: #e8f5e9; color: #2e7d32; }
    .badge-copy-borrowed  { background: #fff3e0; color: #e65100; }
    .badge-copy-reserved  { background: #e3f2fd; color: #1565c0; }
    .badge-copy-lost      { background: #f5f5f5; color: #616161; }

    .badge-condition {
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-good    { background: #e8f5e9; color: #2e7d32; }
    .badge-damaged { background: #fff3e0; color: #e65100; }
    .badge-lost    { background: #f5f5f5; color: #616161; }

    /* ===== LOAN HISTORY TABLE ===== */
    .history-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .history-table th {
        background: rgba(45,90,39,.06);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .6px;
        color: var(--text-muted);
        padding: 10px 14px;
        border-bottom: 1px solid var(--accent-dark);
    }

    .history-table td {
        padding: 11px 14px;
        border-bottom: 1px solid var(--accent-dark);
        vertical-align: middle;
    }

    .history-table tbody tr:last-child td { border-bottom: none; }
    .history-table tbody tr:hover td { background: rgba(45,90,39,.02); }

    .user-cell {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .user-avatar-xs {
        width: 28px; height: 28px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        display: flex; align-items: center; justify-content: center;
        font-size: 11px;
        font-weight: 700;
        color: #fff;
        flex-shrink: 0;
    }

    .badge-loan {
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

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 32px;
        color: var(--text-muted);
    }

    .empty-state i {
        font-size: 36px;
        color: var(--accent-dark);
        display: block;
        margin-bottom: 10px;
    }

    /* ===== MODAL ===== */
    .modal-loka .modal-content {
        border-radius: 20px;
        border: none;
        box-shadow: 0 20px 60px rgba(0,0,0,.15);
    }

    .modal-loka .modal-header {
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

    .form-label-loka {
        font-size: 12px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 6px;
        display: block;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .form-control-loka {
        width: 100%;
        background: var(--body-bg);
        border: 1.5px solid var(--accent-dark);
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        font-family: inherit;
        color: var(--text-dark);
        outline: none;
        transition: border-color .2s;
    }

    .form-control-loka:focus { border-color: var(--primary); }

    .form-select-loka {
        width: 100%;
        background: var(--body-bg);
        border: 1.5px solid var(--accent-dark);
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        font-family: inherit;
        color: var(--text-dark);
        outline: none;
        cursor: pointer;
    }

    .btn-modal-cancel {
        background: var(--card-bg); color: var(--text-dark);
        border: 1px solid var(--accent-dark); border-radius: 10px;
        padding: 8px 18px; font-size: 13px; font-weight: 600;
        font-family: inherit; cursor: pointer;
    }

    .btn-modal-save {
        background: var(--primary); color: #fff; border: none;
        border-radius: 10px; padding: 8px 22px; font-size: 13px;
        font-weight: 700; font-family: inherit; cursor: pointer;
        transition: background .2s;
    }

    .btn-modal-save:hover { background: var(--primary-dark); }

    .btn-modal-delete {
        background: #c62828; color: #fff; border: none;
        border-radius: 10px; padding: 8px 22px; font-size: 13px;
        font-weight: 700; font-family: inherit; cursor: pointer;
    }

    @media (max-width: 768px) {
        .book-main-inner { flex-direction: column; }
        .meta-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')

{{-- Back Button --}}
<a href="{{ route('admin.books.index') }}" class="btn-back">
    <i class="bi bi-arrow-left"></i> Kembali ke Kelola Buku
</a>

{{-- Main Book Card --}}
<div class="book-main-card">
    <div class="book-main-inner">

        {{-- Cover --}}
        <div class="book-cover-wrap">
            @if($book->cover_image)
                <img src="{{ asset($book->cover_image) }}" alt="{{ $book->title }}">
            @else
                <i class="bi bi-book"></i>
            @endif
        </div>

        {{-- Info --}}
        <div class="book-info-wrap">
            <div class="book-title-main">{{ $book->title }}</div>
            <span class="book-category-chip">{{ $book->category->name ?? 'Umum' }}</span>

            <div class="meta-grid">
                <div class="meta-item">
                    <div class="meta-icon"><i class="bi bi-person-fill"></i></div>
                    <div>
                        <div class="meta-label">Nama Penulis</div>
                        <div class="meta-value">{{ $book->author }}</div>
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
                    <div class="meta-icon"><i class="bi bi-collection-fill"></i></div>
                    <div>
                        <div class="meta-label">Kode Eksemplar</div>
                        <div class="meta-value">
                            {{ $book->copies->first()?->copy_code ?? '-' }}
                            @if($book->copies->count() > 1)
                                <span style="font-size:11px;color:var(--text-muted);">
                                    +{{ $book->copies->count() - 1 }} lainnya
                                </span>
                            @endif
                        </div>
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
                <div class="meta-item">
                    <div class="meta-icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <div>
                        <div class="meta-label">Letak Buku</div>
                        <div class="meta-value">
                            {{ $book->copies->first()?->rack_code ?? '-' }}
                            @if($book->copies->first()?->rack_position)
                                / {{ $book->copies->first()->rack_position }}
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Status & Stock --}}
            <div class="status-row">
                <span class="book-badge {{ $book->status === 'available' ? 'badge-available' : 'badge-unavailable' }}">
                    {{ $book->status === 'available' ? 'Tersedia' : 'Tidak Tersedia' }}
                </span>
                <span class="stock-info">
                    <i class="bi bi-box-seam"></i>
                    <strong>{{ $book->available_stock }}</strong> dari
                    <strong>{{ $book->total_stock }}</strong> eksemplar tersedia
                </span>
                <span class="stock-info">
                    <i class="bi bi-arrow-left-right"></i>
                    <strong>{{ $book->total_stock - $book->available_stock }}</strong> sedang dipinjam
                </span>
            </div>

            {{-- Action Buttons --}}
            <div class="action-row">
                <button class="btn-loka btn-loka-edit"
                        onclick="openEditModal(
                            {{ $book->id }},
                            '{{ addslashes($book->title) }}',
                            '{{ addslashes($book->author) }}',
                            {{ $book->category_id }},
                            '{{ $book->publisher }}',
                            '{{ $book->isbn }}',
                            {{ $book->published_year ?? 'null' }},
                            {{ $book->total_stock }},
                            '{{ addslashes($book->description ?? '') }}',
                            '{{ $book->status }}'
                        )">
                    <i class="bi bi-pencil-square"></i> Edit Buku
                </button>
                <button class="btn-loka btn-loka-delete"
                        onclick="confirmDelete({{ $book->id }}, '{{ addslashes($book->title) }}')">
                    <i class="bi bi-trash3"></i> Hapus Buku
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Row: Deskripsi + Ketersediaan --}}
<div class="row g-3 mb-3">

    {{-- Deskripsi --}}
    <div class="col-12 col-lg-6">
        <div class="section-card h-100">
            <div class="section-header">
                <span class="section-title">
                    <i class="bi bi-file-text"></i> Deskripsi
                </span>
            </div>
            <div class="section-body">
                @if($book->description)
                    <p class="desc-text">{{ $book->description }}</p>
                @else
                    <div class="empty-state">
                        <i class="bi bi-file-earmark-text"></i>
                        <p style="font-size:13px;">Belum ada deskripsi untuk buku ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Ketersediaan --}}
    <div class="col-12 col-lg-6">
        <div class="section-card h-100">
            <div class="section-header">
                <span class="section-title">
                    <i class="bi bi-clipboard-check"></i> Ketersediaan Eksemplar
                </span>
                <span style="font-size:12px;color:var(--text-muted);">
                    {{ $book->copies->where('status','available')->count() }} tersedia
                    dari {{ $book->copies->count() }} total
                </span>
            </div>
            <div class="table-responsive">
                <table class="copies-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Rak</th>
                            <th>Posisi</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($book->copies as $copy)
                            <tr>
                                <td><span class="copy-code-text">{{ $copy->copy_code }}</span></td>
                                <td>{{ $copy->rack_code ?? '-' }}</td>
                                <td>{{ $copy->rack_position ?? '-' }}</td>
                                <td>
                                    @php
                                        $condMap = [
                                            'good'    => ['class'=>'badge-good',    'label'=>'Baik'],
                                            'damaged' => ['class'=>'badge-damaged', 'label'=>'Rusak'],
                                            'lost'    => ['class'=>'badge-lost',    'label'=>'Hilang'],
                                        ];
                                        $cond = $condMap[$copy->condition] ?? ['class'=>'badge-good','label'=>$copy->condition];
                                    @endphp
                                    <span class="badge-condition {{ $cond['class'] }}">{{ $cond['label'] }}</span>
                                </td>
                                <td>
                                    @php
                                        $copyStatusMap = [
                                            'available' => ['class'=>'badge-copy-available', 'label'=>'Tersedia'],
                                            'borrowed'  => ['class'=>'badge-copy-borrowed',  'label'=>'Dipinjam'],
                                            'reserved'  => ['class'=>'badge-copy-reserved',  'label'=>'Dipesan'],
                                            'lost'      => ['class'=>'badge-copy-lost',       'label'=>'Hilang'],
                                        ];
                                        $cs = $copyStatusMap[$copy->status] ?? ['class'=>'badge-copy-available','label'=>$copy->status];
                                    @endphp
                                    <span class="badge-copy {{ $cs['class'] }}">{{ $cs['label'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;padding:20px;color:var(--text-muted);font-size:13px;">
                                    Belum ada data eksemplar
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Riwayat Peminjaman --}}
<div class="section-card">
    <div class="section-header">
        <span class="section-title">
            <i class="bi bi-clock-history"></i> Riwayat Peminjaman
        </span>
        <span style="font-size:12px;color:var(--text-muted);">
            {{ $book->loanDetails->count() }} total peminjaman
        </span>
    </div>
    <div class="table-responsive">
        <table class="history-table">
            <thead>
                <tr>
                    <th>Anggota</th>
                    <th>Kode Eksemplar</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($book->loanDetails->sortByDesc('created_at')->take(10) as $detail)
                    @php
                        $loan = $detail->loan;
                        $statusMap = [
                            'pending'  => ['class'=>'badge-pending',  'label'=>'Menunggu'],
                            'approved' => ['class'=>'badge-approved', 'label'=>'Dipinjam'],
                            'returned' => ['class'=>'badge-returned', 'label'=>'Dikembalikan'],
                            'overdue'  => ['class'=>'badge-overdue',  'label'=>'Terlambat'],
                            'rejected' => ['class'=>'badge-rejected', 'label'=>'Ditolak'],
                        ];
                        $s = $statusMap[$loan->status] ?? ['class'=>'badge-pending','label'=>$loan->status];
                    @endphp
                    <tr>
                        <td>
                            <div class="user-cell">
                                <div class="user-avatar-xs">
                                    {{ strtoupper(substr($loan->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:13px;">{{ $loan->user->name ?? '-' }}</div>
                                    <div style="font-size:11px;color:var(--text-muted);">{{ $loan->user->member_code ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="copy-code-text" style="font-size:12px;">
                                {{ $detail->bookCopy->copy_code ?? '-' }}
                            </span>
                        </td>
                        <td style="font-size:12px;white-space:nowrap;">
                            {{ \Carbon\Carbon::parse($loan->loan_date)->format('d M Y') }}
                        </td>
                        <td style="font-size:12px;white-space:nowrap;">
                            {{ \Carbon\Carbon::parse($loan->due_date)->format('d M Y') }}
                        </td>
                        <td style="font-size:12px;white-space:nowrap;">
                            {{ $loan->return_date
                                ? \Carbon\Carbon::parse($loan->return_date)->format('d M Y')
                                : '-' }}
                        </td>
                        <td>
                            <span class="badge-loan {{ $s['class'] }}">{{ $s['label'] }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p style="font-size:13px;">Belum ada riwayat peminjaman untuk buku ini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


{{-- Modal Edit Buku --}}
<div class="modal fade modal-loka" id="modalEditBuku" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background:var(--primary-dark);">
                <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Edit Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditBuku" action="" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label-loka">Judul Buku *</label>
                            <input type="text" name="title" id="editTitle" class="form-control-loka" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-loka">Penulis *</label>
                            <input type="text" name="author" id="editAuthor" class="form-control-loka" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-loka">Penerbit</label>
                            <input type="text" name="publisher" id="editPublisher" class="form-control-loka">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-loka">Kategori *</label>
                            <select name="category_id" id="editCategory" class="form-select-loka" required>
                                @foreach(\App\Models\Category::orderBy('name')->get() as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-loka">ISBN</label>
                            <input type="text" name="isbn" id="editIsbn" class="form-control-loka">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-loka">Tahun Terbit</label>
                            <input type="number" name="published_year" id="editYear" class="form-control-loka">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-loka">Jumlah Stok *</label>
                            <input type="number" name="total_stock" id="editStock" class="form-control-loka" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-loka">Status</label>
                            <select name="status" id="editStatus" class="form-select-loka">
                                <option value="available">Tersedia</option>
                                <option value="unavailable">Tidak Tersedia</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label-loka">Deskripsi</label>
                            <textarea name="description" id="editDesc" class="form-control-loka" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label-loka">Ganti Cover</label>
                            <input type="file" name="cover_image" class="form-control-loka" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-modal-save">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Hapus --}}
<div class="modal fade modal-loka" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#c62828;">
                <h5 class="modal-title"><i class="bi bi-trash3 me-2"></i>Hapus Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-exclamation-triangle" style="font-size:40px;color:#c62828;display:block;margin-bottom:12px;"></i>
                <p style="font-size:14px;color:var(--text-dark);">
                    Hapus buku <strong id="deleteBookTitle"></strong>?<br>
                    <span style="font-size:12px;color:var(--text-muted);">
                        Semua eksemplar dan data terkait akan ikut terhapus.
                    </span>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                <form id="formHapus" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-modal-delete">
                        <i class="bi bi-trash3 me-1"></i> Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function openEditModal(id, title, author, categoryId, publisher, isbn, year, stock, desc, status) {
        document.getElementById('formEditBuku').action = `/admin/books/${id}`;
        document.getElementById('editTitle').value     = title;
        document.getElementById('editAuthor').value    = author;
        document.getElementById('editPublisher').value = publisher || '';
        document.getElementById('editIsbn').value      = isbn || '';
        document.getElementById('editYear').value      = year || '';
        document.getElementById('editStock').value     = stock;
        document.getElementById('editDesc').value      = desc || '';
        document.getElementById('editCategory').value  = categoryId;
        document.getElementById('editStatus').value    = status;
        new bootstrap.Modal(document.getElementById('modalEditBuku')).show();
    }

    function confirmDelete(id, title) {
        document.getElementById('deleteBookTitle').textContent = title;
        document.getElementById('formHapus').action = `/admin/books/${id}`;
        new bootstrap.Modal(document.getElementById('modalHapus')).show();
    }
</script>
@endpush
