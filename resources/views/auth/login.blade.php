<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIAKAD &mdash; Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f4ff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ── Card wrapper ── */
        .card {
            display: flex;
            width: 780px;
            min-height: 440px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(30, 40, 100, .18);
        }

        /* ── Left panel ── */
        .card__left {
            background: linear-gradient(145deg, #1a2160 60%, #2d3a9e 100%);
            flex: 0 0 320px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 28px;
            position: relative;
            overflow: hidden;
        }

        .dot-grid {
            position: absolute;
            top: 22px;
            left: 22px;
            display: grid;
            grid-template-columns: repeat(5, 6px);
            gap: 6px;
        }
        .dot-grid span {
            width: 5px; height: 5px;
            border-radius: 50%;
            background: rgba(255,255,255,.22);
            display: block;
        }

        .card__left::before {
            content: '';
            position: absolute;
            bottom: -30px; right: -30px;
            width: 120px; height: 120px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
        }

        .illus-wrap { width: 160px; height: 160px; margin-bottom: 28px; }
        .illus-wrap svg { width: 100%; height: 100%; }

        .card__left p {
            color: rgba(255,255,255,.75);
            font-size: 12.5px;
            font-weight: 500;
            text-align: center;
            line-height: 1.6;
        }

        /* ── Right panel ── */
        .card__right {
            flex: 1;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px 52px;
        }

        .brand { font-size: 24px; font-weight: 700; color: #1a2160; letter-spacing: 1.5px; margin-bottom: 4px; }
        .brand span { color: #e94444; }
        .welcome { font-size: 13.5px; color: #666; font-weight: 500; margin-bottom: 32px; }

        .field { margin-bottom: 18px; }
        .field label {
            display: block;
            font-size: 10.5px; font-weight: 600;
            letter-spacing: .7px; text-transform: uppercase;
            color: #555; margin-bottom: 6px;
        }
        .field input {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid #dde2f0; border-radius: 10px;
            font-size: 13px; font-family: 'Poppins', sans-serif;
            color: #333; background: #fafbff; outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        .field input:focus {
            border-color: #2d3a9e;
            box-shadow: 0 0 0 3px rgba(45,58,158,.1);
        }
        .field-error { font-size: 11px; color: #e94444; margin-top: 5px; }

        .forgot { text-align: right; margin-top: -10px; margin-bottom: 20px; }
        .forgot a { font-size: 11.5px; color: #2d3a9e; text-decoration: none; font-weight: 500; }
        .forgot a:hover { text-decoration: underline; }

        .remember { display: flex; align-items: center; gap: 8px; margin-bottom: 24px; }
        .remember input[type="checkbox"] { width: 15px; height: 15px; accent-color: #2d3a9e; cursor: pointer; }
        .remember label { font-size: 12px; color: #666; cursor: pointer; user-select: none; }

        .btn-login {
            width: 100%; padding: 12px;
            background: linear-gradient(90deg, #1a2160, #2d3a9e);
            color: #fff; border: none; border-radius: 12px;
            font-size: 14px; font-weight: 600;
            font-family: 'Poppins', sans-serif; letter-spacing: .5px;
            cursor: pointer; transition: opacity .2s, transform .15s;
        }
        .btn-login:hover  { opacity: .88; transform: translateY(-1px); }
        .btn-login:active { opacity: 1;   transform: translateY(0); }

        .session-status {
            background: #e8f5e9; color: #2e7d32;
            border: 1px solid #a5d6a7; border-radius: 8px;
            padding: 10px 14px; font-size: 12.5px; margin-bottom: 18px;
        }

        .register-link { text-align: center; margin-top: 20px; font-size: 12px; color: #888; }
        .register-link a { color: #2d3a9e; font-weight: 600; text-decoration: none; }
        .register-link a:hover { text-decoration: underline; }

        @media (max-width: 700px) {
            .card { flex-direction: column; width: 95%; }
            .card__left { flex: none; min-height: 220px; }
            .card__right { padding: 36px 28px; }
        }
    </style>
</head>
<body>

<div class="card">

    {{-- ── Panel Kiri: Ilustrasi ── --}}
    <div class="card__left">
        <div class="dot-grid">
            @for ($i = 0; $i < 15; $i++) <span></span> @endfor
        </div>

        <div class="illus-wrap">
            <svg viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
                <polygon points="80,28 142,58 80,88 18,58"
                    fill="rgba(255,255,255,0.12)"
                    stroke="rgba(255,255,255,0.5)"
                    stroke-width="2.5" stroke-linejoin="round"/>
                <line x1="142" y1="58" x2="142" y2="88"
                    stroke="rgba(255,255,255,0.5)" stroke-width="2.5" stroke-linecap="round"/>
                <circle cx="142" cy="91" r="4.5" fill="#e94444"/>
                <rect x="50" y="100" width="60" height="11" rx="3" fill="#e94444" opacity=".85"/>
                <rect x="54" y="113" width="52" height="11" rx="3" fill="rgba(255,255,255,0.28)"/>
                <rect x="58" y="126" width="44" height="11" rx="3" fill="#f5c842" opacity=".85"/>
                <line x1="63" y1="100" x2="63" y2="111" stroke="rgba(255,255,255,0.22)" stroke-width="1.5"/>
                <line x1="67" y1="113" x2="67" y2="124" stroke="rgba(30,42,128,0.25)" stroke-width="1.5"/>
                <line x1="71" y1="126" x2="71" y2="137" stroke="rgba(255,255,255,0.22)" stroke-width="1.5"/>
                <circle cx="28"  cy="38"  r="2.5" fill="rgba(255,255,255,0.35)"/>
                <circle cx="132" cy="33"  r="2"   fill="rgba(255,255,255,0.28)"/>
                <circle cx="22"  cy="112" r="1.8" fill="rgba(255,255,255,0.22)"/>
                <circle cx="138" cy="118" r="2.2" fill="rgba(255,200,80,0.5)"/>
            </svg>
        </div>

        <p>Your Learning Journey<br>Starts Here</p>
    </div>

    {{-- ── Panel Kanan: Form Login ── --}}
    <div class="card__right">

        <div class="brand">SIAKAD</div>
        <div class="welcome">Welcome Back !</div>

        {{-- Session status (misal: setelah reset password) --}}
        @if (session('status'))
            <div class="session-status">{{ session('status') }}</div>
        @endif

        {{--
            POST → route('login') dari auth.php (Laravel Breeze/Fortify).
            Setelah login sukses, DashboardController::index() meredirect by role:
              admin     → /admin/dashboard
              dosen     → /dosen/dashboard
              mahasiswa → /mahasiswa/dashboard
        --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div class="field">
                <label for="email">Email ID</label>
                <input id="email" type="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="nama@kampus.ac.id"
                       required autofocus autocomplete="username">
                @error('email')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password"
                       placeholder="••••••••"
                       required autocomplete="current-password">
                @error('password')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Forgot Password → route dari auth.php --}}
            @if (Route::has('password.request'))
                <div class="forgot">
                    <a href="{{ route('password.request') }}">Forgot Password ?</a>
                </div>
            @endif

            {{-- Remember Me --}}
            <div class="remember">
                <input id="remember_me" type="checkbox" name="remember">
                <label for="remember_me">Remember me</label>
            </div>

            <button type="submit" class="btn-login">Log In</button>
        </form>

        {{-- Link Register (tampil hanya jika route 'register' ada di auth.php) --}}
        @if (Route::has('register'))
            <p class="register-link">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar</a>
            </p>
        @endif

    </div>
</div>

</body>
</html>