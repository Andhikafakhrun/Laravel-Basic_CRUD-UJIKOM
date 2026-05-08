@extends('layouts.app')

@section('page-title', 'Edit Kategori')

@section('content')

<style>
    .form-wrap {
        max-width: 560px;
    }

    .breadcrumb-nav {
        display: flex; align-items: center; gap: 6px;
        font-size: 13px; color: #7A7A72;
        margin-bottom: 20px;
    }
    .breadcrumb-nav a {
        color: #7A7A72; text-decoration: none;
        transition: color .15s;
    }
    .breadcrumb-nav a:hover { color: #1A1A18; }
    .breadcrumb-nav i { font-size: 9px; }
    .breadcrumb-nav span { color: #1A1A18; font-weight: 500; }

    /* Alert */
    .inv-alert {
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        padding: 13px 18px; border-radius: 10px; margin-bottom: 20px;
        background: #EAF3EF; border: 1px solid #B5D9CE;
        font-size: 13px; color: #1A5C49;
    }
    .inv-alert-close {
        background: none; border: none; cursor: pointer;
        color: #4A9980; font-size: 14px; padding: 0; line-height: 1;
    }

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

    /* Form */
    .form-body { padding: 24px; }

    .field { margin-bottom: 20px; }

    .field-label {
        display: block;
        font-size: 11px; font-weight: 500; letter-spacing: .06em;
        text-transform: uppercase; color: #7A7A72;
        margin-bottom: 7px;
    }

    .field-input {
        width: 100%; height: 42px;
        padding: 0 14px;
        border: 1px solid rgba(26,26,24,.12); border-radius: 9px;
        font-size: 14px; color: #1A1A18; background: #F7F6F3;
        outline: none; font-family: inherit;
        transition: border-color .15s, background .15s, box-shadow .15s;
    }
    .field-input:focus {
        border-color: #2A6B5A; background: #fff;
        box-shadow: 0 0 0 3px rgba(42,107,90,.08);
    }
    .field-input::placeholder { color: #C0BFB8; }
    .field-input.is-error {
        border-color: #B91C1C; background: #fff;
    }
    .field-input.is-error:focus {
        box-shadow: 0 0 0 3px rgba(185,28,28,.08);
    }

    .field-hint { font-size: 12px; color: #7A7A72; margin-top: 6px; }

    .field-error {
        font-size: 12px; color: #B91C1C;
        margin-top: 6px;
        display: flex; align-items: center; gap: 5px;
    }
    .field-error i { font-size: 10px; }

    /* Form footer */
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

<div class="form-wrap">

    {{-- Breadcrumb --}}
    <nav class="breadcrumb-nav">
        <a href="{{ route('categories.index') }}">Kategori</a>
        <i class="fas fa-chevron-right"></i>
        <span>Edit</span>
    </nav>

    {{-- Card --}}
    <div class="section-card">

        <div class="section-header">
            <div class="section-header-icon">
                <i class="fas fa-folder-pen"></i>
            </div>
            <span class="section-title">Edit Kategori</span>
            <span class="section-badge">
                <i class="fas fa-hashtag" style="font-size:9px;"></i>
                ID {{ $category->id }}
            </span>
        </div>

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-body">

                <div class="field">
                    <label for="name" class="field-label">Nama Kategori</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="field-input {{ $errors->has('name') ? 'is-error' : '' }}"
                        value="{{ old('name', $category->name) }}"
                        placeholder="cth. Elektronik, Pakaian, dll."
                        autocomplete="off"
                        autofocus
                    >
                    @error('name')
                        <p class="field-error">
                            <i class="fas fa-circle-exclamation"></i>
                            {{ $message }}
                        </p>
                    @else
                        <p class="field-hint">Perubahan akan langsung berlaku pada semua produk terkait.</p>
                    @enderror
                </div>

            </div>

            <div class="form-footer">
                <a href="{{ route('categories.index') }}" class="btn-back">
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