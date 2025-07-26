<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rundown - {{ $paket->judul }}</title>
    <style>
        @page {
            margin: 5mm;
        }

        body {
            font-family: sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 5mm 10mm;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header img {
            width: 120px; 
            height: auto;
            margin-bottom: 5px;
            float: left;
        }

        .header h2 {
            margin: 2px;
            font-size: 16px;
            font-weight: bold;
        }

        h3 {
            text-align: center;
            margin-top: 5px;
            margin-bottom: 10px;
            font-size: 15px;
        }

        p.paket-title {
            text-align: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            th {
                background-color: #f2f2f2 !important;
            }
        }
    </style>
</head>
<body>


    <img src="{{ public_path('img/logo.png') }}" alt="Logo" style="float: left; width: 120px; height: auto; margin-bottom: 5px;">
    <div class="header">
        <h2>PT. Talitha Aldi Lestari</h2>
        <h2>Perwakilan Kota Metro, Lampung</h2>
    <h3>Jadwal Perjalanan {{ $paket->judul }}</h3>
        <b style="margin-left: 100px;">Tanggal : {{ $rundowns->min('tanggal') }} sampai {{ $rundowns->max('tanggal') }}</b>
    </div>

    <table>
        <thead>
            <tr>
                <th>Hari</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Kegiatan</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rundowns as $r)
                <tr>
                    <td>{{ $r->hari }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->tanggal)->translatedFormat('l, d M Y') }}</td>
                    <td>{{ $r->jam }}</td>
                    <td>{{ $r->kegiatan }}</td>
                    <td>{{ $r->keterangan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
