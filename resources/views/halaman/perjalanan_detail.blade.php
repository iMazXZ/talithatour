@extends('halaman.layout')

@section('konten')

@if (session('error'))
  <div class="alert alert-danger">
    {{ session('error') }}
  </div>
@endif

@if (session('success'))
  <div class="alert alert-success">
    {{ session('success') }}
  </div>
@endif

<div class="title">
  <d class="d-flex">   
    <h3>Detail Perjalanan</h3>
    <div class="ms-auto">
        <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#uploadrundown">Upload Rundown</a>
        <a href="#" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editperjalanan">Ubah Perjalanan</a>
    </div>
  </div>
  <ul>
    <li>Nama Paket : {{ $paket->judul }}</li>
    <li>Kuota: {{$perjalanan->jamaah()->count()}}/{{ $perjalanan->kuota_jamaah }}</li>
    <li>Tanggal Keberangkatan : {{ date('d/m/Y', strtotime($perjalanan->tanggal_keberangkatan)) }}</li>
    <li>Tanggal Kepulangan : {{ date('d/m/Y', strtotime($perjalanan->tanggal_kepulangan)) }}</li>
    <li>Biaya Perorang : Rp{{ number_format($perjalanan->harga,0,'.','.') }}</li>
    <li>Hotel Mekkah : {{ $perjalanan->hotel_mekkah }}</li>
    <li>Hotel Madinah : {{ $perjalanan->hotel_madinah }}</li>
    @if ($perjalanan->rundown)
        <li>Rundown Perjalanan : <a href="{{ asset('upload/rundown/'.$perjalanan->rundown) }}" download="">Download</a> </li>
    @endif
  </ul>
</div>

<div class="container-fluid pt-0">
    <div class="card">
        <div class="card-body">
            <h4>Daftar Jamaah</h4>
            <table class="table">
                <thead>
                    <tr>
                        <th>No Urut</th>
                        <th>Nama</th>
                        <th>Bin/Binti</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th>Status Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jamaah as $data )
                        <tr>
                            <td>{{ $data->nomor_urut }}</td>
                            <td>{{ $data->nama_lengkap }}</td>
                            <td>{{ $data->bin_binti }}</td>
                            <td>{{ $data->jenis_kelamin }}</td>
                            <td>{{ $data->alamat->alamat_rumah }}</td>
                            <td>{{ $data->status_pembayaran }}</td>

                        </tr>     
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        <div class="card">
            <div class="card-body">
                <h5>hapus perjalanan</h5>
                <p>hati hati dalam menghapus perjalanan karna akan menghapus seluruh data pada perjalanan tersebut</p>
                <form action="/perjalanan/delete/{{ $perjalanan->id }}" method="post" onsubmit="return confirm('Apakah anda yakin ingin menghapus perjalanan ini?')">
                  @csrf
                  <button class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="uploadrundown" tabindex="-1" aria-labelledby="uploadrundownLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="uploadrundownLabel">Upload Rundown</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/perjalanan/rundown/{{ $perjalanan->id }}" method="post" enctype="multipart/form-data">
        <div class="modal-body">
            @if ($perjalanan->rundown)
                <iframe src="{{ asset('upload/rundown/'.$perjalanan->rundown) }}" width="100%" frameborder="0"></iframe>
                <br>
            @endif
            @csrf
            <label>File Rundown (pdf)</label>
            <input type="file" name="rundown" class="form-control" required>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Upload</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="editperjalanan" tabindex="-1" aria-labelledby="editperjalananLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="editperjalananLabel">Edit Perjalanan</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/perjalanan/update/{{ $perjalanan->id }}" method="post">
        <div class="modal-body">
            @csrf
            <label>Pilih Paket</label>
            <select name="id_paket" class="form-control mb-2" disabled>
                <option value="{{$perjalanan->id_paket}}">{{$perjalanan->paket->judul}}</option>
            </select>
            <label>Tanggal Keberangkatan</label>
            <input type="date" name="tanggal_keberangkatan" value="{{ $perjalanan->tanggal_keberangkatan }}" class="form-control mb-2">
            <label>Tanggal Kepulangan</label>
            <input type="date" name="tanggal_kepulangan" value="{{ $perjalanan->tanggal_kepulangan }}" class="form-control mb-2">
            <label>Kuota Jamaah</label>
            <input type="number" name="kuota_jamaah" value="{{ $perjalanan->kuota_jamaah }}" class="form-control mb-2">
            <label>Harga</label>
            <input type="number" name="harga" value="{{ $perjalanan->harga }}" class="form-control mb-2" disabled>
            <label>Hotel Mekkah</label>
            <input type="text" name="hotel_mekkah"  value="{{ $perjalanan->hotel_mekkah }}" class="form-control mb-2">
            <label>Hotel Madinah</label>
            <input type="text" name="hotel_madinah"  value="{{ $perjalanan->hotel_madinah }}" class="form-control mb-2">
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection