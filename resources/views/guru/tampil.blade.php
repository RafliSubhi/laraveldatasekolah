@extends('layout')

@section('konten')
<div class="container">
    <h2 style="text-align:center">Data Guru</h2>
    <a href="{{ route('guru.create') }}" class="btn btn-primary">Tambah Guru</a>
    <a href="cetakGuru" target="_blank" class="btn btn-success">Cetak Data</a>
    @if (session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIP</th>
                <th>Alamat</th>
                <th>Jenis Kelamin</th>
                <th>Email</th>
                <th>Mata Pelajaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($gurus as $index => $guru)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $guru->nama_guru }}</td>
                <td>{{ $guru->nip }}</td>
                <td>{{ $guru->alamat }}</td>
                <td>{{ $guru->jenis_kelamin }}</td>
                <td>{{ $guru->email }}</td>
                <td>{{ $guru->mapel->nama_mapel }}</td>
                <td>
                    <a href="{{ route('guru.edit', $guru->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('guru.destroy', $guru->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
