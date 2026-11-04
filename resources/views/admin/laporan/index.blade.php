@extends('layouts.klinik')

@section('title', 'Laporan & Statistik')

@section('content')
<form method="GET" class="row mb-4">
    <div class="col-md-4">
        <label class="form-label">Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" class="form-control" value="{{ $tanggalMulai }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Tanggal Akhir</label>
        <input type="date" name="tanggal_akhir" class="form-control" value="{{ $tanggalAkhir }}">
    </div>
    <div class="col-md-4 d-flex align-items-end gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Filter</button>
        <a href="{{ route('admin.laporan.export', ['tanggal_mulai' => $tanggalMulai, 'tanggal_akhir' => $tanggalAkhir]) }}" class="btn btn-success"><i class="bi bi-download"></i> Export Excel</a>
    </div>
</form>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-2">
                <div class="card-body">
                    <h6><i class="bi bi-calendar-check"></i> Total Kunjungan</h6>
                    <h3>{{ $totalKunjungan }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-2">
                <div class="card-body">
                    <h6><i class="bi bi-check-circle"></i> Selesai Diperiksa</h6>
                    <h3>{{ $totalSelesai }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-2">
                <div class="card-body">
                    <h6><i class="bi bi-x-circle"></i> Dibatalkan</h6>
                    <h3>{{ $totalBatal }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-2">
                <div class="card-body">
                    <h6><i class="bi bi-people"></i> Total Pasien Terdaftar</h6>
                    <h3>{{ $totalPasien }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card mb-2 p-3">
                <h6>Total Pendapatan</h6>
                <h4>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-2 p-3">
                <h6>Pendapatan Periksa</h6>
                <h4>Rp {{ number_format($totalBiayaPeriksa, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-2 p-3">
                <h6>Pendapatan Obat</h6>
                <h4>Rp {{ number_format($totalBiayaObat, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>

    <div class="card mb-4 p-3">
        <h5>Grafik Kunjungan Harian</h5>
        <canvas id="grafikKunjungan" height="100"></canvas>
    </div>

    <div class="card mb-4 p-3">
        <h5>Obat dengan Stok Menipis (≤10)</h5>
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Obat</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($obatMenipis as $obat)
                <tr>
                    <td>{{ $obat->nama }}</td>
                    <td>{{ $obat->stok }}</td>
                    <td>{{ $obat->satuan }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center text-muted">Tidak ada obat dengan stok menipis</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('grafikKunjungan');
    const labels = {!! json_encode($kunjunganPerHari->pluck('tanggal')) !!};
    const data = {!! json_encode($kunjunganPerHari->pluck('jumlah')) !!};

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Kunjungan',
                data: data,
                borderColor: 'rgb(54, 162, 235)',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                tension: 0.3,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
</script>
@endpush