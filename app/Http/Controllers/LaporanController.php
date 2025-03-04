<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Perjalanan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    function tampil()  {
        $perjalanan= Perjalanan::orderBy('tanggal_keberangkatan','DESC')->get();
        return view('halaman.laporan', compact('perjalanan'));
    }

    function cetak($id)  {
        $perjalanan = Perjalanan::find($id);
        $jamaah = $perjalanan->jamaah()->orderBy('nomor_urut','asc')->get();
        return view('halaman.laporan_cetak', compact('perjalanan','jamaah'));
    }
}
