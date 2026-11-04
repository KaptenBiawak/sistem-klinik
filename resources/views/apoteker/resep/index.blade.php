@extends('layouts.klinik')

@section('title', 'Daftar Resep')

@section('content')
    <div class="card p-3">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Obat yang Diresepkan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reseps as $rekamMedis)
                <tr>
                    <td>{{ $rekamMedis->antrian->tanggal }}</td>
                    <td>{{ $rekamMedis->antrian->pasien->nama }}</td>
                    <td>{{ $rekamMedis->antrian->dokter->nama }}</td>
                    <td>
                        @forelse($rekamMedis->reseps as $r)
                            <span class="badge bg-light text-dark border mb-1">
                                {{ $r->obat->nama }} {{ $r->jumlah }} {{ $r->obat->satuan }} ({{ $r->aturan_pakai }})
                            </span>
                        @empty
                            <span class="text-muted">Tidak ada resep</span>
                        @endforelse
                    </td>
                    <td>
                        <a href="{{ route('apoteker.detail_resep', $rekamMedis) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i> Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada resep masuk</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $reseps->links() }}
    </div>
@endsection