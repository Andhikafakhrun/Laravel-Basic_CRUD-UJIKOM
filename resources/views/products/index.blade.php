@extends('layouts.app')

@section('page-title', 'Produk')

@section('content')

<style>
    .page-header {
        display: flex; align-items: flex-start; justify-content: space-between;
        margin-bottom: 24px; gap: 16px;
    }
    .page-header-text h1 { font-size: 18px; font-weight: 500; color: #1A1A18; margin-bottom: 2px; }
    .page-header-text p  { font-size: 13px; color: #7A7A72; }

    .btn-primary-inv {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 9px 18px; border-radius: 9px;
        background: #2A6B5A; color: #fff; border: none;
        font-size: 13px; font-weight: 500; cursor: pointer;
        text-decoration: none; white-space: nowrap;
        transition: background .15s, transform .1s;
    }
    .btn-primary-inv:hover { background: #215748; color: #fff; }
    .btn-primary-inv:active { transform: scale(.98); }

    /* Alert */
    .inv-alert {
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        padding: 13px 18px; border-radius: 10px; margin-bottom: 20px;
        background: #EAF3EF; border: 1px solid #B5D9CE;
        font-size: 13px; color: #1A5C49;
    }
    .inv-alert-close {
        background: none; border: none; cursor: pointer;
        color: #4A9980; font-size: 14px; padding: 0; line-height: 1; flex-shrink: 0;
    }

    /* Section card */
    .section-card {
        background: #fff;
        border: 1px solid rgba(26,26,24,.08);
        border-radius: 14px;
        overflow: hidden;
    }

    /* Toolbar */
    .toolbar {
        display: flex; align-items: center; gap: 8px;
        padding: 16px 24px;
        border-bottom: 1px solid rgba(26,26,24,.07);
        flex-wrap: wrap;
    }
    .search-wrap { position: relative; }
    .search-wrap i {
        position: absolute; left: 11px; top: 50%; transform: translateY(-50%);
        font-size: 12px; color: #AAA; pointer-events: none;
    }
    .search-input {
        height: 36px; padding: 0 12px 0 34px; width: 280px;
        border: 1px solid rgba(26,26,24,.12); border-radius: 8px;
        font-size: 13px; color: #1A1A18; background: #F7F6F3;
        outline: none; transition: border-color .15s, background .15s; font-family: inherit;
    }
    .search-input:focus { border-color: #2A6B5A; background: #fff; }
    .search-input::placeholder { color: #AAA; }

    .btn-toolbar {
        height: 36px; padding: 0 14px; border-radius: 8px;
        border: 1px solid rgba(26,26,24,.12); background: #F7F6F3;
        font-size: 13px; color: #4A4A42; cursor: pointer; font-family: inherit;
        display: inline-flex; align-items: center; gap: 6px;
        text-decoration: none; transition: background .15s;
    }
    .btn-toolbar:hover { background: #EFEFEA; color: #1A1A18; }

    /* Table */
    .inv-table { width: 100%; border-collapse: collapse; }
    .inv-table th {
        font-size: 11px; font-weight: 500; letter-spacing: .06em;
        text-transform: uppercase; color: #7A7A72;
        padding: 11px 20px; text-align: left;
        background: #F7F6F3; border-bottom: 1px solid rgba(26,26,24,.07);
    }
    .inv-table td {
        padding: 13px 20px; font-size: 14px; color: #1A1A18;
        border-bottom: 1px solid rgba(26,26,24,.05); vertical-align: middle;
    }
    .inv-table tbody tr:last-child td { border-bottom: none; }
    .inv-table tbody tr:hover td { background: #FAFAF8; }

    .row-num  { color: #B0AFA8; font-size: 13px; width: 44px; }
    .row-name { font-weight: 500; }
    .row-sku  { font-size: 12px; color: #7A7A72; font-family: monospace; letter-spacing: .03em; }
    .row-cat  { font-size: 13px; color: #7A7A72; }
    .row-price{ font-size: 14px; font-weight: 500; color: #2A6B5A; }

    /* Stock badge */
    .stock-badge {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 3px 10px; border-radius: 999px;
        font-size: 12px; font-weight: 500;
    }
    .stock-ok   { background: #EAF3EF; color: #1A5C49; }
    .stock-low  { background: #FEF9EC; color: #92400E; }
    .stock-zero { background: #FEF2F2; color: #B91C1C; }

    /* Action buttons */
    .action-wrap { display: flex; align-items: center; gap: 6px; justify-content: flex-end; }
    .btn-edit {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 6px 12px; border-radius: 7px;
        background: #F7F6F3; border: 1px solid rgba(26,26,24,.10);
        color: #4A4A42; font-size: 12px; font-weight: 500;
        text-decoration: none; transition: background .15s;
    }
    .btn-edit:hover { background: #EFEFEA; color: #1A1A18; }
    .btn-delete {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 6px 12px; border-radius: 7px;
        background: #FEF2F2; border: 1px solid rgba(185,28,28,.12);
        color: #B91C1C; font-size: 12px; font-weight: 500;
        cursor: pointer; font-family: inherit; transition: background .15s;
    }
    .btn-delete:hover { background: #FEE2E2; }

    /* Empty */
    .empty-state {
        padding: 52px 24px; text-align: center; color: #7A7A72;
    }
    .empty-state i { font-size: 28px; margin-bottom: 10px; display: block; opacity: .3; }
    .empty-state p { font-size: 14px; margin: 0; }

    /* Footer */
    .table-footer {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 24px; border-top: 1px solid rgba(26,26,24,.07);
        gap: 12px; flex-wrap: wrap;
    }
    .table-meta { font-size: 12px; color: #7A7A72; }

    /* Pagination */
    .pagination { display: flex; gap: 4px; list-style: none; margin: 0; padding: 0; }
    .page-item .page-link {
        display: flex; align-items: center; justify-content: center;
        min-width: 32px; height: 32px; padding: 0 8px; border-radius: 7px;
        font-size: 13px; border: 1px solid rgba(26,26,24,.10);
        color: #4A4A42; background: #fff; text-decoration: none; transition: background .15s;
    }
    .page-item .page-link:hover { background: #F7F6F3; }
    .page-item.active .page-link { background: #2A6B5A; color: #fff; border-color: #2A6B5A; }
    .page-item.disabled .page-link { opacity: .4; pointer-events: none; }

    @media (max-width: 768px) {
        .search-input { width: 100%; }
        .inv-table th:nth-child(3),
        .inv-table td:nth-child(3),
        .inv-table th:nth-child(4),
        .inv-table td:nth-child(4) { display: none; }
    }
</style>

{{-- Alert --}}
@if (session('success'))
    <div class="inv-alert" id="inv-alert">
        <span><i class="fas fa-circle-check" style="margin-right:8px;"></i>{{ session('success') }}</span>
        <button class="inv-alert-close" onclick="document.getElementById('inv-alert').remove()">
            <i class="fas fa-xmark"></i>
        </button>
    </div>
@endif

{{-- Page Header --}}
<div class="page-header">
    <div class="page-header-text">
        <h1>Data Produk</h1>
        <p>Kelola semua produk inventaris</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn-primary-inv">
        <i class="fas fa-plus" style="font-size:11px;"></i> Tambah Produk
    </a>
</div>

{{-- Table Card --}}
<div class="section-card">

    {{-- Toolbar --}}
    <form method="GET" class="toolbar">
        <div class="search-wrap">
            <i class="fas fa-magnifying-glass"></i>
            <input type="text" name="search" class="search-input"
                   value="{{ request('search') }}"
                   placeholder="Cari nama produk atau SKU...">
        </div>
        <button type="submit" class="btn-toolbar">
            <i class="fas fa-magnifying-glass" style="font-size:11px;"></i> Cari
        </button>
        @if(request('search'))
            <a href="{{ route('products.index') }}" class="btn-toolbar">
                <i class="fas fa-xmark" style="font-size:11px;"></i> Reset
            </a>
        @endif

        <span style="margin-left:auto; font-size:12px; color:#7A7A72;">
            {{ $products->total() }} produk
        </span>
    </form>

    {{-- Table --}}
    <div style="overflow-x:auto;">
        <table class="inv-table">
            <thead>
                <tr>
                    <th class="row-num">No</th>
                    <th>Nama Produk</th>
                    <th>SKU</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $p)
                <tr>
                    <td class="row-num">{{ $products->firstItem() + $loop->index }}</td>

                    <td class="row-name">{{ $p->name }}</td>

                    <td class="row-sku">{{ $p->sku ?? '—' }}</td>

                    <td>
                        <span class="row-cat">{{ $p->category->name ?? '—' }}</span>
                    </td>

                    <td class="row-price">
                        Rp {{ number_format($p->price, 0, ',', '.') }}
                    </td>

                    <td>
                        @php
                            $stockClass = $p->stock > 10 ? 'stock-ok' : ($p->stock > 0 ? 'stock-low' : 'stock-zero');
                        @endphp
                        <span class="stock-badge {{ $stockClass }}">{{ $p->stock }}</span>
                    </td>

                    <td>
                        <div class="action-wrap">
                            <a href="{{ route('products.edit', $p->id) }}" class="btn-edit">
                                <i class="fas fa-pen" style="font-size:10px;"></i> Edit
                            </a>

                            <form action="{{ route('products.destroy', $p->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus produk \'{{ $p->name }}\'?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete">
                                    <i class="fas fa-trash" style="font-size:10px;"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="fas fa-box-open"></i>
                            <p>
                                @if(request('search'))
                                    Tidak ada produk yang cocok dengan "{{ request('search') }}"
                                @else
                                    Belum ada produk. Tambahkan yang pertama!
                                @endif
                            </p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Footer --}}
    @if($products->total() > 0)
    <div class="table-footer">
        <span class="table-meta">
            {{ $products->firstItem() }}–{{ $products->lastItem() }}
            dari {{ $products->total() }} produk
        </span>
        {{ $products->withQueryString()->links() }}
    </div>
    @endif

</div>

@endsection