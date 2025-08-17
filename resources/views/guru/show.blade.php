@extends('layout')

@section('konten')
    <h2>Detail Guru</h2>
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th class="col-3">Field</th>
                    <th class="col-9">Detail</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Nama</strong></td>
                    <td>{{ $guru->nama }}</td>
                </tr>
                <tr>
                    <td><strong>NIP</strong></td>
                    <td>{{ $guru->nip }}</td>
                </tr>
                <tr>
                    <td><strong>Jenis Kelamin</strong></td>
                    <td>{{ $guru->jenis_kelamin }}</td>
                </tr>
                <tr>
                    <td><strong>Alamat</strong></td>
                    <td>{{ $guru->alamat }}</td>
                </tr>
                <tr>
                    <td><strong>Email</strong></td>
                    <td>{{ $guru->email }}</td>
                </tr>
                <tr>
                    <th>Nama Mapel</th>
                    <td>{{ $guru->mapel->nama_mapel ?? 'Belum ada mapel' }}</td>
                </tr>
            </tbody>
        </table>
    </div>
    <a href="{{ route('guru.index') }}" class="btn btn-primary">Kembali</a>
@endsection