@extends('halaman.layout')

@section('konten')
<div class="title">
  <h3>Paket Haji & Umroh</h3>
  <div>
    <a href="/paket/tambah" class="btn btn-primary">Tambah Paket</a>
  </div>
  
</div>
<table class="table">
  <thead>
    <tr>
      <th>no</th>
      <th>judul</th>
      <th>jenis</th>
      <th>harga</th>
      <th>penerbangan</th>
      <th>hotel</th>
      <th>kuota</th>
      <th>fasilitas</th>
      <th>foto</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($paket as $no=>$data )
    <tr>
      <td>{{ $no+1 }}</td>
      <td>{{ $data->judul }}</td>
      <td>{{ $data->jenis }}</td>
      <td>{{ $data->harga }}</td>
      <td>{{ $data->penerbangan }}</td>
      <td>{{ $data->hotel }}</td>
      <td>{{ $data->kuota }}</td>
      <td>{{ $data->fasilitas }}</td>
      <td>
        <img src="{{ asset('upload/gambar/'.$data->foto)}}" width="100px" alt="">
      </td>
    </tr>
    @endforeach

  </tbody>
</table>
@endsection