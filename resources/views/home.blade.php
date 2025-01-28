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
        <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
        <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">


        <!-- Customized Bootstrap Stylesheet -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="css/style.css" rel="stylesheet">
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
            <div class="row gx-0">
                <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-twitter fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-facebook-f fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-linkedin-in fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-instagram fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle" href=""><i class="fab fa-youtube fw-normal"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        <a href="/registrasi"><small class="me-3 text-light"><i class="fa fa-user me-2"></i>Register</small></a>
                        <a href="/login"><small class="me-3 text-light"><i class="fa fa-sign-in-alt me-2"></i>Login</small></a>
                        <div class="dropdown">
                            <a href="#" class="dropdown-toggle text-light" data-bs-toggle="dropdown"><small><i class="fa fa-home me-2"></i> My Dashboard</small></a>
                            <div class="dropdown-menu rounded">
                                <a href="#" class="dropdown-item"><i class="fas fa-user-alt me-2"></i> My Profile</a>
                                <a href="#" class="dropdown-item"><i class="fas fa-comment-alt me-2"></i> Inbox</a>
                                <a href="#" class="dropdown-item"><i class="fas fa-bell me-2"></i> Notifications</a>
                                <a href="#" class="dropdown-item"><i class="fas fa-cog me-2"></i> Account Settings</a>
                                <a href="#" class="dropdown-item"><i class="fas fa-power-off me-2"></i> Log Out</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Topbar End -->

        <!-- Navbar & Hero Start -->
        <div class="container-fluid position-relative p-0">
            <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
                <a href="" class="navbar-brand p-0">
                    <!-- <h1 class="m-0"><i class="fa fa-map-marker-alt me-3"></i>Travela</h1> -->
                    <img src="img/logo.png" alt="Logo">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="index.html" class="nav-item nav-link active">Home</a>
                        <a href="about.html" class="nav-item nav-link">Profil Kami</a>
                        <a href="about.html" class="nav-item nav-link">Paket Umroh</a>
                        <a href="services.html" class="nav-item nav-link">Galeri</a>
                        <a href="packages.html" class="nav-item nav-link">Kontak Kami</a>
                        <div class="nav-item dropdown">
                            </div>
                        </div>
                    </div>
                    <a href="#data-paket" class="btn btn-primary rounded-pill py-2 px-4 ms-lg-4">Pesan Sekarang</a>
                </div>
            </nav>
        <!-- Navbar & Hero End -->
         
            <!-- Carousel Start -->
            <div class="carousel-header">
                <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active"></li>
                        <li data-bs-target="#carouselId" data-bs-slide-to="1"></li>
                        <li data-bs-target="#carouselId" data-bs-slide-to="2"></li>
                    </ol>
                    <div class="carousel-inner" role="listbox">
                        <div class="carousel-item active">
                            <img src="img/awal4.jpg" class="img-fluid" alt="Image">
                            <div class="carousel-caption">
                                <div class="p-3" style="max-width: 900px;">
                                    <h4 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Selamat Datang Di</h4>
                                    <h1 class="display-2 text-capitalize text-white mb-4">PT Talitha Aldi Lestari</h1>
                                    <p class="mb-5 fs-5">Pendamping  Perjalanan Ibadah Anda
                                    </p>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5" href="#">Lihat Paket</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="img/awal6.jpg" class="img-fluid" alt="Image">
                            <div class="carousel-caption">
                                <div class="p-3" style="max-width: 900px;">
                                    <h4 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Travel Umroh Terbaik</h4>
                                    <h1 class="display-2 text-capitalize text-white mb-4">PT Talitha Aldi Lestari</h1>
                                    <p class="mb-5 fs-5">Umroh Murah Umroh Mudah 
                                    </p>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5" href="#">Lihat Paket</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="img/awal5.jpg" class="img-fluid" alt="Image">
                            <div class="carousel-caption">
                                <div class="p-3" style="max-width: 900px;">
                                    <h4 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Travel Umroh Terpercaya</h4>
                                    <h1 class="display-2 text-capitalize text-white mb-4">PT Talitha Aldi Lestari</h1>
                                    <p class="mb-5 fs-5">PT. Talitha Aldi Lestari siap menjadi teman perjalanan anda ke tanah suci. Kami mengutamakan kualitas layanan demi keamanan dan kenyamanan ibadah anda Bersama keluarga. 
                                    </p>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5" href="#">Lihat Paket</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon btn bg-primary" aria-hidden="false"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
                        <span class="carousel-control-next-icon btn bg-primary" aria-hidden="false"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
            <!-- Carousel End -->

        <!-- About Start -->
        <div class="container-fluid about py-5">
            <div class="container py-5">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5">
                        <div class="h-100" style="border: 50px solid; border-color: transparent #13357B transparent #13357B;">
                            <img src="img/TAL.jpg" class="img-fluid w-100 h-100" alt="">
                        </div>
                    </div>
                    <div class="col-lg-7" style="background: linear-gradient(rgba(255, 255, 255, .8), rgba(255, 255, 255, .8)), url(img/about-img-1.png);">
                        <h5 class="section-about-title pe-3">Tentang Kami</h5>
                        <h1 class="mb-4">Welcome to <span class="text-primary">PT. Talitha Aldi Lestari</span></h1>
                        <p class="mb-4">Talitha Aldi Lestari merupakan perusahaan penyelenggara umroh dan tour yang memberikan pelayanan mudah dan amanah dengan izin usaha di bidang biro perjalanan wisata.</p>
                        <p class="mb-4"></p>
                        <div class="row gy-2 gx-4 mb-4">
                        <div class="col-sm-6">
                                <p class="mb-0"><i class=></i>VISI</p>
                            </div>
                        <div class="col-sm-6">
                                <p class="mb-0"><i class=></i>MISI</p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Menjadi penyelenggara Umrah dan Haji Khusus dengan pelayanan berkualitas dan bimbingan ibadah sesuai Al – Qur’an dan Sunnah Rasulullah SAW.</p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Senantiasa berupaya untuk berpegang teguh kepada prinsip-prinsip ajaran Islam dalam semua operasional perusahaan..</p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Memberikan pelayanan Tour & Travel secara komprehensif dan integral dengan berorientasi kepada kepuasan pelanggan.</p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Memiliki Sumber Daya Insani yang bertaqwa, loyal kepada perusahaan, amanah, profesional dan mekanisme kondusif, efektif dan efisien.</p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-0"><i class=></i></p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Inovatif, progresif dan bekerja keras untuk memberikan pelayanan terbaik kepada segenap pelanggan.</p>
                            </div>
                        </div>
                        <a class="btn btn-primary rounded-pill py-3 px-5 mt-2" href="">Read More</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->

        <!-- Paket Start -->
        <div class="container-fluid packages py-5">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Paket Umroh</h5>
                    <h1 class="mb-0">Rekomendasi Paket Umroh</h1>
                </div>
                <div class="row justify-content-center" id ="data-paket">
                    @foreach ($paket as $data)
                    <div class="col-md-4 mb-4">
                        <div class="packages-item">
                            <div class="packages-img">
                                <img src="{{ asset('upload/gambar/'.$data->foto)}}" class="img-fluid w-100 rounded-top" alt="Image">
                                <div class="packages-info d-flex border border-start-0 border-end-0 position-absolute" style="width: 100%; bottom: 0; left: 0; z-index: 5;">
                                    <small class="flex-fill text-center border-end py-2"><i class="fa fa-calendar-alt me-2"></i>9 Hari</small>
                                    
                                </div>
                                <div class="packages-price py-2 px-4">{{ number_format($data->harga, 0,'.', '.') }}</div>
                            </div>
                            <div class="packages-content bg-light">
                                <div class="p-4 pb-0">
                                    <h5 class="mb-0">{{ $data->judul }}</h5>
                                    <small class="text-uppercase">Umroh Bintang</small>
                                    <div class="mb-3">
                                        {{ $data->hotel}}
                                    </div>
                                    <p class="mb-4">{{$data->deskripsi}}</p>
                                </div>
                                <div class="row bg-primary rounded-bottom mx-0">
                                    <div class="col-6"></div>
                                    <div class="col-6 text-end px-0">
                                        <a href="/pesan-paket/{{$data->id}}" class="btn-hover btn text-white py-2 px-4">Pesan Sekarang</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- Paket End -->

        <!-- Galeri Start -->
        <div class="container-fluid destination py-5">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Galeri</h5>
                    <h1 class="mb-0">Galeri Perjalanan Jamaah</h1>
                </div>
                <div class="tab-class text-center">
                    <ul class="nav nav-pills d-inline-flex justify-content-center mb-5">
                        <li class="nav-item">
                            <a class="" data-bs-toggle="pill" href="#tab-1">
                                <span class="text-dark" style="width: 150px;"></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="" data-bs-toggle="pill" href="#tab-2">
                                <span class="text-dark" style="width: 150px;"></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="" data-bs-toggle="pill" href="#tab-3">
                                <span class="text-dark" style="width: 150px;"></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="" data-bs-toggle="pill" href="#tab-4">
                                <span class="text-dark" style="width: 150px;"></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="" data-bs-toggle="pill" href="#tab-5">
                                <span class="text-dark" style="width: 150px;"></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="" data-bs-toggle="pill" href="#tab-6">
                                <span class="text-dark" style="width: 150px;"></span>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div id="tab-1" class="tab-pane fade show p-0 active">
                            <div class="row g-4">
                                <div class="col-xl-8">
                                    <div class="row g-4">
                                        <div class="col-lg-6">
                                            <div class="destination-img">
                                                <img class="img-fluid rounded w-100" src="img/g1.jpeg" alt="">
                                                <div class="destination-overlay p-4">
                                                    <a href="#" class=""></a>
                                                    <h4 class=""></h4>
                                                    <a href="#" class="btn-hover text-white"><i class=""></i></a>
                                                </div>
                                                <div class="search-icon">
                                                        <a href="img/g1.jpeg" data-lightbox="destination-1"><i class="fa fa-plus-square fa-1x btn btn-light btn-lg-square text-primary"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="destination-img">
                                                <img class="img-fluid rounded w-100" src="img/g3.jpg" alt="">
                                                <div class="destination-overlay p-4">
                                                    <a href="#" class=""></a>
                                                    <h4 class=""></h4>
                                                    <a href="#" class="btn-hover text-white"><i class=""></i></a>
                                                </div>
                                                <div class="search-icon">
                                                    <a href="img/g3.jpg" data-lightbox="destination-1"><i class="fa fa-plus-square fa-1x btn btn-light btn-lg-square text-primary"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="destination-img">
                                                <img class="img-fluid rounded w-100" src="img/g5.jpg" alt="">
                                                <div class="destination-overlay p-4">
                                                    <a href="#" class=""></a>
                                                    <h4 class=""></h4>
                                                    <a href="#" class="btn-hover text-white"><i class=""></i></a>
                                                </div>
                                                <div class="search-icon">
                                                    <a href="img/g5.jpg" data-lightbox="destination-1"><i class="fa fa-plus-square fa-1x btn btn-light btn-lg-square text-primary"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="destination-img h-100">
                                                <img class="img-fluid rounded w-100" src="img/g9.jpg" style="object-fit: cover; min-height: 300px;" alt="">
                                                <div class="destination-overlay p-4">
                                                    <a href="#" class=""></a>
                                                    <h4 class="text-white mb-2 mt-3"></h4>
                                                    <a href="#" class="btn-hover text-white"><i class=""></i></a>
                                                </div>
                                                <div class="search-icon">
                                                    <a href="img/g9.jpg" data-lightbox="destination-1"><i class="fa fa-plus-square fa-1x btn btn-light btn-lg-square text-primary"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4">
                                    <div class="destination-img h-100">
                                        <img class="img-fluid rounded w-100 h-100" src="img/g10.jpeg" style="object-fit: cover; min-height: 300px;" alt="">
                                        <div class="destination-overlay p-4">
                                            <a href="#" class=""></a>
                                            <h4 class="text-white mb-2 mt-3"></h4>
                                            <a href="#" class="btn-hover text-white"><i class=""></i></a>
                                        </div>
                                        <div class="search-icon">
                                            <a href="img/g10.jpeg" data-lightbox="destination-1"><i class="fa fa-plus-square fa-1x btn btn-light btn-lg-square text-primary"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="destination-img">
                                        <img class="img-fluid rounded w-100" src="img/g7.jpg" alt="object-fit: cover; min-height: 300px;">
                                        <div class="destination-overlay p-4">
                                            <a href="#" class=""></a>
                                            <h4 class="text-white mb-2 mt-3"></h4>
                                            <a href="#" class="btn-hover text-white"><i class=""></i></a>
                                        </div>
                                        <div class="search-icon">
                                            <a href="img/g7.jpg" data-lightbox="destination-1"><i class="fa fa-plus-square fa-1x btn btn-light btn-lg-square text-primary"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="destination-img">
                                        <img class="img-fluid rounded w-100" src="img/g11.jpg" alt="">
                                        <div class="destination-overlay p-4">
                                            <a href="#" class=""></a>
                                            <h4 class="text-white mb-2 mt-3"></h4>
                                            <a href="#" class="btn-hover text-white"><i class=""></i></a>
                                        </div>
                                        <div class="search-icon">
                                            <a href="img/g11.jpg" data-lightbox="destination-1"><i class="fa fa-plus-square fa-1x btn btn-light btn-lg-square text-primary"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="destination-img">
                                        <img class="img-fluid rounded w-100" src="img/g6.jpeg" alt="">
                                        <div class="destination-overlay p-4">
                                            <a href="#" class=""></a>
                                            <h4 class="text-white mb-2 mt-3"></h4>
                                            <a href="#" class="btn-hover text-white"><i class=""></i></a>
                                        </div>
                                        <div class="search-icon">
                                            <a href="img/g6.jpeg" data-lightbox="destination-1"><i class="fa fa-plus-square fa-1x btn btn-light btn-lg-square text-primary"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Galeri End -->

        <!-- Fasilitas Start -->
        <div class="container-fluid ExploreTour py-5">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Fasilitas Jamaah</h5>
                    <h1 class="mb-4">Fasilitas Yang Disediakan</h1>
                    
        <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 pe-0">
                                    <div class="service-content">
                                        <h5 class="mb-4">Konsumsi</h5>
                                        <p class="mb-0">Konsumsi yang terjamin dari mulai perjalanan sampai selesai.
                                        </p>
                                    </div>
                                    <div class="service-icon p-4">
                                        <i class="fa fa-utensils  fa-4x text-primary"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="service-content-inner d-flex align-items-center  bg-white border border-primary rounded p-4 pe-0">
                                    <div class="service-content">
                                        <h5 class="mb-4">Hotel Penginapan</h5>
                                        <p class="mb-0">Akomodasi hotel/penginapan terbaik dan ternyaman.
                                        </p>
                                    </div>
                                    <div class="service-icon p-4">
                                        <i class="fa fa-hotel fa-4x text-primary"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 pe-0">
                                    <div class="service-content">
                                        <h5 class="mb-4">Perlengkapan Umroh</h5>
                                        <p class="mb-0">Perlengkapan umroh dengan perlengkapan kebutuhan ibadah yang lengkap.
                                        </p>
                                    </div>
                                    <div class="service-icon p-4">
                                        <i class="fa fa-user fa-4x text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 ps-0">
                                    <div class="service-icon p-4">
                                        <i class="fa fa-passport fa-4x text-primary"></i>
                                    </div>
                                    <div class="service-content">
                                        <h5 class="mb-4">Pengurusan Syarat Jamaah</h5>
                                        <p class="mb-0">Pengurusan dokumen persyaratan haji dan umrah untuk keperluan ibadah.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 ps-0">
                                    <div class="service-icon p-4">
                                        <i class="fa fa-taxi  fa-4x text-primary"></i>
                                    </div>
                                    <div class="service-content">
                                        <h5 class="mb-4">Transportasi</h5>
                                        <p class="mb-0">Akomodasi perjalanan di Saudi Arabia.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="service-content-inner d-flex align-items-center bg-white border border-primary rounded p-4 ps-0">
                                    <div class="service-icon p-4">
                                        <i class="fa fa-newspaper fa-4x text-primary"></i>
                                    </div>
                                    <div class="service-content">
                                        <h5 class="mb-4">Tiket Pesawat</h5>
                                        <p class="mb-0">Tiket pesawat PP untuk perjalanan ke tanah suci.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="text-center">
                            <a class="btn btn-primary rounded-pill py-3 px-5 mt-2" href="">Service More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Fasilitas End -->

        <!-- Kontak Start -->
        <div class="container-fluid footer py-5">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="mb-4 text-white">Contact</h4>
                            <a href=""><i class="fas fa-home me-2"></i> Jl. Raden Intan No. 71 Imopuro, Metro Pusat, Kota Metro, Lampung, 34124</a>
                            <a href=""><i class="fas fa-envelope me-2"></i>lampungtalitha@gmail.com</a>
                            <a href=""><i class="fas fa-phone me-2"></i>081237536116</a>
                            <a href="" class="mb-3"><i class="fas fa-print me-2"></i>0725-7858709</a>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-share fa-2x text-white me-2"></i>
                                <a class="btn-square btn btn-primary rounded-circle mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn-square btn btn-primary rounded-circle mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn-square btn btn-primary rounded-circle mx-1" href=""><i class="fab fa-instagram"></i></a>
                                <a class="btn-square btn btn-primary rounded-circle mx-1" href=""><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="mb-4 text-white">Company</h4>
                            <a href=""><i class="fas fa-angle-right me-2"></i> Home</a>
                            <a href=""><i class="fas fa-angle-right me-2"></i> Profil Kami</a>
                            <a href=""><i class="fas fa-angle-right me-2"></i> Paket Umroh</a>
                            <a href=""><i class="fas fa-angle-right me-2"></i> Galeri</a>
                            <a href=""><i class="fas fa-angle-right me-2"></i> Kontak Kami</a>
                            
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="mb-4 text-white">Proses</h4>
                            <a href=""><i class="fas fa-angle-right me-2"></i> Pilih Paket Umroh</a>
                            <a href=""><i class="fas fa-angle-right me-2"></i> Lengkapi Dokumen</a>
                            <a href=""><i class="fas fa-angle-right me-2"></i> Lunasi Pembayaran</a>
                            <a href=""><i class="fas fa-angle-right me-2"></i> Dapatkan Jadwal Perjalanan</a>
                            <a href=""><i class="fas fa-angle-right me-2"></i> Nikmati Perjalanannya</a>
                            
                        </div>
                    </div>
                    
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Kontak End -->
        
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
        <script src="lib/easing/easing.min.js"></script>
        <script src="lib/waypoints/waypoints.min.js"></script>
        <script src="lib/owlcarousel/owl.carousel.min.js"></script>
        <script src="lib/lightbox/js/lightbox.min.js"></script>
        

        <!-- Template Javascript -->
        <script src="js/main.js"></script>
    </body>

</html>