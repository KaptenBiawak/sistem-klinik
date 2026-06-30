@extends('layouts.klinik')

@section('title', 'Detail Rekam Medis')

@section('content')
    <div class="card p-4">
        <table class="table table-borderless">
            <tr>
                <th width="200">Pasien</th>
                <td>{{ $rekamMedis->antrian->pasien->nama }}</td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td>{{ $rekamMedis->antrian->tanggal }}</td>
            </tr>
            <tr>
                <th>Keluhan</th>
                <td>{{ $rekamMedis->antrian->keluhan }}</td>
            </tr>
            <tr>
                <th>Diagnosa</th>
                <td>{{ $rekamMedis->diagnosa }}</td>
            </tr>
            <tr>
                <th>Tindakan</th>
                <td>{{ $rekamMedis->tindakan }}</td>
            </tr>
            <tr>
                <th>Catatan</th>
                <td>{{ $rekamMedis->catatan ?? '-' }}</td>
            </tr>
        </table>

        <h6 class="mt-3">Resep Obat</h6>
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Obat</th>
                    <th>Jumlah</th>
                    <th>Aturan Pakai</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekamMedis->reseps as $resep)
                <tr>
                    <td>{{ $resep->obat->nama }}</td>
                    <td>{{ $resep->jumlah }} {{ $resep->obat->satuan }}</td>
                    <td>{{ $resep->aturan_pakai }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Tidak ada resep</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <a href="{{ route('dokter.rekam_medis.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
@endsection