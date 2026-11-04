<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Klinik Pratama Bina Sehat Sejahtera</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0a7c59, #0f9e72);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .wrapper {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            width: 100%;
            max-width: 820px;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 44px 38px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            flex-shrink: 0;
        }
        .demo-card {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 20px;
            padding: 24px;
            width: 100%;
            max-width: 340px;
            color: white;
        }
        .demo-card h6 {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255,255,255,0.7);
            margin-bottom: 14px;
        }
        .akun-item {
            background: rgba(255,255,255,0.12);
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.2s;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .akun-item:hover {
            background: rgba(255,255,255,0.22);
            border-color: rgba(255,255,255,0.3);
        }
        .akun-item .role-badge {
            font-size: 0.7rem;
            font-weight: 700;
            background: rgba(255,255,255,0.25);
            color: white;
            padding: 2px 8px;
            border-radius: 99px;
            margin-bottom: 6px;
            display: inline-block;
        }
        .akun-item .akun-email {
            font-size: 0.82rem;
            color: white;
            font-weight: 500;
        }
        .akun-item .akun-pw {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.65);
        }
        .demo-hint {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.55);
            text-align: center;
            margin-top: 12px;
        }
        .brand-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #0a7c59, #0f9e72);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
        }
        .brand-icon i { font-size: 1.8rem; color: white; }
        h4 { font-weight: 700; color: #1a2e27; font-size: 1.15rem; }
        .form-label { font-size: 0.88rem; font-weight: 600; color: #2d4a3e; margin-bottom: 6px; }
        .input-group-text {
            background: #f0f5f3;
            border-color: #dee2e6;
            border-right: none;
            color: #0a7c59;
            border-radius: 8px 0 0 8px;
        }
        .form-control {
            border-left: none;
            border-radius: 0 8px 8px 0;
            padding: 10px 14px;
            font-size: 0.92rem;
        }
        .form-control:focus {
            border-color: #0f9e72;
            box-shadow: 0 0 0 3px rgba(15,158,114,0.15);
        }
        .input-group:focus-within .input-group-text { border-color: #0f9e72; }
        .btn-login {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            background: linear-gradient(135deg, #0a7c59, #0f9e72);
            border: none;
            color: white;
            margin-top: 6px;
            transition: all 0.2s;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #085e43, #0a7c59);
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(10,124,89,0.3);
        }
        .alert-danger {
            border-radius: 10px;
            font-size: 0.88rem;
            background: #fff0f0;
            border-color: #ffcccc;
            color: #c0392b;
        }
        .back-link {
            text-align: center;
            margin-top: 18px;
            font-size: 0.83rem;
            color: #6c757d;
        }
        .back-link a { color: #0a7c59; text-decoration: none; font-weight: 500; }
        .back-link a:hover { text-decoration: underline; }
        .form-check-input:checked { background-color: #0a7c59; border-color: #0a7c59; }
    </style>
</head>
<body>
<div class="wrapper"  style="justify-content: center;">

    

    {{-- Form Login --}}
    <div class="login-card">
        <div class="text-center mb-4">
            <div class="brand-icon">
                <i class="bi bi-hospital-fill"></i>
            </div>
            <h4>Klinik Pratama<br>Bina Sehat Sejahtera</h4>
            <p class="text-muted mb-0">Masuk untuk melanjutkan</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@klinik.com" required autofocus>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label text-muted" for="remember" style="font-size:0.85rem;">Ingat saya</label>
            </div>
            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>

        <div class="back-link">
            <a href="{{ url('/') }}"><i class="bi bi-arrow-left"></i> Kembali ke halaman utama</a>
        </div>
    </div>

</div>

<script>
function isiLogin(email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'password';
    document.getElementById('email').focus();
}
</script>
</body>
</html>