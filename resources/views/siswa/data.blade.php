@extends('layout')
@section('konten')
<h1 class="text-center fw-semibold mb-5" style="text-transform: uppercase;">DATA {{ $siswa->nama }}</h1>
<table class="table table-sm table-striped">
    <tr class="" style="">
        <td>Nama</td>
        <td class="p-2"> {{ $siswa->nama}}</td>
    </tr>
    <tr class="" style="">
        <td>Nis</td>
        <td class="p-2">  {{ $siswa->nis}}</td>
    </tr>
    <tr class="" style="">
        <td>Kelas</td>
        <td class="p-2">  {{ $siswa->kelas}}</td>
    </tr>
    <tr class="" style="">
        <td>Alamat</td>
        <td class="p-2"> {{ $siswa->alamat}}</td>
    </tr>
</table>
<div class="text-center">
    <a href="{{route('siswa.index')}}" class="btn btn-secondary col-5 mt-3" style="color:white">Kembali</a>
</div>
@endsection