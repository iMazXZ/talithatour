@extends('halaman.layout')

@section('konten')
<div class="title">
  <h3>Arsip Laporan Perjalanan</h3>
</div>

<table class="table table-bordered mt-3" id="arsipLaporan">
  <thead>
    <tr>
      <th rowspan="2" class="align-middle text-center">No</th>
      <th rowspan="2" class="align-middle text-center">Paket</th>
      <th rowspan="2" class="align-middle text-center">Harga</th>
      <th colspan="2" class="text-center">Tanggal</th>
      <th rowspan="2" class="align-middle text-center">Validasi</th>
      <th rowspan="2" class="align-middle text-center">Aksi</th>
    </tr>
    <tr>
      <th>Keberangkatan</th>
      <th>Kepulangan</th>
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
      <td>
        <div>{{ $data->tanggal_kepulangan }}</div>
      </td>
      <td>
        @if ($data->tgl_validasi_admin)
          <div>admin: {{ date('d/m/Y H:m', strtotime($data->tgl_validasi_admin)) }}</div>
        @endif
        @if ($data->tgl_validasi)
          <div>direktur: {{ date('d/m/Y H:m', strtotime($data->tgl_validasi)) }}</div>
        @endif
      </td>
      <td>
        @if (Auth::user()->level=='admin' || ($data->tgl_validasi_admin && Auth::user()->level=='direktur'))
          <a href="/laporan/cetak/{{$data->id}}" class="btn btn-sm btn-warning mb-2">
            <i class="bi bi-printer me-2"></i>
            Cetak Laporan
          </a>
        @endif
        @if ($data->kepulangan)
          <a href="/laporan/cetak/{{$data->id}}?tipe=kepulangan" class="btn btn-sm btn-info mb-2">
            <i class="bi bi-printer me-2"></i>
            Cetak Kepulangan
          </a>
        @endif
      </td>
    </tr>

    @endforeach

  </tbody>
</table>

@endsection