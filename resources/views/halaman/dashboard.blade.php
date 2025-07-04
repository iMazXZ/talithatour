@extends('halaman.layout')

@section('konten')

{{-- Notifikasi Beta Testing --}}
        <!-- <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>⚠ Perhatian!</strong> Website ini masih dalam tahap <b>Beta Testing</b>. Beberapa fitur mungkin belum sepenuhnya berfungsi.
        </div> -->

<div class="title">
  <h3>Dashboard</h3>
  <p>Selamat Datang di Dashboard</p>
      Hallo, {{Auth::user()->nama }}. Anda login sebagai {{Auth::user()->level}}
</div>
@endsection