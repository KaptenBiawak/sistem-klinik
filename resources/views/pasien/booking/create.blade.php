@extends('layouts.klinik')

@section('title', 'Booking Antrian Baru')

@section('content')
    <div class="card p-4" style="max-width: 600px;">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pasien.booking.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pilih Dokter</label>
                <select name="dokter_id" class="form-select" required>
                    <option value="">-- Pilih Dokter --</option>
                    @foreach($dokters as $dokter)
                        <option value="{{ $dokter->id }}">{{ $dokter->nama }} ({{ $dokter->spesialis }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Kunjungan</label>
                <input type="date" name="tanggal" class="form-control" min="{{ date('Y-m-d') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Keluhan</label>
                <textarea name="keluhan" class="form-control" rows="3" required placeholder="Jelaskan keluhan yang dirasakan"></textarea>
            </div>
            <a href="{{ route('pasien.dashboard') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Booking Sekarang</button>
        </form>
    </div>
@endsection