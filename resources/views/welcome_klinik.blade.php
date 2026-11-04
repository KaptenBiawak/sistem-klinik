<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klinik Pratama Bina Sehat Sejahtera</title>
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
        }
        .landing-card {
            background: white;
            border-radius: 20px;
            padding: 50px 40px;
            max-width: 440px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }
        .brand-icon {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, #0a7c59, #0f9e72);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }
        .brand-icon i {
            font-size: 2rem;
            color: white;
        }
        h2 {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1a2e27;
            margin-bottom: 4px;
        }
        .subtitle {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 32px;
        }
        .btn-hijau {
            width: 100%;
            padding: 13px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            background: linear-gradient(135deg, #0a7c59, #0f9e72);
            border: none;
            color: white;
            margin-bottom: 12px;
            text-decoration: none;
            display: block;
            transition: all 0.2s;
        }
        .btn-hijau:hover {
            background: linear-gradient(135deg, #085e43, #0a7c59);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(10,124,89,0.3);
        }
        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 8px 0 16px;
            color: #adb5bd;
            font-size: 0.8rem;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e9ecef;
        }
        .footer-text {
            margin-top: 24px;
            font-size: 0.78rem;
            color: #adb5bd;
        }
    </style>
</head>
<body>
<div class="landing-card">
    <div class="brand-icon">
        <i class="bi bi-hospital-fill"></i>
    </div>
    <h2>Klinik Pratama<br>Bina Sehat Sejahtera</h2>
    <p class="subtitle">Sistem Informasi Manajemen Klinik Berbasis Web</p>

    <a href="{{ route('login') }}" class="btn-hijau">
        <i class="bi bi-box-arrow-in-right"></i> Login Staf Klinik
    </a>


</div>
</body>
</html>