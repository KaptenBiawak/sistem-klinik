@extends('layouts.klinik')

@section('title', 'Invoice Pembayaran')

@push('styles')
<style>
@media print {
    .sidebar, .topbar, .no-print { display: none !important; }
    .main-content { margin-left: 0 !important; padding: 0 !important; }
    body { background: white !important; }
    .struk-card {
        box-shadow: none !important;
        border: none !important;
        max-width: 100% !important;
    }
}
</style>
@endpush

@section('content')
<div class="struk-card card p-4" style="max-width: 500px; margin: 0 auto;">

    {{-- Header Struk --}}
    <div class="text-center mb-3">
        <i class="bi bi-hospital" style="font-size: 2rem; color: #0d6efd;"></i>
        <h5 class="mt-1 mb-0 fw-bold">Klinik Pratama Bina Sehat Sejahtera</h5>
        <hr>
        <h6 class="fw-bold">STRUK PEMBAYARAN</h6>
    </div>

    {{-- Info Transaksi --}}
    <table class="table table-borderless table-sm mb-0">
        <tr>
            <td width="140"><small>No Antrian</small></td>
            <td><small>: {{ $pembayaran->antrian->no_antrian }}</small></td>
        </tr>
        <tr>
            <td><small>Tanggal</small></td>
            <td><small>: {{ $pembayaran->antrian->tanggal }}</small></td>
        </tr>
        <tr>
            <td><small>Pasien</small></td>
            <td><small>: {{ $pembayaran->antrian->pasien->nama }}</small></td>
        </tr>
        <tr>
            <td><small>No RM</small></td>
            <td><small>: {{ $pembayaran->antrian->pasien->no_rm }}</small></td>
        </tr>
        <tr>
            <td><small>Dokter</small></td>
            <td><small>: {{ $pembayaran->antrian->dokter->nama }}</small></td>
        </tr>
    </table>

    <hr class="my-2">

    {{-- Rincian Biaya --}}
    <h6 class="fw-bold mb-2" style="font-size: 0.85rem;">RINCIAN BIAYA</h6>
    <table class="table table-borderless table-sm mb-0">
        <tr>
            <td><small>Biaya Periksa</small></td>
            <td class="text-end"><small>Rp {{ number_format($pembayaran->biaya_periksa, 0, ',', '.') }}</small></td>
        </tr>
        <tr>
            <td><small>Biaya Obat</small></td>
            <td class="text-end"><small>Rp {{ number_format($pembayaran->biaya_obat, 0, ',', '.') }}</small></td>
        </tr>
        <tr>
            <td colspan="2"><hr class="my-1"></td>
        </tr>
        <tr>
            <td><strong><small>Total</small></strong></td>
            <td class="text-end"><strong><small>Rp {{ number_format($pembayaran->total, 0, ',', '.') }}</small></strong></td>
        </tr>
        <tr>
            <td><small>Metode Bayar</small></td>
            <td class="text-end"><small>{{ ucfirst($pembayaran->metode) }}</small></td>
        </tr>
        <tr>
            <td><small>Status</small></td>
            <td class="text-end"><span class="badge bg-success" style="font-size: 0.75rem;">{{ ucfirst($pembayaran->status) }}</span></td>
        </tr>
    </table>

    <hr class="my-2">

    {{-- Footer Struk --}}
    <div class="text-center">
        <small class="text-muted">Terima kasih telah mempercayakan</small><br>
        <small class="text-muted">kesehatan Anda kepada kami </small>
    </div>

    {{-- Tombol Aksi (tidak tercetak) --}}
    <div class="d-flex gap-2 mt-3 no-print">
        <a href="{{ route('kasir.dashboard') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <button onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="bi bi-printer"></i> Cetak Struk
        </button>
    </div>
</div>
@endsection