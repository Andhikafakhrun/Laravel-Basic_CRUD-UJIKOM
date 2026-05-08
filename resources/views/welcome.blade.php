<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Inventory') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:      #F7F6F3;
            --surface: #FFFFFF;
            --accent:  #2A6B5A;
            --accent2: #5DCAA5;
            --dark:    #1A2E28;
            --ink:     #1A1A18;
            --muted:   #7A7A72;
            --border:  rgba(26,26,24,.10);
        }

        html, body {
            min-height: 100vh;
            background: var(--bg);
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            font-size: 15px;
            line-height: 1.6;
        }

        a { text-decoration: none; color: inherit; }

        /* ── NAVBAR ── */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 50;
            height: 60px;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 40px;
            background: rgba(247,246,243,.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
        }

        .nav-brand {
            display: flex; align-items: center; gap: 9px;
        }
        .brand-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: var(--accent); flex-shrink: 0;
        }
        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 18px; font-weight: 500;
            color: var(--ink); letter-spacing: -.2px;
        }

        .nav-links {
            display: flex; align-items: center; gap: 8px;
        }

        .btn-nav-ghost {
            padding: 7px 16px; border-radius: 8px;
            font-size: 13px; color: var(--muted);
            border: none; background: none; cursor: pointer;
            transition: color .15s, background .15s;
            font-family: inherit;
        }
        .btn-nav-ghost:hover { background: rgba(26,26,24,.06); color: var(--ink); }

        .btn-nav-solid {
            padding: 7px 18px; border-radius: 8px;
            font-size: 13px; font-weight: 500;
            background: var(--accent); color: #fff;
            border: none; cursor: pointer; font-family: inherit;
            transition: background .15s;
        }
        .btn-nav-solid:hover { background: #215748; }

        .btn-nav-outline {
            padding: 7px 18px; border-radius: 8px;
            font-size: 13px; font-weight: 500;
            background: none; color: var(--ink);
            border: 1px solid var(--border); cursor: pointer; font-family: inherit;
            transition: background .15s, border-color .15s;
        }
        .btn-nav-outline:hover { background: rgba(26,26,24,.04); border-color: rgba(26,26,24,.2); }

        /* ── HERO ── */
        .hero {
            padding-top: 140px;
            padding-bottom: 80px;
            padding-inline: 40px;
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-eyebrow {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 5px 12px; border-radius: 999px;
            background: #EAF3EF; border: 1px solid rgba(42,107,90,.2);
            font-size: 12px; color: var(--accent); font-weight: 500;
            margin-bottom: 20px;
        }
        .hero-eyebrow i { font-size: 10px; }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 46px; font-weight: 500;
            color: var(--ink); line-height: 1.15;
            letter-spacing: -.5px; margin-bottom: 18px;
        }
        .hero-title em { font-style: normal; color: var(--accent); }

        .hero-desc {
            font-size: 16px; color: var(--muted);
            line-height: 1.7; margin-bottom: 32px;
            max-width: 420px;
        }

        .hero-actions {
            display: flex; align-items: center; gap: 12px;
        }

        .btn-hero-primary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 24px; border-radius: 10px;
            background: var(--accent); color: #fff; border: none;
            font-size: 14px; font-weight: 500; cursor: pointer; font-family: inherit;
            transition: background .15s, transform .1s;
        }
        .btn-hero-primary:hover  { background: #215748; color: #fff; }
        .btn-hero-primary:active { transform: scale(.98); }

        .btn-hero-ghost {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 20px; border-radius: 10px;
            background: none; color: var(--muted); border: none;
            font-size: 14px; cursor: pointer; font-family: inherit;
            transition: color .15s;
        }
        .btn-hero-ghost:hover { color: var(--ink); }

        /* ── HERO VISUAL ── */
        .hero-visual {
            position: relative;
        }

        .hero-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0,0,0,.08);
        }

        .hero-card-header {
            background: var(--dark);
            padding: 16px 20px;
            display: flex; align-items: center; gap: 8px;
        }
        .wdot { width: 10px; height: 10px; border-radius: 50%; }
        .wdot-r { background: #FF5F57; }
        .wdot-y { background: #FFBD2E; }
        .wdot-g { background: #28C840; }

        .hero-card-title {
            font-size: 12px; color: rgba(255,255,255,.4);
            margin-left: 8px; font-family: monospace;
        }

        .hero-card-body { padding: 20px; }

        .mini-stat-row {
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 10px; margin-bottom: 16px;
        }
        .mini-stat {
            background: #F7F6F3; border-radius: 9px;
            padding: 12px; text-align: center;
        }
        .mini-stat-val { font-size: 18px; font-weight: 500; color: var(--ink); }
        .mini-stat-lbl { font-size: 10px; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; }

        .mini-table-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 9px 0; border-bottom: 1px solid rgba(26,26,24,.05);
            font-size: 13px;
        }
        .mini-table-row:last-child { border-bottom: none; }
        .mini-row-name { font-weight: 500; color: var(--ink); }
        .mini-row-cat  { color: var(--muted); font-size: 12px; }
        .mini-badge {
            padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 500;
        }
        .mini-badge-ok  { background: #EAF3EF; color: #1A5C49; }
        .mini-badge-low { background: #FEF9EC; color: #92400E; }

        /* floating pill */
        .float-pill {
            position: absolute; left: -20px; bottom: 30px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px 14px;
            display: flex; align-items: center; gap: 10px;
            box-shadow: 0 8px 24px rgba(0,0,0,.10);
            font-size: 13px;
        }
        .float-pill-icon {
            width: 32px; height: 32px; border-radius: 8px;
            background: #EAF3EF; color: var(--accent);
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; flex-shrink: 0;
        }
        .float-pill-val { font-weight: 500; color: var(--ink); }
        .float-pill-lbl { font-size: 11px; color: var(--muted); }

        /* ── FEATURES ── */
        .features {
            max-width: 1100px; margin: 0 auto;
            padding: 80px 40px;
        }

        .section-label {
            font-size: 11px; font-weight: 500; letter-spacing: .1em;
            text-transform: uppercase; color: var(--accent);
            margin-bottom: 12px;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 30px; font-weight: 500; color: var(--ink);
            letter-spacing: -.3px; margin-bottom: 8px;
        }
        .section-desc { font-size: 15px; color: var(--muted); max-width: 480px; }

        .features-header { margin-bottom: 48px; }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .feature-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px;
            transition: box-shadow .2s;
        }
        .feature-card:hover { box-shadow: 0 6px 24px rgba(0,0,0,.07); }

        .feature-icon {
            width: 40px; height: 40px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; margin-bottom: 16px; flex-shrink: 0;
        }
        .fi-green  { background: #EAF3EF; color: #2A6B5A; }
        .fi-blue   { background: #EBF4FD; color: #2563EB; }
        .fi-amber  { background: #FEF9EC; color: #92400E; }

        .feature-title { font-size: 14px; font-weight: 500; color: var(--ink); margin-bottom: 6px; }
        .feature-desc  { font-size: 13px; color: var(--muted); line-height: 1.65; }

        /* ── CTA ── */
        .cta {
            max-width: 1100px; margin: 0 auto 80px;
            padding: 0 40px;
        }
        .cta-inner {
            background: var(--dark);
            border-radius: 20px;
            padding: 56px;
            display: flex; align-items: center; justify-content: space-between;
            gap: 32px;
            position: relative; overflow: hidden;
        }
        .cta-inner::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .cta-text { position: relative; z-index: 1; }
        .cta-title {
            font-family: 'Playfair Display', serif;
            font-size: 26px; font-weight: 500; color: #fff;
            margin-bottom: 8px; letter-spacing: -.3px;
        }
        .cta-title span { color: var(--accent2); }
        .cta-desc { font-size: 14px; color: rgba(255,255,255,.5); }
        .cta-action { position: relative; z-index: 1; flex-shrink: 0; }

        .btn-cta {
            display: inline-flex; align-items: center; gap: 9px;
            padding: 13px 28px; border-radius: 10px;
            background: var(--accent2); color: var(--dark); border: none;
            font-size: 14px; font-weight: 500; cursor: pointer; font-family: inherit;
            transition: background .15s, transform .1s;
            white-space: nowrap;
        }
        .btn-cta:hover  { background: #4dbf96; color: var(--dark); }
        .btn-cta:active { transform: scale(.98); }

        /* ── FOOTER ── */
        .footer {
            border-top: 1px solid var(--border);
            padding: 24px 40px;
            display: flex; align-items: center; justify-content: space-between;
            font-size: 12px; color: var(--muted);
            max-width: 1100px; margin: 0 auto;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .hero { grid-template-columns: 1fr; padding-top: 110px; }
            .hero-visual { display: none; }
            .hero-title { font-size: 34px; }
            .features-grid { grid-template-columns: 1fr; }
            .cta-inner { flex-direction: column; padding: 36px; }
            .navbar { padding: 0 20px; }
            .hero, .features, .cta { padding-inline: 20px; }
            .footer { padding: 20px; }
        }
    </style>
</head>
<body>

{{-- ── NAVBAR ── --}}
<nav class="navbar">
    <div class="nav-brand">
        <span class="brand-dot"></span>
        <span class="brand-name">Inventory</span>
    </div>
    <div class="nav-links">
        @auth
            <a href="{{ url('/dashboard') }}" class="btn-nav-solid">
                <i class="fas fa-chart-pie" style="font-size:11px;"></i> Dashboard
            </a>
        @else
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="btn-nav-ghost">Masuk</a>
            @endif
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn-nav-solid">Mulai gratis</a>
            @endif
        @endauth
    </div>
</nav>

{{-- ── HERO ── --}}
<section class="hero">
    <div class="hero-left">
        <div class="hero-eyebrow">
            <i class="fas fa-circle-check"></i>
            Sistem manajemen inventaris modern
        </div>
        <h1 class="hero-title">
            Kelola stok<br>dengan lebih<br><em>terorganisir.</em>
        </h1>
        <p class="hero-desc">
            Pantau produk, kategori, dan stok Anda secara real-time. Sederhana, cepat, dan dirancang untuk efisiensi.
        </p>
        <div class="hero-actions">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-hero-primary">
                    Buka Dashboard <i class="fas fa-arrow-right" style="font-size:12px;"></i>
                </a>
            @else
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-hero-primary">
                        Mulai sekarang <i class="fas fa-arrow-right" style="font-size:12px;"></i>
                    </a>
                @endif
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="btn-hero-ghost">
                        Sudah punya akun <i class="fas fa-chevron-right" style="font-size:10px;"></i>
                    </a>
                @endif
            @endauth
        </div>
    </div>

    <div class="hero-visual">
        <div class="hero-card">
            <div class="hero-card-header">
                <span class="wdot wdot-r"></span>
                <span class="wdot wdot-y"></span>
                <span class="wdot wdot-g"></span>
                <span class="hero-card-title">inventory / dashboard</span>
            </div>
            <div class="hero-card-body">
                <div class="mini-stat-row">
                    <div class="mini-stat">
                        <p class="mini-stat-val">248</p>
                        <p class="mini-stat-lbl">Produk</p>
                    </div>
                    <div class="mini-stat">
                        <p class="mini-stat-val">12</p>
                        <p class="mini-stat-lbl">Kategori</p>
                    </div>
                    <div class="mini-stat">
                        <p class="mini-stat-val">1.4k</p>
                        <p class="mini-stat-lbl">Total Stok</p>
                    </div>
                </div>
                <div style="font-size:11px; font-weight:500; letter-spacing:.05em; text-transform:uppercase; color:#B0AFA8; margin-bottom:10px;">
                    Stok Menipis
                </div>
                <div class="mini-table-row">
                    <div>
                        <p class="mini-row-name">Laptop Lenovo X1</p>
                        <p class="mini-row-cat">Elektronik</p>
                    </div>
                    <span class="mini-badge mini-badge-low">3</span>
                </div>
                <div class="mini-table-row">
                    <div>
                        <p class="mini-row-name">Kemeja Oxford Putih</p>
                        <p class="mini-row-cat">Pakaian</p>
                    </div>
                    <span class="mini-badge mini-badge-low">7</span>
                </div>
                <div class="mini-table-row">
                    <div>
                        <p class="mini-row-name">Mouse Wireless</p>
                        <p class="mini-row-cat">Aksesori</p>
                    </div>
                    <span class="mini-badge mini-badge-ok">24</span>
                </div>
            </div>
        </div>

        <div class="float-pill">
            <div class="float-pill-icon">
                <i class="fas fa-arrow-trend-up"></i>
            </div>
            <div>
                <p class="float-pill-val">+18 produk</p>
                <p class="float-pill-lbl">ditambah minggu ini</p>
            </div>
        </div>
    </div>
</section>

{{-- ── FEATURES ── --}}
<section class="features">
    <div class="features-header">
        <p class="section-label">Fitur utama</p>
        <h2 class="section-title">Semua yang Anda butuhkan</h2>
        <p class="section-desc">Dari manajemen produk hingga monitoring stok, semuanya tersedia dalam satu platform.</p>
    </div>

    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon fi-green">
                <i class="fas fa-box"></i>
            </div>
            <p class="feature-title">Manajemen Produk</p>
            <p class="feature-desc">Tambah, edit, dan hapus produk dengan mudah. Lengkap dengan SKU, harga, dan deskripsi.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon fi-blue">
                <i class="fas fa-folder"></i>
            </div>
            <p class="feature-title">Kategori Fleksibel</p>
            <p class="feature-desc">Organisir produk ke dalam kategori yang dapat disesuaikan sesuai kebutuhan bisnis Anda.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon fi-amber">
                <i class="fas fa-triangle-exclamation"></i>
            </div>
            <p class="feature-title">Peringatan Stok</p>
            <p class="feature-desc">Notifikasi otomatis saat stok produk mendekati habis agar tidak kehabisan barang.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon fi-green">
                <i class="fas fa-chart-pie"></i>
            </div>
            <p class="feature-title">Dashboard Real-time</p>
            <p class="feature-desc">Lihat ringkasan inventaris secara sekilas dari dashboard yang bersih dan informatif.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon fi-blue">
                <i class="fas fa-clock-rotate-left"></i>
            </div>
            <p class="feature-title">Log Aktivitas</p>
            <p class="feature-desc">Rekam setiap perubahan yang terjadi di sistem untuk keperluan audit dan transparansi.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon fi-amber">
                <i class="fas fa-users"></i>
            </div>
            <p class="feature-title">Multi Pengguna</p>
            <p class="feature-desc">Kelola tim dengan sistem autentikasi yang aman dan manajemen peran pengguna.</p>
        </div>
    </div>
</section>

{{-- ── CTA ── --}}
<div class="cta">
    <div class="cta-inner">
        <div class="cta-text">
            <h2 class="cta-title">Siap memulai? <span>Gratis.</span></h2>
            <p class="cta-desc">Daftarkan akun Anda sekarang dan mulai kelola inventaris dengan lebih efisien.</p>
        </div>
        <div class="cta-action">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-cta">
                    Buka Dashboard <i class="fas fa-arrow-right" style="font-size:12px;"></i>
                </a>
            @else
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-cta">
                        Buat akun gratis <i class="fas fa-arrow-right" style="font-size:12px;"></i>
                    </a>
                @endif
            @endauth
        </div>
    </div>
</div>

{{-- ── FOOTER ── --}}
<footer style="border-top: 1px solid var(--border); padding: 24px 40px; max-width:1100px; margin: 0 auto; display:flex; align-items:center; justify-content:space-between;">
    <div style="display:flex; align-items:center; gap:7px;">
        <span style="width:6px; height:6px; border-radius:50%; background:var(--accent); display:inline-block;"></span>
        <span style="font-family:'Playfair Display',serif; font-size:14px; color:#B0AFA8;">Inventory</span>
    </div>
    <span style="font-size:12px; color:#B0AFA8;">&copy; {{ date('Y') }} — All rights reserved</span>
</footer>

</body>
</html>