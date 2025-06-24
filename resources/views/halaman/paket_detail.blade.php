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
    <h3>Detail paket</h3>
    <div class="ms-auto">
        <a href="#" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editpaket">Ubah Paket</a>
    </div>
  </div>
</div>

<div class="container-fluid pt-0">
    <div class="row">
        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <img src="{{ asset('upload/gambar/'.$paket->foto)}}" width="100%" alt="">
                    <h5 class="mt-3">Hapus Paket</h5>
                    <p>Hati hati dalam menghapus paket karna akan menghapus seluruh data pada paket tersebut.</p>
                    <form action="/paket/delete/{{ $paket->id }}" method="post" onsubmit="return confirm('Apakah anda yakin ingin menghapus paket ini?')">
                    @csrf
                    <button class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <h4>Informasi paket</h4>
                    <ul>
                        <li>Judul : {{ $paket->judul }}</li>
                        <li>Judul : {{ $paket->judul }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editpaket" tabindex="-1" aria-labelledby="editpaketLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="editpaketLabel">Edit Paket</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/paket/update/{{ $paket->id }}" method="post" enctype="multipart/form-data">
        <div class="modal-body">
            @csrf
            <label>Judul</label>
            <input type="text" name="judul" class="form-control mb-2" value="{{ $paket->judul }}">
            <label>Jenis</label>
            <select name="jenis" class="form-control mb-2">
                <option value="Umroh" {{ $paket->jenis != 'Umroh' ?: 'selected' }}>Umroh</option>
                <option value="Haji" {{ $paket->jenis != 'Haji' ?: 'selected' }}>Haji</option>
            </select>
            <label>Harga</label>
            <input type="number" name="harga" class="form-control mb-2" value="{{ $paket->harga }}">
            <label>Deskripsi</label>
            <input type="text" name="deskripsi" class="form-control mb-2" value="{{ $paket->deskripsi }}">
            <label>Penerbangan</label>
            <input type="text" name="penerbangan" class="form-control mb-2" value="{{ $paket->penerbangan }}">
            <label>Hotel Bintang</label>
            <select name="hotel" class="form-control mb-2">
                <option value="⭐⭐⭐⭐⭐"  {{ $paket->hotel != '⭐⭐⭐⭐⭐' ?: 'selected' }}>Bintang 5</option>
                <option value="⭐⭐⭐⭐" {{ $paket->hotel != '⭐⭐⭐⭐' ?: 'selected' }}>Bintang 4</option>
                <option value="⭐⭐⭐" {{ $paket->hotel != '⭐⭐⭐' ?: 'selected' }}>Bintang 3</option>
            </select>
            <label>Kuota</label>
            <input type="number" name="kuota" class="form-control mb-2" value="{{ $paket->kuota }}">
            <label>Fasilitas</label>
            <input type="text" name="fasilitas" class="form-control mb-2" value="{{ $paket->fasilitas }}">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control mb-2" value="{{ $paket->foto }}">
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