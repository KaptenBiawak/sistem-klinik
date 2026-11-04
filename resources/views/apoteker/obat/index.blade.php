@extends('layouts.klinik')

@section('title', 'Manajemen Obat')

@section('content')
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
                        <a href="{{ route('apoteker.tambah_stok', $obat) }}" class="btn btn-success btn-sm"><i class="bi bi-plus-circle"></i> Tambah Stok</a>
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