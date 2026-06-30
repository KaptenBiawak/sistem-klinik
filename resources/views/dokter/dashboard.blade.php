@extends('layouts.klinik')

@section('title', 'Dashboard Dokter')

@section('content')
    <div class="card p-3">
        <h5 class="mb-3">Antrian Pasien Hari Ini</h5>
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No Antrian</th>
                    <th>Pasien</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($antrians as $antrian)
                <tr>
                    <td>{{ $antrian->no_antrian }}</td>
                    <td>{{ $antrian->pasien->nama }}</td>
                    <td>{{ $antrian->keluhan }}</td>
                    <td>{{ ucfirst($antrian->status) }}</td>
                    <td>
                        <a href="{{ route('dokter.rekam_medis.create', $antrian) }}" class="btn btn-primary btn-sm"><i class="bi bi-clipboard2-pulse"></i> Periksa</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Tidak ada antrian hari ini</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection