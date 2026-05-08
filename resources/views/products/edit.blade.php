@extends('layouts.app')

@section('page-title', 'Edit Produk')

@section('content')

<style>
    .form-wrap { max-width: 680px; }

    .breadcrumb-nav {
        display: flex; align-items: center; gap: 6px;
        font-size: 13px; color: #7A7A72; margin-bottom: 20px;
    }
    .breadcrumb-nav a { color: #7A7A72; text-decoration: none; transition: color .15s; }
    .breadcrumb-nav a:hover { color: #1A1A18; }
    .breadcrumb-nav i { font-size: 9px; }
    .breadcrumb-nav span { color: #1A1A18; font-weight: 500; }

    /* Error alert */
    .inv-alert-error {
        display: flex; align-items: flex-start; gap: 12px;
        padding: 13px 18px; border-radius: 10px; margin-bottom: 20px;
        background: #FEF2F2; border: 1px solid rgba(185,28,28,.15);
        font-size: 13px; color: #B91C1C;
    }
    .inv-alert-error i { margin-top: 2px; flex-shrink: 0; }
    .inv-alert-error ul { margin: 0; padding-left: 16px; }
    .inv-alert-error li { margin-bottom: 2px; }
    .inv-alert-error li:last-child { margin-bottom: 0; }

    /* Card */
    .section-card {
        background: #fff;
        border: 1px solid rgba(26,26,24,.08);
        border-radius: 14px;
        overflow: hidden;
    }

    .section-header {
        display: flex; align-items: center; gap: 10px;
        padding: 18px 24px;
        border-bottom: 1px solid rgba(26,26,24,.07);
    }
    .section-header-icon {
        width: 30px; height: 30px; border-radius: 8px;
        background: #FEF9EC; color: #92400E;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; flex-shrink: 0;
    }
    .section-title { font-size: 14px; font-weight: 500; color: #1A1A18; }
    .section-badge {
        margin-left: auto;
        display: inline-flex; align-items: center; gap: 5px;
        padding: 3px 10px; border-radius: 999px;
        background: #F7F6F3; border: 1px solid rgba(26,26,24,.08);
        font-size: 11px; color: #7A7A72;
    }

    /* Form body */
    .form-body { padding: 24px; display: flex; flex-direction: column; gap: 18px; }

    .field-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .field { display: flex; flex-direction: column; }

    .field-label {
        font-size: 11px; font-weight: 500; letter-spacing: .06em;
        text-transform: uppercase; color: #7A7A72;
        margin-bottom: 7px;
    }

    .field-input,
    .field-select,
    .field-textarea {
        width: 100%;
        border: 1px solid rgba(26,26,24,.12); border-radius: 9px;
        font-size: 14px; color: #1A1A18; background: #F7F6F3;
        outline: none; font-family: inherit;
        transition: border-color .15s, background .15s, box-shadow .15s;
    }
    .field-input,
    .field-select  { height: 42px; padding: 0 14px; }
    .field-textarea { padding: 11px 14px; resize: vertical; min-height: 96px; line-height: 1.6; }

    .field-input:focus,
    .field-select:focus,
    .field-textarea:focus {
        border-color: #2A6B5A; background: #fff;
        box-shadow: 0 0 0 3px rgba(42,107,90,.08);
    }
    .field-input::placeholder,
    .field-textarea::placeholder { color: #C0BFB8; }

    .field-input.is-error,
    .field-select.is-error,
    .field-textarea.is-error { border-color: #B91C1C; }

    /* Rp prefix */
    .input-prefix-wrap { position: relative; }
    .input-prefix {
        position: absolute; left: 0; top: 0; bottom: 0;
        display: flex; align-items: center; padding: 0 12px;
        font-size: 13px; color: #7A7A72;
        background: rgba(26,26,24,.04);
        border-right: 1px solid rgba(26,26,24,.12);
        border-radius: 9px 0 0 9px; pointer-events: none;
    }
    .input-prefix-wrap .field-input { padding-left: 52px; }

    .field-hint  { font-size: 12px; color: #7A7A72; margin-top: 5px; }
    .field-error {
        font-size: 12px; color: #B91C1C; margin-top: 5px;
        display: flex; align-items: center; gap: 5px;
    }
    .field-error i { font-size: 10px; }

    .form-divider { border: none; border-top: 1px solid rgba(26,26,24,.06); margin: 0; }

    /* Footer */
    .form-footer {
        display: flex; align-items: center; justify-content: space-between;
        padding: 16px 24px;
        border-top: 1px solid rgba(26,26,24,.07);
        gap: 10px;
    }

    .btn-back {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 9px 16px; border-radius: 9px;
        border: 1px solid rgba(26,26,24,.12); background: #F7F6F3;
        color: #4A4A42; font-size: 13px; font-weight: 500;
        text-decoration: none; transition: background .15s;
    }
    .btn-back:hover { background: #EFEFEA; color: #1A1A18; }

    .btn-save {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 9px 22px; border-radius: 9px;
        background: #2A6B5A; color: #fff; border: none;
        font-size: 13px; font-weight: 500; cursor: pointer;
        font-family: inherit; transition: background .15s, transform .1s;
    }
    .btn-save:hover  { background: #215748; }
    .btn-save:active { transform: scale(.98); }

    @media (max-width: 600px) {
        .field-row { grid-template-columns: 1fr; }
    }
</style>

{{-- Breadcrumb --}}
<nav class="breadcrumb-nav">
    <a href="{{ route('products.index') }}">Produk</a>
    <i class="fas fa-chevron-right"></i>
    <span>Edit</span>
</nav>

{{-- Error alert --}}
@if ($errors->any())
    <div class="inv-alert-error">
        <i class="fas fa-circle-exclamation"></i>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-wrap">
    <div class="section-card">

        <div class="section-header">
            <div class="section-header-icon">
                <i class="fas fa-box"></i>
            </div>
            <span class="section-title">Edit Produk</span>
            <span class="section-badge">
                <i class="fas fa-hashtag" style="font-size:9px;"></i>
                ID {{ $product->id }}
            </span>
        </div>

        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-body">

                {{-- Nama & SKU --}}
                <div class="field-row">
                    <div class="field">
                        <label class="field-label">Nama Produk</label>
                        <input type="text" name="name"
                               class="field-input {{ $errors->has('name') ? 'is-error' : '' }}"
                               value="{{ old('name', $product->name) }}"
                               placeholder="cth. Kemeja Oxford"
                               autofocus>
                        @error('name')
                            <p class="field-error"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field-label">SKU</label>
                        <input type="text" name="sku"
                               class="field-input {{ $errors->has('sku') ? 'is-error' : '' }}"
                               value="{{ old('sku', $product->sku) }}"
                               placeholder="cth. PRD-001"
                               autocomplete="off">
                        @error('sku')
                            <p class="field-error"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                        @else
                            <p class="field-hint">Kode unik untuk identifikasi produk.</p>
                        @enderror
                    </div>
                </div>

                {{-- Kategori --}}
                <div class="field">
                    <label class="field-label">Kategori</label>
                    <select name="category_id"
                            class="field-select {{ $errors->has('category_id') ? 'is-error' : '' }}">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}"
                                {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="field-error"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                    @enderror
                </div>

                <hr class="form-divider">

                {{-- Harga & Stok --}}
                <div class="field-row">
                    <div class="field">
                        <label class="field-label">Harga</label>
                        <div class="input-prefix-wrap">
                            <span class="input-prefix">Rp</span>
                            <input type="number" name="price" min="0"
                                   class="field-input {{ $errors->has('price') ? 'is-error' : '' }}"
                                   value="{{ old('price', $product->price) }}"
                                   placeholder="0">
                        </div>
                        @error('price')
                            <p class="field-error"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field-label">Stok</label>
                        <input type="number" name="stock" min="0"
                               class="field-input {{ $errors->has('stock') ? 'is-error' : '' }}"
                               value="{{ old('stock', $product->stock) }}"
                               placeholder="0">
                        @error('stock')
                            <p class="field-error"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                        @else
                            <p class="field-hint">Stok ≤ 10 akan ditandai sebagai menipis.</p>
                        @enderror
                    </div>
                </div>

                <hr class="form-divider">

                {{-- Deskripsi --}}
                <div class="field">
                    <label class="field-label">
                        Deskripsi
                        <span style="font-weight:400;text-transform:none;letter-spacing:0;color:#B0AFA8;">(opsional)</span>
                    </label>
                    <textarea name="description"
                              class="field-textarea {{ $errors->has('description') ? 'is-error' : '' }}"
                              placeholder="Tuliskan deskripsi singkat produk...">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="field-error"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="form-footer">
                <a href="{{ route('products.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left" style="font-size:11px;"></i> Kembali
                </a>
                <button type="submit" class="btn-save">
                    <i class="fas fa-check" style="font-size:11px;"></i> Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection