<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Pasien;
use App\Models\Dokter;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    public function index()
    {
        $antrians = Antrian::with(['pasien', 'dokter'])->latest()->paginate(10);
        return view('admin.antrian.index', compact('antrians'));
    }

    public function create()
    {
        $pasiens = Pasien::all();
        $dokters = Dokter::all();
        return view('admin.antrian.create', compact('pasiens', 'dokters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'dokter_id' => 'required|exists:dokters,id',
            'tanggal'   => 'required|date',
            'keluhan'   => 'required|string',
        ]);

        $tanggal = $request->tanggal;
        $count   = Antrian::whereDate('tanggal', $tanggal)->count() + 1;
        $no_antrian = 'A' . str_pad($count, 3, '0', STR_PAD_LEFT);

        Antrian::create([
            'pasien_id'  => $request->pasien_id,
            'dokter_id'  => $request->dokter_id,
            'no_antrian' => $no_antrian,
            'tanggal'    => $tanggal,
            'keluhan'    => $request->keluhan,
            'status'     => 'menunggu',
        ]);

        return redirect()->route('admin.antrian.index')->with('success', 'Antrian berhasil dibuat!');
    }

    public function show(Antrian $antrian)
    {
        return view('admin.antrian.show', compact('antrian'));
    }

    public function updateStatus(Request $request, Antrian $antrian)
    {
        $request->validate([
            'status' => 'required|in:menunggu,dipanggil,selesai,batal',
        ]);

        $antrian->update(['status' => $request->status]);

        return redirect()->route('admin.antrian.index')->with('success', 'Status antrian berhasil diperbarui!');
    }

    public function destroy(Antrian $antrian)
    {
        $antrian->delete();
        return redirect()->route('admin.antrian.index')->with('success', 'Antrian berhasil dihapus!');
    }
}