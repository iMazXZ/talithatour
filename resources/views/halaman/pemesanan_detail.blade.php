@extends('halaman.layout')

@section('konten')
<div class="title">
  <h3>Detail Pemesanan Paket</h3>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-5">
            <img src="{{ asset('upload/gambar/'.$paket->foto)}}" class="img-fluid w-100 rounded" alt="Image">
            <div class="packages-price">Harga: Rp{{ number_format($pemesanan->perjalanan->harga, 0,'.', '.') }}</div>
            <h5 class="mb-0">{{ $paket->judul }}</h5>
            <p>{{$paket->deskripsi}}</p>
            @if ($pemesanan->perjalanan->rundown)
            <p>
                <a href="/upload/rundown/{{ $pemesanan->perjalanan->rundown }}" class="btn btn-success w-100" download="">Download Rundown</a>
            </p>
            @endif
            <form class="mt-2">
                @csrf
                <label>Perjalanan yang dipilih</label>
                <input type="text" name="id_perjalanan" value="{{ $pemesanan->perjalanan->tanggal_keberangkatan }} sampai {{ $pemesanan->perjalanan->tanggal_kepulangan }}" disabled class="form-control mb-2">

                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ $pemesanan->nama_lengkap }}" disabled class="form-control mb-2">

                <label>Bin/Binti</label>
                <input type="text" name="bin_binti" value="{{ $pemesanan->bin_binti }}" disabled class="form-control mb-2">

                <label>Status Perkawinan</label>
                <input type="text" name="status_perkawinan" value="{{ $pemesanan->status_perkawinan }}" disabled class="form-control mb-2">

                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="{{ $pemesanan->tempat_lahir }}" disabled class="form-control mb-2">

                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ $pemesanan->tanggal_lahir }}" disabled class="form-control mb-2">

                <label>Nomor Passport</label>
                <input type="text" name="nomor_passport" value="{{ $pemesanan->nomor_passport }}" disabled class="form-control mb-2">

                <label>Masa Berlaku Passport</label>
                <input type="date" name="masa_berlaku_passport" value="{{ $pemesanan->masa_berlaku_passport }}" disabled class="form-control mb-2">

                <label>Nomor KTP</label>
                <input type="text" name="nomor_ktp" value="{{ $pemesanan->nomor_ktp }}" disabled class="form-control mb-2">

                <label>Alamat Rumah</label>
                <input type="text" name="alamat_rumah" value="{{ $pemesanan->alamat->alamat_rumah }}" disabled class="form-control mb-2">

                <label>Nomor HP</label>
                <input type="text" name="nomor_hp" value="{{ $pemesanan->nomor_hp }}" disabled class="form-control mb-2">

                <label>RT/RW</label>
                <input type="text" name="rt_rw" value="{{ $pemesanan->alamat->rt_rw }}" disabled class="form-control mb-2">

                <label>Desa</label>
                <input type="text" name="desa" value="{{ $pemesanan->alamat->desa }}" disabled class="form-control mb-2">

                <label>Kode Pos</label>
                <input type="text" name="kode_pos" value="{{ $pemesanan->alamat->kode_pos }}" disabled class="form-control mb-2">

                <label>Kecamatan</label>
                <input type="text" name="kecamatan" value="{{ $pemesanan->alamat->kecamatan }}" disabled class="form-control mb-2">

                <label>Kabupaten</label>
                <input type="text" name="kabupaten" value="{{ $pemesanan->alamat->kabupaten }}" disabled class="form-control mb-2">

                <label>Provinsi</label>
                <input type="text" name="provinsi" value="{{ $pemesanan->alamat->provinsi }}" disabled class="form-control mb-2">

                <label>Pekerjaan</label>
                <input type="text" name="pekerjaan" value="{{ $pemesanan->pekerjaan }}" disabled class="form-control mb-2">

                <label>Pas Foto</label>
                <img src="{{ asset('upload/dokumen/'.$pemesanan->pas_foto)}}" width="300" class="rounded d-block" alt="Image">
                
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" value="{{ $pemesanan->jenis_kelamin }}" disabled class="form-control mb-2">
                    <option value="Laki-Laki">Laki-Laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>

                <label>Agama</label>
                <input type="text" name="agama" value="{{ $pemesanan->agama }}" disabled class="form-control mb-2">

                <label>Nama Bapak</label>
                <input type="text" name="nama_bapak" value="{{ $pemesanan->keluarga->nama_bapak }}" disabled class="form-control mb-2">

                <label>Nama Ibu</label>
                <input type="text" name="nama_ibu" value="{{ $pemesanan->keluarga->nama_ibu }}" disabled class="form-control mb-2">

                <label>Jenis Kelamin Bapak</label>
                <input type="text" name="jenis_kelamin_bapak" value="{{ $pemesanan->keluarga->jenis_kelamin_bapak }}" disabled class="form-control mb-2">

                <label>Jenis Kelamin Ibu</label>
                <input type="text" name="jenis_kelamin_ibu" value="{{ $pemesanan->keluarga->jenis_kelamin_ibu }}" disabled class="form-control mb-2">

                <label>Tempat Lahir Bapak</label>
                <input type="text" name="tempat_lahir_bapak" value="{{ $pemesanan->keluarga->tempat_lahir_bapak }}" disabled class="form-control mb-2">

                <label>Tempat Lahir Ibu</label>
                <input type="text" name="tempat_lahir_ibu" value="{{ $pemesanan->keluarga->tempat_lahir_ibu }}" disabled class="form-control mb-2">

                <label>Tanggal Lahir Bapak</label>
                <input type="date" name="tanggal_lahir_bapak" value="{{ $pemesanan->keluarga->tanggal_lahir_bapak }}" disabled class="form-control mb-2">

                <label>Tanggal Lahir Ibu</label>
                <input type="date" name="tanggal_lahir_ibu" value="{{ $pemesanan->keluarga->tanggal_lahir_ibu }}" disabled class="form-control mb-2">

                <label>Pekerjaan Bapak</label>
                <input type="text" name="pekerjaan_bapak" value="{{ $pemesanan->keluarga->pekerjaan_bapak }}" disabled class="form-control mb-2">

                <label>Pekerjaan Ibu</label>
                <input type="text" name="pekerjaan_ibu" value="{{ $pemesanan->keluarga->pekerjaan_ibu }}" disabled class="form-control mb-2">

                <label>Nama Pasangan</label>
                <input type="text" name="nama_pasangan" value="{{ $pemesanan->keluarga->nama_pasangan }}" disabled class="form-control mb-2">

                <label>Jenis Kelamin Pasangan</label>
                <input type="text" name="jenis_kelamin_pasangan" value="{{ $pemesanan->keluarga->jenis_kelamin_pasangan }}" disabled class="form-control mb-2">

                <label>Tempat Lahir Pasangan</label>
                <input type="text" name="tempat_lahir_pasangan" value="{{ $pemesanan->keluarga->tempat_lahir_pasangan }}" disabled class="form-control mb-2">

                <label>Tanggal Lahir Pasangan</label>
                <input type="date" name="tanggal_lahir_pasangan" value="{{ $pemesanan->keluarga->tanggal_lahir_pasangan }}" disabled class="form-control mb-2">

                <label>Pekerjaan Pasangan</label>
                <input type="text" name="pekerjaan_pasangan" value="{{ $pemesanan->keluarga->pekerjaan_pasangan }}" disabled class="form-control mb-2">

                <label>Dokumen Kelengkapan Foto KTP, KK, Akte Kelahiran, Buku Nikah, Paspor (jika punya) (masukkan link google drive)</label>
                <a href="{{ $pemesanan->dokumen_kelengkapan }}" target="_blank">{{ $pemesanan->dokumen_kelengkapan }}</a>
            </form>
        </div>
        <div class="col-md-7">
            <div class="d-flex">
                <h4>Pembayaran</h4>
                <div class="ms-auto">
                    <span class="badge bg-primary p-2">Status:{{ $pemesanan->status_pembayaran }}</span>
                </div>
            </div>
            
            <b>Total Uang Muka : Rp{{ number_format($pemesanan->perjalanan->harga * 10/100, 0, '.', '.') }}</b>  <br>
            <b>Total Biaya : Rp{{ number_format($pemesanan->perjalanan->harga, 0, '.', '.') }}</b> <br>
            <b>NO Rekening. 1140010054198 an. M WIDODO (Bank Mandiri )</b>

            @if(Auth::user()->level == 'konsumen')
                <p class="mt-3">Untuk melakukan pembayaran, silahkan kirimkan ke nomor rekening diatas dan lakukan uploud bukti pembayaran</p>
            
                @if ($pemesanan->status_pembayaran=='Belum bayar' || $pemesanan->status_pembayaran=='Menunggu Pelunasan' || strpos( $pemesanan->status_pembayaran, 'Ditolak'))
                <form action="/pemesanan/{{ $pemesanan->id }}/pembayaran/submit" method="post" class="mt-2" enctype="multipart/form-data">
                    @csrf
                    <label for="">Uploud Bukti Pembayaran Disini</label>
                    <input type="file" name="bukti_pembayaran" class="form-control mb-2" required>
                    <label for="">Jenis Pembayaran</label>
                    <select name="jenis" class="form-control">
                        <option value="dp">Uang Muka</option>
                        <option value="lunas">Pelunasan</option>
                    </select>
                    <button class="btn btn-primary mt-2">Submit</button>
                </form>
                @endif
            @else
            <p>
                Silahkan cek dahulu pembayaran yang sudah dilakukan konsumen 
                jika sudah tepat maka klik tombol terima dibawah bukti pembayaran, 
                jika tidak sesuai maka klik tombol tolak
            </p>
            @endif

 
            @if ($pemesanan->nomor_urut != null)
            <h5>No Urut: {{$pemesanan->nomor_urut}}</h5>
            @endif

            @if ($pemesanan->bukti_dp)
                <h5 class="mt-4">Bukti Pembayaran Uang Muka</h5>
                <img src="{{ asset('upload/pembayaran/'.$pemesanan->bukti_dp)}}" class="img-fluid w-100 rounded" alt="Image">
                @if(Auth::user()->level == 'admin')

                    @if($pemesanan->status_pembayaran == 'Proses Pembayaran Uang Muka')
                    <form action="/data-pemesanan/{{$pemesanan->id}}/status" class="d-flex" method="post">
                        @csrf
                        <input type="hidden" name="jenis" value="dp">
                        <button class="btn btn-success mt-3" name="terima">Terima</button>
                        <div class="input-group ms-5">
                            <input type="text" name="alasan" placeholder="Masukkan alasan penolakan" class="form-control mt-3">
                            <button class="btn btn-danger mt-3" name="tolak">Tolak</button>
                        </div>
                    </form>
                    @endif

                @endif
            @endif

            @if ($pemesanan->bukti_pembayaran)
                <h5 class="mt-4">Bukti Pembayaran Pelunasan</h5>
                <img src="{{ asset('upload/pembayaran/'.$pemesanan->bukti_pembayaran)}}" class="img-fluid w-100 rounded" alt="Image">
                @if(Auth::user()->level == 'admin')
                    @if($pemesanan->status_pembayaran == 'Proses Pembayaran Pelunasan')
                    <form action="/data-pemesanan/{{$pemesanan->id}}/status" class="d-flex" method="post">
                        @csrf
                        <input type="hidden" name="jenis" value="pelunasan">
                        <button class="btn btn-success mt-3" name="terima">Terima</button>
                        <div class="input-group ms-5">
                            <input type="text" name="alasan" placeholder="Masukkan alasan penolakan" class="form-control mt-3">
                            <button class="btn btn-danger mt-3" name="tolak">Tolak</button>
                        </div>
                    </form>
                    @endif
                @endif
            @endif
        </div>
    </div>
</div>
@endsection