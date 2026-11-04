@extends('layouts.klinik')

@section('title', 'Detail Resep')

@section('content')
    <div class="card p-4">
        <h6 class="mb-3">Informasi Pemeriksaan</h6>
        <table class="table table-borderless mb-4">
            <tr>
                <th width="200">Pasien</th>
                <td>{{ $rekamMedis->antrian->pasien->nama }}</td>
            </tr>
            <tr>
                <th>No RM</th>
                <td>{{ $rekamMedis->antrian->pasien->no_rm }}</td>
            </tr>
            <tr>
                <th>Dokter</th>
                <td>{{ $rekamMedis->antrian->dokter->nama }}</td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td>{{ $rekamMedis->antrian->tanggal }}</td>
            </tr>
            <tr>
                <th>Diagnosa</th>
                <td>{{ $rekamMedis->diagnosa }}</td>
            </tr>
            <tr>
                <th>Tindakan</th>
                <td>{{ $rekamMedis->tindakan }}</td>
            </tr>
        </table>

        <h6 class="mb-3">Daftar Obat yang Diresepkan</h6>
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Obat</th>
                    <th>Jumlah</th>
                    <th>Aturan Pakai</th>
                    <th>Stok Tersisa</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekamMedis->reseps as $resep)
                <tr>
                    <td>{{ $resep->obat->nama }}</td>
                    <td>{{ $resep->jumlah }} {{ $resep->obat->satuan }}</td>
                    <td>{{ $resep->aturan_pakai }}</td>
                    <td>
                        {{ $resep->obat->stok }}
                        @if($resep->obat->stok <= 10)
                            <span class="badge bg-danger">Menipis</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Tidak ada resep obat</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <a href="{{ route('apoteker.resep') }}" class="btn btn-secondary">Kembali</a>
    </div>
@endsection