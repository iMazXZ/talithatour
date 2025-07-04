@extends('halaman.layout')

@section('konten')
<div class="title">
  <h3>Paket Haji & Umroh</h3>
  @if (Auth::user()->level=='admin')
  <div>
    <a href="/paket/tambah" class="btn btn-primary">Tambah Paket</a>
  </div>
  @endif
  
</div>

@if (session('success'))
  <div class="alert alert-success">
    {{ session('success') }}
  </div>
@endif

<table class="table">
  <thead>
    <tr>
      <th>No</th>
      <th>Judul</th>
      <th>Jenis</th>
      <th>Harga</th>
      <th>Penerbangan</th>
      <th>Hotel</th>
      <th>Kuota</th>
      <th>Fasilitas</th>
      <th>Foto</th>
      <th>Aksi</th>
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
      <td>
    <ul class="mb-0 ps-3">
        @foreach(explode("\n", $data->fasilitas) as $fasilitas)
            <li>{{ $fasilitas }}</li>
        @endforeach
    </ul>
</td>
      <td>
        <img src="{{ asset('upload/gambar/'.$data->foto)}}" width="100px" alt="">
      </td>
      <td>
      @if (Auth::user()->level=='admin')
        <a href="/paket/detail/{{$data->id}}" class="btn btn-sm btn-primary">detail</a>
      @endif
      </td>
    </tr>
    @endforeach

  </tbody>
</table>
@endsection


