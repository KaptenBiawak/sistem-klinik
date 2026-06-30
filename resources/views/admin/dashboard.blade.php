@extends('layouts.klinik')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card p-4">
                <h4>Selamat datang, {{ auth()->user()->name }}! </h4>
                <p class="text-muted">Gunakan menu di sidebar untuk mengelola data pasien, antrian, obat, dan melihat laporan klinik.</p>
            </div>
        </div>
    </div>
@endsection