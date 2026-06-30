@extends('layouts.klinik')

@section('title', 'Dashboard Apoteker')

@section('content')
    <div class="card p-4">
        <h4>Selamat datang, {{ auth()->user()->name }}! </h4>
        <p class="text-muted">Stok obat dikelola dan dipantau langsung oleh Admin. Anda dapat memantau resep yang diproses melalui sistem.</p>
    </div>
@endsection