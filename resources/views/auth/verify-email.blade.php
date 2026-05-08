<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email — Inventory</title>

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
            width: 100%; max-width: 440px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        /* Header */
        .card-header {
            padding: 36px 36px 0;
        }

        .icon-circle {
            width: 52px; height: 52px; border-radius: 14px;
            background: #EAF3EF;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; color: var(--accent);
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 20px; font-weight: 500; color: var(--ink);
            margin-bottom: 8px; letter-spacing: -.2px;
        }

        .card-desc {
            font-size: 13px; color: var(--muted); line-height: 1.7;
        }

        /* Email chip */
        .email-chip {
            display: inline-flex; align-items: center; gap: 7px;
            margin-top: 14px;
            padding: 7px 13px; border-radius: 999px;
            background: #F7F6F3; border: 1px solid var(--border);
            font-size: 13px; color: var(--ink); font-weight: 500;
        }
        .email-chip i { font-size: 11px; color: var(--muted); }

        /* Body */
        .card-body { padding: 28px 36px; }

        /* Alert sent */
        .inv-alert-success {
            display: flex; align-items: flex-start; gap: 10px;
            padding: 13px 15px; border-radius: 10px; margin-bottom: 20px;
            background: #EAF3EF; border: 1px solid #B5D9CE;
            font-size: 13px; color: #1A5C49; line-height: 1.5;
        }
        .inv-alert-success i { margin-top: 1px; flex-shrink: 0; }

        /* Steps */
        .steps {
            display: flex; flex-direction: column; gap: 10px;
            margin-bottom: 24px;
            padding: 16px;
            background: #F7F6F3; border-radius: 10px;
            border: 1px solid var(--border);
        }
        .step {
            display: flex; align-items: flex-start; gap: 10px;
            font-size: 13px; color: var(--muted);
        }
        .step-dot {
            width: 18px; height: 18px; border-radius: 50%;
            background: #fff; border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            font-size: 10px; color: var(--muted);
            flex-shrink: 0; margin-top: 2px;
        }

        /* Buttons */
        .btn-resend {
            width: 100%; height: 44px;
            background: var(--accent); color: #fff; border: none;
            border-radius: 10px; font-size: 14px; font-weight: 500;
            cursor: pointer; font-family: inherit;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: background .15s, transform .1s;
            margin-bottom: 12px;
        }
        .btn-resend:hover  { background: #215748; }
        .btn-resend:active { transform: scale(.99); }

        .btn-logout {
            width: 100%; height: 40px;
            background: none; border: 1px solid var(--border);
            border-radius: 10px; font-size: 13px; color: var(--muted);
            cursor: pointer; font-family: inherit;
            display: flex; align-items: center; justify-content: center; gap: 7px;
            transition: background .15s, color .15s;
        }
        .btn-logout:hover { background: #F7F6F3; color: var(--ink); }

        /* Brand footer */
        .card-footer {
            padding: 0 36px 24px;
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

    <div class="card-header">
        <div class="icon-circle">
            <i class="fas fa-envelope"></i>
        </div>
        <h1 class="card-title">Verifikasi email Anda</h1>
        <p class="card-desc">
            Kami telah mengirimkan tautan verifikasi ke email Anda.
            Silakan cek kotak masuk dan klik tautan tersebut untuk mengaktifkan akun.
        </p>
        <div class="email-chip">
            <i class="fas fa-at"></i>
            {{ Auth::user()->email }}
        </div>
    </div>

    <div class="card-body">

        {{-- Sent alert --}}
        @if (session('status') == 'verification-link-sent')
            <div class="inv-alert-success">
                <i class="fas fa-circle-check"></i>
                Tautan verifikasi baru telah dikirim ke email Anda.
            </div>
        @endif

        {{-- Steps --}}
        <div class="steps">
            <div class="step">
                <span class="step-dot"><i class="fas fa-inbox"></i></span>
                Buka kotak masuk email Anda
            </div>
            <div class="step">
                <span class="step-dot"><i class="fas fa-envelope-open"></i></span>
                Cari email dari Inventory
            </div>
            <div class="step">
                <span class="step-dot"><i class="fas fa-arrow-pointer"></i></span>
                Klik tautan "Verifikasi Email"
            </div>
        </div>

        {{-- Resend --}}
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-resend">
                <i class="fas fa-rotate-right" style="font-size:12px;"></i>
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fas fa-arrow-right-from-bracket" style="font-size:12px;"></i>
                Keluar dari akun
            </button>
        </form>

    </div>

    <div class="card-footer">
        <span class="brand-dot"></span>
        <span class="brand-name">Inventory</span>
    </div>

</div>

</body>
</html>