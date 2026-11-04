@extends('layouts.klinik')

@section('title', 'Invoice Pembayaran')

@section('content')
    <div class="card p-4">
        <table class="table table-borderless">
            <tr>
                <th width="200">No Antrian</th>
                <td>{{ $pembayaran->antrian->no_antrian }}</td>
            </tr>
            <tr>
                <th>Pasien</th>
                <td>{{ $pembayaran->antrian->pasien->nama }}</td>
            </tr>
            <tr>
                <th>Dokter</th>
                <td>{{ $pembayaran->antrian->dokter->nama }}</td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td>{{ $pembayaran->antrian->tanggal }}</td>
            </tr>
            <tr>
                <th>Biaya Periksa</th>
                <td>Rp {{ number_format($pembayaran->biaya_periksa, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Biaya Obat</th>
                <td>Rp {{ number_format($pembayaran->biaya_obat, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Total</th>
                <td><strong>Rp {{ number_format($pembayaran->total, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <th>Metode Pembayaran</th>
                <td>{{ ucfirst($pembayaran->metode) }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td><span class="badge bg-success">{{ ucfirst($pembayaran->status) }}</span></td>
            </tr>
        </table>

        <a href="{{ route('kasir.dashboard') }}" class="btn btn-secondary">Kembali</a>
        <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak Invoice</button>
    </div>
@endsection