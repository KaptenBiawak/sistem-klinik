@extends('layouts.klinik')

@section('title', 'Dashboard kasir')

@section('content')
    <h5 class="mb-3">Menunggu Pembayaran</h5>
    <div class="card p-3 mb-4">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No Antrian</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($antrians as $antrian)
                <tr>
                    <td>{{ $antrian->no_antrian }}</td>
                    <td>{{ $antrian->pasien->nama }}</td>
                    <td>{{ $antrian->dokter->nama }}</td>
                    <td>{{ $antrian->tanggal }}</td>
                    <td>
                        <a href="{{ route('kasir.create', $antrian) }}" class="btn btn-primary btn-sm"><i class="bi bi-cash-coin"></i> Proses Bayar</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Tidak ada antrian yang menunggu pembayaran</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h5 class="mb-3">Riwayat Pembayaran</h5>
    <div class="card p-3">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Pasien</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayarans as $p)
                <tr>
                    <td>{{ $p->antrian->pasien->nama }}</td>
                    <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($p->metode) }}</td>
                    <td><span class="badge bg-success">{{ ucfirst($p->status) }}</span></td>
                    <td>
                        <a href="{{ route('kasir.invoice', $p) }}" class="btn btn-info btn-sm"><i class="bi bi-receipt"></i> Invoice</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada riwayat pembayaran</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $pembayarans->links() }}
    </div>
@endsection