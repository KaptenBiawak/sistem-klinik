<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Dokter;
use Illuminate\Http\Request;

class PasienBookingController extends Controller
{
    public function dashboard()
    {
        $pasien = auth()->user()->pasien;
        $antrians = Antrian::where('pasien_id', $pasien->id)->with('dokter')->latest()->get();

        return view('pasien.dashboard', compact('antrians', 'pasien'));
    }

    public function create()
    {
        $dokters = Dokter::all();
        return view('pasien.booking.create', compact('dokters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dokter_id' => 'required|exists:dokters,id',
            'tanggal'   => 'required|date|after_or_equal:today',
            'keluhan'   => 'required|string',
        ]);

        $pasien = auth()->user()->pasien;

        $tanggal = $request->tanggal;
        $count   = Antrian::whereDate('tanggal', $tanggal)->count() + 1;
        $no_antrian = 'A' . str_pad($count, 3, '0', STR_PAD_LEFT);

        Antrian::create([
            'pasien_id'  => $pasien->id,
            'dokter_id'  => $request->dokter_id,
            'no_antrian' => $no_antrian,
            'tanggal'    => $tanggal,
            'keluhan'    => $request->keluhan,
            'status'     => 'menunggu',
        ]);

        return redirect()->route('pasien.dashboard')->with('success', 'Booking antrian berhasil! Silakan datang sesuai tanggal yang dipilih.');
    }
}