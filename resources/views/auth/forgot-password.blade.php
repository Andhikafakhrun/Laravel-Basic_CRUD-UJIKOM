<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password — Inventory</title>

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
            width: 100%; max-width: 420px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        /* Icon header */
        .card-icon-header {
            padding: 36px 36px 0;
            display: flex; flex-direction: column; align-items: flex-start;
        }

        .icon-circle {
            width: 48px; height: 48px; border-radius: 14px;
            background: #EAF3EF;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: var(--accent);
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 20px; font-weight: 500; color: var(--ink);
            margin-bottom: 6px; letter-spacing: -.2px;
        }

        .card-desc {
            font-size: 13px; color: var(--muted); line-height: 1.65;
        }

        /* Body */
        .card-body { padding: 28px 36px 36px; }

        /* Session status */
        .inv-alert-success {
            display: flex; align-items: flex-start; gap: 10px;
            padding: 13px 15px; border-radius: 10px; margin-bottom: 20px;
            background: #EAF3EF; border: 1px solid #B5D9CE;
            font-size: 13px; color: #1A5C49; line-height: 1.5;
        }
        .inv-alert-success i { margin-top: 1px; flex-shrink: 0; font-size: 13px; }

        /* Field */
        .field { margin-bottom: 20px; }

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

        .field-error {
            font-size: 12px; color: #B91C1C; margin-top: 5px;
            display: flex; align-items: center; gap: 5px;
        }
        .field-error i { font-size: 10px; }

        /* Submit */
        .btn-submit {
            width: 100%; height: 44px;
            background: var(--accent); color: #fff; border: none;
            border-radius: 10px; font-size: 14px; font-weight: 500;
            cursor: pointer; font-family: inherit;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: background .15s, transform .1s;
            margin-bottom: 20px;
        }
        .btn-submit:hover  { background: #215748; }
        .btn-submit:active { transform: scale(.99); }

        /* Back link */
        .back-link {
            display: flex; align-items: center; justify-content: center; gap: 7px;
            font-size: 13px; color: var(--muted); text-decoration: none;
            transition: color .15s;
        }
        .back-link:hover { color: var(--ink); }
        .back-link i { font-size: 11px; }

        /* Brand footer */
        .card-footer {
            padding: 0 36px 28px;
            display: flex; align-items: center; gap: 7px;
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
    </style>
</head>
<body>

<div class="card">

    <div class="card-icon-header">
        <div class="icon-circle">
            <i class="fas fa-lock-open"></i>
        </div>
        <h1 class="card-title">Lupa password?</h1>
        <p class="card-desc">
            Masukkan email Anda dan kami akan mengirimkan tautan untuk mengatur ulang password.
        </p>
    </div>

    <div class="card-body">

        {{-- Session status --}}
        @if (session('status'))
            <div class="inv-alert-success">
                <i class="fas fa-circle-check"></i>
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="field">
                <label for="email" class="field-label">Alamat Email</label>
                <input id="email" type="email" name="email"
                       class="field-input {{ $errors->get('email') ? 'is-error' : '' }}"
                       value="{{ old('email') }}"
                       placeholder="nama@email.com"
                       required autofocus>
                @foreach ($errors->get('email') as $message)
                    <p class="field-error">
                        <i class="fas fa-circle-exclamation"></i>{{ $message }}
                    </p>
                @endforeach
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-paper-plane" style="font-size:13px;"></i>
                Kirim Tautan Reset
            </button>

            <a href="{{ route('login') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Kembali ke halaman login
            </a>

        </form>
    </div>

    <div class="card-footer">
        <span class="brand-dot"></span>
        <span class="brand-name">Inventory</span>
    </div>

</div>

</body>
</html>