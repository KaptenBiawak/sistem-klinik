<?php

namespace App\Imports;

use App\Models\Obat;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ObatImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Skip baris kosong
        if (empty($row['nama_obat'])) {
            return null;
        }

        // Bersihkan format harga (buang titik/koma pemisah ribuan)
        $hargaMentah = trim($row['harga_obat'] ?? '0');
        $harga = intval(str_replace(['.', ','], '', $hargaMentah));

        return new Obat([
            'nama'   => trim($row['nama_obat']),
            'satuan' => trim($row['satuan'] ?? 'pcs'),
            'stok'   => intval($row['stok_obat'] ?? 0),
            'harga'  => $harga,
        ]);
    }
}