@extends('layout')
@section('konten')
<h2 class="text-center fw-semibold">EDIT DATA SISWA</h2>
<form  method="POST" class="fw-semibold" action="{{route('siswa.update' , $siswa->id)}}">
  @csrf
  @method('PUT')
    <div class="mb-3">
      <label for="nama" class="form-label mt-4">Nama</label>
      <input type="text" name="nama" placeholder="Masukan Nama" class="form-control" value="{{ $siswa->nama}}">
    </div>

    <div class="mb-3">
        <label for="nis" class="form-label mt-1">Nis</label>
        <input type="text" name="nis" placeholder="Masukan Nis" class="form-control" value="{{ $siswa->nis}}">
      </div>
      
    <div class="mb-3">
        <label for="kelas" class="form-label mt-1">Kelas</label>
        <input type="text" name="kelas" placeholder="Masukan Kelas" class="form-control" value="{{ $siswa->kelas}}">
    </div> 

    <div class="mb-3">
        <label for="alamat" class="form-label mt-1">Alamat</label>
        <textarea type="text" name="alamat" placeholder="Masukan Alamat" class="form-control">{{ $siswa->alamat}}</textarea>
    </div> 



    <div class="text-center">
        <button type="submit" class="btn btn-primary mt-3 col-3" style="color:white">Submit</button>
        <a href="{{route('siswa.index')}}" class="btn btn-secondary col-3 mt-3" style="color:white">Kembali</a>
    </div>
  </form>
@endsection