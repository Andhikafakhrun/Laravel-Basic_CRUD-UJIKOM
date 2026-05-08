@extends('layouts.app')

@section('page-title', 'Kategori')

@section('content')

<style>
    .page-header {
        display: flex; align-items: flex-start; justify-content: space-between;
        margin-bottom: 24px; gap: 16px;
    }
    .page-header-text h1 {
        font-size: 18px; font-weight: 500; color: #1A1A18; margin-bottom: 2px;
    }
    .page-header-text p {
        font-size: 13px; color: #7A7A72;
    }

    .btn-primary-inv {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 9px 18px; border-radius: 9px;
        background: #2A6B5A; color: #fff; border: none;
        font-size: 13px; font-weight: 500; cursor: pointer;
        text-decoration: none; transition: background .15s, transform .1s;
        white-space: nowrap;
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
        background: none; border: none; cursor: pointer; color: #4A9980;
        font-size: 14px; padding: 0; line-height: 1;
        flex-shrink: 0;
    }

    /* Section card */
    .section-card {
        background: #fff;
        border: 1px solid rgba(26,26,24,.08);
        border-radius: 14px;
        overflow: hidden;
    }

    /* Search bar */
    .search-bar {
        display: flex; gap: 8px;
        padding: 18px 24px;
        border-bottom: 1px solid rgba(26,26,24,.07);
    }
    .search-input {
        flex: 1; max-width: 300px;
        height: 36px; padding: 0 12px 0 34px;
        border: 1px solid rgba(26,26,24,.12); border-radius: 8px;
        font-size: 13px; color: #1A1A18; background: #F7F6F3;
        outline: none; transition: border-color .15s, background .15s;
        font-family: inherit;
    }
    .search-input:focus { border-color: #2A6B5A; background: #fff; }
    .search-input::placeholder { color: #AAA; }

    .search-wrap { position: relative; }
    .search-wrap i {
        position: absolute; left: 11px; top: 50%; transform: translateY(-50%);
        font-size: 12px; color: #AAA; pointer-events: none;
    }

    .btn-search {
        height: 36px; padding: 0 16px; border-radius: 8px;
        border: 1px solid rgba(26,26,24,.12); background: #F7F6F3;
        font-size: 13px; color: #4A4A42; cursor: pointer; font-family: inherit;
        transition: background .15s, border-color .15s;
    }
    .btn-search:hover { background: #EFEFEA; border-color: rgba(26,26,24,.2); }

    /* Table */
    .inv-table { width: 100%; border-collapse: collapse; }
    .inv-table th {
        font-size: 11px; font-weight: 500; letter-spacing: .06em;
        text-transform: uppercase; color: #7A7A72;
        padding: 11px 24px; text-align: left;
        background: #F7F6F3; border-bottom: 1px solid rgba(26,26,24,.07);
    }
    .inv-table td {
        padding: 14px 24px; font-size: 14px; color: #1A1A18;
        border-bottom: 1px solid rgba(26,26,24,.05);
        vertical-align: middle;
    }
    .inv-table tbody tr:last-child td { border-bottom: none; }
    .inv-table tbody tr:hover td { background: #FAFAF8; }

    .row-num { color: #B0AFA8; font-size: 13px; }
    .row-name { font-weight: 500; }

    /* Action buttons */
    .action-wrap { display: flex; align-items: center; gap: 6px; }

    .btn-edit {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 6px 13px; border-radius: 7px;
        background: #F7F6F3; border: 1px solid rgba(26,26,24,.10);
        color: #4A4A42; font-size: 12px; font-weight: 500;
        text-decoration: none; transition: background .15s;
    }
    .btn-edit:hover { background: #EFEFEA; color: #1A1A18; }

    .btn-delete {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 6px 13px; border-radius: 7px;
        background: #FEF2F2; border: 1px solid rgba(185,28,28,.12);
        color: #B91C1C; font-size: 12px; font-weight: 500;
        cursor: pointer; font-family: inherit; transition: background .15s;
    }
    .btn-delete:hover { background: #FEE2E2; }

    /* Empty */
    .empty-state {
        padding: 52px 24px; text-align: center; color: #7A7A72;
    }
    .empty-state i { font-size: 28px; margin-bottom: 10px; display: block; opacity: .35; }
    .empty-state p { font-size: 14px; margin: 0; }

    /* Footer / pagination */
    .table-footer {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 24px; border-top: 1px solid rgba(26,26,24,.07);
        gap: 12px; flex-wrap: wrap;
    }
    .table-meta { font-size: 12px; color: #7A7A72; }

    /* Override Laravel pagination */
    .pagination { display: flex; gap: 4px; list-style: none; margin: 0; padding: 0; }
    .page-item .page-link {
        display: flex; align-items: center; justify-content: center;
        width: 32px; height: 32px; border-radius: 7px;
        font-size: 13px; border: 1px solid rgba(26,26,24,.10);
        color: #4A4A42; background: #fff; text-decoration: none;
        transition: background .15s;
    }
    .page-item .page-link:hover { background: #F7F6F3; }
    .page-item.active .page-link { background: #2A6B5A; color: #fff; border-color: #2A6B5A; }
    .page-item.disabled .page-link { opacity: .4; pointer-events: none; }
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
        <h1>Data Kategori</h1>
        <p>Kelola semua kategori produk</p>
    </div>
    <a href="{{ route('categories.create') }}" class="btn-primary-inv">
        <i class="fas fa-plus" style="font-size:11px;"></i> Tambah Kategori
    </a>
</div>

{{-- Table Card --}}
<div class="section-card">

    {{-- Search --}}
    <form method="GET" class="search-bar">
        <div class="search-wrap">
            <i class="fas fa-magnifying-glass"></i>
            <input type="text" name="search" class="search-input"
                   value="{{ request('search') }}"
                   placeholder="Cari kategori...">
        </div>
        <button type="submit" class="btn-search">Cari</button>
        @if(request('search'))
            <a href="{{ route('categories.index') }}" class="btn-search" style="display:inline-flex;align-items:center;text-decoration:none;">
                <i class="fas fa-xmark" style="font-size:11px;margin-right:5px;"></i>Reset
            </a>
        @endif
    </form>

    {{-- Table --}}
    <table class="inv-table">
        <thead>
            <tr>
                <th style="width:52px;">No</th>
                <th>Nama Kategori</th>
                <th style="width:160px; text-align:right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $c)
            <tr>
                <td class="row-num">{{ $categories->firstItem() + $loop->index }}</td>
                <td class="row-name">{{ $c->name }}</td>
                <td>
                    <div class="action-wrap" style="justify-content:flex-end;">

                        <a href="{{ route('categories.edit', $c->id) }}" class="btn-edit">
                            <i class="fas fa-pen" style="font-size:10px;"></i> Edit
                        </a>

                        <form action="{{ route('categories.destroy', $c->id) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus kategori \'{{ $c->name }}\'?')">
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
                <td colspan="3">
                    <div class="empty-state">
                        <i class="fas fa-folder-open"></i>
                        <p>
                            @if(request('search'))
                                Tidak ada kategori yang cocok dengan "{{ request('search') }}"
                            @else
                                Belum ada kategori. Tambahkan yang pertama!
                            @endif
                        </p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Footer --}}
    @if($categories->total() > 0)
    <div class="table-footer">
        <span class="table-meta">
            {{ $categories->firstItem() }}–{{ $categories->lastItem() }}
            dari {{ $categories->total() }} kategori
        </span>
        {{ $categories->withQueryString()->links() }}
    </div>
    @endif

</div>

@endsection