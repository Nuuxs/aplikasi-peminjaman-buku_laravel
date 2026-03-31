@extends('layouts.peminjam')

@section('title', $book->title)

@push('styles')
<style>
    /* ===== BACK BUTTON ===== */
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--cream);
        border: 1.5px solid var(--cream-border);
        border-radius: 30px;
        padding: 8px 18px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-dark);
        text-decoration: none;
        transition: all .2s;
        margin-bottom: 28px;
    }

    .btn-back:hover {
        background: var(--green-light);
        border-color: var(--green-mid);
        color: var(--green-mid);
        transform: translateX(-3px);
    }

    /* ===== MAIN LAYOUT ===== */
    .detail-layout {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 28px;
        align-items: start;
    }

    /* ===== LEFT: COVER CARD ===== */
    .cover-card {
        border-radius: 18px;
        overflow: hidden;
        border: 1.5px solid var(--cream-border);
        box-shadow: var(--shadow-md);
        position: sticky;
        top: 88px;
    }

    .cover-img-wrap {
        aspect-ratio: 3/4;
        background: linear-gradient(135deg, #ddd5c2 0%, #cec4b0 100%);
        position: relative;
        overflow: hidden;
    }

    .cover-img-wrap img {
        width: 100%; height: 100%;
        object-fit: cover;
        display: block;
    }

    .cover-placeholder {
        width: 100%; height: 100%;
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        gap: 10px;
        background: linear-gradient(135deg, #ddd5c2 0%, #cec4b0 100%);
    }

    .cover-placeholder i { font-size: 52px; color: #b0a590; }
    .cover-placeholder span { font-size: 12px; color: #b0a590; font-weight: 500; }

    .cover-status-bar {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        padding: 8px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .cover-status-bar.available { background: rgba(39,174,96,.85); }
    .cover-status-bar.unavailable { background: rgba(231,76,60,.85); }

    .status-text {
        font-size: 12px;
        font-weight: 700;
        color: #fff;
    }

    .status-stock {
        font-size: 11px;
        color: rgba(255,255,255,.85);
        font-weight: 500;
    }

    /* Cover info (green bottom) */
    .cover-info {
        background: #7aaa6a;
        padding: 16px 18px 14px;
    }

    .cover-category {
        display: inline-block;
        background: rgba(255,255,255,.25);
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        border-radius: 20px;
        padding: 2px 10px;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .cover-title {
        font-size: 15px;
        font-weight: 800;
        color: #fff;
        line-height: 1.3;
        margin-bottom: 4px;
    }

    .cover-author {
        font-size: 12px;
        color: rgba(255,255,255,.8);
        margin-bottom: 2px;
        display: flex; align-items: center; gap: 5px;
    }

    .cover-year {
        font-size: 11px;
        color: rgba(255,255,255,.65);
        display: flex; align-items: center; gap: 5px;
    }

    /* ===== RIGHT: DETAIL CARDS ===== */
    .detail-right {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .detail-card {
        background: var(--cream);
        border: 1.5px solid var(--cream-border);
        border-radius: 18px;
        padding: 24px;
        animation: fadeInUp .4s ease both;
    }

    .detail-card:nth-child(1) { animation-delay: .05s; }
    .detail-card:nth-child(2) { animation-delay: .1s; }
    .detail-card:nth-child(3) { animation-delay: .15s; }
    .detail-card:nth-child(4) { animation-delay: .2s; }

    /* Meta grid */
    .meta-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .meta-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .meta-icon-wrap {
        width: 42px; height: 42px;
        background: var(--green-mid);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    .meta-icon-wrap i { color: #fff; font-size: 18px; }

    .meta-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 3px;
    }

    .meta-value {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.4;
    }

    /* Deskripsi */
    .desc-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--green-mid);
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .desc-text {
        font-size: 13.5px;
        color: var(--text-muted);
        line-height: 1.8;
        text-indent: 1.5em;
    }

    .desc-empty {
        font-size: 13px;
        color: #aabba5;
        font-style: italic;
    }

    /* Ketersediaan */
    .avail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .avail-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--green-mid);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .avail-body {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }

    .avail-numbers {
        display: flex;
        align-items: baseline;
        gap: 6px;
    }

    .avail-count {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--green-mid);
        line-height: 1;
    }

    .avail-total {
        font-size: 14px;
        color: var(--text-muted);
        font-weight: 500;
    }

    /* Progress bar stok */
    .stock-progress-wrap { flex: 1; min-width: 160px; }

    .stock-progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        color: var(--text-muted);
        margin-bottom: 6px;
        font-weight: 500;
    }

    .stock-progress {
        height: 8px;
        background: var(--cream-dark);
        border-radius: 10px;
        overflow: hidden;
    }

    .stock-progress-bar {
        height: 100%;
        border-radius: 10px;
        background: var(--green-mid);
        transition: width .6s ease;
    }

    /* Tombol Pinjam */
    .btn-pinjam {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--green-dark);
        color: #fff;
        border: none;
        border-radius: 30px;
        padding: 12px 28px;
        font-size: 14px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        text-decoration: none;
        transition: background .2s, transform .15s, box-shadow .2s;
        white-space: nowrap;
    }

    .btn-pinjam:hover {
        background: #162e13;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(30,61,26,.25);
    }

    .btn-pinjam:disabled, .btn-pinjam.disabled {
        background: #9ab88a;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    /* Related books */
    .related-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
    }

    .related-card {
        background: #fff;
        border: 1.5px solid var(--cream-border);
        border-radius: 12px;
        overflow: hidden;
        text-decoration: none;
        transition: transform .2s, box-shadow .2s;
        display: block;
    }

    .related-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }

    .related-cover {
        aspect-ratio: 3/4;
        background: linear-gradient(135deg, #ddd5c2 0%, #cec4b0 100%);
        overflow: hidden;
    }

    .related-cover img { width: 100%; height: 100%; object-fit: cover; }

    .related-cover-placeholder {
        width: 100%; height: 100%;
        display: flex; align-items: center; justify-content: center;
    }

    .related-cover-placeholder i { font-size: 28px; color: #b0a590; }

    .related-info {
        background: #7aaa6a;
        padding: 10px 12px;
    }

    .related-book-title {
        font-size: 12px;
        font-weight: 700;
        color: #fff;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.3;
        margin-bottom: 2px;
    }

    .related-book-author {
        font-size: 10px;
        color: rgba(255,255,255,.75);
    }

    /* ===== ANIMATIONS ===== */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .cover-card { animation: fadeInUp .4s ease both; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .detail-layout { grid-template-columns: 240px 1fr; gap: 20px; }
        .meta-grid { grid-template-columns: repeat(2, 1fr); }
        .related-grid { grid-template-columns: repeat(3, 1fr); }
    }

    @media (max-width: 768px) {
        .detail-layout { grid-template-columns: 1fr; }
        .cover-card { position: static; max-width: 280px; margin: 0 auto; }
        .meta-grid { grid-template-columns: repeat(2, 1fr); }
        .related-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 480px) {
        .meta-grid { grid-template-columns: 1fr 1fr; }
    }
</style>
@endpush

@section('content')

{{-- Back Button --}}
<a href="{{ route('peminjam.books.index') }}" class="btn-back">
    <i class="bi bi-arrow-left-circle-fill"></i> Keluar
</a>

{{-- Main Layout --}}
<div class="detail-layout">

    {{-- LEFT: Cover --}}
    <div class="cover-card">
        <div class="cover-img-wrap">
            @if($book->cover_image)
                <img src="{{ asset($book->cover_image) }}" alt="{{ $book->title }}">
            @else
                <div class="cover-placeholder">
                    <i class="bi bi-book"></i>
                    <span>No Cover</span>
                </div>
            @endif

            <div class="cover-status-bar {{ $book->status === 'available' ? 'available' : 'unavailable' }}">
                <span class="status-text">
                    {{ $book->status === 'available' ? '✓ Tersedia' : '✗ Tidak Tersedia' }}
                </span>
                <span class="status-stock">{{ $book->available_stock }}/{{ $book->total_stock }} stok</span>
            </div>
        </div>

        <div class="cover-info">
            <span class="cover-category">{{ $book->category->name ?? 'Umum' }}</span>
            <div class="cover-title">{{ $book->title }}</div>
            <div class="cover-author">
                <i class="bi bi-person-fill" style="font-size:10px;"></i>
                {{ $book->author }}
            </div>
            <div class="cover-year">
                <i class="bi bi-calendar3" style="font-size:10px;"></i>
                {{ $book->published_year ?? 'Tahun tidak diketahui' }}
            </div>
        </div>
    </div>

    {{-- RIGHT: Detail --}}
    <div class="detail-right">

        {{-- Meta Info --}}
        <div class="detail-card">
            <div class="meta-grid">
                <div class="meta-item">
                    <div class="meta-icon-wrap"><i class="bi bi-person-fill"></i></div>
                    <div>
                        <div class="meta-label">Penulis</div>
                        <div class="meta-value">{{ $book->author }}</div>
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-icon-wrap"><i class="bi bi-upc-scan"></i></div>
                    <div>
                        <div class="meta-label">ISBN</div>
                        <div class="meta-value">{{ $book->isbn ?? '-' }}</div>
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-icon-wrap"><i class="bi bi-tag-fill"></i></div>
                    <div>
                        <div class="meta-label">Kategori</div>
                        <div class="meta-value">{{ $book->category->name ?? '-' }}</div>
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-icon-wrap"><i class="bi bi-building"></i></div>
                    <div>
                        <div class="meta-label">Penerbit</div>
                        <div class="meta-value">{{ $book->publisher ?? '-' }}</div>
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-icon-wrap"><i class="bi bi-calendar3"></i></div>
                    <div>
                        <div class="meta-label">Tahun Terbit</div>
                        <div class="meta-value">{{ $book->published_year ?? '-' }}</div>
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-icon-wrap"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <div class="meta-label">Total Stok</div>
                        <div class="meta-value">{{ $book->total_stock }} eksemplar</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Deskripsi --}}
        <div class="detail-card">
            <div class="desc-title">
                <i class="bi bi-journal-text"></i> Deskripsi
            </div>
            @if($book->description)
                <p class="desc-text">{{ $book->description }}</p>
            @else
                <p class="desc-empty">Deskripsi buku belum tersedia.</p>
            @endif
        </div>

        {{-- Ketersediaan & Pinjam --}}
        <div class="detail-card">
            <div class="avail-header">
                <div class="avail-title">
                    <i class="bi bi-check-circle-fill"></i> Ketersediaan
                </div>
            </div>

            <div class="avail-body">
                <div class="avail-numbers">
                    <span class="avail-count">{{ $book->available_stock }}</span>
                    <span class="avail-total">Buku dari <strong>{{ $book->total_stock }}</strong> Buku</span>
                </div>

                <div class="stock-progress-wrap">
                    @php $stockPercent = $book->total_stock > 0 ? ($book->available_stock / $book->total_stock) * 100 : 0; @endphp
                    <div class="stock-progress-label">
                        <span>Stok tersedia</span>
                        <span>{{ round($stockPercent) }}%</span>
                    </div>
                    <div class="stock-progress">
                        <div class="stock-progress-bar" style="width: {{ $stockPercent }}%;
                            background: {{ $stockPercent > 50 ? '#27ae60' : ($stockPercent > 20 ? '#f39c12' : '#e74c3c') }};">
                        </div>
                    </div>
                </div>

                {{-- Tombol Pinjam --}}
                @if($alreadyBorrowed)
                    <span class="btn-pinjam disabled">
                        <i class="bi bi-check-circle"></i> Sudah Dipinjam
                    </span>
                @elseif($book->status === 'available' && $book->available_stock > 0)
                    <a href="{{ route('peminjam.loans.create', ['book_id' => $book->id]) }}"
                       class="btn-pinjam">
                        <i class="bi bi-bookmark-plus-fill"></i> Pinjam Buku
                    </a>
                @else
                    <span class="btn-pinjam disabled">
                        <i class="bi bi-x-circle"></i> Stok Habis
                    </span>
                @endif
            </div>
        </div>

        {{-- Buku Terkait --}}
        @if($relatedBooks->count() > 0)
        <div class="detail-card">
            <div class="related-title">
                <i class="bi bi-journals" style="color:var(--green-mid);"></i>
                Buku Serupa
            </div>
            <div class="related-grid">
                @foreach($relatedBooks as $related)
                    <a href="{{ route('peminjam.books.show', $related->id) }}" class="related-card">
                        <div class="related-cover">
                            @if($related->cover_image)
                                <img src="{{ asset($related->cover_image) }}" alt="{{ $related->title }}">
                            @else
                                <div class="related-cover-placeholder">
                                    <i class="bi bi-book"></i>
                                </div>
                            @endif
                        </div>
                        <div class="related-info">
                            <div class="related-book-title">{{ $related->title }}</div>
                            <div class="related-book-author">{{ $related->author }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>{{-- /detail-right --}}
</div>{{-- /detail-layout --}}

@endsection
