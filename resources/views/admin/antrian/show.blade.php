@extends('layouts.klinik')

@section('title', 'Detail Antrian')

@section('content')
    <div class="card p-4">
        <table class="table table-borderless">
            <tr>
                <th width="200">No Antrian</th>
                <td>{{ $antrian->no_antrian }}</td>
            </tr>
            <tr>
                <th>Pasien</th>
                <td>{{ $antrian->pasien->nama }} ({{ $antrian->pasien->no_rm }})</td>
            </tr>
            <tr>
                <th>Dokter</th>
                <td>{{ $antrian->dokter->nama }} ({{ $antrian->dokter->spesialis }})</td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td>{{ $antrian->tanggal }}</td>
            </tr>
            <tr>
                <th>Keluhan</th>
                <td>{{ $antrian->keluhan }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ ucfirst($antrian->status) }}</td>
            </tr>
        </table>

        <a href="{{ route('admin.antrian.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
@endsection