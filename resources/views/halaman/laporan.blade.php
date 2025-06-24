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
        @if (Auth::user()->level=='admin' && !$data->kepulangan) 
          <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#buatLaporan-{{ $data->id }}">
            Buat Laporan</button>
        @endif
      </td>
      <td>
        @if ($data->tgl_validasi_admin)
          <div>admin: {{ date('d/m/Y H:m', strtotime($data->tgl_validasi_admin)) }}</div>
        @endif
        @if ($data->tgl_validasi)
          <div>direktur: {{ date('d/m/Y H:m', strtotime($data->tgl_validasi)) }}</div>
        @endif

        @if (Auth::user()->level=='admin' && empty($data->tgl_validasi_admin))
          <form action="/laporan/validasi/{{ $data->id }}" method="post">
            @csrf
            <input type="hidden" name="jenis" value="admin">
            <button class="btn btn-success">Validasi Admin</button>
          </form>
        @elseif ($data->tgl_validasi_admin && Auth::user()->level=='direktur' && empty($data->tgl_validasi))
          <form action="/laporan/validasi/{{ $data->id }}" method="post">
            @csrf
            <button class="btn btn-success">Validasi</button>
          </form>
        @else
          Belum di validasi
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

    <div class="modal fade" id="buatLaporan-{{ $data->id }}" tabindex="-1" aria-labelledby="buatLaporan-{{ $data->id }}Label" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="buatLaporan-{{ $data->id }}Label">Laporan Kepulangan Jamaah</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form action="/laporan/kepulangan/{{$data->id}}" method="post">
              @csrf
              <label for="jumlah">Jumlah jamaah yang pulang</label>
              <input type="number" name="jumlah_jamaah" class="form-control">
              <label for="keterangan">Keterangan</label>
              <textarea name="keterangan" class="form-control"></textarea>
              <button type="submit" class="btn btn-primary mt-2">Submit</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    @endforeach

  </tbody>
</table>
@endsection