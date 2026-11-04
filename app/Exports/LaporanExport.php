<?php

namespace App\Exports;

use App\Models\Antrian;
use App\Models\Pembayaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanExport implements FromCollection, WithHeadings, WithTitle, WithStyles
{
    protected $tanggalMulai;
    protected $tanggalAkhir;

    public function __construct($tanggalMulai, $tanggalAkhir)
    {
        $this->tanggalMulai = $tanggalMulai;
        $this->tanggalAkhir = $tanggalAkhir;
    }

    public function collection()
    {
        $pembayarans = Pembayaran::with('antrian.pasien', 'antrian.dokter')
            ->whereHas('antrian', function ($q) {
                $q->whereBetween('tanggal', [$this->tanggalMulai, $this->tanggalAkhir]);
            })
            ->get();

        return $pembayarans->map(function ($p, $i) {
            return [
                'No'              => $i + 1,
                'Tanggal'         => $p->antrian->tanggal,
                'No Antrian'      => $p->antrian->no_antrian,
                'Nama Pasien'     => $p->antrian->pasien->nama,
                'Dokter'          => $p->antrian->dokter->nama,
                'Biaya Periksa'   => $p->biaya_periksa,
                'Biaya Obat'      => $p->biaya_obat,
                'Total'           => $p->total,
                'Metode'          => ucfirst($p->metode),
                'Status'          => ucfirst($p->status),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'No Antrian',
            'Nama Pasien',
            'Dokter',
            'Biaya Periksa',
            'Biaya Obat',
            'Total',
            'Metode',
            'Status',
        ];
    }

    public function title(): string
    {
        return 'Laporan Klinik';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '0D6EFD'],
                ],
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
            ],
        ];
    }
}