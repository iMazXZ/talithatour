@extends('halaman.layout')

@section('konten')
<div class="title">
  <h3>Perjalanan Haji & Umroh</h3>
  <div>
    <a href="/perjalanan/tambah" class="btn btn-primary">Tambah Perjalanan</a>
  </div>
  
</div>
<table class="table">
  <thead>
    <tr>
      <th>No</th>
      <th>Paket</th>
      <th>Tanggal Keberangkatan</th>
      <th>Tanggal Kepulangan</th>
      <th>Kuota Jamaah</th>
      <th>Hotel Mekkah</th>
      <th>Hotel Madinah</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($perjalanan as $no=>$data )
    <tr>
      <td>{{ $no+1 }}</td>
      <td>{{ $data->paket->judul }}</td>
      <td>{{ $data->tanggal_keberangkatan }}</td>
      <td>{{ $data->tanggal_kepulangan }}</td>
      <td>{{ $data->kuota_jamaah }}</td>
      <td>{{ $data->hotel_mekkah }}</td>
      <td>{{ $data->hotel_madinah }}</td>
    </tr>
    @endforeach

  </tbody>
</table>
@endsection