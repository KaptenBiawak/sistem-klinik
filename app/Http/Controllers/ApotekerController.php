<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Resep;
use App\Models\RekamMedis;
use Illuminate\Http\Request;

class ApotekerController extends Controller
{
    public function dashboard()
    {
        $totalResepHariIni = Resep::whereHas('rekamMedis.antrian', function ($q) {
            $q->whereDate('tanggal', date('Y-m-d'));
        })->count();

        $obatMenipis = Obat::where('stok', '<=', 10)->count();
        $totalObat   = Obat::count();

        return view('apoteker.dashboard', compact('totalResepHariIni', 'obatMenipis', 'totalObat'));
    }

    public function obat()
    {
        $obats = Obat::latest()->paginate(10);
        return view('apoteker.obat.index', compact('obats'));
    }

    public function tambahStok(Obat $obat)
    {
        return view('apoteker.obat.tambah_stok', compact('obat'));
    }

    public function simpanStok(Request $request, Obat $obat)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $obat->increment('stok', $request->jumlah);

        return redirect()->route('apoteker.obat')->with('success', 'Stok obat berhasil ditambahkan!');
    }

    public function resep()
{
    $reseps = \App\Models\RekamMedis::with(['antrian.pasien', 'antrian.dokter', 'reseps.obat'])
        ->latest()->paginate(10);
    return view('apoteker.resep.index', compact('reseps'));
}
    public function detailResep(RekamMedis $rekamMedis)
    {
        $rekamMedis->load(['antrian.pasien', 'antrian.dokter', 'reseps.obat']);
        return view('apoteker.resep.show', compact('rekamMedis'));
    }
}