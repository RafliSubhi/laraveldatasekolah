@extends('layout')
@section('konten')

    <h1 class="text-center fw-semibold">DATA SISWA</h1>
    <a href="{{route('siswa.create')}}" class="btn mt-4 mb-3" style="background-color:rgb(221, 57, 57); color:white">Tambah Data</a>
    <a href="cetakSiswa" target="_blank" class="btn btn-success">Cetak Data</a>
    <table class="table table-sm">
        <tr class="" style="">
            <th>No</th>
            <th>Nama</th>
            <th>Nis</th>
            <th>Kelas</th>
            <th>Alamat</th>
            <th>Opsi</th>
        </tr>
        @foreach($siswa as $item)

        <tr class="" style="">
            <td class="p-2">{{$item->id}}</td>
            <td class="p-2">{{$item->nama}}</td>
            <td class="p-2">{{$item->nis}}</td>
            <td class="p-2">{{$item->kelas}}</td>
            <td class="p-2">{{$item->alamat}}</td>
            <td class="text-center">
                <form action="{{route('siswa.destroy' , $item->id)}}" method="POST" onsubmit="return confirm('apakah anda yakin menghapus data ini')">
                    <a href="{{route('siswa.edit', $item->id)}}" class="btn btn-warning" style="color:white">Rubah</a>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                    <a href="{{route('siswa.show', $item->id)}}" class="btn btn-primary" style="color:white">Lihat data</a>
                </form>
            </td>
        </tr>

        @endforeach
    </table>
@endsection