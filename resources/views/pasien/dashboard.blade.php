@extends('layouts.klinik')

@section('title', 'Dashboard Pasien')

@section('content')
    <div class="card p-4 mb-3">
        <h5>Halo, {{ $pasien->nama }} 👋</h5>
        <p class="text-muted mb-0">No. Rekam Medis: {{ $pasien->no_rm }}</p>
    </div>

    <a href="{{ route('pasien.booking.create') }}" class="btn btn-primary mb-3"><i class="bi bi-calendar-plus"></i> Booking Antrian Baru</a>

    <div class="card p-3">
        <h6 class="mb-3">Riwayat Booking & Antrian</h6>
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No Antrian</th>
                    <th>Dokter</th>
                    <th>Tanggal</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($antrians as $antrian)
                <tr>
                    <td>{{ $antrian->no_antrian }}</td>
                    <td>{{ $antrian->dokter->nama }}</td>
                    <td>{{ $antrian->tanggal }}</td>
                    <td>{{ $antrian->keluhan }}</td>
                    <td>
                        <span class="badge bg-{{ $antrian->status == 'menunggu' ? 'secondary' : ($antrian->status == 'dipanggil' ? 'warning' : ($antrian->status == 'selesai' ? 'success' : 'danger')) }}">
                            {{ ucfirst($antrian->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada booking antrian</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection