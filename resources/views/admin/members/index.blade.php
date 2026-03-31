@extends('layouts.admin')

@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')
@section('page-subtitle', 'Kelola data anggota perpustakaan')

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

    /* ===== TABLE CARD ===== */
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

    .users-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .users-table th {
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

    .users-table td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--accent-dark);
        vertical-align: middle;
        color: var(--text-dark);
    }

    .users-table tbody tr:last-child td { border-bottom: none; }
    .users-table tbody tr:hover td { background: rgba(45,90,39,.02); }

    /* User cell */
    .user-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-avatar {
        width: 38px; height: 38px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px;
        font-weight: 700;
        color: #fff;
        flex-shrink: 0;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    }

    .user-name-text {
        font-weight: 600;
        font-size: 13px;
        color: var(--text-dark);
    }

    .user-code-text {
        font-size: 11px;
        color: var(--text-muted);
        font-family: 'Courier New', monospace;
    }

    /* Badges */
    .badge-role {
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-active   { background: #e8f5e9; color: #2e7d32; }
    .badge-inactive { background: #f5f5f5; color: #616161; }
    .badge-anggota  { background: #e3f2fd; color: #1565c0; }

    /* Profile completeness */
    .profile-bar-wrap {
        width: 80px;
    }

    .profile-bar {
        height: 5px;
        background: var(--accent-dark);
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 3px;
    }

    .profile-bar-fill {
        height: 100%;
        border-radius: 10px;
        transition: width .4s;
    }

    .profile-bar-label {
        font-size: 10px;
        color: var(--text-muted);
        font-weight: 600;
    }

    /* Action buttons */
    .action-wrap { display: flex; gap: 6px; }

    .btn-act {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border: none;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 11px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        text-decoration: none;
        transition: all .18s;
        white-space: nowrap;
    }

    .btn-act-detail  { background: var(--primary-light); color: var(--primary-dark); }
    .btn-act-detail:hover  { background: var(--primary); color: #fff; }

    .btn-act-toggle-off { background: #fce4ec; color: #c62828; }
    .btn-act-toggle-off:hover { background: #c62828; color: #fff; }

    .btn-act-toggle-on { background: #e8f5e9; color: #2e7d32; }
    .btn-act-toggle-on:hover { background: #2e7d32; color: #fff; }

    .btn-act-delete { background: #fce4ec; color: #c62828; }
    .btn-act-delete:hover { background: #c62828; color: #fff; }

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
        background: var(--primary-dark);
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

    /* Detail modal content */
    .detail-avatar {
        width: 64px; height: 64px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        display: flex; align-items: center; justify-content: center;
        font-size: 26px;
        font-weight: 700;
        color: #fff;
        margin: 0 auto 16px;
    }

    .detail-name {
        text-align: center;
        font-size: 17px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 4px;
    }

    .detail-email {
        text-align: center;
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 16px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 16px;
    }

    .detail-item {
        background: var(--body-bg);
        border: 1px solid var(--accent-dark);
        border-radius: 10px;
        padding: 10px 14px;
    }

    .detail-item-label {
        font-size: 10px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 4px;
    }

    .detail-item-value {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .detail-address {
        background: var(--body-bg);
        border: 1px solid var(--accent-dark);
        border-radius: 10px;
        padding: 10px 14px;
        margin-bottom: 16px;
    }

    .loan-history-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid var(--accent-dark);
        font-size: 12px;
    }

    .loan-history-row:last-child { border-bottom: none; }

    .btn-modal-close {
        background: var(--card-bg);
        color: var(--text-dark);
        border: 1px solid var(--accent-dark);
        border-radius: 10px;
        padding: 8px 20px;
        font-size: 13px;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
    }

    .btn-modal-delete {
        background: #c62828;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 8px 20px;
        font-size: 13px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
    }

    @media (max-width: 992px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')

{{-- Stats Row --}}
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon" style="background:#e3f2fd;">
            <i class="bi bi-people-fill" style="color:#1565c0;"></i>
        </div>
        <div>
            <div class="stat-num">{{ $totalMembers }}</div>
            <div class="stat-label">Total Anggota</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#e8f5e9;">
            <i class="bi bi-person-check-fill" style="color:#2e7d32;"></i>
        </div>
        <div>
            <div class="stat-num">{{ $activeMembers }}</div>
            <div class="stat-label">Aktif</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#fce4ec;">
            <i class="bi bi-person-x-fill" style="color:#c62828;"></i>
        </div>
        <div>
            <div class="stat-num">{{ $inactiveMembers }}</div>
            <div class="stat-label">Nonaktif</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#fff3e0;">
            <i class="bi bi-person-plus-fill" style="color:#e65100;"></i>
        </div>
        <div>
            <div class="stat-num">{{ $newThisMonth }}</div>
            <div class="stat-label">Baru Bulan Ini</div>
        </div>
    </div>
</div>

{{-- Filter Bar --}}
<div class="filter-bar">
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" class="search-input" id="searchInput"
               placeholder="Cari nama, email, atau kode anggota..."
               value="{{ request('search') }}">
    </div>

    <select class="filter-select" id="filterStatus" onchange="applyFilter()">
        <option value="">Semua Status</option>
        <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Aktif</option>
        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
    </select>

    @if(request('status') || request('search'))
        <a href="{{ route('admin.members.index') }}"
           style="padding:9px 16px;background:var(--card-bg);border:1.5px solid var(--accent-dark);border-radius:10px;font-size:13px;font-weight:600;color:var(--text-muted);text-decoration:none;">
            <i class="bi bi-x-circle me-1"></i> Reset
        </a>
    @endif
</div>

{{-- Table --}}
<div class="table-card">
    <div class="table-card-header">
        <span class="table-card-title">
            Info User
            <span style="font-size:12px;color:var(--text-muted);font-weight:500;margin-left:6px;">
                ({{ $members->total() }} anggota)
            </span>
        </span>
    </div>

    <div class="table-responsive">
        <table class="users-table">
            <thead>
                <tr>
                    <th>Anggota</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Kode Anggota</th>
                    <th>Kelengkapan Profil</th>
                    <th>Status</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                    @php
                        $fields    = ['name', 'phone', 'address'];
                        $filled    = collect($fields)->filter(fn($f) => !empty($member->$f))->count();
                        $percent   = round(($filled / count($fields)) * 100);
                        $barColor  = $percent === 100 ? '#2e7d32' : ($percent >= 50 ? '#f39c12' : '#c62828');
                        $initial   = strtoupper(substr($member->name, 0, 1));
                    @endphp
                    <tr>
                        {{-- Anggota --}}
                        <td>
                            <div class="user-cell">
                                <div class="user-avatar">{{ $initial }}</div>
                                <div>
                                    <div class="user-name-text">{{ $member->name }}</div>
                                    <div class="user-code-text">{{ $member->member_code ?? '-' }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Email --}}
                        <td style="font-size:13px;">{{ $member->email }}</td>

                        {{-- No HP --}}
                        <td style="font-size:13px;">{{ $member->phone ?? '-' }}</td>

                        {{-- Kode Anggota --}}
                        <td>
                            <span style="font-family:'Courier New',monospace;font-size:12px;font-weight:700;color:var(--primary-dark);">
                                {{ $member->member_code ?? '-' }}
                            </span>
                        </td>

                        {{-- Kelengkapan Profil --}}
                        <td>
                            <div class="profile-bar-wrap">
                                <div class="profile-bar">
                                    <div class="profile-bar-fill"
                                         style="width:{{ $percent }}%;background:{{ $barColor }};"></div>
                                </div>
                                <div class="profile-bar-label">{{ $percent }}% lengkap</div>
                            </div>
                        </td>

                        {{-- Status --}}
                        <td>
                            <span class="badge-role {{ $member->is_active ? 'badge-active' : 'badge-inactive' }}">
                                {{ $member->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>

                        {{-- Bergabung --}}
                        <td style="font-size:12px;white-space:nowrap;">
                            {{ $member->created_at->format('d M Y') }}
                        </td>

                        {{-- Aksi --}}
                        <td>
                            <div class="action-wrap">
                                {{-- Detail --}}
                                <button class="btn-act btn-act-detail"
                                        onclick="openDetailModal(
                                            '{{ $member->name }}',
                                            '{{ $member->email }}',
                                            '{{ $member->phone ?? '-' }}',
                                            '{{ $member->address ?? '-' }}',
                                            '{{ $member->member_code ?? '-' }}',
                                            '{{ $member->created_at->format('d M Y') }}',
                                            {{ $member->is_active ? 'true' : 'false' }},
                                            {{ $member->loans_count ?? 0 }},
                                            {{ $member->active_loans_count ?? 0 }}
                                        )">
                                    <i class="bi bi-info-circle"></i>
                                </button>

                                {{-- Toggle Aktif/Nonaktif --}}
                                <form method="POST" action="{{ route('admin.members.toggle', $member->id) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                            class="btn-act {{ $member->is_active ? 'btn-act-toggle-off' : 'btn-act-toggle-on' }}"
                                            title="{{ $member->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <i class="bi bi-{{ $member->is_active ? 'person-dash' : 'person-check' }}"></i>
                                    </button>
                                </form>

                                {{-- Hapus --}}
                                <button class="btn-act btn-act-delete"
                                        onclick="openDeleteModal({{ $member->id }}, '{{ $member->name }}')">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="8">
                            <i class="bi bi-people" style="font-size:36px;display:block;margin-bottom:10px;color:#ccc;"></i>
                            Belum ada data anggota
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
@if($members->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $members->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
@endif


{{-- Modal Detail User --}}
<div class="modal fade modal-loka" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:480px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-circle me-2"></i>Detail Anggota</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="detail-avatar" id="detailAvatar"></div>
                <div class="detail-name" id="detailName"></div>
                <div class="detail-email" id="detailEmail"></div>

                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-item-label">No. Telepon</div>
                        <div class="detail-item-value" id="detailPhone"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-item-label">Kode Anggota</div>
                        <div class="detail-item-value" id="detailCode"
                             style="font-family:'Courier New',monospace;"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-item-label">Bergabung</div>
                        <div class="detail-item-value" id="detailJoined"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-item-label">Status</div>
                        <div class="detail-item-value" id="detailStatus"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-item-label">Total Peminjaman</div>
                        <div class="detail-item-value" id="detailLoans"></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-item-label">Peminjaman Aktif</div>
                        <div class="detail-item-value" id="detailActiveLoans"></div>
                    </div>
                </div>

                <div class="detail-address">
                    <div class="detail-item-label">Alamat</div>
                    <div class="detail-item-value" id="detailAddress"
                         style="font-size:13px;font-weight:400;margin-top:4px;line-height:1.5;"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-close" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Hapus --}}
<div class="modal fade modal-loka" id="modalDelete" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#c62828;">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>Hapus Anggota</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-3">
                <i class="bi bi-person-x" style="font-size:40px;color:#c62828;display:block;margin-bottom:12px;"></i>
                <p style="font-size:14px;color:var(--text-dark);">
                    Hapus anggota <strong id="deleteMemberName"></strong>?<br>
                    <span style="font-size:12px;color:var(--text-muted);">
                        Semua data peminjaman terkait akan ikut terhapus.
                    </span>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-close" data-bs-dismiss="modal">Batal</button>
                <form id="formDelete" method="POST" action="">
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
        window.location.href = '{{ route("admin.members.index") }}?' + params.toString();
    }

    function openDetailModal(name, email, phone, address, code, joined, isActive, loans, activeLoans) {
        document.getElementById('detailAvatar').textContent      = name.charAt(0).toUpperCase();
        document.getElementById('detailName').textContent        = name;
        document.getElementById('detailEmail').textContent       = email;
        document.getElementById('detailPhone').textContent       = phone;
        document.getElementById('detailCode').textContent        = code;
        document.getElementById('detailJoined').textContent      = joined;
        document.getElementById('detailAddress').textContent     = address;
        document.getElementById('detailLoans').textContent       = loans + ' peminjaman';
        document.getElementById('detailActiveLoans').textContent = activeLoans + ' aktif';

        const statusEl = document.getElementById('detailStatus');
        statusEl.innerHTML = isActive
            ? '<span style="background:#e8f5e9;color:#2e7d32;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700;">Aktif</span>'
            : '<span style="background:#f5f5f5;color:#616161;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700;">Nonaktif</span>';

        new bootstrap.Modal(document.getElementById('modalDetail')).show();
    }

    function openDeleteModal(id, name) {
        document.getElementById('deleteMemberName').textContent = name;
        document.getElementById('formDelete').action = `/admin/members/${id}`;
        new bootstrap.Modal(document.getElementById('modalDelete')).show();
    }
</script>
@endpush
