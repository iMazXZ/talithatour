<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>Talitha Aldi Lestari</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600&family=Roboto&display=swap" rel="stylesheet"> 

        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href="/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
        <link href="/lib/lightbox/css/lightbox.min.css" rel="stylesheet">


        <!-- Customized Bootstrap Stylesheet -->
        <link href="/css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="/css/style.css" rel="stylesheet">
    </head>

    <body>

        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

        <!-- Topbar Start -->
        <div class="container-fluid bg-primary px-5 d-none d-lg-block">
            <div class="row gx-0 align-items-center">
                <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
                    <a href="/" class= 'btn btn-sm btn-light'>Kembali Halaman Awal</a>
                </div>
                <div class="col-lg-4 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        <a href="/registrasi"><small class="me-3 text-light"><i class="fa fa-user me-2"></i>Register</small></a>
                        <a href="/login"><small class="me-3 text-light"><i class="fa fa-sign-in-alt me-2"></i>Login</small></a>
                        <div class="dropdown">
                            <div class="dropdown">
                            <a href="/dashboard" class="text-light"><small><i class="fa fa-home me-2"></i> Hallo, {{ Auth::user()->nama }}</small></a>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Topbar End -->

        <!-- Navbar & Hero Start -->
        <div class="container mb-5 position-relative">
            <h4 class = "text-center mt-3 mb-3">Halaman Pemesanan Paket Perjalanan</h4>
            <div class="row">
                <div class="col-md-4">
                    <img src="{{ asset('upload/gambar/'.$paket->foto)}}" class="img-fluid w-100 rounded" alt="Image">
                    <div class="packages-price">Harga: {{ number_format($paket->harga, 0,'.', '.') }}</div>
                    <h5 class="mb-0">{{ $paket->judul }}</h5>
                    <p class="mb-4">{{$paket->deskripsi}}</p>
                </div>
                <div class="col-md-8">
                    <p>Silahkan Pilih tanggal perjalanan terlebih dahulu</p>
                    <form action="" method="get" class="mb-4">
                        <select name="pid" class="form-control mb-2" onchange="this.form.submit()">
                            <option value=""># Pilih Perjalanan</option>
                            @foreach ($perjalanan as $data)
                                <option value="{{ $data->id }}">
                                    {{ $data->tanggal_keberangkatan }} sampai
                                    {{ $data->tanggal_kepulangan }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                    @if (request('pid'))
                        @php($s_perjalanan = $perjalanan->find(request('pid')))

                        <p>Anda memilih perjalanan pada tanggal {{ $s_perjalanan->tanggal_keberangkatan }} sampai {{ $s_perjalanan->tanggal_kepulangan }}</p>
                    
                        @if ($s_perjalanan->jamaah()->count() >= $s_perjalanan->kuota_jamaah)
                            <div class="alert alert-danger">Maaf, kuota perjalanan ini sudah penuh. Silahkan pilih paket atau perjalanan lain</div>
                        @else
                            <p>Silahkan Isi Formulir Di Bawah Ini</p>
                            <form action="/pesan-paket/{{$paket->id}}/submit" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="id_perjalanan" value="{{ request('pid') }}">

                                <label>Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control mb-2">

                                <label>Bin/Binti</label>
                                <input type="text" name="bin_binti" class="form-control mb-2">

                                <label>Status Perkawinan</label>
                                <input type="text" name="status_perkawinan" class="form-control mb-2">

                                <label>Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control mb-2">

                                <label>Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control mb-2">

                                <label>Nomor Passport</label>
                                <input type="text" name="nomor_passport" class="form-control mb-2">

                                <label>Masa Berlaku Passport</label>
                                <input type="date" name="masa_berlaku_passport" class="form-control mb-2">

                                <label>Nomor KTP</label>
                                <input type="text" name="nomor_ktp" class="form-control mb-2">

                                <label>Alamat Rumah</label>
                                <input type="text" name="alamat_rumah" class="form-control mb-2">

                                <label>Nomor HP</label>
                                <input type="text" name="nomor_hp" class="form-control mb-2">

                                <label>RT/RW</label>
                                <input type="text" name="rt_rw" class="form-control mb-2">

                                <label>Desa</label>
                                <input type="text" name="desa" class="form-control mb-2">

                                <label>Kode Pos</label>
                                <input type="text" name="kode_pos" class="form-control mb-2">

                                <label>Kecamatan</label>
                                <input type="text" name="kecamatan" class="form-control mb-2">

                                <label>Kabupaten</label>
                                <input type="text" name="kabupaten" class="form-control mb-2">

                                <label>Provinsi</label>
                                <input type="text" name="provinsi" class="form-control mb-2">

                                <label>Pekerjaan</label>
                                <input type="text" name="pekerjaan" class="form-control mb-2">

                                <label>Pas Foto</label>
                                <input type="file" name="pas_foto" class="form-control mb-2">

                                <label>Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-control mb-2">
                                    <option value="Laki-Laki">Laki-Laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>

                                <label>Agama</label>
                                <input type="text" name="agama" class="form-control mb-2">

                                <label>Nama Bapak</label>
                                <input type="text" name="nama_bapak" class="form-control mb-2">

                                <label>Nama Ibu</label>
                                <input type="text" name="nama_ibu" class="form-control mb-2">

                                <label>Jenis Kelamin Bapak</label>
                                <input type="text" name="jenis_kelamin_bapak" class="form-control mb-2">

                                <label>Jenis Kelamin Ibu</label>
                                <input type="text" name="jenis_kelamin_ibu" class="form-control mb-2">

                                <label>Tempat Lahir Bapak</label>
                                <input type="text" name="tempat_lahir_bapak" class="form-control mb-2">

                                <label>Tempat Lahir Ibu</label>
                                <input type="text" name="tempat_lahir_ibu" class="form-control mb-2">

                                <label>Tanggal Lahir Bapak</label>
                                <input type="date" name="tanggal_lahir_bapak" class="form-control mb-2">

                                <label>Tanggal Lahir Ibu</label>
                                <input type="date" name="tanggal_lahir_ibu" class="form-control mb-2">

                                <label>Pekerjaan Bapak</label>
                                <input type="text" name="pekerjaan_bapak" class="form-control mb-2">

                                <label>Pekerjaan Ibu</label>
                                <input type="text" name="pekerjaan_ibu" class="form-control mb-2">

                                <label>Nama Pasangan</label>
                                <input type="text" name="nama_pasangan" class="form-control mb-2">

                                <label>Jenis Kelamin Pasangan</label>
                                <input type="text" name="jenis_kelamin_pasangan" class="form-control mb-2">

                                <label>Tempat Lahir Pasangan</label>
                                <input type="text" name="tempat_lahir_pasangan" class="form-control mb-2">

                                <label>Tanggal Lahir Pasangan</label>
                                <input type="date" name="tanggal_lahir_pasangan" class="form-control mb-2">

                                <label>Pekerjaan Pasangan</label>
                                <input type="text" name="pekerjaan_pasangan" class="form-control mb-2">

                                <label>Dokumen Kelengkapan Foto KTP, KK, Akte Kelahiran, Buku Nikah, Paspor (jika punya) (masukkan link google drive)</label>
                                <input type="text" name="dokumen_kelengkapan" class="form-control mb-2">

                                <button class="btn btn-primary">Submit Formulir</button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        <!-- Copyright Start -->
        <div class="container-fluid copyright text-body py-4">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-md-5 text-center text-md-end mb-md-0">
                        <i class="fas fa-copyright me-2"></i><a class="text-white" href="#">2024</a>
                    </div>
                    <div class="col-md-6 text-center text-md-start">
                        <!--/*** This template is free as long as you keep the below author’s credit link/attribution link/backlink. ***/-->
                        <!--/*** If you'd like to use the template without the below author’s credit link/attribution link/backlink, ***/-->
                        <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
                        Designed By <a class="text-white" href=""></a><a href="">Galuh Retno Muninggar</a>
                    </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright End -->

        <!-- Back to Top -->
        <a href="#" class="btn btn-primary btn-primary-outline-0 btn-md-square back-to-top"><i class="fa fa-arrow-up"></i></a>   

        
        <!-- JavaScript Libraries -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="/lib/easing/easing.min.js"></script>
        <script src="/lib/waypoints/waypoints.min.js"></script>
        <script src="/lib/owlcarousel/owl.carousel.min.js"></script>
        <script src="/lib/lightbox/js/lightbox.min.js"></script>
        

        <!-- Template Javascript -->
        <script src="/js/main.js"></script>
    </body>

</html>