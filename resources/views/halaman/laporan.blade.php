@extends('halaman.layout')

@section('konten')
<div class="title">
  <h3>Laporan Perjalanan</h3>
</div>

<table class="table table-bordered mt-3">
  <thead>
    <tr>
      <th rowspan="2" class="align-middle text-center">No</th>
      <th rowspan="2" class="align-middle text-center">Paket</th>
      <th rowspan="2" class="align-middle text-center">Harga</th>
      <th colspan="2" class="text-center">Tanggal</th>
      <th colspan="2" class="text-center">Hotel</th>
      <th rowspan="2" class="align-middle text-center">Aksi</th>
    </tr>
    <tr>
      <th>Keberangkatan</th>
      <th>Kepulangan</th>
      <th>Mekkah</th>
      <th>Madinah</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($perjalanan as $no=>$data )
    <tr>
      <td>{{ $no+1 }}</td>
      <td>
        <div>{{ $data->paket->judul }}</div>
        kuota: {{$data->jamaah()->count()}}/{{ $data->kuota_jamaah }}
      </td>
      <td>{{ $data->harga }}</td>
      <td>{{ $data->tanggal_keberangkatan }}</td>
      <td>{{ $data->tanggal_kepulangan }}</td>
      <td>{{ $data->hotel_mekkah }}</td>
      <td>{{ $data->hotel_madinah }}</td>
      <td>
        <a href="/laporan/cetak/{{$data->id}}" class="btn btn-sm btn-warning">
          <i class="bi bi-printer me-2"></i>
          Cetak Laporan
        </a>
      </td>
    </tr>
    @endforeach

  </tbody>
</table>
@endsection