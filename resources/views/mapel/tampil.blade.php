@extends('layout')

@section('konten')
<div class="container">
    <h2 style="text-align:center">Data Mata Pelajaran</h2>
    <a href="{{ route('mapel.create') }}" class="btn btn-primary">Tambah Mapel</a>
    <a href="cetakMapel" target="_blank" class="btn btn-success">Cetak Data</a>
    @if (session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th> {{-- Menggunakan ID dari database --}}
                <th>Nama Mata Pelajaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mapels as $mapel)
            <tr>
                <td>{{ $mapel->id }}</td> {{-- Menampilkan mapel_id dari database --}}
                <td>{{ $mapel->nama_mapel }}</td>
                <td>
                    <a href="{{ route('mapel.edit', $mapel->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('mapel.destroy', $mapel->id) }}" method="POST" class="d-inline">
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
