<?php

namespace App\Http\Controllers;

use App\Models\RekamMedis;
use App\Models\Antrian;
use App\Models\Obat;
use App\Models\Resep;
use Illuminate\Http\Request;

class RekamMedisController extends Controller
{
    public function index()
    {
        $rekamMedis = RekamMedis::with(['antrian.pasien', 'antrian.dokter'])->latest()->paginate(10);
        return view('dokter.rekam_medis.index', compact('rekamMedis'));
    }

    public function create(Antrian $antrian)
    {
        $obats = Obat::all();
        return view('dokter.rekam_medis.create', compact('antrian', 'obats'));
    }

    public function store(Request $request, Antrian $antrian)
    {
        $request->validate([
            'diagnosa'    => 'required|string|max:255',
            'tindakan'    => 'required|string',
            'catatan'     => 'nullable|string',
            'obat_id'     => 'nullable|array',
            'obat_id.*'   => 'exists:obats,id',
            'jumlah'      => 'nullable|array',
            'aturan_pakai'=> 'nullable|array',
        ]);

        $rekamMedis = RekamMedis::create([
            'antrian_id' => $antrian->id,
            'diagnosa'   => $request->diagnosa,
            'tindakan'   => $request->tindakan,
            'catatan'    => $request->catatan,
        ]);

        if ($request->has('obat_id')) {
            foreach ($request->obat_id as $key => $obatId) {
                if (!empty($obatId) && !empty($request->jumlah[$key])) {
                    Resep::create([
                        'rekam_medis_id' => $rekamMedis->id,
                        'obat_id'        => $obatId,
                        'jumlah'         => $request->jumlah[$key],
                        'aturan_pakai'   => $request->aturan_pakai[$key] ?? '-',
                    ]);

                    $obat = Obat::find($obatId);
                    $obat->decrement('stok', $request->jumlah[$key]);
                }
            }
        }

        $antrian->update(['status' => 'selesai']);

        return redirect()->route('dokter.dashboard')->with('success', 'Rekam medis berhasil disimpan!');
    }

    public function show(RekamMedis $rekamMedi)
    {
        return view('dokter.rekam_medis.show', ['rekamMedis' => $rekamMedi]);
    }
}