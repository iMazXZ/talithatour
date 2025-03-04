@extends('halaman.layout')

@section('konten')
<div class="title">
    <a href="/perjalanan" class="">Kembali</a>
    <h3>Tambah Perjalanan Paket</h3>

    @if(session('sukses'))
        <div class="alert alert-success">
        {{ session('sukses') }}
        </div>
    @endif
  
</div>
<form action="/perjalanan/submit" method="post" enctype="multipart/form-data">
    @csrf
    <label>Pilih Paket</label>
    <select name="id_paket" class="form-control mb-2">
        @foreach ($paket as $d_paket )
        <option value="{{$d_paket->id}}">{{$d_paket->judul}}</option>
        @endforeach
    </select>
    <label>Tanggal Keberangkatan</label>
    <input type="date" name="tanggal_keberangkatan" class="form-control mb-2">
    <label>Tanggal Kepulangan</label>
    <input type="date" name="tanggal_kepulangan" class="form-control mb-2">
    <label>Kuota Jamaah</label>
    <input type="number" name="kuota_jamaah" class="form-control mb-2">
    <label>Hotel Mekkah</label>
    <input type="text" name="hotel_mekkah" class="form-control mb-2">
    <label>Hotel Madinah</label>
    <input type="text" name="hotel_madinah" class="form-control mb-2">
    <button class="btn btn-primary">Tambah</button>
</form>
@endsection