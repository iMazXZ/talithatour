@extends('halaman.layout')

@section('konten')
<div class="title">
  <h3>Dashboard</h3>
  <p>Selamat Datang di Dashboard</p>
      Hallo, {{Auth::user()->nama }}. Anda login sebagai {{Auth::user()->level}}
</div>
@endsection