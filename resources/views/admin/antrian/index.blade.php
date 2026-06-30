@extends('layouts.klinik')

@section('title', 'Data Antrian')

@section('content')
    <a href="{{ route('admin.antrian.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Tambah Antrian</a>

    <div class="card p-3">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No Antrian</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Tanggal</th>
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
                    <td>{{ $antrian->dokter->nama }}</td>
                    <td>{{ $antrian->tanggal }}</td>
                    <td>{{ $antrian->keluhan }}</td>
                    <td>
                        <span class="badge bg-{{ $antrian->status == 'menunggu' ? 'secondary' : ($antrian->status == 'dipanggil' ? 'warning' : ($antrian->status == 'selesai' ? 'success' : 'danger')) }}">
                            {{ ucfirst($antrian->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.antrian.show', $antrian) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>

                        <form action="{{ route('admin.antrian.updateStatus', $antrian) }}" method="POST" style="display:inline">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="form-select form-select-sm" style="display:inline; width:auto;">
                                <option value="menunggu" {{ $antrian->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="dipanggil" {{ $antrian->status == 'dipanggil' ? 'selected' : '' }}>Dipanggil</option>
                                <option value="selesai" {{ $antrian->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="batal" {{ $antrian->status == 'batal' ? 'selected' : '' }}>Batal</option>
                            </select>
                        </form>

                        <form action="{{ route('admin.antrian.destroy', $antrian) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada antrian</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $antrians->links() }}
    </div>
@endsection