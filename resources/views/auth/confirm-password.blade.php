<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Password — Inventory</title>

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
            min-height: 100vh;
            background: var(--bg);
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            font-size: 15px;
            line-height: 1.6;
            display: flex; align-items: center; justify-content: center;
            padding: 24px;
        }

        /* ── CARD ── */
        .card {
            width: 100%; max-width: 400px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        /* Header */
        .card-header { padding: 36px 36px 0; }

        .icon-circle {
            width: 52px; height: 52px; border-radius: 14px;
            background: #FEF9EC;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; color: #92400E;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 20px; font-weight: 500; color: var(--ink);
            margin-bottom: 8px; letter-spacing: -.2px;
        }

        .card-desc {
            font-size: 13px; color: var(--muted); line-height: 1.7;
        }

        /* User chip */
        .user-chip {
            display: inline-flex; align-items: center; gap: 8px;
            margin-top: 14px;
            padding: 6px 12px 6px 6px; border-radius: 999px;
            background: #F7F6F3; border: 1px solid var(--border);
            font-size: 13px; color: var(--ink); font-weight: 500;
        }
        .user-chip-avatar {
            width: 24px; height: 24px; border-radius: 50%;
            object-fit: cover;
        }

        /* Body */
        .card-body { padding: 28px 36px 36px; }

        /* Field */
        .field { margin-bottom: 20px; }

        .field-label {
            display: block;
            font-size: 11px; font-weight: 500; letter-spacing: .06em;
            text-transform: uppercase; color: var(--muted);
            margin-bottom: 7px;
        }

        .field-password-wrap { position: relative; }

        .field-input {
            width: 100%; height: 44px;
            padding: 0 44px 0 14px;
            border: 1px solid var(--border); border-radius: 10px;
            font-size: 14px; color: var(--ink); background: #F7F6F3;
            outline: none; font-family: inherit;
            transition: border-color .15s, background .15s, box-shadow .15s;
        }
        .field-input:focus {
            border-color: var(--accent); background: var(--surface);
            box-shadow: 0 0 0 3px rgba(42,107,90,.08);
        }
        .field-input::placeholder { color: #C0BFB8; }
        .field-input.is-error { border-color: #B91C1C; }

        .btn-toggle-pw {
            position: absolute; right: 0; top: 0; bottom: 0;
            width: 44px; background: none; border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: var(--muted); font-size: 13px; transition: color .15s;
        }
        .btn-toggle-pw:hover { color: var(--ink); }

        .field-error {
            font-size: 12px; color: #B91C1C; margin-top: 5px;
            display: flex; align-items: center; gap: 5px;
        }
        .field-error i { font-size: 10px; }

        /* Submit */
        .btn-confirm {
            width: 100%; height: 44px;
            background: var(--accent); color: #fff; border: none;
            border-radius: 10px; font-size: 14px; font-weight: 500;
            cursor: pointer; font-family: inherit;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: background .15s, transform .1s;
        }
        .btn-confirm:hover  { background: #215748; }
        .btn-confirm:active { transform: scale(.99); }

        /* Brand footer */
        .card-footer {
            padding: 0 36px 24px;
            display: flex; align-items: center; gap: 7px;
            border-top: 1px solid var(--border);
            padding-top: 16px; margin: 0 36px 24px;
        }
        .brand-dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: var(--accent); flex-shrink: 0;
        }
        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 14px; font-weight: 500;
            color: #B0AFA8; letter-spacing: -.2px;
        }
        .secure-badge {
            margin-left: auto;
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 11px; color: #B0AFA8;
        }
        .secure-badge i { font-size: 10px; }
    </style>
</head>
<body>

<div class="card">

    <div class="card-header">
        <div class="icon-circle">
            <i class="fas fa-shield-halved"></i>
        </div>
        <h1 class="card-title">Konfirmasi password</h1>
        <p class="card-desc">
            Anda memasuki area aman. Masukkan password untuk melanjutkan.
        </p>
        <div class="user-chip">
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&size=48&background=2A6B5A&color=fff"
                 class="user-chip-avatar" alt="avatar">
            {{ Auth::user()->name }}
        </div>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div class="field">
                <label for="password" class="field-label">Password</label>
                <div class="field-password-wrap">
                    <input id="password" type="password" name="password"
                           class="field-input {{ $errors->get('password') ? 'is-error' : '' }}"
                           placeholder="••••••••"
                           required autocomplete="current-password"
                           autofocus>
                    <button type="button" class="btn-toggle-pw" id="togglePw">
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </button>
                </div>
                @foreach ($errors->get('password') as $message)
                    <p class="field-error">
                        <i class="fas fa-circle-exclamation"></i>{{ $message }}
                    </p>
                @endforeach
            </div>

            <button type="submit" class="btn-confirm">
                <i class="fas fa-shield-halved" style="font-size:13px;"></i>
                Konfirmasi & Lanjutkan
            </button>

        </form>
    </div>

    <div class="card-footer">
        <span class="brand-dot"></span>
        <span class="brand-name">Inventory</span>
        <span class="secure-badge">
            <i class="fas fa-lock"></i> Sesi aman
        </span>
    </div>

</div>

<script>
    const togglePw   = document.getElementById('togglePw');
    const pwInput    = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    togglePw.addEventListener('click', () => {
        const show   = pwInput.type === 'password';
        pwInput.type = show ? 'text' : 'password';
        toggleIcon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
    });
</script>

</body>
</html>