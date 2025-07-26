@extends('halaman.layout')

@section('konten')
<div class="title">
    <a href="/paket" class="">Kembali</a>
    <h3>Tambah Paket Haji & Umroh</h3>

    @if (session('sukses'))
        <div class="alert alert-success">
         {{ session('sukses') }}
        </div>
    @endif
  
</div>
<form action="/paket/submit" method="post" enctype="multipart/form-data">
    @csrf
    <label>Judul</label>
    <input type="text" name="judul" class="form-control mb-2">
    <label>Jenis</label>
    <select name="jenis" class="form-control mb-2">
        <option value="Umroh">Umroh</option>
        <option value="Haji">Haji</option>
    </select>
    <label>Harga</label>
    <input type="number" name="harga" class="form-control mb-2">
    <label>Penerbangan</label>
    <input type="text" name="penerbangan" class="form-control mb-2">
    <label>Hotel Bintang</label>
    <select name="hotel" class="form-control mb-2">
        <option value="⭐⭐⭐⭐⭐">Bintang 5</option>
        <option value="⭐⭐⭐⭐">Bintang 4</option>
        <option value="⭐⭐⭐">Bintang 3</option>
    </select>
    <label>Kuota</label>
    <input type="number" name="kuota" class="form-control mb-2">
    <label>Fasilitas</label>
<textarea name="fasilitas" class="form-control mb-2" id="mytextarea" rows="10">
<ol>
<li>Visa Umroh</li>
<li>Tiket Pesawat PP</li>
<li>Perlengkapan Umroh</li>
<li>Pembimbing & Manasik</li>
<li>Handling Domestik & Internasional</li>
<li>Ziarah Mekkah & Madinah</li>
<li>Makan Sehari 3X Masakan Indonesia</li>
<li>Air Zam Zam 5 Liter</li>
<li>Koper Besar</li>
<li>Koper Kecil</li>
<li>Tas</li>
<li>Kain Ihram</li>
<li>Sabuk</li>
<li>Mukena</li>
<li>Jilbab</li>
<li>Syal</li>
<li>Buku Doa</li>
<li>Batik</li>
</ol>
</textarea>
    <label>Foto</label>
    <input type="file" name="foto" class="form-control mb-2">
    <button class="btn btn-primary">Tambah</button>
</form>
@endsection
<script>
  tinymce.init({
    selector: '#mytextarea',
    menubar: false,
    plugins: 'lists',
    toolbar: 'undo redo | bold italic | bullist numlist',
    forced_root_block: '', // mencegah <p> otomatis
    content_style: "ol { margin-left: 1.5em; }"
  });
</script>
