<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Sipegawai</title>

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
            flex: 0 0 55%;
            background: linear-gradient(135deg, #6a11cb 0%, #8e44ad 40%, #e96c3c 100%);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 60px;
            overflow: hidden;
        }

        /* floating blobs */
        .blob {
            position: absolute;
            border-radius: 50px;
            opacity: 0.35;
        }
        .blob-1 { width: 180px; height: 60px; background: #f97316; bottom: 100px; left: 60px;  transform: rotate(-30deg); animation: float1 4s ease-in-out infinite; }
        .blob-2 { width: 120px; height: 40px; background: #fb923c; bottom: 50px;  left: 180px; transform: rotate(-30deg); animation: float1 4s ease-in-out infinite 0.5s; }
        .blob-3 { width:  90px; height: 30px; background: #fdba74; bottom: 20px;  left: 100px; transform: rotate(-30deg); animation: float1 4s ease-in-out infinite 1s; }
        .blob-4 { width: 220px; height: 70px; background: #f97316; bottom: 160px; left: -30px; transform: rotate(-30deg); opacity: 0.25; animation: float2 5s ease-in-out infinite; }
        .blob-5 { width: 100px; height: 35px; background: #fbbf24; bottom: 250px; left: 300px; transform: rotate(-30deg); opacity: 0.2;  animation: float2 5s ease-in-out infinite 1s; }

        @keyframes float1 {
            0%, 100% { transform: rotate(-30deg) translateY(0px); }
            50%       { transform: rotate(-30deg) translateY(-12px); }
        }
        @keyframes float2 {
            0%, 100% { transform: rotate(-30deg) translateY(0px); }
            50%       { transform: rotate(-30deg) translateY(-8px); }
        }

        .left-panel h1 {
            font-size: 2.8rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.2;
            z-index: 1;
            margin-bottom: 20px;
        }

        .left-panel p {
            color: rgba(255,255,255,0.8);
            font-size: 1rem;
            max-width: 380px;
            z-index: 1;
            line-height: 1.7;
        }

        .left-panel .logo-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 40px;
            z-index: 1;
        }

        .left-panel .logo-wrap i {
            font-size: 2rem;
            color: #fff;
        }

        .left-panel .logo-wrap span {
            font-size: 1.4rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.5px;
        }

        /* ── RIGHT PANEL ── */
        .right-panel {
            flex: 1;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 50px;
        }

        .form-box {
            width: 100%;
            max-width: 360px;
        }

        .form-box .form-title {
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #7c3aed;
            text-align: center;
            margin-bottom: 32px;
        }

        /* pill inputs */
        .input-pill {
            position: relative;
            margin-bottom: 18px;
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

        .input-pill input.is-invalid {
            border-color: #ef4444;
        }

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

        /* submit button */
        .btn-login {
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
        .btn-login:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }

        .form-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 0.88rem;
            color: #888;
        }

        .form-footer a {
            color: #7c3aed;
            font-weight: 600;
            text-decoration: none;
        }
        .form-footer a:hover { text-decoration: underline; }

        /* alert override */
        .alert-pill {
            border-radius: 12px;
            font-size: 0.87rem;
            margin-bottom: 20px;
        }

        /* responsive */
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
        <h1>Selamat Datang<br>di Sistem Kepegawaian</h1>
        <p>Kelola data pegawai, jabatan, dan penugasan secara efisien dalam satu platform yang terintegrasi.</p>

        <!-- Animated blobs -->
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
        <div class="blob blob-4"></div>
        <div class="blob blob-5"></div>
    </div>

    <!-- ── RIGHT PANEL ── -->
    <div class="right-panel">
        <div class="form-box">

            <p class="form-title">User Login</p>

            {{-- Success alert --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show alert-pill" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" novalidate>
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

                {{-- Password --}}
                <div class="input-pill">
                    <i class="bi bi-lock input-icon"></i>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Password"
                        class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                        autocomplete="current-password"
                        required
                    >
                    <button type="button" class="toggle-pw" id="togglePw" title="Tampilkan / Sembunyikan Password">
                        <i class="bi bi-eye" id="togglePwIcon"></i>
                    </button>
                </div>
                @if($errors->has('password'))
                    <p class="form-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first('password') }}</p>
                @endif

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </button>
            </form>

            <div class="form-footer">
                Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Password show / hide toggle
        const togglePw   = document.getElementById('togglePw');
        const pwInput    = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePwIcon');

        togglePw.addEventListener('click', function () {
            const isHidden = pwInput.type === 'password';
            pwInput.type   = isHidden ? 'text' : 'password';
            toggleIcon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
</body>
</html>
