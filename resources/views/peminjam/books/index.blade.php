@extends('layouts.peminjam')

@section('title', 'Katalog Buku')

@push('styles')
<style>
    /* ===== PAGE HEADING ===== */
    .page-heading {
        text-align: center;
        margin-bottom: 32px;
    }

    .page-heading h1 {
        font-family: 'Lora', serif;
        font-size: clamp(26px, 4vw, 38px);
        font-weight: 700;
        color: var(--green-mid);
        line-height: 1.1;
    }

    .page-heading p {
        font-size: 13px;
        color: var(--text-muted);
        margin-top: 6px;
    }

    /* ===== SEARCH & FILTER BAR ===== */
    .search-bar-wrap {
        background: var(--cream);
        border: 1.5px solid var(--cream-border);
        border-radius: 50px;
        padding: 8px 8px 8px 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 28px;
        box-shadow: var(--shadow-sm);
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
        margin-bottom: 12px;
    }

    .search-icon { color: var(--text-muted); font-size: 16px; flex-shrink: 0; }

    .search-input {
        flex: 1;
        border: none;
        background: transparent;
        font-family: inherit;
        font-size: 14px;
        color: var(--text-dark);
        outline: none;
    }

    .search-input::placeholder { color: #aabba5; }

    .filter-dropdown {
        display: flex;
        align-items: center;
        gap: 8px;
        background: var(--green-mid);
        color: #fff;
        border: none;
        border-radius: 40px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        transition: background .2s;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .filter-dropdown:hover { background: var(--green-dark); }
    .filter-dropdown i { font-size: 15px; }

    /* Filter chips */
    .filter-chips {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: center;
        margin-bottom: 28px;
    }

    .chip {
        padding: 5px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        border: 1.5px solid var(--cream-border);
        background: var(--cream);
        color: var(--text-muted);
        cursor: pointer;
        transition: all .2s;
        text-decoration: none;
    }

    .chip:hover, .chip.active {
        background: var(--green-mid);
        color: #fff;
        border-color: var(--green-mid);
    }

    /* ===== STATS ROW ===== */
    .catalog-stats {
        display: flex;
        gap: 8px;
        justify-content: center;
        margin-bottom: 28px;
        flex-wrap: wrap;
    }

    .catalog-stat {
        background: var(--cream);
        border: 1px solid var(--cream-border);
        border-radius: 12px;
        padding: 10px 20px;
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .catalog-stat strong { color: var(--text-dark); font-weight: 700; }

    /* ===== BOOK GRID ===== */
    .books-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    /* ===== BOOK CARD ===== */
    .book-card {
        background: var(--cream);
        border: 1.5px solid var(--cream-border);
        border-radius: 16px;
        overflow: hidden;
        transition: transform .25s ease, box-shadow .25s ease;
        display: flex;
        flex-direction: column;
    }

    .book-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
        border-color: var(--green-accent);
    }

    /* Cover */
    .book-cover-wrap {
        aspect-ratio: 3/4;
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #ddd5c2 0%, #cec4b0 100%);
    }

    .book-cover-wrap img {
        width: 100%; height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .4s ease;
    }

    .book-card:hover .book-cover-wrap img {
        transform: scale(1.04);
    }

    .book-cover-placeholder {
        width: 100%; height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: linear-gradient(135deg, #ddd5c2 0%, #cec4b0 100%);
    }

    .book-cover-placeholder i {
        font-size: 40px;
        color: #b0a590;
    }

    /* Status badge on cover */
    .cover-badge {
        position: absolute;
        top: 10px; left: 10px;
        border-radius: 20px;
        padding: 3px 10px;
        font-size: 11px;
        font-weight: 700;
        backdrop-filter: blur(4px);
    }

    .cover-badge-available   { background: rgba(39,174,96,.85);  color: #fff; }
    .cover-badge-unavailable { background: rgba(231,76,60,.85);   color: #fff; }

    /* Stock badge */
    .cover-stock {
        position: absolute;
        top: 10px; right: 10px;
        background: rgba(0,0,0,.5);
        color: #fff;
        border-radius: 20px;
        padding: 3px 9px;
        font-size: 11px;
        font-weight: 600;
        backdrop-filter: blur(4px);
    }

    /* Hover overlay */
    .cover-overlay {
        position: absolute;
        inset: 0;
        background: rgba(30,61,26,.55);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity .25s;
    }

    .book-card:hover .cover-overlay { opacity: 1; }

    .overlay-btn {
        background: #fff;
        color: var(--green-dark);
        border: none;
        border-radius: 30px;
        padding: 9px 22px;
        font-size: 13px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: background .2s;
    }

    .overlay-btn:hover { background: var(--green-light); color: var(--green-dark); }

    /* Info section */
    .book-info {
        background: #7aaa6a;
        padding: 14px 16px 12px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .book-category-chip {
        display: inline-block;
        background: rgba(255,255,255,.25);
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        border-radius: 20px;
        padding: 2px 10px;
        margin-bottom: 6px;
        width: fit-content;
        letter-spacing: .4px;
        text-transform: uppercase;
    }

    .book-title {
        font-size: 14px;
        font-weight: 700;
        color: #fff;
        line-height: 1.3;
        margin-bottom: 4px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-author {
        font-size: 12px;
        color: rgba(255,255,255,.8);
        margin-bottom: 2px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .book-year {
        font-size: 11px;
        color: rgba(255,255,255,.65);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .book-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: auto;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--green-dark);
        color: #fff;
        border: none;
        border-radius: 20px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        text-decoration: none;
        transition: background .2s, transform .15s;
    }

    .btn-detail:hover {
        background: #162e13;
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-detail i { font-size: 12px; }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 64px 20px;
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

    .empty-state p {
        font-size: 13px;
        color: #aabba5;
    }

    /* ===== PAGINATION ===== */
    .pagination-wrap {
        display: flex;
        justify-content: center;
        margin-top: 36px;
    }

    .pagination .page-link {
        border-radius: 8px !important;
        border: 1.5px solid var(--cream-border);
        color: var(--text-dark);
        font-size: 13px;
        font-weight: 600;
        padding: 6px 13px;
        margin: 0 2px;
        background: var(--cream);
        transition: all .2s;
    }

    .pagination .page-item.active .page-link {
        background: var(--green-mid);
        border-color: var(--green-mid);
        color: #fff;
    }

    .pagination .page-link:hover {
        background: var(--green-light);
        color: var(--green-mid);
        border-color: var(--green-mid);
    }

    /* ===== ANIMATIONS ===== */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .book-card {
        animation: fadeInUp .4s ease both;
    }

    @for($i = 1; $i <= 12; $i++)
        .book-card:nth-child({{ $i }}) { animation-delay: {{ ($i - 1) * 0.05 }}s; }
    @endfor

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .books-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 576px) {
        .books-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
        .book-title  { font-size: 12px; }
        .book-author { font-size: 11px; }
    }
</style>
@endpush

@section('content')

{{-- Page Heading --}}
<div class="page-heading">
    <h1>Katalog Buku</h1>
    <p>Temukan buku favoritmu dari koleksi perpustakaan kami</p>
</div>

{{-- Search Bar --}}
<form method="GET" action="{{ route('peminjam.books.index') }}" id="searchForm">
    <div class="search-bar-wrap" style="max-width:700px;margin:0 auto 12px;">
        <i class="bi bi-search search-icon"></i>
        <input type="text" name="search" class="search-input"
               placeholder="Cari judul, penulis, atau ISBN..."
               value="{{ request('search') }}"
               id="searchInput">
        <input type="hidden" name="category" id="hiddenCategory" value="{{ request('category') }}">

        {{-- Dropdown Kategori --}}
        <div class="dropdown">
            <button class="filter-dropdown" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-sliders"></i>
                {{ request('category') ? $categories->find(request('category'))?->name ?? 'Kategori' : 'Kategori' }}
                <i class="bi bi-chevron-down" style="font-size:11px;"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end mt-1"
                style="border-radius:14px;border:none;box-shadow:0 8px 24px rgba(0,0,0,.12);min-width:180px;">
                <li>
                    <a class="dropdown-item" href="{{ route('peminjam.books.index', ['search' => request('search')]) }}"
                       style="font-size:13px;font-weight:600;">
                        <i class="bi bi-grid me-2"></i> Semua Kategori
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                @foreach($categories as $cat)
                    <li>
                        <a class="dropdown-item {{ request('category') == $cat->id ? 'active' : '' }}"
                           href="{{ route('peminjam.books.index', ['category' => $cat->id, 'search' => request('search')]) }}"
                           style="font-size:13px;">
                            {{ $cat->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</form>

{{-- Filter Chips (Kategori) --}}
<div class="filter-chips">
    <a href="{{ route('peminjam.books.index', ['search' => request('search')]) }}"
       class="chip {{ !request('category') ? 'active' : '' }}">
        Semua
    </a>
    @foreach($categories as $cat)
        <a href="{{ route('peminjam.books.index', ['category' => $cat->id, 'search' => request('search')]) }}"
           class="chip {{ request('category') == $cat->id ? 'active' : '' }}">
            {{ $cat->name }}
        </a>
    @endforeach
</div>

{{-- Stats Row --}}
<div class="catalog-stats">
    <div class="catalog-stat">
        <i class="bi bi-journals" style="color:var(--green-mid);"></i>
        <span>Total: <strong>{{ $totalBooks }}</strong> buku</span>
    </div>
    <div class="catalog-stat">
        <i class="bi bi-check-circle" style="color:#27ae60;"></i>
        <span>Tersedia: <strong>{{ $availableBooks }}</strong> buku</span>
    </div>
    @if(request('search') || request('category'))
        <div class="catalog-stat">
            <i class="bi bi-funnel" style="color:var(--green-mid);"></i>
            <span>Hasil pencarian: <strong>{{ $books->total() }}</strong> buku</span>
        </div>
    @endif
</div>

{{-- Book Grid --}}
<div class="books-grid">
    @forelse($books as $book)
        <div class="book-card">

            {{-- Cover --}}
            <div class="book-cover-wrap">
                @if($book->cover_image)
                    <img src="{{ asset($book->cover_image) }}" alt="{{ $book->title }}">
                @else
                    <div class="book-cover-placeholder">
                        <i class="bi bi-book"></i>
                    </div>
                @endif

                {{-- Status Badge --}}
                <span class="cover-badge {{ $book->status === 'available' ? 'cover-badge-available' : 'cover-badge-unavailable' }}">
                    {{ $book->status === 'available' ? 'Tersedia' : 'Habis' }}
                </span>

                {{-- Stock --}}
                <span class="cover-stock">
                    <i class="bi bi-box-seam me-1"></i>{{ $book->available_stock }}/{{ $book->total_stock }}
                </span>

                {{-- Hover Overlay --}}
                <div class="cover-overlay">
                    <a href="{{ route('peminjam.books.show', $book->id) }}" class="overlay-btn">
                        <i class="bi bi-eye"></i> Lihat Detail
                    </a>
                </div>
            </div>

            {{-- Info --}}
            <div class="book-info">
                <span class="book-category-chip">{{ $book->category->name ?? 'Umum' }}</span>
                <div class="book-title">{{ $book->title }}</div>
                <div class="book-author">
                    <i class="bi bi-person-fill" style="font-size:10px;"></i>
                    {{ $book->author }}
                </div>
                <div class="book-year">
                    <i class="bi bi-calendar3" style="font-size:10px;"></i>
                    {{ $book->published_year ?? 'Tahun tidak diketahui' }}
                </div>

                <div class="book-card-footer">
                    <a href="{{ route('peminjam.books.show', $book->id) }}" class="btn-detail">
                        Detail <i class="bi bi-arrow-up-right"></i>
                    </a>

                    @php
                        $alreadyBorrowedThisBook = \App\Models\LoanDetail::whereHas('loan', function ($q) {
                                $q->where('user_id', auth()->id())
                                ->whereIn('status', ['pending', 'approved', 'overdue']);
                            })
                            ->where('book_id', $book->id)
                            ->exists();
                    @endphp

                    @if($alreadyBorrowedThisBook)
                        <span style="font-size:11px;color:rgba(255,255,255,.8);font-weight:600;display:flex;align-items:center;gap:4px;">
                            <i class="bi bi-check-circle-fill"></i> Dipinjam
                        </span>
                    @elseif($book->status === 'available' && $book->available_stock > 0)
                        <a href="{{ route('peminjam.loans.create', ['book_id' => $book->id]) }}"
                        style="display:inline-flex;align-items:center;gap:5px;background:#fff;color:var(--green-dark);border:none;border-radius:20px;padding:6px 12px;font-size:12px;font-weight:700;text-decoration:none;transition:all .2s;">
                            <i class="bi bi-bookmark-plus"></i> Pinjam
                        </a>
                    @else
                        <span style="font-size:11px;color:rgba(255,255,255,.6);font-weight:600;">Tidak Tersedia</span>
                    @endif
                </div>
            </div>

        </div>
    @empty
        <div class="empty-state">
            <i class="bi bi-journal-x"></i>
            <h5>Buku tidak ditemukan</h5>
            <p>Coba kata kunci lain atau pilih kategori yang berbeda.</p>
        </div>
    @endforelse
</div>

{{-- Pagination --}}
@if($books->hasPages())
    <div class="pagination-wrap">
        {{ $books->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
@endif

@endsection

@push('scripts')
<script>
    // Search dengan debounce
    let searchTimer;
    document.getElementById('searchInput').addEventListener('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            document.getElementById('searchForm').submit();
        }, 500);
    });
</script>
@endpush
