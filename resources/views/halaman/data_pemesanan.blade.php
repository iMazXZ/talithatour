@extends ('halaman.layout')

@section('konten')
<div class="title">
  <h3>Daftar Perjalanan Paket Haji & Umroh</h3>
</div>

<div class="container-fluid">
  @foreach ($perjalanan as $data)
  <div class="card mb-3">
    <div class="card-body">
      <div class="d-flex">
        <div>
          <h5 class="card-title">{{ $data->paket->judul }}</h5>
          <p class="card-text">
            Tanggal Keberangkatan: {{ date('d/m/Y', strtotime($data->tanggal_keberangkatan)) }} 
            |
            Harga: Rp{{ number_format($data->harga, 0, '.', '.') }}
          </p>
          <p class="card-text">
            Kuota Tersedia: {{ $data->jamaah()->count() }}/{{ $data->kuota_jamaah }} 
            |
            Jumlah Pemesanan: {{ $data->pemesanan()->count() }}
          </p>
        </div>
        <div class="ms-auto">
          <a href="/data-pemesanan/{{ $data->id }}/perjalanan" class="btn btn-primary">Lihat Detail</a>
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>

@endsection