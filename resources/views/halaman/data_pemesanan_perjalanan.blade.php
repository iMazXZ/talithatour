@extends ('halaman.layout')

@section('konten')
<div class="container-fluid">
    <h3>Daftar Pemesanan Paket Haji & Umroh</h3>
    <h5 class="card-title">Paket : {{ $perjalanan->paket->judul }}</h5>
    <p class="card-text">
    Tanggal Keberangkatan: {{ date('d/m/Y', strtotime($perjalanan->tanggal_keberangkatan)) }} 
    |
    Harga: Rp{{ number_format($perjalanan->harga, 0, '.', '.') }}
    </p>
    <p class="card-text">Kuota Tersedia: {{ $perjalanan->jamaah()->count() }}/{{ $perjalanan->kuota_jamaah }}</p>
</div>

<div class="container-fluid">
  <div class="card">
    <div class="card-body">
        <h6>Silahkan Klik Detail Untuk Melihat dan Mengkonfirmasi Pemesanan. Pastikan Anda Mengkonfirmasi Pembayaran Dari Daftar Paling Atas Terlebih Dahulu (FCFS = First Come First Served)</h6>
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
          @if ($data->tanggal_dp)
          <td>{{date('d/m/Y H:i', strtotime($data->tanggal_dp))}}</td>
          @else
          <td>-</td>
          @endif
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
            @if($data->cekDpSebelumnya() && $data->tanggal_dp)
                <a href="/pemesanan/{{$data->id}}/detail" class="btn btn-sm btn-primary">detail</a>
            @endif
          @endif
            
          </td>
        </tr>
        @endforeach
      </table>
    </div>
  </div>
</div>
@endsection