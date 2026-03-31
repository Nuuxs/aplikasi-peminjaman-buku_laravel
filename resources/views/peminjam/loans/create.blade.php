@extends('layouts.peminjam')

@section('title', 'Pinjam Buku')

@push('styles')
<style>
    .borrow-wrap {
        max-width: 760px;
        margin: 0 auto;
    }

    /* ===== HEADING ===== */
    .page-heading {
        margin-bottom: 28px;
    }

    .page-heading h1 {
        font-family: 'Lora', serif;
        font-size: 26px;
        font-weight: 700;
        color: var(--green-mid);
        margin-bottom: 4px;
    }

    .page-heading p {
        font-size: 13px;
        color: var(--text-muted);
    }

    /* ===== BOOK SUMMARY CARD ===== */
    .book-summary-card {
        background: var(--cream);
        border: 1.5px solid var(--cream-border);
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 20px;
        display: flex;
        gap: 18px;
        align-items: flex-start;
    }

    .book-summary-cover {
        width: 80px; min-width: 80px;
        height: 110px;
        border-radius: 10px;
        overflow: hidden;
        background: linear-gradient(135deg, #ddd5c2, #cec4b0);
        display: flex; align-items: center; justify-content: center;
        font-size: 28px;
        color: #b0a590;
        box-shadow: 3px 3px 10px rgba(0,0,0,.1);
        flex-shrink: 0;
    }

    .book-summary-cover img {
        width: 100%; height: 100%;
        object-fit: cover;
    }

    .book-summary-info { flex: 1; }

    .book-summary-category {
        display: inline-block;
        background: rgba(45,90,39,.1);
        color: var(--green-mid);
        font-size: 10px;
        font-weight: 700;
        border-radius: 20px;
        padding: 2px 10px;
        margin-bottom: 7px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .book-summary-title {
        font-size: 17px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 4px;
    }

    .book-summary-author {
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 10px;
    }

    .book-summary-meta {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }

    .book-summary-meta span {
        font-size: 12px;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .book-summary-meta strong { color: var(--text-dark); }

    /* ===== INFO BANNER ===== */
    .info-banner {
        background: #e3f2fd;
        border: 1.5px solid #90caf9;
        border-radius: 14px;
        padding: 14px 18px;
        margin-bottom: 20px;
        display: flex;
        gap: 12px;
        align-items: flex-start;
        font-size: 13px;
        color: #1565c0;
    }

    .info-banner i { font-size: 18px; flex-shrink: 0; margin-top: 1px; }

    /* ===== FORM CARD ===== */
    .form-card {
        background: var(--cream);
        border: 1.5px solid var(--cream-border);
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 16px;
    }

    .form-card-header {
        padding: 16px 22px;
        border-bottom: 1px solid var(--cream-border);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-card-icon {
        width: 36px; height: 36px;
        background: var(--green-light);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: var(--green-mid);
        font-size: 16px;
    }

    .form-card-title { font-size: 14px; font-weight: 700; color: var(--text-dark); }
    .form-card-subtitle { font-size: 11px; color: var(--text-muted); margin-top: 1px; }
    .form-card-body { padding: 22px; }

    /* ===== COPY SELECTION ===== */
    .copy-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 12px;
    }

    .copy-item {
        position: relative;
    }

    .copy-item input[type="checkbox"] {
        position: absolute;
        opacity: 0;
        width: 0; height: 0;
    }

    .copy-label {
        display: flex;
        flex-direction: column;
        gap: 6px;
        padding: 14px 16px;
        background: #fff;
        border: 2px solid var(--cream-border);
        border-radius: 14px;
        cursor: pointer;
        transition: all .2s;
        position: relative;
    }

    .copy-label:hover {
        border-color: var(--green-mid);
        background: var(--green-light);
    }

    .copy-item input:checked + .copy-label {
        border-color: var(--green-mid);
        background: var(--green-light);
        box-shadow: 0 0 0 3px rgba(45,90,39,.12);
    }

    .copy-check-icon {
        position: absolute;
        top: 10px; right: 10px;
        width: 22px; height: 22px;
        background: var(--cream-border);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 11px;
        color: transparent;
        transition: all .2s;
    }

    .copy-item input:checked + .copy-label .copy-check-icon {
        background: var(--green-mid);
        color: #fff;
    }

    .copy-code {
        font-size: 15px;
        font-weight: 800;
        color: var(--text-dark);
        font-family: 'Courier New', monospace;
        letter-spacing: .5px;
    }

    .copy-rack {
        font-size: 11px;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .copy-condition {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 10px;
        font-weight: 700;
        border-radius: 20px;
        padding: 2px 8px;
        width: fit-content;
    }

    .condition-good { background: #e8f5e9; color: #2e7d32; }

    /* ===== LOAN INFO CARD ===== */
    .loan-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .loan-info-item {
        background: #fff;
        border: 1.5px solid var(--cream-border);
        border-radius: 12px;
        padding: 14px 16px;
    }

    .loan-info-label {
        font-size: 11px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 5px;
    }

    .loan-info-value {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .loan-info-sub {
        font-size: 11px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    /* ===== SELECTED COUNTER ===== */
    .selected-counter {
        background: var(--green-light);
        border: 1.5px solid var(--green-accent);
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 13px;
        font-weight: 600;
        color: var(--green-mid);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* ===== NOTES ===== */
    .form-label-loka {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 7px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .form-control-loka {
        width: 100%;
        background: #fff;
        border: 1.5px solid var(--cream-border);
        border-radius: 12px;
        padding: 11px 14px;
        font-size: 14px;
        font-family: inherit;
        color: var(--text-dark);
        outline: none;
        transition: border-color .2s, box-shadow .2s;
        resize: vertical;
    }

    .form-control-loka:focus {
        border-color: var(--green-mid);
        box-shadow: 0 0 0 3px rgba(45,90,39,.1);
    }

    /* ===== BUTTONS ===== */
    .btn-wrap {
        display: flex;
        gap: 12px;
    }

    .btn-back {
        flex: 1;
        background: var(--cream);
        color: var(--text-dark);
        border: 1.5px solid var(--cream-border);
        border-radius: 14px;
        padding: 13px;
        font-size: 14px;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        text-decoration: none;
        display: flex; align-items: center; justify-content: center;
        gap: 6px;
        transition: all .2s;
    }

    .btn-back:hover { background: var(--cream-dark); color: var(--text-dark); }

    .btn-submit {
        flex: 2;
        background: var(--green-mid);
        color: #fff;
        border: none;
        border-radius: 14px;
        padding: 13px;
        font-size: 14px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        gap: 8px;
        transition: background .2s, transform .15s, box-shadow .2s;
    }

    .btn-submit:hover {
        background: var(--green-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(45,90,39,.25);
    }

    .btn-submit:disabled {
        background: #aaa;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .anim   { animation: fadeInUp .4s ease both; }
    .anim-1 { animation-delay: .05s; }
    .anim-2 { animation-delay: .10s; }
    .anim-3 { animation-delay: .15s; }
    .anim-4 { animation-delay: .20s; }
</style>
@endpush

@section('content')

<div class="borrow-wrap">

    {{-- Heading --}}
    <div class="page-heading anim anim-1">
        <h1><i class="bi bi-bookmark-plus me-2"></i>Pinjam Buku</h1>
        <p>Pilih eksemplar yang tersedia dan ajukan peminjaman</p>
    </div>

    {{-- Book Summary --}}
    <div class="book-summary-card anim anim-1">
        <div class="book-summary-cover">
            @if($book->cover_image)
                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
            @else
                <i class="bi bi-book"></i>
            @endif
        </div>
        <div class="book-summary-info">
            <span class="book-summary-category">{{ $book->category->name ?? 'Umum' }}</span>
            <div class="book-summary-title">{{ $book->title }}</div>
            <div class="book-summary-author">{{ $book->author }}</div>
            <div class="book-summary-meta">
                @if($book->publisher)
                    <span><i class="bi bi-building" style="font-size:11px;"></i> {{ $book->publisher }}</span>
                @endif
                @if($book->isbn)
                    <span><i class="bi bi-upc-scan" style="font-size:11px;"></i> {{ $book->isbn }}</span>
                @endif
                <span>
                    <i class="bi bi-box-seam" style="font-size:11px;"></i>
                    Tersedia: <strong>{{ $book->available_stock }} eksemplar</strong>
                </span>
            </div>
        </div>
    </div>

    {{-- Info Banner --}}
    <div class="info-banner anim anim-2">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong>Informasi Peminjaman:</strong><br>
            Durasi peminjaman adalah <strong>7 hari</strong> sejak tanggal hari ini.
            Maksimal <strong>1 eksemplar</strong> per peminjaman.
            Keterlambatan akan dikenakan denda <strong>Rp 1.000/hari</strong>.
        </div>
    </div>

    <form method="POST" action="{{ route('peminjam.loans.store') }}" id="loanForm">
        @csrf
        <input type="hidden" name="book_id" value="{{ $book->id }}">

        {{-- Pilih Eksemplar --}}
        <div class="form-card anim anim-2">
            <div class="form-card-header">
                <div class="form-card-icon"><i class="bi bi-collection"></i></div>
                <div>
                    <div class="form-card-title">Pilih Eksemplar Buku</div>
                    <div class="form-card-subtitle">Pilih 1 eksemplar yang ingin dipinjam</div>
                </div>
            </div>
            <div class="form-card-body">

                {{-- Counter --}}
                <div class="selected-counter" id="selectedCounter">
                    <i class="bi bi-check2-square"></i>
                    <span id="counterText">Belum ada eksemplar yang dipilih</span>
                </div>

                @if($errors->has('copy_ids'))
                    <div style="background:#fce4ec;border:1.5px solid #f48fb1;border-radius:10px;padding:10px 14px;font-size:13px;color:#c62828;margin-bottom:14px;">
                        <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first('copy_ids') }}
                    </div>
                @endif

                <div class="copy-grid">
                    @forelse($book->copies as $copy)
                        <div class="copy-item">
                            <input type="checkbox" name="copy_ids[]"
                                   value="{{ $copy->id }}"
                                   id="copy_{{ $copy->id }}"
                                   class="copy-checkbox">
                            <label class="copy-label" for="copy_{{ $copy->id }}">
                                <div class="copy-check-icon">
                                    <i class="bi bi-check"></i>
                                </div>
                                <div class="copy-code">{{ $copy->copy_code }}</div>
                                @if($copy->rack_code || $copy->rack_position)
                                    <div class="copy-rack">
                                        <i class="bi bi-geo-alt-fill" style="font-size:10px;"></i>
                                        Rak: {{ $copy->rack_code ?? '-' }}
                                        @if($copy->rack_position) / {{ $copy->rack_position }} @endif
                                    </div>
                                @else
                                    <div class="copy-rack">
                                        <i class="bi bi-geo-alt" style="font-size:10px;"></i>
                                        Lokasi belum diset
                                    </div>
                                @endif
                                <span class="copy-condition condition-good">
                                    <i class="bi bi-check-circle-fill" style="font-size:9px;"></i>
                                    Kondisi Baik
                                </span>
                            </label>
                        </div>
                    @empty
                        <div style="grid-column:1/-1;text-align:center;padding:32px;color:var(--text-muted);">
                            <i class="bi bi-journal-x" style="font-size:36px;display:block;margin-bottom:10px;color:var(--cream-dark);"></i>
                            Tidak ada eksemplar yang tersedia saat ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Info Peminjaman --}}
        <div class="form-card anim anim-3">
            <div class="form-card-header">
                <div class="form-card-icon"><i class="bi bi-calendar-check"></i></div>
                <div>
                    <div class="form-card-title">Detail Peminjaman</div>
                    <div class="form-card-subtitle">Otomatis dihitung dari hari ini</div>
                </div>
            </div>
            <div class="form-card-body">
                <div class="loan-info-grid">
                    <div class="loan-info-item">
                        <div class="loan-info-label">Tanggal Pinjam</div>
                        <div class="loan-info-value">{{ \Carbon\Carbon::today()->format('d M Y') }}</div>
                        <div class="loan-info-sub">Hari ini</div>
                    </div>
                    <div class="loan-info-item">
                        <div class="loan-info-label">Batas Pengembalian</div>
                        <div class="loan-info-value">{{ \Carbon\Carbon::today()->addDays(7)->format('d M Y') }}</div>
                        <div class="loan-info-sub">7 hari dari sekarang</div>
                    </div>
                    <div class="loan-info-item">
                        <div class="loan-info-label">Peminjam</div>
                        <div class="loan-info-value">{{ Auth::user()->name }}</div>
                        <div class="loan-info-sub">{{ Auth::user()->member_code ?? 'Anggota' }}</div>
                    </div>
                    <div class="loan-info-item">
                        <div class="loan-info-label">Denda Keterlambatan</div>
                        <div class="loan-info-value">Rp 1.000</div>
                        <div class="loan-info-sub">Per hari per eksemplar</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Catatan --}}
        <div class="form-card anim anim-4">
            <div class="form-card-header">
                <div class="form-card-icon"><i class="bi bi-chat-text"></i></div>
                <div>
                    <div class="form-card-title">Catatan (Opsional)</div>
                    <div class="form-card-subtitle">Pesan tambahan untuk admin</div>
                </div>
            </div>
            <div class="form-card-body">
                <textarea name="notes" class="form-control-loka"
                          rows="3"
                          placeholder="Contoh: Buku untuk keperluan tugas akhir...">{{ old('notes') }}</textarea>
            </div>
        </div>

        {{-- Buttons --}}
        <div class="btn-wrap anim anim-4">
            <a href="{{ route('peminjam.books.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Batal
            </a>
            <button type="submit" class="btn-submit" id="submitBtn" disabled>
                <i class="bi bi-send-check"></i> Ajukan Peminjaman
            </button>
        </div>

    </form>
</div>

@endsection

@push('scripts')
<script>
    const checkboxes  = document.querySelectorAll('.copy-checkbox');
    const submitBtn   = document.getElementById('submitBtn');
    const counterText = document.getElementById('counterText');
    const MAX         = 1;

    function updateCounter() {
    const checked = document.querySelectorAll('.copy-checkbox:checked').length;

    if (checked === 0) {
        counterText.textContent = 'Belum ada eksemplar yang dipilih';
        submitBtn.disabled = true;
    } else {
        counterText.textContent = checked + ' eksemplar dipilih';
        submitBtn.disabled = false;
    }

    // Disable semua yang unchecked jika sudah pilih 1
    checkboxes.forEach(cb => {
        if (!cb.checked && checked >= MAX) {
            cb.disabled = true;
            cb.closest('.copy-item').querySelector('.copy-label').style.opacity = '.5';
            cb.closest('.copy-item').querySelector('.copy-label').style.cursor = 'not-allowed';
        } else if (!cb.checked) {
            cb.disabled = false;
            cb.closest('.copy-item').querySelector('.copy-label').style.opacity = '';
            cb.closest('.copy-item').querySelector('.copy-label').style.cursor = '';
        }
    });
}

    checkboxes.forEach(cb => cb.addEventListener('change', updateCounter));
    updateCounter();
</script>
@endpush
