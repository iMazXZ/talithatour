@extends('halaman.layout')

@section('konten')
<div class="title">
    <a href="/paket" class="">Kembali</a>
    <h3>Tambah Paket Wisata</h3>

    @if(session('sukses'))
        <div class="text-success">
        {{ session('sukses') }}
        </div>
    @endif
  
</div>
<form action="/paket/submit" method="post" enctype="multipart/form-data">
    @csrf
    <label>Judul</label>
    <input type="text" name="judul" class="form-control mb-2">
    <label>Jenis</label>
    <select name="jenis" class="form-control mb-2">
        <option value="Umroh">Umroh</option>
        <option value="Haji">Haji</option>
    </select>
    <label>Harga</label>
    <input type="number" name="harga" class="form-control mb-2">
    <label>Deskripsi</label>
    <input type="text" name="deskripsi" class="form-control mb-2">
    <label>Penerbangan</label>
    <input type="text" name="penerbangan" class="form-control mb-2">
    <label>Hotel Bintang</label>
    <select name="hotel" class="form-control mb-2">
        <option value="⭐⭐⭐⭐⭐">Bintang 5</option>
        <option value="⭐⭐⭐⭐">Bintang 4</option>
        <option value="⭐⭐⭐">Bintang 3</option>
    </select>
    <label>Kuota</label>
    <input type="number" name="kuota" class="form-control mb-2">
    <label>Fasilitas</label>
    <input type="text" name="fasilitas" class="form-control mb-2">
    <label>Foto</label>
    <input type="file" name="foto" class="form-control mb-2">
    <button class="btn btn-primary">Tambah</button>
</form>
@endsection