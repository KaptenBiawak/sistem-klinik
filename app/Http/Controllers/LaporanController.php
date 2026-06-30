<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Pembayaran;
use App\Models\Pasien;
use App\Models\Obat;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->tanggal_mulai ?? date('Y-m-01');
        $tanggalAkhir = $request->tanggal_akhir ?? date('Y-m-d');

        // Statistik kunjungan
        $totalKunjungan = Antrian::whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])->count();
        $totalSelesai   = Antrian::whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])->where('status', 'selesai')->count();
        $totalBatal     = Antrian::whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])->where('status', 'batal')->count();

        // Statistik pendapatan
        $pembayarans = Pembayaran::whereHas('antrian', function ($q) use ($tanggalMulai, $tanggalAkhir) {
            $q->whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir]);
        })->get();

        $totalPendapatan   = $pembayarans->sum('total');
        $totalBiayaPeriksa = $pembayarans->sum('biaya_periksa');
        $totalBiayaObat    = $pembayarans->sum('biaya_obat');

        // Total pasien terdaftar
        $totalPasien = Pasien::count();

        // Obat dengan stok menipis
        $obatMenipis = Obat::where('stok', '<=', 10)->get();

        // Kunjungan per hari (untuk grafik)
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
}