@extends('layout')
@section('konten')
    <h2>Detail Data Mapel</h2>
    <table class="table table-bordered">
        <tr>
            <th>Nama Mapel</th>
            <td>{{ $mapel->mapel }}</td>
        </tr>
    </table>
    <a href="{{ route('mapel.index') }}" class="btn btn-secondary">Kembali</a>
@endsection