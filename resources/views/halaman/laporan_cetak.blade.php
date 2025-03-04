<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Perjalanan</title>
    <style>
        body {
            margin: 0 0.5cm;
        }
        .center {
            text-align: center;
        }
        .ms-2 {
            margin-left: 1.5cm;
        }
        .my-2 {
            margin: 1cm 0;
        }
        .table-jamaah {
            border-collapse: collapse;
            width: 100%;
        }
        .table-jamaah thead {
            background: yellow;
        }
        .table-jamaah, .table-jamaah th, .table-jamaah td {
            border: 1px solid black;
        }
        .right {
            text-align: right;
        }
        .no-print {
            display: block;
            margin-bottom: 10px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <button class="no-print" onclick="window.history.back()">Kembali</button>
    
    <div class="center">
        <img src="/admin/images/logos/logo.png" width="70%" alt="">
        <h3>LAPORAN JAMAAH DAN JADWAL KEBERANGKATAN</h3>
        <h3>PT.TALITHA ALDI LESTARI</h3>
    </div>

    <table>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td></td>
        </tr>
        <tr>
            <td>Perihal</td>
            <td>:</td>
            <td><b>Laporan Jamaah Dan Jadwal Keberangkatan</b></td>
        </tr>
    </table>

    <div class="ms-2">
        <div>Kepada Yth,</div>
        <div><b>Ketua Pimpinan PT.Talitha Aldi Lestari</b></div>
        <div class="ms-2">di-</div>
        <div class="ms-2">
            <i>Tempat.</i>
        </div>
    </div>

    <div class="my-2">Dengan hormat,</div>
    <p>
        Bersama ini kami sampaikan laporan jumlah jamaah dan jadwal keberangkatan tahun {{ date('Y', strtotime($perjalanan->tanggal_keberangkatan)) }}. <br>
        Berikut adalah data jamaah yang akan berangkat pada bulan {{ date('F Y', strtotime($perjalanan->tanggal_keberangkatan)) }}:
    </p>

    <b class="mt-2">1. Data Jamaah</b>
    <table class="table-jamaah">
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Nama Jamaah</th>
                <th rowspan="2">Bin/Binti</th>
                <th rowspan="2">Jenis Kelamin</th>
                <th rowspan="2">Alamat</th>
                <th colspan="2" class="center">Tanggal</th>
            </tr>
            <tr>
                <th>Keberangkatan</th>
                <th>Kepulangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($jamaah as $data)
            <tr>
                <td>{{ $data->nomor_urut }}</td>
                <td>{{ $data->nama_lengkap }}</td>
                <td>{{ $data->keluarga->nama_bapak }}</td>
                <td>{{ $data->jenis_kelamin }}</td>
                <td>{{ $data->alamat->alamat_rumah }}</td>
                <td>{{ $perjalanan->tanggal_keberangkatan }}</td>
                <td>{{ $perjalanan->tanggal_kepulangan }} </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <p style="margin-bottom: 1cm;">Total jamaah yang berangkat pada tanggal {{ date('d/m/Y', strtotime($perjalanan->tanggal_keberangkatan)) }} sampai {{ date('d/m/Y', strtotime($perjalanan->tanggal_kepulangan)) }}: {{ $perjalanan->jamaah()->count() }} orang</p>

    <table width="100%" class="mt-2">
        <tr>
            <td></td>
            <td></td>
            <td>Metro, {{ date('d F Y') }}</td>
        </tr>
        <tr>
            <td>Direktur</td>
            <td></td>
            <td>Staff Administrasi</td>
        </tr>
        <tr style="height: 2cm;">
            <td></td><td></td><td></td>
        </tr>
        <tr>
            <td>H. Muhammad Widodo, S.Psi</td>
            <td></td>
            <td>{{ Auth::user()->nama }}</td>
        </tr>
    </table>
</body>
</html>