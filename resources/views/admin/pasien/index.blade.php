@extends('layouts.klinik')

@section('title', 'Data Pasien')

@section('content')
    <a href="{{ route('admin.pasien.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Tambah Pasien</a>

    <div class="card p-3">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No RM</th>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Jenis Kelamin</th>
                    <th>No Telp</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pasiens as $pasien)
                <tr>
                    <td>{{ $pasien->no_rm }}</td>
                    <td>{{ $pasien->nama }}</td>
                    <td>{{ $pasien->nik }}</td>
                    <td>{{ $pasien->jenis_kelamin }}</td>
                    <td>{{ $pasien->no_telp ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.pasien.show', $pasien) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.pasien.edit', $pasien) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.pasien.destroy', $pasien) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada data pasien</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $pasiens->links() }}
    </div>
@endsection