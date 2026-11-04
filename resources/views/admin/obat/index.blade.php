@extends('layouts.klinik')

@section('title', 'Data Obat')

@section('content')
    <a href="{{ route('admin.obat.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Tambah Obat</a>
    <a href="{{ route('admin.obat.import') }}" class="btn btn-success mb-3 ms-2"><i class="bi bi-upload"></i> Import CSV/Excel</a>
    <a href="{{ route('admin.obat.edit_harga') }}" class="btn btn-warning mb-3 ms-2"><i class="bi bi-currency-dollar"></i> Edit Harga Massal</a>

    <div class="card p-3">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama Obat</th>
                    <th>Satuan</th>
                    <th>Stok</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($obats as $obat)
                <tr>
                    <td>{{ $obat->nama }}</td>
                    <td>{{ $obat->satuan }}</td>
                    <td>
                        {{ $obat->stok }}
                        @if($obat->stok <= 10)
                            <span class="badge bg-danger">Stok Menipis</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('admin.obat.edit', $obat) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.obat.destroy', $obat) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada data obat</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $obats->links() }}
    </div>
@endsection