@extends('layouts.klinik')

@section('title', 'Detail Pasien')

@section('content')
    <div class="card p-4">
        <table class="table table-borderless">
            <tr>
                <th width="200">No RM</th>
                <td>{{ $pasien->no_rm }}</td>
            </tr>
            <tr>
                <th>Nama Lengkap</th>
                <td>{{ $pasien->nama }}</td>
            </tr>
            <tr>
                <th>NIK</th>
                <td>{{ $pasien->nik }}</td>
            </tr>
            <tr>
                <th>Jenis Kelamin</th>
                <td>{{ $pasien->jenis_kelamin }}</td>
            </tr>
            <tr>
                <th>Tanggal Lahir</th>
                <td>{{ $pasien->tanggal_lahir }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $pasien->alamat }}</td>
            </tr>
            <tr>
                <th>No Telepon</th>
                <td>{{ $pasien->no_telp ?? '-' }}</td>
            </tr>
        </table>

        <div>
            <a href="{{ route('admin.pasien.edit', $pasien) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit</a>
            <a href="{{ route('admin.pasien.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection