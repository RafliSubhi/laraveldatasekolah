<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\Mapel;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::with('mapel')->get();
        return view('guru.tampil', compact('gurus'));
    }

    public function create()
    {
        $mapels = Mapel::all();
        return view('guru.tambah', compact('mapels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_guru' => 'required',
            'nip' => 'required|unique:gurus,nip',
            'alamat' => 'required',
            'jenis_kelamin' => 'required',
            'email' => 'required|email|unique:gurus,email',
            'mapel_id' => 'required|exists:mapels,id'
        ]);

        Guru::create($request->all());
        return redirect()->route('guru.index')->with('success', 'Guru berhasil ditambahkan');
    }

    public function edit(Guru $guru)
    {
        $mapels = Mapel::all();
        return view('guru.edit', compact('guru', 'mapels'));
    }

    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'nama_guru' => 'required',
            'nip' => 'required|unique:gurus,nip,'.$guru->id,
            'alamat' => 'required',
            'jenis_kelamin' => 'required',
            'email' => 'required|email|unique:gurus,email,'.$guru->id,
            'mapel_id' => 'required|exists:mapels,id'
        ]);

        $guru->update($request->all());
        return redirect()->route('guru.index')->with('success', 'Guru berhasil diperbarui');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();
        return redirect()->route('guru.index')->with('success', 'Guru berhasil dihapus');
    }
    public function cetakGuru(){
        $cetakguru = Guru::all();
        //dikirim ke view tampil yang ada di folder guru
        return view('guru.cetakGuru', compact('cetakguru'));
    }
    public function show(string $id)
    {
        $guru = Guru::findOrFail($id);
        return view('guru.show', compact('guru')); 
    }
}
