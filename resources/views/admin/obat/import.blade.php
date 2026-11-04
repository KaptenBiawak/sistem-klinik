@extends('layouts.klinik')

@section('title', 'Import Data Obat')

@section('content')
    <div class="card p-4" style="max-width: 600px;">
        <h5 class="mb-3">Import Data Obat dari CSV/Excel</h5>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="alert alert-info">
            <strong>Format CSV yang diterima:</strong><br>
            Kolom yang dibutuhkan: <code>Nama_Obat, Satuan_Obat, Jumlah_Obat</code><br>
            Harga akan diset 0 secara default, bisa diedit setelah import.
        </div>

        <form action="{{ route('admin.obat.import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pilih File (CSV / Excel)</label>
                <input type="file" name="file" class="form-control" accept=".csv,.xlsx,.xls" required>
            </div>
            <a href="{{ route('admin.obat.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-upload"></i> Import Sekarang</button>
        </form>
    </div>
@endsection