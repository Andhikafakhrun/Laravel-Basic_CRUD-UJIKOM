@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')

<style>
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid rgba(26,26,24,.08);
        border-radius: 14px;
        padding: 24px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        transition: box-shadow .2s;
    }
    .stat-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,.06); }

    .stat-icon {
        width: 44px; height: 44px; border-radius: 11px;
        display: flex; align-items: center; justify-content: center;
        font-size: 17px; flex-shrink: 0;
    }
    .stat-icon.blue   { background: #EBF4FD; color: #2563EB; }
    .stat-icon.green  { background: #EAF3EF; color: #2A6B5A; }
    .stat-icon.amber  { background: #FEF9EC; color: #B45309; }

    .stat-label {
        font-size: 12px; color: #7A7A72; font-weight: 400;
        text-transform: uppercase; letter-spacing: .05em; margin-bottom: 4px;
    }
    .stat-value {
        font-size: 28px; font-weight: 500; color: #1A1A18; line-height: 1.1;
    }

    .section-card {
        background: #fff;
        border: 1px solid rgba(26,26,24,.08);
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .section-header {
        display: flex; align-items: center; gap: 10px;
        padding: 18px 24px;
        border-bottom: 1px solid rgba(26,26,24,.07);
    }
    .section-header-icon {
        width: 28px; height: 28px; border-radius: 7px;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px;
    }
    .section-header-icon.red   { background: #FEF2F2; color: #B91C1C; }
    .section-header-icon.teal  { background: #EAF3EF; color: #2A6B5A; }

    .section-title {
        font-size: 14px; font-weight: 500; color: #1A1A18;
    }

    .inv-table {
        width: 100%; border-collapse: collapse;
    }
    .inv-table th {
        font-size: 11px; font-weight: 500; letter-spacing: .06em;
        text-transform: uppercase; color: #7A7A72;
        padding: 11px 24px; text-align: left;
        background: #F7F6F3; border-bottom: 1px solid rgba(26,26,24,.07);
    }
    .inv-table td {
        padding: 13px 24px; font-size: 14px; color: #1A1A18;
        border-bottom: 1px solid rgba(26,26,24,.05);
    }
    .inv-table tbody tr:last-child td { border-bottom: none; }
    .inv-table tbody tr:hover td { background: #FAFAF8; }

    .badge-stock {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 3px 10px; border-radius: 999px;
        font-size: 12px; font-weight: 500;
        background: #FEF2F2; color: #B91C1C;
    }

    .empty-state {
        padding: 40px 24px; text-align: center; color: #7A7A72; font-size: 14px;
    }
    .empty-state i { font-size: 22px; margin-bottom: 8px; display: block; opacity: .4; }

    .activity-time {
        font-size: 12px; color: #7A7A72; white-space: nowrap;
    }
    .activity-user {
        font-size: 13px; font-weight: 500;
    }
    .activity-action { font-size: 13px; color: #4A4A42; }
    .activity-action strong { color: #1A1A18; font-weight: 500; }

    .dot {
        width: 7px; height: 7px; border-radius: 50%;
        background: #2A6B5A; display: inline-block; margin-right: 6px;
        vertical-align: middle;
    }

    @media (max-width: 768px) {
        .stat-grid { grid-template-columns: 1fr; }
    }
</style>

{{-- ── STAT CARDS ── --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-box"></i>
        </div>
        <div>
            <p class="stat-label">Total Produk</p>
            <p class="stat-value">{{ $totalProduk }}</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-folder"></i>
        </div>
        <div>
            <p class="stat-label">Total Kategori</p>
            <p class="stat-value">{{ $totalKategori }}</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon amber">
            <i class="fas fa-cubes"></i>
        </div>
        <div>
            <p class="stat-label">Total Stok</p>
            <p class="stat-value">{{ $totalStock }}</p>
        </div>
    </div>
</div>

{{-- ── STOK MENIPIS ── --}}
<div class="section-card">
    <div class="section-header">
        <div class="section-header-icon red">
            <i class="fas fa-triangle-exclamation"></i>
        </div>
        <span class="section-title">Produk Stok Menipis</span>

        @if($stokMenipis->count())
            <span style="margin-left:auto; font-size:12px; background:#FEF2F2; color:#B91C1C;
                         padding:3px 10px; border-radius:999px; font-weight:500;">
                {{ $stokMenipis->count() }} produk
            </span>
        @endif
    </div>

    @if($stokMenipis->count())
        <table class="inv-table">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stokMenipis as $p)
                <tr>
                    <td>
                        <span class="dot"></span>
                        {{ $p->name }}
                    </td>
                    <td style="color:#7A7A72;">{{ $p->category->name }}</td>
                    <td>
                        <span class="badge-stock">{{ $p->stock }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <i class="fas fa-circle-check" style="color:#2A6B5A; opacity:1;"></i>
            Semua stok aman
        </div>
    @endif
</div>

{{-- ── AKTIVITAS TERBARU ── --}}
<div class="section-card">
    <div class="section-header">
        <div class="section-header-icon teal">
            <i class="fas fa-clock-rotate-left"></i>
        </div>
        <span class="section-title">Aktivitas Terbaru</span>
    </div>

    @if(isset($recentActivities) && $recentActivities->count())
        <table class="inv-table">
            <thead>
                <tr>
                    <th style="width:100px;">Waktu</th>
                    <th style="width:140px;">User</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentActivities as $activity)
                <tr>
                    <td class="activity-time">
                        {{ $activity->created_at->format('d/m H:i') }}
                    </td>
                    <td>
                        <span class="activity-user">
                            {{ $activity->user->name ?? '—' }}
                        </span>
                    </td>
                    <td class="activity-action">
                        <strong>{{ ucwords(str_replace('_', ' ', $activity->action)) }}</strong>
                        @if($activity->details && isset($activity->details['name']))
                            <span style="color:#7A7A72;"> · {{ $activity->details['name'] }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            Belum ada aktivitas
        </div>
    @endif
</div>

@endsection