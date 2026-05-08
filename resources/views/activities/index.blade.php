@extends('layouts.app')

@section('page-title', 'Aktivitas')

@section('content')

<style>
    .breadcrumb-nav {
        display: flex; align-items: center; gap: 6px;
        font-size: 13px; color: #7A7A72;
        margin-bottom: 24px;
    }
    .breadcrumb-nav a { color: #7A7A72; text-decoration: none; transition: color .15s; }
    .breadcrumb-nav a:hover { color: #1A1A18; }
    .breadcrumb-nav i.sep { font-size: 9px; }

    .page-header {
        display: flex; align-items: flex-start; justify-content: space-between;
        margin-bottom: 24px; gap: 16px;
    }
    .page-header-text h1 { font-size: 18px; font-weight: 500; color: #1A1A18; margin-bottom: 2px; }
    .page-header-text p  { font-size: 13px; color: #7A7A72; }

    /* Card */
    .section-card {
        background: #fff;
        border: 1px solid rgba(26,26,24,.08);
        border-radius: 14px;
        overflow: hidden;
    }

    /* Table */
    .inv-table { width: 100%; border-collapse: collapse; }

    .inv-table th {
        font-size: 11px; font-weight: 500; letter-spacing: .06em;
        text-transform: uppercase; color: #7A7A72;
        padding: 11px 24px; text-align: left;
        background: #F7F6F3; border-bottom: 1px solid rgba(26,26,24,.07);
        white-space: nowrap;
    }
    .inv-table td {
        padding: 15px 24px; font-size: 14px; color: #1A1A18;
        border-bottom: 1px solid rgba(26,26,24,.05);
        vertical-align: top;
    }
    .inv-table tbody tr:last-child td { border-bottom: none; }
    .inv-table tbody tr:hover td { background: #FAFAF8; }

    /* User cell */
    .user-cell { display: flex; align-items: center; gap: 10px; }
    .user-avatar {
        width: 32px; height: 32px; border-radius: 50%;
        object-fit: cover; flex-shrink: 0;
    }
    .user-name  { font-size: 14px; font-weight: 500; color: #1A1A18; margin-bottom: 2px; }
    .user-email { font-size: 12px; color: #7A7A72; }

    /* Action cell */
    .action-name   { font-weight: 500; color: #1A1A18; margin-bottom: 3px; }
    .action-detail { font-size: 12px; color: #7A7A72; }

    /* Model badge */
    .model-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 3px 10px; border-radius: 7px;
        background: #EAF3EF; font-size: 12px; font-weight: 500; color: #1A5C49;
        white-space: nowrap;
    }
    .model-badge-id { font-weight: 400; opacity: .7; }

    /* Action color variants */
    .badge-create { background: #EAF3EF; color: #1A5C49; }
    .badge-update { background: #FEF9EC; color: #92400E; }
    .badge-delete { background: #FEF2F2; color: #B91C1C; }
    .badge-other  { background: #F7F6F3; color: #4A4A42; }

    /* Time cell */
    .time-main { font-size: 13px; font-weight: 500; color: #1A1A18; margin-bottom: 2px; }
    .time-rel  { font-size: 12px; color: #7A7A72; }

    /* Empty state */
    .empty-state {
        padding: 60px 24px; text-align: center; color: #7A7A72;
    }
    .empty-state i { font-size: 28px; margin-bottom: 10px; display: block; opacity: .3; }
    .empty-state p { font-size: 14px; margin: 0 0 4px; }
    .empty-state small { font-size: 13px; color: #B0AFA8; }

    /* Pagination */
    .table-footer {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 24px; border-top: 1px solid rgba(26,26,24,.07);
        background: #F7F6F3; gap: 12px; flex-wrap: wrap;
    }
    .table-meta { font-size: 12px; color: #7A7A72; }

    .pagination { display: flex; gap: 4px; list-style: none; margin: 0; padding: 0; }
    .page-item .page-link {
        display: flex; align-items: center; justify-content: center;
        min-width: 32px; height: 32px; padding: 0 8px; border-radius: 7px;
        font-size: 13px; border: 1px solid rgba(26,26,24,.10);
        color: #4A4A42; background: #fff; text-decoration: none; transition: background .15s;
    }
    .page-item .page-link:hover { background: #EFEFEA; }
    .page-item.active .page-link { background: #2A6B5A; color: #fff; border-color: #2A6B5A; }
    .page-item.disabled .page-link { opacity: .4; pointer-events: none; }
</style>

{{-- Breadcrumb --}}
<nav class="breadcrumb-nav">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-chart-pie" style="font-size:11px; margin-right:4px;"></i>Dashboard
    </a>
    <i class="fas fa-chevron-right sep"></i>
    <span style="color:#1A1A18; font-weight:500;">Aktivitas</span>
</nav>

{{-- Page Header --}}
<div class="page-header">
    <div class="page-header-text">
        <h1>Aktivitas Sistem</h1>
        <p>Riwayat aktivitas pengguna di sistem</p>
    </div>
    @if($activities->total() > 0)
        <span style="
            display:inline-flex; align-items:center; gap:6px;
            padding:7px 14px; border-radius:9px;
            background:#fff; border:1px solid rgba(26,26,24,.10);
            font-size:13px; color:#7A7A72;
        ">
            <i class="fas fa-clock-rotate-left" style="font-size:12px;"></i>
            {{ number_format($activities->total()) }} log
        </span>
    @endif
</div>

{{-- Table Card --}}
<div class="section-card">
    <div style="overflow-x:auto;">
        <table class="inv-table">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Aksi</th>
                    <th>Model</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $activity)
                <tr>

                    {{-- User --}}
                    <td>
                        <div class="user-cell">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($activity->user->name ?? 'U') }}&size=64&background=2A6B5A&color=fff"
                                 class="user-avatar"
                                 alt="{{ $activity->user->name ?? '—' }}">
                            <div>
                                <p class="user-name">{{ $activity->user->name ?? '—' }}</p>
                                <p class="user-email">{{ $activity->user->email ?? '' }}</p>
                            </div>
                        </div>
                    </td>

                    {{-- Action --}}
                    <td style="max-width:280px;">
                        @php
                            $action = strtolower($activity->action ?? '');
                            $badgeClass = str_contains($action, 'create') || str_contains($action, 'tambah') ? 'badge-create'
                                        : (str_contains($action, 'update') || str_contains($action, 'edit') ? 'badge-update'
                                        : (str_contains($action, 'delete') || str_contains($action, 'hapus') ? 'badge-delete'
                                        : 'badge-other'));
                        @endphp
                        <span class="model-badge {{ $badgeClass }}" style="margin-bottom:6px; display:inline-flex;">
                            {{ ucwords(str_replace('_', ' ', $activity->action)) }}
                        </span>
                        @if($activity->details)
                            @php $detail = is_array($activity->details) ? $activity->details : json_decode($activity->details, true); @endphp
                            @if(!empty($detail['message'] ?? $detail['name'] ?? null))
                                <p class="action-detail">{{ $detail['message'] ?? $detail['name'] }}</p>
                            @endif
                        @endif
                    </td>

                    {{-- Model --}}
                    <td>
                        @if($activity->model_type)
                            <span class="model-badge">
                                <i class="fas fa-cube" style="font-size:10px; opacity:.6;"></i>
                                {{ class_basename($activity->model_type) }}
                                @if($activity->model_id)
                                    <span class="model-badge-id">#{{ $activity->model_id }}</span>
                                @endif
                            </span>
                        @else
                            <span style="color:#B0AFA8; font-size:13px;">—</span>
                        @endif
                    </td>

                    {{-- Time --}}
                    <td style="white-space:nowrap;">
                        <p class="time-main">{{ $activity->created_at->format('d M Y, H:i') }}</p>
                        <p class="time-rel">{{ $activity->created_at->diffForHumans() }}</p>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <i class="fas fa-clock-rotate-left"></i>
                            <p>Belum ada aktivitas tercatat</p>
                            <small>Lakukan operasi CRUD untuk melihat log di sini</small>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($activities->hasPages())
        <div class="table-footer">
            <span class="table-meta">
                {{ $activities->firstItem() }}–{{ $activities->lastItem() }}
                dari {{ number_format($activities->total()) }} log
            </span>
            {{ $activities->appends(request()->query())->links() }}
        </div>
    @endif

</div>

@endsection