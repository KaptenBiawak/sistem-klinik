@extends('layouts.klinik')

@section('title', 'Periksa Pasien')

@section('content')
    <div class="card p-4">
        <h5>{{ $antrian->pasien->nama }}</h5>
        <p class="text-muted">Keluhan: {{ $antrian->keluhan }}</p>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dokter.rekam_medis.store', $antrian) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Diagnosa</label>
                <input type="text" name="diagnosa" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tindakan</label>
                <textarea name="tindakan" class="form-control" rows="2" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Catatan (opsional)</label>
                <textarea name="catatan" class="form-control" rows="2"></textarea>
            </div>

            <h6 class="mt-4">Resep Obat</h6>
            <div id="resep-container">
                <div class="row mb-2 resep-item">
                    <div class="col-5">
                        <select name="obat_id[]" class="form-select">
                            <option value="">-- Pilih Obat --</option>
                            @foreach($obats as $obat)
                                <option value="{{ $obat->id }}">{{ $obat->nama }} (Stok: {{ $obat->stok }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-2">
                        <input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah">
                    </div>
                    <div class="col-5">
                        <input type="text" name="aturan_pakai[]" class="form-control" placeholder="Aturan pakai, contoh: 3x1 sehari">
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-outline-secondary btn-sm mb-3" onclick="tambahResep()"><i class="bi bi-plus"></i> Tambah Obat</button>
            <br>

            <a href="{{ route('dokter.dashboard') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Rekam Medis</button>
        </form>
    </div>
@endsection

@push('scripts')
<script>
function tambahResep() {
    const container = document.getElementById('resep-container');
    const item = document.querySelector('.resep-item').cloneNode(true);
    item.querySelectorAll('input').forEach(el => el.value = '');
    item.querySelector('select').selectedIndex = 0;
    container.appendChild(item);
}
</script>
@endpush