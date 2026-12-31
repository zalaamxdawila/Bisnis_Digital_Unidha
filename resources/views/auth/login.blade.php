<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — S1 Bisnis Digital UNIDHA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f1e33;
            padding: 20px;
        }
        .login-container {
            width: 100%;
            max-width: 420px;
        }
        .login-brand {
            text-align: center;
            margin-bottom: 28px;
        }
        .login-brand-mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 54px;
            height: 54px;
            background: #1b365d;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 12px;
            color: #e5c687;
            font-weight: 800;
            font-size: 18px;
            margin-bottom: 14px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.22);
        }
        .login-brand h1 {
            color: #fff;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .login-brand p {
            color: rgba(255,255,255,.65);
            font-size: 13px;
            margin-top: 4px;
        }
        /* Minimal Neumorphic Card */
        .login-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 36px 32px;
            box-shadow: 0 20px 50px rgba(0,0,0,.25), 0 0 0 1px rgba(255,255,255,0.1);
        }
        .login-card h2 {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }
        .login-card .subtitle {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 24px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-group input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #dce1e8;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: #111827;
            background: #ffffff;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }
        .form-group input:focus {
            border-color: #1b365d;
            box-shadow: 0 0 0 3px rgba(27,54,93,.14);
            background: #fff;
        }
        .password-wrap {
            position: relative;
        }
        .password-wrap input {
            padding-right: 44px;
        }
        .toggle-pw-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 4px;
            display: inline-flex;
            align-items: center;
        }
        .toggle-pw-btn:hover { color: #1b365d; }
        .form-group input.is-invalid {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.12);
        }
        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
        }
        .form-check input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #1b365d;
            cursor: pointer;
        }
        .form-check label {
            font-size: 13px;
            color: #64748b;
            cursor: pointer;
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background: #1b365d;
            color: #fff;
            border: 1px solid #1b365d;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(15, 30, 51, 0.2);
            transition: background .15s, transform .15s, box-shadow .2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-login:hover {
            background: #132847;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(15, 30, 51, 0.28);
        }
        .btn-login:active {
            transform: translateY(0);
            box-shadow: inset 1px 1px 3px rgba(0,0,0,0.2);
        }
        .error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 18px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .error-box .error-icon {
            flex-shrink: 0;
            color: #ef4444;
            margin-top: 1px;
        }
        .error-box ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .error-box li {
            font-size: 13px;
            color: #dc2626;
            line-height: 1.5;
        }
        .login-footer {
            text-align: center;
            margin-top: 24px;
        }
        .login-footer a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: rgba(255,255,255,.7);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: color .2s;
        }
        .login-footer a:hover {
            color: #fff;
        }
        @media (max-width: 480px) {
            .login-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-brand">
            <div class="login-brand-mark">BD</div>
            <h1>Bisnis Digital UNIDHA</h1>
            <p>Panel Administrasi Website</p>
        </div>

        <div class="login-card">
            <h2>Masuk ke Dashboard</h2>
            <p class="subtitle">Gunakan akun admin yang telah terdaftar.</p>

            @if($errors->any())
                <div class="error-box">
                    <span class="error-icon">
                        <x-icon name="alert-circle" size="18" />
                    </span>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                           placeholder="admin@unidha.ac.id" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrap">
                        <input type="password" id="password" name="password"
                               placeholder="Masukkan password" required>
                        <button type="button" class="toggle-pw-btn" id="togglePwBtn" aria-label="Tampilkan atau sembunyikan password" title="Lihat password">
                            <x-icon name="eye" size="17" />
                        </button>
                    </div>
                </div>

                <div class="form-check">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn-login">
                    <span>Masuk</span>
                    <x-icon name="arrow-right" size="15" />
                </button>
            </form>
        </div>

        <div class="login-footer">
            <a href="{{ route('home') }}">
                <x-icon name="arrow-left" size="14" />
                <span>Kembali ke Website</span>
            </a>
        </div>
    </div>
    <script>
        const pwInput = document.getElementById('password');
        const togglePwBtn = document.getElementById('togglePwBtn');
        if (pwInput && togglePwBtn) {
            togglePwBtn.addEventListener('click', () => {
                const isHidden = pwInput.type === 'password';
                pwInput.type = isHidden ? 'text' : 'password';
                togglePwBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            });
        }
    </script>
</body>
</html>
