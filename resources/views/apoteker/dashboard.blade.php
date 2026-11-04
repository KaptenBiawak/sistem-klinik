@extends('layouts.klinik')

@section('title', 'Dashboard Apoteker')

@section('content')
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary p-3">
                <h6><i class="bi bi-receipt"></i> Resep Masuk Hari Ini</h6>
                <h3>{{ $totalResepHariIni }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger p-3">
                <h6><i class="bi bi-exclamation-triangle"></i> Obat Stok Menipis</h6>
                <h3>{{ $obatMenipis }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success p-3">
                <h6><i class="bi bi-capsule"></i> Total Jenis Obat</h6>
                <h3>{{ $totalObat }}</h3>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card p-3">
                <h6><i class="bi bi-file-medical"></i> Resep Terbaru</h6>
                <a href="{{ route('apoteker.resep') }}" class="btn btn-primary btn-sm mt-2">Lihat Semua Resep</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <h6><i class="bi bi-capsule"></i> Manajemen Obat</h6>
                <a href="{{ route('apoteker.obat') }}" class="btn btn-primary btn-sm mt-2">Lihat Semua Obat</a>
            </div>
        </div>
    </div>
@endsection