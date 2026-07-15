<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun | Sipegawai</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Outfit', sans-serif;
            height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* ── LEFT PANEL ── */
        .left-panel {
            flex: 0 0 45%;
            background: linear-gradient(135deg, #6a11cb 0%, #8e44ad 40%, #e96c3c 100%);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 60px;
            overflow: hidden;
        }

        .blob {
            position: absolute;
            border-radius: 50px;
            opacity: 0.35;
        }
        .blob-1 { width: 180px; height: 60px; background: #f97316; bottom: 100px; left: 60px;  transform: rotate(-30deg); animation: float1 4s ease-in-out infinite; }
        .blob-2 { width: 120px; height: 40px; background: #fb923c; bottom: 50px;  left: 180px; transform: rotate(-30deg); animation: float1 4s ease-in-out infinite 0.5s; }
        .blob-3 { width:  90px; height: 30px; background: #fdba74; bottom: 20px;  left: 100px; transform: rotate(-30deg); animation: float1 4s ease-in-out infinite 1s; }
        .blob-4 { width: 220px; height: 70px; background: #f97316; bottom: 160px; left: -30px; transform: rotate(-30deg); opacity: 0.25; animation: float2 5s ease-in-out infinite; }
        .blob-5 { width: 100px; height: 35px; background: #fbbf24; bottom: 250px; left: 280px; transform: rotate(-30deg); opacity: 0.2;  animation: float2 5s ease-in-out infinite 1s; }
        .blob-6 { width: 140px; height: 45px; background: #c084fc; top: 120px; right: -30px; transform: rotate(20deg); opacity: 0.3; animation: float1 6s ease-in-out infinite 2s; }

        @keyframes float1 {
            0%, 100% { transform: rotate(-30deg) translateY(0px); }
            50%       { transform: rotate(-30deg) translateY(-12px); }
        }
        @keyframes float2 {
            0%, 100% { transform: rotate(-30deg) translateY(0px); }
            50%       { transform: rotate(-30deg) translateY(-8px); }
        }

        .left-panel .logo-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 40px;
            z-index: 1;
        }
        .left-panel .logo-wrap i   { font-size: 2rem; color: #fff; }
        .left-panel .logo-wrap span { font-size: 1.4rem; font-weight: 700; color: #fff; letter-spacing: 0.5px; }

        .left-panel h1 {
            font-size: 2.4rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.25;
            z-index: 1;
            margin-bottom: 20px;
        }

        .left-panel p {
            color: rgba(255,255,255,0.8);
            font-size: 0.95rem;
            max-width: 340px;
            z-index: 1;
            line-height: 1.7;
        }

        .perks { list-style: none; margin-top: 32px; z-index: 1; }
        .perks li {
            color: rgba(255,255,255,0.9);
            font-size: 0.9rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .perks li i { color: #fbbf24; font-size: 1rem; flex-shrink: 0; }

        /* ── RIGHT PANEL ── */
        .right-panel {
            flex: 1;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 50px 50px;
            overflow-y: auto;
        }

        .form-box {
            width: 100%;
            max-width: 380px;
        }

        .form-title {
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #7c3aed;
            text-align: center;
            margin-bottom: 28px;
        }

        /* pill inputs */
        .input-pill {
            position: relative;
            margin-bottom: 16px;
        }

        .input-pill .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #bbb;
            font-size: 1.05rem;
            pointer-events: none;
        }

        .input-pill input {
            width: 100%;
            padding: 13px 44px 13px 46px;
            border: 1.5px solid #e8e8e8;
            border-radius: 50px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            color: #333;
            background: #fafafa;
            outline: none;
            transition: border-color 0.25s, box-shadow 0.25s;
        }

        .input-pill input:focus {
            border-color: #7c3aed;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
        }

        .input-pill input.is-invalid { border-color: #ef4444; }

        .toggle-pw {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #bbb;
            font-size: 1rem;
            background: none;
            border: none;
            padding: 0;
            transition: color 0.2s;
        }
        .toggle-pw:hover { color: #7c3aed; }

        .form-error {
            color: #ef4444;
            font-size: 0.8rem;
            margin-top: -10px;
            margin-bottom: 12px;
            padding-left: 16px;
        }

        /* password strength bar */
        .strength-bar {
            display: flex;
            gap: 5px;
            margin-top: -8px;
            margin-bottom: 14px;
            padding-left: 6px;
        }
        .strength-bar span {
            height: 4px;
            flex: 1;
            border-radius: 2px;
            background: #e8e8e8;
            transition: background 0.3s;
        }
        .strength-label {
            font-size: 0.75rem;
            padding-left: 6px;
            margin-bottom: 12px;
            color: #aaa;
        }

        .btn-register {
            width: 100%;
            padding: 13px;
            border-radius: 50px;
            background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
            transition: opacity 0.25s, transform 0.2s;
            margin-top: 6px;
        }
        .btn-register:hover  { opacity: 0.9; transform: translateY(-1px); }
        .btn-register:active { transform: translateY(0); }

        .form-footer {
            text-align: center;
            margin-top: 22px;
            font-size: 0.88rem;
            color: #888;
        }
        .form-footer a { color: #7c3aed; font-weight: 600; text-decoration: none; }
        .form-footer a:hover { text-decoration: underline; }

        .info-badge {
            background: #f5f3ff;
            border: 1px solid #ede9fe;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.82rem;
            color: #7c3aed;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 20px;
        }
        .info-badge i { font-size: 0.95rem; flex-shrink: 0; margin-top: 1px; }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { padding: 40px 28px; }
        }
    </style>
</head>
<body>

    <!-- ── LEFT PANEL ── -->
    <div class="left-panel">
        <div class="logo-wrap">
            <i class="bi bi-building"></i>
            <span>SIPegawai</span>
        </div>
        <h1>Buat Akun<br>Baru Anda</h1>
        <p>Daftarkan diri Anda untuk mendapatkan akses ke Sistem Informasi Kepegawaian.</p>

        <ul class="perks">
            <li><i class="bi bi-check-circle-fill"></i> Akses data kepegawaian secara real-time</li>
            <li><i class="bi bi-check-circle-fill"></i> Pantau penugasan jabatan dengan mudah</li>
            <li><i class="bi bi-check-circle-fill"></i> Dashboard informatif & responsif</li>
        </ul>

        <!-- Animated blobs -->
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
        <div class="blob blob-4"></div>
        <div class="blob blob-5"></div>
        <div class="blob blob-6"></div>
    </div>

    <!-- ── RIGHT PANEL ── -->
    <div class="right-panel">
        <div class="form-box">

            <p class="form-title">Daftar Akun</p>

            <div class="info-badge">
                <i class="bi bi-info-circle-fill"></i>
                <span>Akun baru akan memiliki akses <strong>hanya baca</strong>. Hubungi admin untuk hak akses penuh.</span>
            </div>

            <form action="{{ route('register.post') }}" method="POST" novalidate id="registerForm">
                @csrf

                {{-- Username --}}
                <div class="input-pill">
                    <i class="bi bi-person input-icon"></i>
                    <input
                        type="text"
                        name="username"
                        id="username"
                        placeholder="Username"
                        value="{{ old('username') }}"
                        class="{{ $errors->has('username') ? 'is-invalid' : '' }}"
                        autocomplete="username"
                        required
                    >
                </div>
                @if($errors->has('username'))
                    <p class="form-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first('username') }}</p>
                @endif

                {{-- Email --}}
                <div class="input-pill">
                    <i class="bi bi-envelope input-icon"></i>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        placeholder="Email"
                        value="{{ old('email') }}"
                        class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                        autocomplete="email"
                        required
                    >
                </div>
                @if($errors->has('email'))
                    <p class="form-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first('email') }}</p>
                @endif

                {{-- Password --}}
                <div class="input-pill">
                    <i class="bi bi-lock input-icon"></i>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Password (min. 6 karakter)"
                        class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="toggle-pw" id="togglePw1">
                        <i class="bi bi-eye" id="togglePw1Icon"></i>
                    </button>
                </div>
                @if($errors->has('password'))
                    <p class="form-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first('password') }}</p>
                @endif

                <!-- Strength bar -->
                <div class="strength-bar" id="strengthBar">
                    <span id="s1"></span><span id="s2"></span><span id="s3"></span><span id="s4"></span>
                </div>
                <p class="strength-label" id="strengthLabel">Masukkan password</p>

                {{-- Confirm Password --}}
                <div class="input-pill">
                    <i class="bi bi-shield-lock input-icon"></i>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        placeholder="Konfirmasi Password"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="toggle-pw" id="togglePw2">
                        <i class="bi bi-eye" id="togglePw2Icon"></i>
                    </button>
                </div>

                <button type="submit" class="btn-register">
                    <i class="bi bi-person-plus me-2"></i>Buat Akun
                </button>
            </form>

            <div class="form-footer">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ── Toggle password 1
        document.getElementById('togglePw1').addEventListener('click', function () {
            const input = document.getElementById('password');
            const icon  = document.getElementById('togglePw1Icon');
            const show  = input.type === 'password';
            input.type  = show ? 'text' : 'password';
            icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });

        // ── Toggle password 2
        document.getElementById('togglePw2').addEventListener('click', function () {
            const input = document.getElementById('password_confirmation');
            const icon  = document.getElementById('togglePw2Icon');
            const show  = input.type === 'password';
            input.type  = show ? 'text' : 'password';
            icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });

        // ── Password strength indicator
        const pwInput  = document.getElementById('password');
        const bars     = [document.getElementById('s1'), document.getElementById('s2'),
                          document.getElementById('s3'), document.getElementById('s4')];
        const label    = document.getElementById('strengthLabel');
        const colors   = ['#ef4444', '#f97316', '#eab308', '#22c55e'];
        const labels   = ['Sangat Lemah', 'Lemah', 'Cukup', 'Kuat'];

        pwInput.addEventListener('input', function () {
            const v = this.value;
            let score = 0;
            if (v.length >= 6)               score++;
            if (v.length >= 10)              score++;
            if (/[A-Z]/.test(v) && /[0-9]/.test(v)) score++;
            if (/[^A-Za-z0-9]/.test(v))     score++;

            bars.forEach((b, i) => {
                b.style.background = i < score ? colors[score - 1] : '#e8e8e8';
            });

            label.textContent  = v.length === 0 ? 'Masukkan password' : labels[score - 1] || 'Sangat Lemah';
            label.style.color  = v.length === 0 ? '#aaa' : colors[score - 1] || '#ef4444';
        });
    </script>
</body>
</html>
