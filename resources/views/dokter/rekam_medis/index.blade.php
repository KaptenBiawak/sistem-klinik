@extends('layouts.klinik')

@section('title', 'Riwayat Rekam Medis')

@section('content')
    <div class="card p-3">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pasien</th>
                    <th>Diagnosa</th>
                    <th>Tindakan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekamMedis as $rm)
                <tr>
                    <td>{{ $rm->antrian->tanggal }}</td>
                    <td>{{ $rm->antrian->pasien->nama }}</td>
                    <td>{{ $rm->diagnosa }}</td>
                    <td>{{ $rm->tindakan }}</td>
                    <td>
                        <a href="{{ route('dokter.rekam_medis.show', $rm) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada rekam medis</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $rekamMedis->links() }}
    </div>
@endsection