<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Inventory</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500&family=Playfair+Display:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:      #F7F6F3;
            --surface: #FFFFFF;
            --accent:  #2A6B5A;
            --ink:     #1A1A18;
            --muted:   #7A7A72;
            --border:  rgba(26,26,24,.11);
        }

        html, body {
            height: 100%;
            background: var(--bg);
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            font-size: 15px;
            line-height: 1.6;
        }

        /* ── LAYOUT ── */
        .page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ── LEFT PANEL ── */
        .panel-left {
            background: #1A2E28;
            display: flex; flex-direction: column;
            justify-content: space-between;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }

        /* subtle grid texture */
        .panel-left::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .panel-left-brand {
            display: flex; align-items: center; gap: 9px;
            position: relative; z-index: 1;
        }
        .brand-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: #5DCAA5; flex-shrink: 0;
        }
        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 20px; font-weight: 500;
            color: #fff; letter-spacing: -.3px;
        }

        .panel-left-content {
            position: relative; z-index: 1;
        }
        .panel-tagline {
            font-size: 30px; font-weight: 300; color: #fff;
            line-height: 1.35; letter-spacing: -.4px;
            margin-bottom: 16px;
        }
        .panel-tagline strong { font-weight: 500; color: #5DCAA5; }

        .panel-desc {
            font-size: 14px; color: rgba(255,255,255,.5);
            max-width: 300px; line-height: 1.7;
        }

        .panel-left-footer {
            font-size: 12px; color: rgba(255,255,255,.25);
            position: relative; z-index: 1;
        }

        /* ── RIGHT PANEL ── */
        .panel-right {
            display: flex; align-items: center; justify-content: center;
            padding: 48px 40px;
            background: var(--bg);
        }

        .login-box { width: 100%; max-width: 380px; }

        .login-heading {
            margin-bottom: 32px;
        }
        .login-heading h1 {
            font-size: 22px; font-weight: 500; color: var(--ink);
            margin-bottom: 4px;
        }
        .login-heading p {
            font-size: 13px; color: var(--muted);
        }

        /* Session status */
        .session-status {
            padding: 11px 15px; border-radius: 9px; margin-bottom: 20px;
            background: #EAF3EF; border: 1px solid #B5D9CE;
            font-size: 13px; color: #1A5C49;
            display: flex; align-items: center; gap: 8px;
        }

        /* Form */
        .field { margin-bottom: 18px; }

        .field-label {
            display: block;
            font-size: 11px; font-weight: 500; letter-spacing: .06em;
            text-transform: uppercase; color: var(--muted);
            margin-bottom: 7px;
        }

        .field-input {
            width: 100%; height: 44px;
            padding: 0 14px;
            border: 1px solid var(--border); border-radius: 10px;
            font-size: 14px; color: var(--ink); background: var(--surface);
            outline: none; font-family: inherit;
            transition: border-color .15s, box-shadow .15s;
        }
        .field-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(42,107,90,.08);
        }
        .field-input::placeholder { color: #C0BFB8; }

        /* password toggle */
        .field-password-wrap { position: relative; }
        .field-password-wrap .field-input { padding-right: 44px; }
        .btn-toggle-pw {
            position: absolute; right: 0; top: 0; bottom: 0;
            width: 44px; background: none; border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: var(--muted); font-size: 13px;
            transition: color .15s;
        }
        .btn-toggle-pw:hover { color: var(--ink); }

        .field-error {
            font-size: 12px; color: #B91C1C; margin-top: 5px;
            display: flex; align-items: center; gap: 5px;
        }
        .field-error i { font-size: 10px; }

        /* Remember + forgot */
        .form-meta {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px; margin-top: -4px;
        }
        .remember-label {
            display: flex; align-items: center; gap: 8px;
            font-size: 13px; color: var(--muted); cursor: pointer;
        }
        .remember-check {
            width: 16px; height: 16px; border-radius: 4px;
            border: 1px solid var(--border); cursor: pointer;
            accent-color: var(--accent);
        }
        .forgot-link {
            font-size: 13px; color: var(--muted); text-decoration: none;
            transition: color .15s;
        }
        .forgot-link:hover { color: var(--ink); }

        /* Submit */
        .btn-login {
            width: 100%; height: 44px;
            background: var(--accent); color: #fff; border: none;
            border-radius: 10px; font-size: 14px; font-weight: 500;
            cursor: pointer; font-family: inherit;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: background .15s, transform .1s;
        }
        .btn-login:hover  { background: #215748; }
        .btn-login:active { transform: scale(.99); }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .page { grid-template-columns: 1fr; }
            .panel-left { display: none; }
            .panel-right { padding: 32px 24px; align-items: flex-start; padding-top: 60px; }
        }
    </style>
</head>
<body>

<div class="page">

    {{-- ── LEFT ── --}}
    <div class="panel-left">
        <div class="panel-left-brand">
            <span class="brand-dot"></span>
            <span class="brand-name">Inventory</span>
        </div>

        <div class="panel-left-content">
            <p class="panel-tagline">
                Kelola stok<br>
                dengan <strong>lebih cerdas.</strong>
            </p>
            <p class="panel-desc">
                Pantau produk, kategori, dan stok Anda dalam satu tampilan yang bersih dan efisien.
            </p>
        </div>

        <p class="panel-left-footer">&copy; {{ date('Y') }} Inventory App</p>
    </div>

    {{-- ── RIGHT ── --}}
    <div class="panel-right">
        <div class="login-box">

            {{-- Session status --}}
            @if (session('status'))
                <div class="session-status">
                    <i class="fas fa-circle-check" style="font-size:13px;"></i>
                    {{ session('status') }}
                </div>
            @endif

            <div class="login-heading">
                <h1>Selamat datang</h1>
                <p>Masuk untuk melanjutkan ke dashboard.</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="field">
                    <label for="email" class="field-label">Email</label>
                    <input id="email" type="email" name="email"
                           class="field-input"
                           value="{{ old('email') }}"
                           placeholder="nama@email.com"
                           required autofocus autocomplete="username">
                    @foreach ($errors->get('email') as $message)
                        <p class="field-error"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                    @endforeach
                </div>

                {{-- Password --}}
                <div class="field">
                    <label for="password" class="field-label">Password</label>
                    <div class="field-password-wrap">
                        <input id="password" type="password" name="password"
                               class="field-input"
                               placeholder="••••••••"
                               required autocomplete="current-password">
                        <button type="button" class="btn-toggle-pw" id="togglePw" aria-label="Tampilkan password">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                    @foreach ($errors->get('password') as $message)
                        <p class="field-error"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                    @endforeach
                </div>

                {{-- Remember & Forgot --}}
                <div class="form-meta">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" id="remember_me" class="remember-check">
                        Ingat saya
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-login">
                    Masuk <i class="fas fa-arrow-right" style="font-size:12px;"></i>
                </button>

            </form>
        </div>
    </div>

</div>

<script>
    const togglePw   = document.getElementById('togglePw');
    const pwInput    = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    togglePw.addEventListener('click', () => {
        const isHidden = pwInput.type === 'password';
        pwInput.type       = isHidden ? 'text' : 'password';
        toggleIcon.className = isHidden ? 'fas fa-eye-slash' : 'fas fa-eye';
    });
</script>

</body>
</html>