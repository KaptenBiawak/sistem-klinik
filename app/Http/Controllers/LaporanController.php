<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Pembayaran;
use App\Models\Pasien;
use App\Models\Obat;
use App\Exports\LaporanExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->tanggal_mulai ?? date('Y-m-01');
        $tanggalAkhir = $request->tanggal_akhir ?? date('Y-m-d');

        $totalKunjungan = Antrian::whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])->count();
        $totalSelesai   = Antrian::whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])->where('status', 'selesai')->count();
        $totalBatal     = Antrian::whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])->where('status', 'batal')->count();

        $pembayarans = Pembayaran::whereHas('antrian', function ($q) use ($tanggalMulai, $tanggalAkhir) {
            $q->whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir]);
        })->get();

        $totalPendapatan   = $pembayarans->sum('total');
        $totalBiayaPeriksa = $pembayarans->sum('biaya_periksa');
        $totalBiayaObat    = $pembayarans->sum('biaya_obat');

        $totalPasien = Pasien::count();
        $obatMenipis = Obat::where('stok', '<=', 10)->get();

        $kunjunganPerHari = Antrian::whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])
            ->selectRaw('tanggal, count(*) as jumlah')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        return view('admin.laporan.index', compact(
            'totalKunjungan', 'totalSelesai', 'totalBatal',
            'totalPendapatan', 'totalBiayaPeriksa', 'totalBiayaObat',
            'totalPasien', 'obatMenipis', 'kunjunganPerHari',
            'tanggalMulai', 'tanggalAkhir'
        ));
    }

    public function export(Request $request)
    {
        $tanggalMulai = $request->tanggal_mulai ?? date('Y-m-01');
        $tanggalAkhir = $request->tanggal_akhir ?? date('Y-m-d');

        $filename = 'Laporan_Klinik_' . $tanggalMulai . '_sd_' . $tanggalAkhir . '.xlsx';

        return Excel::download(new LaporanExport($tanggalMulai, $tanggalAkhir), $filename);
    }
}