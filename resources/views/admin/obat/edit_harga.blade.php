@extends('layouts.klinik')

@section('title', 'Edit Harga Obat Massal')

@section('content')
    <div class="card p-3">
        <div class="alert alert-info mb-3">
            <i class="bi bi-info-circle"></i> Isi harga untuk setiap obat, lalu klik <strong>Simpan Semua</strong> di bagian bawah.
        </div>

        <form action="{{ route('admin.obat.update_harga') }}" method="POST">
            @csrf
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th width="40">No</th>
                        <th>Nama Obat</th>
                        <th>Satuan</th>
                        <th>Stok</th>
                        <th width="200">Harga (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($obats as $i => $obat)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $obat->nama }}</td>
                        <td>{{ $obat->satuan }}</td>
                        <td>{{ $obat->stok }}</td>
                        <td>
                            <input type="number" name="harga[{{ $obat->id }}]" class="form-control form-control-sm" value="{{ $obat->harga }}" min="0" placeholder="0">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('admin.obat.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Semua</button>
            </div>
        </form>
    </div>
@endsection