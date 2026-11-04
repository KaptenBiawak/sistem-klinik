<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ObatImport;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::latest()->paginate(10);
        return view('admin.obat.index', compact('obats'));
    }

    public function create()
    {
        return view('admin.obat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok'   => 'required|integer|min:0',
            'harga'  => 'required|numeric|min:0',
        ]);

        Obat::create($request->all());

        return redirect()->route('admin.obat.index')->with('success', 'Obat berhasil ditambahkan!');
    }

    public function show(Obat $obat)
    {
        return redirect()->route('admin.obat.index');
    }

    public function edit(Obat $obat)
    {
        return view('admin.obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok'   => 'required|integer|min:0',
            'harga'  => 'required|numeric|min:0',
        ]);

        $obat->update($request->all());

        return redirect()->route('admin.obat.index')->with('success', 'Obat berhasil diperbarui!');
    }

    public function destroy(Obat $obat)
    {
        $obat->delete();
        return redirect()->route('admin.obat.index')->with('success', 'Obat berhasil dihapus!');
    }

    public function importForm()
    {
        return view('admin.obat.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        ]);

        Excel::import(new ObatImport, $request->file('file'));

        return redirect()->route('admin.obat.index')->with('success', 'Data obat berhasil diimport!');
    }
    public function editHargaMassal()
{
    $obats = Obat::orderBy('nama')->get();
    return view('admin.obat.edit_harga', compact('obats'));
}

public function updateHargaMassal(Request $request)
{
    foreach ($request->harga as $id => $harga) {
        Obat::where('id', $id)->update(['harga' => $harga ?: 0]);
    }

    return redirect()->route('admin.obat.index')->with('success', 'Harga obat berhasil diperbarui!');
}
}