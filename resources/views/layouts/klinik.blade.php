<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Klinik Pratama Bina Sehat Sejahtera')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --hijau-tua: #0a7c59;
            --hijau-medium: #0f9e72;
            --hijau-muda: #e8f7f2;
            --hijau-gradient: linear-gradient(180deg, #0a7c59, #0f9e72);
            --putih: #ffffff;
            --abu-bg: #f0f5f3;
            --teks-gelap: #1a2e27;
            --teks-abu: #6c757d;
            --shadow: 0 2px 12px rgba(10,124,89,0.08);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--abu-bg);
            color: var(--teks-gelap);
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            min-height: 100vh;
            background: var(--hijau-gradient);
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 0;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            z-index: 100;
        }

        .sidebar .brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            margin-bottom: 8px;
        }

        .sidebar .brand-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: white;
            line-height: 1.3;
        }

        .sidebar .brand-sub {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.7);
            margin-top: 2px;
        }

        .sidebar .nav-section {
            padding: 8px 12px 4px;
            font-size: 0.68rem;
            font-weight: 600;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .sidebar a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 20px;
            font-size: 0.9rem;
            transition: all 0.2s;
            margin: 2px 8px;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
            color: white;
        }

        .sidebar a.active {
            background: rgba(255,255,255,0.22);
            color: white;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .sidebar a i {
            width: 18px;
            text-align: center;
            font-size: 1rem;
        }

        .sidebar .user-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 14px 20px;
            border-top: 1px solid rgba(255,255,255,0.15);
            background: rgba(0,0,0,0.1);
        }

        .sidebar .user-info .user-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: white;
        }

        .sidebar .user-info .user-role {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.65);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 260px;
            padding: 0;
            min-height: 100vh;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background: white;
            padding: 14px 28px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .topbar .page-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--teks-gelap);
            margin: 0;
        }

        .topbar .page-title span {
            color: var(--hijau-medium);
        }

        .content-area {
            padding: 24px 28px;
        }

        /* ===== CARDS ===== */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--shadow);
            background: white;
        }

        .card-stat {
            border-radius: 12px;
            padding: 20px;
            color: white;
            border: none;
            box-shadow: var(--shadow);
        }

        .card-stat .stat-icon {
            font-size: 2rem;
            opacity: 0.8;
        }

        .card-stat .stat-number {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
        }

        .card-stat .stat-label {
            font-size: 0.82rem;
            opacity: 0.85;
            margin-top: 4px;
        }

        /* ===== TABLE ===== */
        .table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 0;
        }

        .table thead tr th {
            background-color: var(--hijau-tua) !important;
            color: white !important;
            border: none !important;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 12px 14px;
        }

        .table tbody tr td {
            font-size: 0.88rem;
            padding: 11px 14px;
            vertical-align: middle;
            border-color: #f0f5f3;
        }

        .table tbody tr:hover {
            background-color: var(--hijau-muda);
        }

        /* ===== BUTTONS ===== */
        .btn-primary {
            background: var(--hijau-tua);
            border-color: var(--hijau-tua);
        }
        .btn-primary:hover {
            background: #085e43;
            border-color: #085e43;
        }
        .btn-outline-primary {
            color: var(--hijau-tua);
            border-color: var(--hijau-tua);
        }
        .btn-outline-primary:hover {
            background: var(--hijau-tua);
            border-color: var(--hijau-tua);
        }

        /* ===== ALERT ===== */
        .alert-success {
            background: var(--hijau-muda);
            border-color: var(--hijau-medium);
            color: var(--hijau-tua);
            border-radius: 10px;
        }

        /* ===== BADGE ===== */
        .badge.bg-primary { background-color: var(--hijau-tua) !important; }

        /* ===== FORM ===== */
        .form-control:focus, .form-select:focus {
            border-color: var(--hijau-medium);
            box-shadow: 0 0 0 3px rgba(15,158,114,0.15);
        }

        .btn-logout {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 0.83rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: rgba(255,0,0,0.2);
            border-color: rgba(255,100,100,0.4);
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="sidebar">
    <!-- Brand -->
    <div class="brand">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-hospital-fill text-white" style="font-size:1.6rem"></i>
            <div>
                <div class="brand-title">Klinik Pratama<br>Bina Sehat Sejahtera</div>
            </div>
        </div>
    </div>

    @php $role = auth()->user()->role; @endphp

    <div class="nav-section">Menu Utama</div>

    @if($role == 'admin')
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('admin.pasien.index') }}" class="{{ request()->routeIs('admin.pasien.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Data Pasien
        </a>
        <a href="{{ route('admin.antrian.index') }}" class="{{ request()->routeIs('admin.antrian.*') ? 'active' : '' }}">
            <i class="bi bi-list-ol"></i> Data Antrian
        </a>
        <a href="{{ route('admin.obat.index') }}" class="{{ request()->routeIs('admin.obat.*') ? 'active' : '' }}">
            <i class="bi bi-capsule-pill"></i> Data Obat
        </a>
        <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-fill"></i> Laporan
        </a>

    @elseif($role == 'dokter')
        <a href="{{ route('dokter.dashboard') }}" class="{{ request()->routeIs('dokter.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('dokter.rekam_medis.index') }}" class="{{ request()->routeIs('dokter.rekam_medis.*') ? 'active' : '' }}">
            <i class="bi bi-file-medical-fill"></i> Riwayat Rekam Medis
        </a>

    @elseif($role == 'kasir')
        <a href="{{ route('kasir.dashboard') }}" class="{{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

    @elseif($role == 'apoteker')
        <a href="{{ route('apoteker.dashboard') }}" class="{{ request()->routeIs('apoteker.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('apoteker.obat') }}" class="{{ request()->routeIs('apoteker.obat*') ? 'active' : '' }}">
            <i class="bi bi-capsule-pill"></i> Manajemen Obat
        </a>
        <a href="{{ route('apoteker.resep') }}" class="{{ request()->routeIs('apoteker.resep*') ? 'active' : '' }}">
            <i class="bi bi-file-medical-fill"></i> Daftar Resep
        </a>

    @elseif($role == 'pasien')
        <a href="{{ route('pasien.dashboard') }}" class="{{ request()->routeIs('pasien.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('pasien.booking.create') }}" class="{{ request()->routeIs('pasien.booking.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-plus-fill"></i> Booking Antrian
        </a>
    @endif

    <!-- User Info Bottom -->
    <div class="user-info">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<div class="main-content">
    <!-- Topbar -->
    <div class="topbar">
        <h5 class="page-title"><span>@yield('title', 'Dashboard')</span></h5>
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-clock text-muted"></i>
            <small class="text-muted">{{ now()->format('d M Y') }}</small>
        </div>
    </div>

    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</div>

@stack('scripts')
</body>
</html>