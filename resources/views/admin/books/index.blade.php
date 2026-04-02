@extends('layouts.admin')

@section('title', 'Kelola Buku')
@section('page-title', 'Kelola Buku')

@push('styles')
<style>
    :root {
        --primary:       #2D5A27;
        --primary-light: #4A7C43;
        --bg-main:       #F0F4E8;
        --bg-card:       #E8EDE0;
        --border-card:   #D0DCBE;
        --text-dark:     #1C3A18;
        --text-muted:    #4D6347;
    }

    /* ── TOPBAR ACTIONS ── */
    .page-topbar {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .search-wrap {
        flex: 1;
        min-width: 220px;
        position: relative;
    }

    .search-wrap i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 15px;
        pointer-events: none;
    }

    .search-input {
        width: 100%;
        background: #fff;
        border: 1.5px solid var(--border-card);
        border-radius: 50px;
        padding: 10px 18px 10px 40px;
        font-size: 0.87rem;
        font-family: inherit;
        color: var(--text-dark);
        transition: border-color 0.2s, box-shadow 0.2s;
        outline: none;
    }
    .search-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(45,90,39,0.1);
    }
    .search-input::placeholder { color: #9AAE8A; }

    /* Filter kategori */
    .filter-select {
        background: #fff;
        border: 1.5px solid var(--border-card);
        border-radius: 50px;
        padding: 10px 18px;
        font-size: 0.84rem;
        font-family: inherit;
        color: var(--text-dark);
        outline: none;
        cursor: pointer;
        min-width: 150px;
        transition: border-color 0.2s;
    }
    .filter-select:focus { border-color: var(--primary); }

    /* Tombol aksi */
    .btn-loka {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border: none;
        border-radius: 50px;
        padding: 10px 20px;
        font-size: 0.84rem;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
        white-space: nowrap;
    }

    .btn-loka-outline {
        background: #fff;
        color: var(--primary);
        border: 1.5px solid var(--primary);
    }
    .btn-loka-outline:hover {
        background: var(--primary);
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-loka-primary {
        background: var(--primary);
        color: #fff;
    }
    .btn-loka-primary:hover {
        background: var(--primary-light);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(45,90,39,0.22);
    }

    /* ── STATS ROW ── */
    .stats-row {
        display: flex;
        gap: 14px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .stat-pill {
        background: #fff;
        border: 1.5px solid var(--border-card);
        border-radius: 12px;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
        min-width: 140px;
    }

    .stat-pill-icon {
        width: 38px; height: 38px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .stat-pill-icon i { font-size: 17px; }

    .stat-pill-num {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1;
    }
    .stat-pill-label {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 2px;
    }

    /* ── BOOK GRID ── */
    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 20px;
    }

    .book-card {
        background: #fff;
        border: 1.5px solid var(--border-card);
        border-radius: 16px;
        overflow: hidden;
        transition: transform 0.22s, box-shadow 0.22s;
        display: flex;
        flex-direction: column;
    }
    .book-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 36px rgba(45,90,39,0.14);
    }

    /* Cover */
    .book-cover {
        aspect-ratio: 3/4;
        background: var(--bg-card);
        position: relative;
        overflow: hidden;
    }

    .book-cover img {
        width: 100%; height: 100%;
        object-fit: cover;
        display: block;
    }

    .book-cover-placeholder {
        width: 100%; height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: linear-gradient(135deg, #E4EBD8 0%, #D4E0C4 100%);
    }
    .book-cover-placeholder i {
        font-size: 36px;
        color: #9AB88A;
    }
    .book-cover-placeholder span {
        font-size: 0.7rem;
        color: #9AB88A;
    }

    /* Badge status */
    .book-status-badge {
        position: absolute;
        top: 10px; left: 10px;
        border-radius: 20px;
        padding: 3px 10px;
        font-size: 0.68rem;
        font-weight: 700;
    }
    .badge-available { background: #D4EDDA; color: #2D5A27; }
    .badge-unavailable { background: #F8D7DA; color: #842029; }

    /* Stok badge */
    .book-stock-badge {
        position: absolute;
        top: 10px; right: 10px;
        background: rgba(0,0,0,0.55);
        color: #fff;
        border-radius: 20px;
        padding: 3px 9px;
        font-size: 0.68rem;
        font-weight: 600;
    }

    /* Info */
    .book-info {
        padding: 14px 14px 10px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .book-category-tag {
        display: inline-block;
        background: rgba(45,90,39,0.1);
        color: var(--primary);
        font-size: 0.68rem;
        font-weight: 700;
        border-radius: 20px;
        padding: 2px 10px;
        margin-bottom: 7px;
        width: fit-content;
    }

    .book-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--text-dark);
        line-height: 1.3;
        margin-bottom: 4px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-author {
        font-size: 0.78rem;
        color: var(--text-muted);
        margin-bottom: 3px;
    }

    .book-year {
        font-size: 0.74rem;
        color: #9AB88A;
        margin-bottom: 12px;
    }

    /* Action buttons */
    .book-actions {
        display: flex;
        flex-direction: column;
        gap: 6px;
        padding: 0 14px 14px;
    }

    .btn-action {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border-radius: 8px;
        padding: 7px 12px;
        font-size: 0.78rem;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        border: none;
        transition: background 0.18s, transform 0.12s;
        text-decoration: none;
        width: 100%;
    }

    .btn-action-detail {
        background: var(--primary);
        color: #fff;
    }
    .btn-action-detail:hover { background: var(--primary-light); color: #fff; transform: translateY(-1px); }

    .btn-action-row {
        display: flex;
        gap: 6px;
    }

    .btn-action-edit {
        flex: 1;
        background: var(--bg-card);
        color: var(--text-dark);
        border: 1.5px solid var(--border-card);
    }
    .btn-action-edit:hover { background: #D4E0C4; transform: translateY(-1px); }

    .btn-action-hapus {
        flex: 1;
        background: #FEE2E2;
        color: #B91C1C;
        border: 1.5px solid #FECACA;
    }
    .btn-action-hapus:hover { background: #FECACA; transform: translateY(-1px); }

    /* ── EMPTY STATE ── */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 64px 24px;
    }
    .empty-state i { font-size: 48px; color: #C8D9B8; margin-bottom: 16px; display: block; }
    .empty-state h5 { font-size: 1rem; font-weight: 700; color: var(--text-muted); margin-bottom: 6px; }
    .empty-state p { font-size: 0.84rem; color: #9AB88A; }

    /* ── MODAL ── */
    .modal-loka .modal-content {
        border-radius: 20px;
        border: none;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }

    .modal-loka .modal-header {
        background: var(--primary);
        border-radius: 20px 20px 0 0;
        padding: 18px 24px;
        border-bottom: none;
    }

    .modal-loka .modal-title {
        color: #fff;
        font-size: 0.95rem;
        font-weight: 700;
    }

    .modal-loka .btn-close {
        filter: brightness(0) invert(1);
        opacity: 0.7;
    }

    .modal-loka .modal-body { padding: 24px; }
    .modal-loka .modal-footer {
        padding: 14px 24px;
        border-top: 1px solid var(--border-card);
        border-radius: 0 0 20px 20px;
    }

    .form-label-loka {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 6px;
    }

    .form-control-loka, .form-select-loka {
        background: var(--bg-main);
        border: 1.5px solid var(--border-card);
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 0.87rem;
        font-family: inherit;
        color: var(--text-dark);
        width: 100%;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control-loka:focus, .form-select-loka:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(45,90,39,0.1);
        background: #fff;
    }

    textarea.form-control-loka { resize: vertical; min-height: 80px; }

    .btn-modal-cancel {
        background: var(--bg-card);
        color: var(--text-dark);
        border: 1.5px solid var(--border-card);
        border-radius: 10px;
        padding: 9px 20px;
        font-size: 0.85rem;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        transition: background 0.18s;
    }
    .btn-modal-cancel:hover { background: var(--border-card); }

    .btn-modal-submit {
        background: var(--primary);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 9px 24px;
        font-size: 0.85rem;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        transition: background 0.18s, transform 0.12s;
    }
    .btn-modal-submit:hover { background: var(--primary-light); transform: translateY(-1px); }

    /* Cover preview */
    .cover-preview {
        width: 80px; height: 110px;
        border-radius: 8px;
        object-fit: cover;
        border: 2px solid var(--border-card);
        display: none;
    }

    /* Pagination */
    .pagination-loka .page-link {
        border-radius: 8px;
        border: 1.5px solid var(--border-card);
        color: var(--text-dark);
        font-size: 0.83rem;
        font-weight: 600;
        padding: 6px 13px;
        margin: 0 2px;
        transition: background 0.18s, color 0.18s;
    }
    .pagination-loka .page-item.active .page-link {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }
    .pagination-loka .page-link:hover { background: var(--bg-card); color: var(--primary); }

    .modal-dialog-scrollable .modal-body {
    overflow-y: auto !important;
    max-height: calc(100vh - 200px);
}
</style>
@endpush

@section('content')

<div class="modal-body">
    {{-- Tambahkan ini --}}
    @if($errors->any())
        <div class="alert alert-danger rounded-3 mb-3" style="font-size:0.85rem;">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- sisa form di bawahnya --}}

{{-- TOP BAR ACTIONS --}}
<div class="page-topbar">
    {{-- Search --}}
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" id="searchInput" class="search-input"
               placeholder="Cari judul, penulis, atau ISBN..."
               value="{{ request('search') }}">
    </div>

    {{-- Filter Kategori --}}
    <select class="filter-select" id="filterKategori" onchange="applyFilter()">
        <option value="">Semua Kategori</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    {{-- Filter Status --}}
    <select class="filter-select" id="filterStatus" onchange="applyFilter()">
        <option value="">Semua Status</option>
        <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
        <option value="unavailable" {{ request('status') == 'unavailable' ? 'selected' : '' }}>Tidak Tersedia</option>
    </select>

    {{-- Tambah Kategori --}}
    <button class="btn-loka btn-loka-outline" data-bs-toggle="modal" data-bs-target="#modalKategori">
        <i class="bi bi-tag"></i> Tambah Kategori
    </button>

    {{-- Tambah Buku --}}
    <button class="btn-loka btn-loka-primary" data-bs-toggle="modal" data-bs-target="#modalTambahBuku">
        <i class="bi bi-plus-lg"></i> Tambah Buku
    </button>
</div>

{{-- STATS PILLS --}}
<div class="stats-row">
    <div class="stat-pill">
        <div class="stat-pill-icon" style="background:#D4EDDA;">
            <i class="bi bi-journals" style="color:#2D5A27;"></i>
        </div>
        <div>
            <div class="stat-pill-num">{{ $totalBooks }}</div>
            <div class="stat-pill-label">Total Buku</div>
        </div>
    </div>
    <div class="stat-pill">
        <div class="stat-pill-icon" style="background:#D1ECF1;">
            <i class="bi bi-check-circle" style="color:#0C5460;"></i>
        </div>
        <div>
            <div class="stat-pill-num">{{ $availableBooks }}</div>
            <div class="stat-pill-label">Tersedia</div>
        </div>
    </div>
    <div class="stat-pill">
        <div class="stat-pill-icon" style="background:#FFF3CD;">
            <i class="bi bi-arrow-left-right" style="color:#856404;"></i>
        </div>
        <div>
            <div class="stat-pill-num">{{ $borrowedBooks }}</div>
            <div class="stat-pill-label">Sedang Dipinjam</div>
        </div>
    </div>
    <div class="stat-pill">
        <div class="stat-pill-icon" style="background:#F3E8FF;">
            <i class="bi bi-tag" style="color:#6B21A8;"></i>
        </div>
        <div>
            <div class="stat-pill-num">{{ $categories->count() }}</div>
            <div class="stat-pill-label">Kategori</div>
        </div>
    </div>
</div>

{{-- BOOK GRID --}}
<div class="books-grid" id="booksGrid">
    @forelse($books as $book)
        <div class="book-card book-item">
            {{-- Cover --}}
            <div class="book-cover">
                @if($book->cover_image)
                    <img src="{{ asset($book->cover_image) }}" alt="{{ $book->title }}">
                @else
                    <div class="book-cover-placeholder">
                        <i class="bi bi-book"></i>
                        <span>No Cover</span>
                    </div>
                @endif

                <span class="book-status-badge {{ $book->status === 'available' ? 'badge-available' : 'badge-unavailable' }}">
                    {{ $book->status === 'available' ? 'Tersedia' : 'Habis' }}
                </span>

                <span class="book-stock-badge">
                    {{ $book->available_stock }}/{{ $book->total_stock }}
                </span>
            </div>

            {{-- Info --}}
            <div class="book-info">
                <span class="book-category-tag">{{ $book->category->name ?? '-' }}</span>
                <div class="book-title">{{ $book->title }}</div>
                <div class="book-author"><i class="bi bi-person-fill me-1" style="font-size:0.7rem;"></i>{{ $book->author }}</div>
                <div class="book-year"><i class="bi bi-calendar3 me-1" style="font-size:0.7rem;"></i>{{ $book->published_year ?? '-' }}</div>
            </div>

            {{-- Actions --}}
            <div class="book-actions">
                <a href="{{ route('admin.books.show', $book->id) }}" class="btn-action btn-action-detail">
                    <i class="bi bi-arrow-up-right-square"></i> Detail
                </a>
                <div class="btn-action-row">
                    <button class="btn-action btn-action-edit"
                            onclick="openEditModal({{ $book->id }}, '{{ addslashes($book->title) }}', '{{ addslashes($book->author) }}', {{ $book->category_id }}, '{{ $book->publisher }}', '{{ $book->isbn }}', {{ $book->published_year ?? 'null' }}, {{ $book->total_stock }}, '{{ addslashes($book->description ?? '') }}', '{{ $book->status }}')">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                    <button class="btn-action btn-action-hapus"
                            onclick="confirmDelete({{ $book->id }}, '{{ addslashes($book->title) }}')">
                        <i class="bi bi-trash3"></i> Hapus
                    </button>
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <i class="bi bi-journal-x"></i>
            <h5>Belum ada buku</h5>
            <p>Klik "Tambah Buku" untuk mulai menambahkan koleksi perpustakaan.</p>
        </div>
    @endforelse
</div>

{{-- PAGINATION --}}
@if($books->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $books->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
@endif


{{-- ══════════════════════════════════
     MODAL TAMBAH BUKU
══════════════════════════════════ --}}
<div class="modal fade modal-loka" id="modalTambahBuku" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Tambah Buku Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label-loka">Judul Buku <span style="color:red">*</span></label>
                            <input type="text" name="title" class="form-control-loka" required placeholder="Masukkan judul buku">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-loka">Penulis <span style="color:red">*</span></label>
                            <input type="text" name="author" class="form-control-loka" required placeholder="Nama penulis">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-loka">Penerbit</label>
                            <input type="text" name="publisher" class="form-control-loka" placeholder="Nama penerbit">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-loka">Kategori <span style="color:red">*</span></label>
                            <select name="category_id" class="form-select-loka" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-loka">ISBN</label>
                            <input type="text" name="isbn" class="form-control-loka" placeholder="978-x-xxxx-xxxx-x">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-loka">Tahun Terbit</label>
                            <input type="number" name="published_year" class="form-control-loka"
                                   min="1900" max="{{ date('Y') }}" placeholder="{{ date('Y') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-loka">Jumlah Stok <span style="color:red">*</span></label>
                            <input type="number" name="total_stock" class="form-control-loka" min="1" value="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-loka">Status</label>
                            <select name="status" class="form-select-loka">
                                <option value="available">Tersedia</option>
                                <option value="unavailable">Tidak Tersedia</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-loka">Kode Rak</label>
                            <input type="text" name="rack_code" class="form-control-loka"
                                placeholder="Contoh: A3, B1, C2">
                            <small style="color:var(--text-muted);font-size:11px;">
                                Kode area rak di perpustakaan
                            </small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-loka">Posisi Rak</label>
                            <input type="text" name="rack_position" class="form-control-loka"
                                placeholder="Contoh: A3, B1">
                            <small style="color:var(--text-muted);font-size:11px;">
                                Kode posisi buku di rak (akan diberi nomor urut otomatis)
                            </small>
                        </div>

                        <div class="col-12">
                            <label class="form-label-loka">Deskripsi</label>
                            <textarea name="description" class="form-control-loka" placeholder="Deskripsi singkat buku..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label-loka">Cover Buku</label>
                            <input type="file" name="cover_image" class="form-control-loka"
                                   accept="image/*" onchange="previewCover(this, 'previewAdd')">
                            <div class="mt-2">
                                <img id="previewAdd" class="cover-preview" src="#" alt="Preview">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-modal-submit"><i class="bi bi-plus-lg me-1"></i>Tambah Buku</button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- ══════════════════════════════════
     MODAL EDIT BUKU
══════════════════════════════════ --}}
<div class="modal fade modal-loka" id="modalEditBuku" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Edit Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditBuku" action="" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label-loka">Judul Buku <span style="color:red">*</span></label>
                            <input type="text" name="title" id="editTitle" class="form-control-loka" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-loka">Penulis <span style="color:red">*</span></label>
                            <input type="text" name="author" id="editAuthor" class="form-control-loka" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-loka">Penerbit</label>
                            <input type="text" name="publisher" id="editPublisher" class="form-control-loka">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-loka">Kategori <span style="color:red">*</span></label>
                            <select name="category_id" id="editCategory" class="form-select-loka" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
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
                            <input type="number" name="published_year" id="editYear" class="form-control-loka" min="1900" max="{{ date('Y') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-loka">Jumlah Stok <span style="color:red">*</span></label>
                            <input type="number" name="total_stock" id="editStock" class="form-control-loka" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-loka">Status</label>
                            <select name="status" id="editStatus" class="form-select-loka">
                                <option value="available">Tersedia</option>
                                <option value="unavailable">Tidak Tersedia</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-loka">Kode Rak</label>
                            <input type="text" name="rack_code" class="form-control-loka"
                                placeholder="Contoh: A3, B1, C2">
                            <small style="color:var(--text-muted);font-size:11px;">
                                Kode area rak di perpustakaan
                            </small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-loka">Posisi Rak</label>
                            <input type="text" name="rack_position" class="form-control-loka"
                                placeholder="Contoh: A3, B1">
                            <small style="color:var(--text-muted);font-size:11px;">
                                Kode posisi buku di rak (akan diberi nomor urut otomatis)
                            </small>
                        </div>

                        <div class="col-12">
                            <label class="form-label-loka">Deskripsi</label>
                            <textarea name="description" id="editDesc" class="form-control-loka"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label-loka">Ganti Cover Buku</label>
                            <input type="file" name="cover_image" class="form-control-loka"
                                   accept="image/*" onchange="previewCover(this, 'previewEdit')">
                            <div class="mt-2">
                                <img id="previewEdit" class="cover-preview" src="#" alt="Preview">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-modal-submit"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- ══════════════════════════════════
     MODAL TAMBAH KATEGORI
══════════════════════════════════ --}}
<div class="modal fade modal-loka" id="modalKategori" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:440px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-tag me-2"></i>Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    {{-- Tambahkan ini --}}
                    @if($errors->any())
                        <div style="background:#fce4ec;border:1.5px solid #f48fb1;border-radius:10px;padding:10px 14px;font-size:13px;color:#c62828;margin-bottom:14px;">
                            <ul style="margin:0;padding-left:16px;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    {{-- sisa form --}}
                    <div class="mb-3">
                        <label class="form-label-loka">Nama Kategori <span style="color:red">*</span></label>
                        <input type="text" name="name" class="form-control-loka" required placeholder="Contoh: Fiksi, Sains, Teknologi...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-loka">Deskripsi</label>
                        <textarea name="description" class="form-control-loka" placeholder="Deskripsi kategori (opsional)"></textarea>
                    </div>

                    {{-- Daftar kategori existing --}}
                    @if($categories->count() > 0)
                    <div>
                        <label class="form-label-loka mb-2">Kategori yang Ada</label>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($categories as $cat)
                                <div style="display:flex;align-items:center;gap:4px;background:rgba(45,90,39,0.1);border-radius:20px;padding:3px 6px 3px 12px;">
                                    <span style="color:#2D5A27;font-size:0.78rem;font-weight:600;">{{ $cat->name }}</span>
                                    <button type="button"
                                            onclick="deleteCategory({{ $cat->id }}, '{{ $cat->name }}')"
                                            style="background:#fce4ec;border:none;border-radius:50%;width:20px;height:20px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#c62828;font-size:10px;padding:0;">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-modal-submit"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</button>
                </div>
            </form>
            {{-- Form hapus kategori (di luar modal) --}}
            <form id="formDeleteCategory" method="POST" action="">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
</div>


{{-- ══════════════════════════════════
     MODAL KONFIRMASI HAPUS
══════════════════════════════════ --}}
<div class="modal fade modal-loka" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#B91C1C;">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-trash3" style="font-size:40px;color:#B91C1C;display:block;margin-bottom:14px;"></i>
                <p style="font-size:0.92rem;color:#374151;margin:0;">
                    Apakah kamu yakin ingin menghapus buku<br>
                    <strong id="deleteBookTitle" style="color:#1C3A18;"></strong>?
                </p>
                <p style="font-size:0.8rem;color:#9AB88A;margin-top:8px;">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                <form id="formHapus" method="POST" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background:#B91C1C;color:#fff;border:none;border-radius:10px;padding:9px 22px;font-size:0.85rem;font-weight:600;font-family:inherit;cursor:pointer;">
                        <i class="bi bi-trash3 me-1"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // ── Search dengan debounce ──
    let searchTimer;
    document.getElementById('searchInput').addEventListener('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => applyFilter(), 400);
    });

    function applyFilter() {
        const search   = document.getElementById('searchInput').value;
        const category = document.getElementById('filterKategori').value;
        const status   = document.getElementById('filterStatus').value;

        const params = new URLSearchParams();
        if (search)   params.set('search', search);
        if (category) params.set('category', category);
        if (status)   params.set('status', status);

        window.location.href = '{{ route("admin.books.index") }}?' + params.toString();
    }

    // ── Cover preview ──
    function previewCover(input, previewId) {
        const preview = document.getElementById(previewId);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // ── Buka modal edit ──
    function openEditModal(id, title, author, categoryId, publisher, isbn, year, stock, desc, status) {
        document.getElementById('formEditBuku').action = `/admin/books/${id}`;
        document.getElementById('editTitle').value     = title;
        document.getElementById('editAuthor').value    = author;
        document.getElementById('editPublisher').value = publisher;
        document.getElementById('editIsbn').value      = isbn;
        document.getElementById('editYear').value      = year || '';
        document.getElementById('editStock').value     = stock;
        document.getElementById('editDesc').value      = desc;
        document.getElementById('editCategory').value  = categoryId;
        document.getElementById('editStatus').value    = status;
        document.getElementById('previewEdit').style.display = 'none';

        new bootstrap.Modal(document.getElementById('modalEditBuku')).show();
    }

    // ── Konfirmasi hapus ──
    function confirmDelete(id, title) {
        document.getElementById('deleteBookTitle').textContent = title;
        document.getElementById('formHapus').action = `/admin/books/${id}`;
        new bootstrap.Modal(document.getElementById('modalHapus')).show();
    }

    // ── Auto open modal jika ada error validasi ──
    @if($errors->any())
        new bootstrap.Modal(document.getElementById('modalTambahBuku')).show();
    @endif

    function deleteCategory(id, name) {
    if (confirm('Hapus kategori "' + name + '"?')) {
        const form = document.getElementById('formDeleteCategory');
        form.action = '/admin/categories/' + id;
        form.submit();
    }
}
</script>
@endpush
