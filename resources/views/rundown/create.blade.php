@extends('halaman.layout')

@section('konten')
<div class="container">
    <h4>Tambah Rundown</h4>
    <form action="{{ route('rundown.store') }}" method="POST">
        @csrf
        @include('rundown._form')
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
