@extends('layouts.app')

@section('page-title', 'Profil Saya')

@section('content')

<style>
    .profile-grid {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 20px;
        align-items: start;
    }

    /* ── PROFILE CARD ── */
    .profile-card {
        background: #fff;
        border: 1px solid rgba(26,26,24,.08);
        border-radius: 14px;
        overflow: hidden;
        position: sticky;
        top: 80px;
    }

    .profile-card-top {
        padding: 28px 24px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        border-bottom: 1px solid rgba(26,26,24,.07);
    }

    .avatar-wrap {
        position: relative;
        margin-bottom: 14px;
    }

    .avatar-img {
        width: 72px; height: 72px;
        border-radius: 50%;
        object-fit: cover;
        display: block;
    }

    .avatar-dot {
        position: absolute; bottom: 2px; right: 2px;
        width: 12px; height: 12px; border-radius: 50%;
        background: #2A6B5A; border: 2px solid #fff;
    }

    .profile-name {
        font-size: 15px; font-weight: 500; color: #1A1A18;
        margin-bottom: 3px;
    }

    .profile-email {
        font-size: 12px; color: #7A7A72; word-break: break-all;
    }

    .profile-meta {
        padding: 14px 24px;
    }

    .meta-row {
        display: flex; align-items: center; gap: 10px;
        padding: 9px 0;
        border-bottom: 1px solid rgba(26,26,24,.05);
        font-size: 13px;
    }
    .meta-row:last-child { border-bottom: none; }
    .meta-row i { width: 14px; text-align: center; color: #B0AFA8; font-size: 12px; }
    .meta-label { color: #7A7A72; }
    .meta-value { margin-left: auto; color: #1A1A18; font-weight: 500; }

    .btn-logout {
        display: flex; align-items: center; justify-content: center; gap: 8px;
        width: calc(100% - 32px); margin: 0 16px 16px;
        padding: 9px; border-radius: 9px;
        border: 1px solid rgba(185,28,28,.15);
        background: #FEF2F2; color: #B91C1C;
        font-size: 13px; font-weight: 500; cursor: pointer;
        font-family: inherit; transition: background .15s;
    }
    .btn-logout:hover { background: #FEE2E2; }

    /* ── FORM SECTIONS ── */
    .form-sections { display: flex; flex-direction: column; gap: 20px; }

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
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; flex-shrink: 0;
    }
    .icon-green { background: #EAF3EF; color: #2A6B5A; }
    .icon-amber { background: #FEF9EC; color: #92400E; }

    .section-title { font-size: 14px; font-weight: 500; color: #1A1A18; }
    .section-subtitle { font-size: 12px; color: #7A7A72; margin-left: auto; }

    .section-body { padding: 24px; }

    /* Form elements injected from partials */
    .section-body .form-group,
    .section-body div[class*="mb"] { margin-bottom: 16px; }

    .section-body label {
        display: block;
        font-size: 12px; font-weight: 500; letter-spacing: .04em;
        text-transform: uppercase; color: #7A7A72;
        margin-bottom: 6px;
    }

    .section-body input[type="text"],
    .section-body input[type="email"],
    .section-body input[type="password"],
    .section-body input[type="current-password"] {
        width: 100%; height: 40px;
        padding: 0 13px;
        border: 1px solid rgba(26,26,24,.12); border-radius: 9px;
        font-size: 14px; color: #1A1A18; background: #F7F6F3;
        outline: none; font-family: inherit;
        transition: border-color .15s, background .15s;
    }
    .section-body input:focus {
        border-color: #2A6B5A; background: #fff;
        box-shadow: 0 0 0 3px rgba(42,107,90,.08);
    }

    .section-body .invalid-feedback,
    .section-body [class*="text-danger"],
    .section-body .text-red-600 {
        font-size: 12px; color: #B91C1C; margin-top: 5px; display: block;
    }

    .section-body button[type="submit"],
    .section-body .btn-save {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 9px 20px; border-radius: 9px;
        background: #2A6B5A; color: #fff; border: none;
        font-size: 13px; font-weight: 500; cursor: pointer;
        font-family: inherit; transition: background .15s, transform .1s;
        margin-top: 4px;
    }
    .section-body button[type="submit"]:hover { background: #215748; }
    .section-body button[type="submit"]:active { transform: scale(.98); }

    /* Success message from partials */
    .section-body [class*="text-green"],
    .section-body .text-green-600 {
        font-size: 13px; color: #2A6B5A; margin-top: 8px;
        display: flex; align-items: center; gap: 6px;
    }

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

    @media (max-width: 900px) {
        .profile-grid { grid-template-columns: 1fr; }
        .profile-card { position: static; }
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

<div class="profile-grid">

    {{-- ── LEFT: PROFILE CARD ── --}}
    <div class="profile-card">

        <div class="profile-card-top">
            <div class="avatar-wrap">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&size=144&background=2A6B5A&color=fff"
                     class="avatar-img" alt="avatar">
                <span class="avatar-dot"></span>
            </div>
            <p class="profile-name">{{ Auth::user()->name }}</p>
            <p class="profile-email">{{ Auth::user()->email }}</p>
        </div>

        <div class="profile-meta">
            <div class="meta-row">
                <i class="fas fa-shield-halved"></i>
                <span class="meta-label">Role</span>
                <span class="meta-value">{{ Auth::user()->role ?? 'User' }}</span>
            </div>
            <div class="meta-row">
                <i class="fas fa-calendar"></i>
                <span class="meta-label">Bergabung</span>
                <span class="meta-value">{{ Auth::user()->created_at->format('M Y') }}</span>
            </div>
            <div class="meta-row">
                <i class="fas fa-circle-dot"></i>
                <span class="meta-label">Status</span>
                <span class="meta-value" style="color:#2A6B5A;">Aktif</span>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fas fa-arrow-right-from-bracket" style="font-size:12px;"></i>
                Logout
            </button>
        </form>

    </div>

    {{-- ── RIGHT: FORMS ── --}}
    <div class="form-sections">

        {{-- Edit Profile --}}
        <div class="section-card">
            <div class="section-header">
                <div class="section-header-icon icon-green">
                    <i class="fas fa-user-pen"></i>
                </div>
                <span class="section-title">Edit Profil</span>
                <span class="section-subtitle">Perbarui nama & email</span>
            </div>
            <div class="section-body">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- Change Password --}}
        <div class="section-card">
            <div class="section-header">
                <div class="section-header-icon icon-amber">
                    <i class="fas fa-lock"></i>
                </div>
                <span class="section-title">Ganti Password</span>
                <span class="section-subtitle">Minimal 8 karakter</span>
            </div>
            <div class="section-body">
                @include('profile.partials.update-password-form')
            </div>
        </div>

    </div>

</div>

@endsection