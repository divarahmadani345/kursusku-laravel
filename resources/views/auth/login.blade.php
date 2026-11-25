<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KursusKu</title>
    <!-- Import Font Google -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Import Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            display: flex;
            width: 100%;
            max-width: 1100px;
            height: 650px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        /* Sisi Kiri (Branding) */
        .brand-side {
            flex: 1;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            padding: 50px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
            font-weight: 800;
            position: relative;
            z-index: 1;
        }
        .brand-logo i { font-size: 32px; color: #38bdf8; }
        .brand-text { position: relative; z-index: 1; }
        .brand-text h1 {
            font-size: 42px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }
        .brand-text p { font-size: 16px; color: #cbd5e1; line-height: 1.6; }
        .feature-box {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            padding: 15px 20px;
            border-radius: 12px;
            margin-top: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .feature-box i { font-size: 24px; color: #38bdf8; }

        /* Sisi Kanan (Form) */
        .form-side {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }
        .back-link {
            position: absolute;
            top: 30px;
            right: 30px;
            text-decoration: none;
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
        }
        .form-side h2 {
            font-size: 32px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 10px;
        }
        .form-side p { color: #64748b; margin-bottom: 30px; }
        
        .form-label { font-weight: 600; font-size: 14px; color: #334155; }
        .input-group-text { background-color: transparent; border-right: none; color: #94a3b8; }
        .form-control { border-left: none; padding: 12px; font-size: 15px; }
        .form-control:focus { box-shadow: none; border-color: #cbd5e1; }
        .input-group:focus-within { border-color: #0ea5e9; box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15); border-radius: 8px; }
        
        .btn-login {
            background: #0d9488;
            color: white;
            padding: 14px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 16px;
            width: 100%;
            border: none;
            transition: 0.3s;
            margin-top: 10px;
        }
        .btn-login:hover { background: #0f766e; color: white; }
        
        .btn-toggle-password {
            background: transparent;
            border: 1px solid #cbd5e1;
            border-left: none;
            color: #64748b;
            border-radius: 0 8px 8px 0;
        }
        .form-control.is-invalid, .input-group.has-error .form-control { border-color: #ef4444; }
        
        @media (max-width: 768px) {
            .login-container { flex-direction: column; height: auto; border-radius: 0; }
            .brand-side { padding: 40px 20px; text-align: center; }
            .feature-box { display: none; }
            .form-side { padding: 40px 20px; }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <!-- SISI KIRI: BRANDING -->
        <div class="brand-side">
            <div class="brand-logo">
                <i class="bi bi-mortarboard-fill"></i> KursusKu
            </div>
            <div class="brand-text">
                <h1>Setiap Kelas.<br>Setiap Progres.<br>Lebih Terarah.</h1>
                <p>Kelola pendaftaran, jadwal kursus, dan data peserta melalui satu dashboard yang terintegrasi.</p>
                <div class="feature-box">
                    <i class="bi bi-people-fill"></i>
                    <div>
                        <strong>Manajemen Peserta</strong><br>
                        <small>Monitoring data pendaftaran real-time.</small>
                    </div>
                </div>
            </div>
            <div style="font-size: 12px; color: #94a3b8; position: relative; z-index: 1;">
                &copy; 2026 KursusKu. All rights reserved.
            </div>
        </div>

        <!-- SISI KANAN: FORM LOGIN -->
        <div class="form-side">
            <a href="{{ url('/') }}" class="back-link"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
            
            <div class="mb-4">
                <h2>Selamat datang 👋</h2>
                <p>Masuk ke dashboard Anda untuk mengelola aktivitas pembelajaran.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 mb-4" style="font-size: 14px;">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label">Username / Email</label>
                    <div class="input-group @error('email') has-error @enderror">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="Masukkan email Anda" value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group @error('password') has-error @enderror">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Masukkan password" required>
                        <button class="btn btn-toggle-password" type="button" id="togglePassword">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember" style="font-size: 14px; color: #64748b;">Ingat Saya</label>
                    </div>
                    <a href="#" style="font-size: 14px; color: #0d9488; text-decoration: none; font-weight: 600;">Lupa Password?</a>
                </div>

                <button type="submit" class="btn-login mb-3">
                    Masuk ke Dashboard <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </form>
            <div class="text-center mt-3">
                <small class="text-muted">Akses ini dilindungi sistem keamanan.</small>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#passwordInput');
        const toggleIcon = document.querySelector('#toggleIcon');

        togglePassword.addEventListener('click', function (e) {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            if (type === 'text') {
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        });
    </script>
</body>
</html>