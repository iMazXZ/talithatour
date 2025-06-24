@extends ('halaman.layout')

@section('konten')
<div class="title">
  <h3>Pemesanan Paket Haji & Umroh</h3>
</div>

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
      <table class="table">
        <tr>
          <th>No</th>
          <th>Tanggal Pemesanan</th>
          <th>Paket</th>
          <th>Nama</th>
          <th>No Urut</th>
          <th>Status Pembayaran</th>
          <th>Aksi</th>
        </tr>
        @foreach ($pemesanan as $no=>$data)
        <tr>
          <td>{{$no+1}}</td>
          <td>{{date('d/m/Y', strtotime($data->created_at))}}</td>
          <td>
            {{$data->perjalanan->paket->judul}} <br>
            {{date('d/m/Y', strtotime($data->perjalanan->tanggal_keberangkatan))}}<br>
            Rp{{ number_format($data->perjalanan->harga, 0, '.', '.') }}
          </td>
          <td>{{$data->nama_lengkap}}</td>
          <td>{{$data->nomor_urut}}</td>
          <td>{{$data->status_pembayaran}}</td>
          <td>
          @if (Auth::user()->level=='admin')
            <a href="/pemesanan/{{$data->id}}/detail" class="btn btn-sm btn-primary">detail</a>
          @endif
            
          </td>
        </tr>
        @endforeach
      </table>
    </div>
  </div>
</div>
@endsection