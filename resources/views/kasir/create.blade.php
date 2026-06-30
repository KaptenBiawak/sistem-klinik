@extends('layouts.klinik')

@section('title', 'Proses Pembayaran')

@section('content')
    <div class="card p-4">
        <p><strong>Pasien:</strong> {{ $antrian->pasien->nama }}</p>
        <p><strong>Dokter:</strong> {{ $antrian->dokter->nama }}</p>

        @if($antrian->rekamMedis)
            <p><strong>Diagnosa:</strong> {{ $antrian->rekamMedis->diagnosa }}</p>

            <h6>Daftar Resep Obat</h6>
            <table class="table table-bordered mb-4">
                <thead>
                    <tr>
                        <th>Nama Obat</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($antrian->rekamMedis->reseps as $resep)
                    <tr>
                        <td>{{ $resep->obat->nama }}</td>
                        <td>{{ $resep->jumlah }} {{ $resep->obat->satuan }}</td>
                        <td>Rp {{ number_format($resep->obat->harga, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($resep->jumlah * $resep->obat->harga, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted">Tidak ada resep obat</td></tr>
                    @endforelse
                </tbody>
            </table>
        @else
            <div class="alert alert-warning">Pasien ini belum memiliki rekam medis.</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kasir.store', $antrian) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Biaya Periksa</label>
                <input type="number" name="biaya_periksa" class="form-control" value="{{ $biayaPeriksa }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Biaya Obat (otomatis dari resep)</label>
                <input type="number" name="biaya_obat" class="form-control" value="{{ $biayaObat }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Metode Pembayaran</label>
                <select name="metode" class="form-select" required>
                    <option value="tunai">Tunai</option>
                    <option value="transfer">Transfer</option>
                    <option value="bpjs">BPJS</option>
                </select>
            </div>
            <a href="{{ route('kasir.dashboard') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Proses Pembayaran</button>
        </form>
    </div>
@endsection