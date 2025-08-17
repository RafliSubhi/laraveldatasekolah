<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mapel;

class MapelController extends Controller
{
    public function index()
    {
        $mapels = Mapel::all();
        return view('mapel.tampil', compact('mapels'));
    }

    public function create()
    {
        return view('mapel.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mapel' => 'required|unique:mapels,nama_mapel'
        ]);

        Mapel::create($request->all());
        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan');
    }

    public function edit(Mapel $mapel)
    {
        return view('mapel.edit', compact('mapel'));
    }

    public function update(Request $request, Mapel $mapel)
    {
        $request->validate([
            'nama_mapel' => 'required|unique:mapels,nama_mapel,' . $mapel->id
        ]);

        $mapel->update($request->all());
        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui');
    }

    public function destroy(Mapel $mapel)
    {
        $mapel->delete();
        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil dihapus');
    }
    public function cetakMapel()
    {
        $cetakmapel = Mapel::all();
        //dikirim ke view tampil yang ada di folder mapel
        return view('mapel.cetakMapel', compact('cetakmapel'));
    }
    public function show($id)
    {
        $mapel = Mapel::find($id); // Ambil data berdasarkan ID

        if (!$mapel) {
            return redirect()->route('mapel.index')->with('error', 'Data mapel tidak ditemukan.');
        }

        return view('mapel .show', compact('mapel'));
    }
}
