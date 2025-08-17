@extends('layout')
@section('konten')
    <h2>Detail Data Siswa</h2>
    <table class="table table-bordered table-striped">
        <tr>
            <th>Nama</th>
            <td>{{ $siswa->nama }}</td>
        </tr>
        <tr>
            <th>NIS</th>
            <td>{{ $siswa->nis }}</td>
        </tr>
        <tr>
            <th>Kelas</th>
            <td>{{ $siswa->kelas }}</td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>{{ $siswa->alamat }}</td>
        </tr>
    </table>
    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
@endsection