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
    <h3>Profil Pengguna</h3>
  </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-6">
            <form action="/profil/update" method="post">
                @csrf
                <label for="">Nama Pengguna</label>
                <input type="text" name="nama" value="{{ $user->nama }}" class="form-control mb-2">
                <label for="">Email Pengguna</label>
                <input type="text" name="email" value="{{ $user->email }}" class="form-control mb-2">
                <label for="">Level Pengguna</label>
                <input type="text" value="{{ $user->level}}" class="form-control mb-2" disabled>
                <button class="btn btn-primary">Update</button>
            </form>
        </div>
        <div class="col-md-6">
            <form action="/password/update" method="post">
                @csrf
                <label for="">Password Lama</label>
                <input type="text" name="password_lama" class="form-control mb-2">
                <label for="">Password Baru</label>
                <input type="text" name="password_baru" class="form-control mb-2">
                <button class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>
</div>

@endsection