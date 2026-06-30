<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = Pasien::latest()->paginate(10);
        return view('admin.pasien.index', compact('pasiens'));
    }

    public function create()
    {
        return view('admin.pasien.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'nik'           => 'required|string|unique:pasiens,nik',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required|string',
            'no_telp'       => 'nullable|string|max:15',
        ]);

        $prefix = 'RM';
        $count  = Pasien::count() + 1;
        $no_rm  = $prefix . str_pad($count, 5, '0', STR_PAD_LEFT);

        Pasien::create(array_merge($request->all(), ['no_rm' => $no_rm]));

        return redirect()->route('admin.pasien.index')->with('success', 'Data pasien berhasil ditambahkan!');
    }

    public function show(Pasien $pasien)
    {
        return view('admin.pasien.show', compact('pasien'));
    }

    public function edit(Pasien $pasien)
    {
        return view('admin.pasien.edit', compact('pasien'));
    }

    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'nik'           => 'required|string|unique:pasiens,nik,' . $pasien->id,
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required|string',
            'no_telp'       => 'nullable|string|max:15',
        ]);

        $pasien->update($request->all());

        return redirect()->route('admin.pasien.index')->with('success', 'Data pasien berhasil diperbarui!');
    }

    public function destroy(Pasien $pasien)
    {
        $pasien->delete();
        return redirect()->route('admin.pasien.index')->with('success', 'Data pasien berhasil dihapus!');
    }
}