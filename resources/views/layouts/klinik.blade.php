<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Klinik')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #0d6efd, #0a58ca);
            color: white;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
        }
        .sidebar .brand {
            font-size: 1.3rem;
            font-weight: 700;
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 10px;
        }
        .sidebar a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            font-size: 0.95rem;
            transition: background 0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.15);
            color: white;
            border-left: 4px solid white;
        }
        .sidebar i {
            margin-right: 10px;
            width: 18px;
        }
        .main-content {
            margin-left: 250px;
            padding: 25px;
        }
        .topbar {
            background: white;
            padding: 12px 25px;
            margin: -25px -25px 25px -25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        table.table thead tr th {
    background-color: #0d6efd !important;
    color: white !important;
    border: none !important;
}
    </style>
    @stack('styles')
</head>
<body>

<div class="sidebar">
    <div class="brand">
        <i class="bi bi-hospital"></i> Klinik Sehat
    </div>

    @php $role = auth()->user()->role; @endphp

    @if($role == 'admin')
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="{{ route('admin.pasien.index') }}" class="{{ request()->routeIs('admin.pasien.*') ? 'active' : '' }}"><i class="bi bi-people"></i> Data Pasien</a>
        <a href="{{ route('admin.antrian.index') }}" class="{{ request()->routeIs('admin.antrian.*') ? 'active' : '' }}"><i class="bi bi-list-ol"></i> Data Antrian</a>
        <a href="{{ route('admin.obat.index') }}" class="{{ request()->routeIs('admin.obat.*') ? 'active' : '' }}"><i class="bi bi-capsule"></i> Data Obat</a>
        <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i> Laporan</a>
    @elseif($role == 'dokter')
        <a href="{{ route('dokter.dashboard') }}" class="{{ request()->routeIs('dokter.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="{{ route('dokter.rekam_medis.index') }}" class="{{ request()->routeIs('dokter.rekam_medis.*') ? 'active' : '' }}"><i class="bi bi-file-medical"></i> Riwayat Rekam Medis</a>
    @elseif($role == 'kasir')
        <a href="{{ route('kasir.dashboard') }}" class="{{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    @elseif($role == 'apoteker')
        <a href="{{ route('apoteker.dashboard') }}" class="{{ request()->routeIs('apoteker.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    @elseif($role == 'pasien')
        <a href="{{ route('pasien.dashboard') }}" class="{{ request()->routeIs('pasien.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="{{ route('pasien.booking.create') }}" class="{{ request()->routeIs('pasien.booking.*') ? 'active' : '' }}"><i class="bi bi-calendar-plus"></i> Booking Antrian</a>
    @endif
</div>

<div class="main-content">
    <div class="topbar">
        <h5 class="mb-0">@yield('title', 'Dashboard')</h5>
        <div class="d-flex align-items-center gap-3">
            <span><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>
    @stack('scripts')       
</body>
</html>