<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500&family=Playfair+Display:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #F7F6F3;
            --surface:   #FFFFFF;
            --accent:    #2A6B5A;
            --accent-lt: #EAF3EF;
            --ink:       #1A1A18;
            --muted:     #7A7A72;
            --border:    rgba(26,26,24,.10);
            --sidebar-w: 240px;
            --nav-h:     60px;
            --radius:    12px;
            --trans:     .2s cubic-bezier(.4,0,.2,1);
        }

        html, body { height: 100%; background: var(--bg); color: var(--ink); font-family: 'DM Sans', sans-serif; font-size: 15px; line-height: 1.6; }

        /* ── SIDEBAR ──────────────────────────────── */
        .sidebar {
            position: fixed; left: 0; top: 0; bottom: 0;
            width: var(--sidebar-w);
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            z-index: 100;
            transition: transform var(--trans);
        }

        .sidebar-brand {
            height: var(--nav-h);
            display: flex; align-items: center; padding: 0 24px;
            border-bottom: 1px solid var(--border);
            text-decoration: none;
        }

        .sidebar-brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 19px; font-weight: 500;
            color: var(--ink); letter-spacing: -.3px;
        }

        .sidebar-brand-dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: var(--accent); margin-right: 9px; flex-shrink: 0;
        }

        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }

        .nav-label {
            font-size: 10px; font-weight: 500; letter-spacing: .08em;
            text-transform: uppercase; color: var(--muted);
            padding: 8px 12px 6px; margin-bottom: 2px;
        }

        .nav-link {
            display: flex; align-items: center; gap: 11px;
            padding: 10px 12px; border-radius: 8px;
            text-decoration: none; color: var(--muted);
            font-size: 14px; font-weight: 400;
            transition: background var(--trans), color var(--trans);
            margin-bottom: 2px;
        }

        .nav-link i { width: 16px; text-align: center; font-size: 13px; flex-shrink: 0; }

        .nav-link:hover { background: var(--bg); color: var(--ink); }

        .nav-link.active {
            background: var(--accent-lt); color: var(--accent); font-weight: 500;
        }

        /* ── NAVBAR ───────────────────────────────── */
        .navbar {
            position: fixed; left: var(--sidebar-w); right: 0; top: 0;
            height: var(--nav-h);
            background: var(--surface); border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 28px; z-index: 90;
        }

        .navbar-left { display: flex; align-items: center; gap: 12px; }

        .btn-menu {
            background: none; border: none; cursor: pointer;
            width: 36px; height: 36px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: var(--muted); transition: background var(--trans), color var(--trans);
        }
        .btn-menu:hover { background: var(--bg); color: var(--ink); }

        .page-title {
            font-size: 15px; font-weight: 500; color: var(--ink);
        }

        .navbar-right { display: flex; align-items: center; gap: 8px; }

        /* ── USER DROPDOWN ────────────────────────── */
        .user-btn {
            display: flex; align-items: center; gap: 9px;
            padding: 5px 10px 5px 5px; border-radius: 999px;
            background: none; border: 1px solid var(--border);
            cursor: pointer; transition: background var(--trans);
            position: relative;
        }
        .user-btn:hover { background: var(--bg); }

        .user-avatar {
            width: 30px; height: 30px; border-radius: 50%;
            object-fit: cover;
        }

        .user-name {
            font-size: 13px; font-weight: 500; color: var(--ink);
        }

        .user-chevron { font-size: 10px; color: var(--muted); }

        .dropdown-menu {
            position: absolute; top: calc(100% + 8px); right: 0;
            width: 220px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: 0 8px 24px rgba(0,0,0,.08);
            padding: 8px;
            display: none; z-index: 200;
        }

        .user-btn:focus-within .dropdown-menu,
        .user-btn:focus .dropdown-menu { display: block; }

        .dropdown-header {
            padding: 10px 10px 12px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 6px;
        }
        .dropdown-header p { font-size: 13px; font-weight: 500; color: var(--ink); }
        .dropdown-header small { font-size: 11px; color: var(--muted); }

        .dropdown-item {
            display: flex; align-items: center; gap: 9px;
            padding: 8px 10px; border-radius: 7px;
            text-decoration: none; color: var(--muted);
            font-size: 13px; cursor: pointer; border: none; background: none; width: 100%;
            transition: background var(--trans), color var(--trans);
        }
        .dropdown-item:hover { background: var(--bg); color: var(--ink); }
        .dropdown-item.danger:hover { background: #fef2f2; color: #b91c1c; }
        .dropdown-item i { width: 14px; text-align: center; font-size: 12px; }

        /* ── CONTENT ──────────────────────────────── */
        .main-content {
            margin-left: var(--sidebar-w);
            padding-top: var(--nav-h);
            min-height: 100vh;
        }

        .content-inner {
            padding: 32px 28px;
            max-width: 1200px;
        }

        /* ── SIDEBAR TOGGLE (mobile) ──────────────── */
        .sidebar.collapsed { transform: translateX(calc(-1 * var(--sidebar-w))); }
        .main-content.expanded { margin-left: 0; }
        .navbar.expanded { left: 0; }

        /* ── ANIMATIONS ───────────────────────────── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .content-inner { animation: fadeUp .3s ease; }

        /* ── SCROLLBAR ────────────────────────────── */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }

        /* ── UTILS ────────────────────────────────── */
        a { text-decoration: none; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(calc(-1 * var(--sidebar-w))); }
            .main-content { margin-left: 0; }
            .navbar { left: 0; }
            .user-name { display: none; }
        }
    </style>
</head>
<body>

    {{-- ── SIDEBAR ── --}}
    <aside class="sidebar" id="sidebar">

        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <span class="sidebar-brand-dot"></span>
            <span class="sidebar-brand-name">Inventory</span>
        </a>

        <nav class="sidebar-nav">
            <p class="nav-label">Menu</p>

            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                Dashboard
            </a>

            <a href="{{ route('categories.index') }}"
               class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="fas fa-folder"></i>
                Kategori
            </a>

            <a href="{{ route('products.index') }}"
               class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="fas fa-box"></i>
                Produk
            </a>
                        <a href="{{ route('activities.index') }}"
               class="nav-link {{ request()->routeIs('activities.*') ? 'active' : '' }}">
                <i class="fas fa-history"></i>
                Aktivitas
            </a>
        </nav>

    </aside>

    {{-- ── NAVBAR ── --}}
    <nav class="navbar" id="navbar">
        <div class="navbar-left">
            <button class="btn-menu" id="menuToggle" aria-label="Toggle sidebar">
                <i class="fas fa-bars" style="font-size:14px;"></i>
            </button>
            <span class="page-title">
                @yield('page-title', 'Dashboard')
            </span>
        </div>

        <div class="navbar-right">
            {{-- User dropdown --}}
            <div class="user-btn" tabindex="0">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&size=60&background=2A6B5A&color=fff"
                     class="user-avatar" alt="avatar">
                <span class="user-name">{{ Auth::user()->name }}</span>
                <i class="fas fa-chevron-down user-chevron"></i>

                <div class="dropdown-menu">
                    <div class="dropdown-header">
                        <p>{{ Auth::user()->name }}</p>
                        <small>{{ Auth::user()->role ?? 'User' }} &middot; since {{ Auth::user()->created_at->format('M Y') }}</small>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="dropdown-item">
                        <i class="fas fa-user-pen"></i> Edit Profile
                    </a>

                    <button class="dropdown-item danger"
                            onclick="document.getElementById('logout-form').submit()">
                        <i class="fas fa-arrow-right-from-bracket"></i> Logout
                    </button>
                </div>
            </div>
        </div>
    </nav>

    {{-- Logout form --}}
    <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">
        @csrf
    </form>

    {{-- ── CONTENT ── --}}
    <main class="main-content" id="mainContent">
        <div class="content-inner">
            @yield('content')
        </div>
    </main>

    <script>
        const toggle   = document.getElementById('menuToggle');
        const sidebar  = document.getElementById('sidebar');
        const main     = document.getElementById('mainContent');
        const navbar   = document.getElementById('navbar');
        let open = window.innerWidth > 768;

        function setOpen(val) {
            open = val;
            sidebar.classList.toggle('collapsed', !open);
            main.classList.toggle('expanded', !open);
            navbar.classList.toggle('expanded', !open);
        }

        toggle.addEventListener('click', () => setOpen(!open));

        if (window.innerWidth <= 768) setOpen(false);

        // Close dropdown when clicking outside
        document.addEventListener('click', e => {
            const btn = document.querySelector('.user-btn');
            if (btn && !btn.contains(e.target)) btn.blur();
        });

        // Active nav highlight from URL
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.href === window.location.href) link.classList.add('active');
        });
    </script>

</body>
</html>