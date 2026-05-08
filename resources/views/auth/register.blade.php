<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Inventory</title>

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

        .panel-left-content { position: relative; z-index: 1; }

        .panel-tagline {
            font-size: 30px; font-weight: 300; color: #fff;
            line-height: 1.35; letter-spacing: -.4px;
            margin-bottom: 16px;
        }
        .panel-tagline strong { font-weight: 500; color: #5DCAA5; }

        .panel-steps { margin-top: 32px; display: flex; flex-direction: column; gap: 14px; }
        .panel-step {
            display: flex; align-items: flex-start; gap: 12px;
        }
        .step-num {
            width: 22px; height: 22px; border-radius: 50%;
            background: rgba(93,202,165,.15); border: 1px solid rgba(93,202,165,.3);
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 500; color: #5DCAA5;
            flex-shrink: 0; margin-top: 2px;
        }
        .step-text {
            font-size: 13px; color: rgba(255,255,255,.5); line-height: 1.5;
        }
        .step-text strong { color: rgba(255,255,255,.8); font-weight: 500; }

        .panel-left-footer {
            font-size: 12px; color: rgba(255,255,255,.25);
            position: relative; z-index: 1;
        }

        /* ── RIGHT PANEL ── */
        .panel-right {
            display: flex; align-items: center; justify-content: center;
            padding: 48px 40px;
            background: var(--bg);
            overflow-y: auto;
        }

        .register-box { width: 100%; max-width: 400px; }

        .register-heading { margin-bottom: 28px; }
        .register-heading h1 {
            font-size: 22px; font-weight: 500; color: var(--ink); margin-bottom: 4px;
        }
        .register-heading p { font-size: 13px; color: var(--muted); }

        /* Form */
        .field { margin-bottom: 16px; }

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
        .field-input.is-error { border-color: #B91C1C; }

        /* password toggle */
        .field-password-wrap { position: relative; }
        .field-password-wrap .field-input { padding-right: 44px; }
        .btn-toggle-pw {
            position: absolute; right: 0; top: 0; bottom: 0;
            width: 44px; background: none; border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: var(--muted); font-size: 13px; transition: color .15s;
        }
        .btn-toggle-pw:hover { color: var(--ink); }

        /* Password strength */
        .pw-strength {
            margin-top: 7px; display: flex; gap: 4px; align-items: center;
        }
        .pw-bar {
            height: 3px; flex: 1; border-radius: 2px;
            background: var(--border); transition: background .25s;
        }
        .pw-bar.weak   { background: #E24B4A; }
        .pw-bar.medium { background: #EF9F27; }
        .pw-bar.strong { background: #2A6B5A; }
        .pw-strength-label {
            font-size: 11px; color: var(--muted); min-width: 48px; text-align: right;
        }

        .field-error {
            font-size: 12px; color: #B91C1C; margin-top: 5px;
            display: flex; align-items: center; gap: 5px;
        }
        .field-error i { font-size: 10px; }

        /* divider */
        .form-divider {
            border: none; border-top: 1px solid rgba(26,26,24,.07); margin: 20px 0;
        }

        /* Submit */
        .btn-register {
            width: 100%; height: 44px;
            background: var(--accent); color: #fff; border: none;
            border-radius: 10px; font-size: 14px; font-weight: 500;
            cursor: pointer; font-family: inherit;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: background .15s, transform .1s;
            margin-bottom: 16px;
        }
        .btn-register:hover  { background: #215748; }
        .btn-register:active { transform: scale(.99); }

        .login-link {
            text-align: center; font-size: 13px; color: var(--muted);
        }
        .login-link a {
            color: var(--accent); text-decoration: none; font-weight: 500;
            transition: color .15s;
        }
        .login-link a:hover { color: #215748; }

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
                Mulai kelola<br>
                inventaris <strong>hari ini.</strong>
            </p>

            <div class="panel-steps">
                <div class="panel-step">
                    <span class="step-num">1</span>
                    <p class="step-text"><strong>Buat akun</strong> — isi nama, email, dan password Anda.</p>
                </div>
                <div class="panel-step">
                    <span class="step-num">2</span>
                    <p class="step-text"><strong>Tambah kategori</strong> — kelompokkan produk dengan mudah.</p>
                </div>
                <div class="panel-step">
                    <span class="step-num">3</span>
                    <p class="step-text"><strong>Pantau stok</strong> — lihat semua data dari satu dashboard.</p>
                </div>
            </div>
        </div>

        <p class="panel-left-footer">&copy; {{ date('Y') }} Inventory App</p>
    </div>

    {{-- ── RIGHT ── --}}
    <div class="panel-right">
        <div class="register-box">

            <div class="register-heading">
                <h1>Buat akun baru</h1>
                <p>Isi formulir di bawah untuk memulai.</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Name --}}
                <div class="field">
                    <label for="name" class="field-label">Nama Lengkap</label>
                    <input id="name" type="text" name="name"
                           class="field-input {{ $errors->get('name') ? 'is-error' : '' }}"
                           value="{{ old('name') }}"
                           placeholder="Nama Anda"
                           required autofocus autocomplete="name">
                    @foreach ($errors->get('name') as $message)
                        <p class="field-error"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                    @endforeach
                </div>

                {{-- Email --}}
                <div class="field">
                    <label for="email" class="field-label">Email</label>
                    <input id="email" type="email" name="email"
                           class="field-input {{ $errors->get('email') ? 'is-error' : '' }}"
                           value="{{ old('email') }}"
                           placeholder="nama@email.com"
                           required autocomplete="username">
                    @foreach ($errors->get('email') as $message)
                        <p class="field-error"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                    @endforeach
                </div>

                <hr class="form-divider">

                {{-- Password --}}
                <div class="field">
                    <label for="password" class="field-label">Password</label>
                    <div class="field-password-wrap">
                        <input id="password" type="password" name="password"
                               class="field-input {{ $errors->get('password') ? 'is-error' : '' }}"
                               placeholder="Min. 8 karakter"
                               required autocomplete="new-password">
                        <button type="button" class="btn-toggle-pw" id="togglePw1">
                            <i class="fas fa-eye" id="toggleIcon1"></i>
                        </button>
                    </div>
                    <div class="pw-strength" id="pwStrength" style="display:none;">
                        <div class="pw-bar" id="bar1"></div>
                        <div class="pw-bar" id="bar2"></div>
                        <div class="pw-bar" id="bar3"></div>
                        <span class="pw-strength-label" id="pwLabel"></span>
                    </div>
                    @foreach ($errors->get('password') as $message)
                        <p class="field-error"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                    @endforeach
                </div>

                {{-- Confirm Password --}}
                <div class="field">
                    <label for="password_confirmation" class="field-label">Konfirmasi Password</label>
                    <div class="field-password-wrap">
                        <input id="password_confirmation" type="password" name="password_confirmation"
                               class="field-input {{ $errors->get('password_confirmation') ? 'is-error' : '' }}"
                               placeholder="Ulangi password"
                               required autocomplete="new-password">
                        <button type="button" class="btn-toggle-pw" id="togglePw2">
                            <i class="fas fa-eye" id="toggleIcon2"></i>
                        </button>
                    </div>
                    @foreach ($errors->get('password_confirmation') as $message)
                        <p class="field-error"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                    @endforeach
                </div>

                <button type="submit" class="btn-register">
                    Buat Akun <i class="fas fa-arrow-right" style="font-size:12px;"></i>
                </button>

                <p class="login-link">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
                </p>

            </form>
        </div>
    </div>

</div>

<script>
    // Toggle password visibility
    function makeToggle(btnId, iconId, inputId) {
        document.getElementById(btnId).addEventListener('click', () => {
            const input = document.getElementById(inputId);
            const icon  = document.getElementById(iconId);
            const show  = input.type === 'password';
            input.type      = show ? 'text' : 'password';
            icon.className  = show ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    }
    makeToggle('togglePw1', 'toggleIcon1', 'password');
    makeToggle('togglePw2', 'toggleIcon2', 'password_confirmation');

    // Password strength indicator
    const pwInput    = document.getElementById('password');
    const pwStrength = document.getElementById('pwStrength');
    const bars       = [document.getElementById('bar1'), document.getElementById('bar2'), document.getElementById('bar3')];
    const pwLabel    = document.getElementById('pwLabel');

    pwInput.addEventListener('input', () => {
        const val = pwInput.value;
        if (!val) { pwStrength.style.display = 'none'; return; }
        pwStrength.style.display = 'flex';

        let score = 0;
        if (val.length >= 8)              score++;
        if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
        if (/[0-9]/.test(val) || /[^A-Za-z0-9]/.test(val)) score++;

        const levels = ['weak', 'medium', 'strong'];
        const labels = ['Lemah', 'Sedang', 'Kuat'];

        bars.forEach((b, i) => {
            b.className = 'pw-bar ' + (i < score ? levels[score - 1] : '');
        });
        pwLabel.textContent = labels[score - 1] || '';
    });
</script>

</body>
</html>