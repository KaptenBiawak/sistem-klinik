<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Antrian;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        // Antrian yang sudah selesai diperiksa tapi belum ada pembayaran
        $antrians = Antrian::where('status', 'selesai')
            ->whereDoesntHave('pembayaran')
            ->with('pasien', 'dokter')
            ->get();

        // Riwayat pembayaran yang sudah lunas
        $pembayarans = Pembayaran::with('antrian.pasien')->latest()->paginate(10);

        return view('kasir.dashboard', compact('antrians', 'pembayarans'));
    }

    public function create(Antrian $antrian)
    {
        $antrian->load('rekamMedis.reseps.obat');

        $biayaPeriksa = 50000; // biaya periksa tetap, bisa disesuaikan

        $biayaObat = 0;
        if ($antrian->rekamMedis) {
            foreach ($antrian->rekamMedis->reseps as $resep) {
                $biayaObat += $resep->jumlah * $resep->obat->harga;
            }
        }

        return view('kasir.create', compact('antrian', 'biayaPeriksa', 'biayaObat'));
    }

    public function store(Request $request, Antrian $antrian)
    {
        $request->validate([
            'biaya_periksa' => 'required|numeric|min:0',
            'biaya_obat'    => 'required|numeric|min:0',
            'metode'        => 'required|in:tunai,transfer,bpjs',
        ]);

        $total = $request->biaya_periksa + $request->biaya_obat;

        Pembayaran::create([
            'antrian_id'    => $antrian->id,
            'biaya_periksa' => $request->biaya_periksa,
            'biaya_obat'    => $request->biaya_obat,
            'total'         => $total,
            'status'        => 'lunas',
            'metode'        => $request->metode,
        ]);

        return redirect()->route('kasir.dashboard')->with('success', 'Pembayaran berhasil diproses!');
    }

    public function show(Pembayaran $pembayaran)
    {
        return view('kasir.invoice', compact('pembayaran'));
    }
}