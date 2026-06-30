<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klinik Sehat - Sistem Informasi Klinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .landing-card {
            background: white;
            border-radius: 16px;
            padding: 50px 40px;
            max-width: 480px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .landing-card i.bi-hospital {
            font-size: 3rem;
            color: #0d6efd;
        }
        .btn-landing {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border-radius: 8px;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="landing-card">
    <i class="bi bi-hospital"></i>
    <h2 class="mt-3 mb-1">Klinik Sehat</h2>
    <p class="text-muted mb-4">Sistem Informasi Manajemen Klinik Berbasis Web</p>

    <a href="{{ route('login') }}" class="btn btn-primary btn-landing">
        <i class="bi bi-box-arrow-in-right"></i> Login (Staf Klinik)
    </a>

    <a href="{{ route('pasien.register') }}" class="btn btn-outline-primary btn-landing">
        <i class="bi bi-person-plus"></i> Daftar sebagai Pasien
    </a>

    <p class="text-muted mt-4 mb-0" style="font-size: 0.85rem;">
        Sudah punya akun pasien? <a href="{{ route('login') }}">Login di sini</a>
    </p>
</div>

</body>
</html>