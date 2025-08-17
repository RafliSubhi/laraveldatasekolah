<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;



class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()

    {
        // mengambil semua data ditabel siswas
        // $siswa = Siswa::latest()->paginate(10);
        $siswa = Siswa::all();
        // dikirim ke view tampil yang ada difolder siswa
        return view('siswa.tampil', compact('siswa'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('siswa.tambah');
    }

    /**
     * Store a newly crea       ted resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'Required',
            'nis' => 'Required | numeric',
            'kelas' => 'Required',
            'alamat' => 'Required'
        ]);

        Siswa::create([
            'nama' => $request->nama,
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat
        ]);

        return redirect()->route('siswa.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.data', compact('siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'Required',
            'nis' => 'Required | numeric',
            'kelas' => 'Required',
            'alamat' => 'Required'
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update([
            'nama'      => $request->nama,
            'nis'       => $request->nis,
            'kelas'     => $request->kelas,
            'alamat'    => $request->alamat

        ]);

        return redirect()->route('siswa.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect()->route('siswa.index');
    }
    public function cetakSiswa(){
        $cetaksiswa = Siswa::all();
        //dikirim ke view tampil yang ada di folder siswa
        return view('siswa.cetakSiswa', compact('cetaksiswa'));
    }
    
}