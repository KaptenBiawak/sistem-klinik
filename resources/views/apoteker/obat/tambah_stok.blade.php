@extends('layouts.klinik')

@section('title', 'Tambah Stok Obat')

@section('content')
    <div class="card p-4" style="max-width: 500px;">
        <table class="table table-borderless mb-3">
            <tr>
                <th width="150">Nama Obat</th>
                <td>{{ $obat->nama }}</td>
            </tr>
            <tr>
                <th>Satuan</th>
                <td>{{ $obat->satuan }}</td>
            </tr>
            <tr>
                <th>Stok Saat Ini</th>
                <td>
                    {{ $obat->stok }}
                    @if($obat->stok <= 10)
                        <span class="badge bg-danger">Stok Menipis</span>
                    @endif
                </td>
            </tr>
        </table>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('apoteker.simpan_stok', $obat) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Jumlah Stok yang Ditambahkan</label>
                <input type="number" name="jumlah" class="form-control" min="1" required placeholder="contoh: 50">
            </div>
            <a href="{{ route('apoteker.obat') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-success">Tambah Stok</button>
        </form>
    </div>
@endsection