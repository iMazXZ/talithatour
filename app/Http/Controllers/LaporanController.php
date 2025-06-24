<?php

namespace App\Http\Controllers;

use App\Models\Kepulangan;
use App\Models\Paket;
use App\Models\Perjalanan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    function tampil()  {
        $perjalanan= Perjalanan::orderBy('tanggal_keberangkatan','DESC')->get();
        return view ('halaman.laporan', compact('perjalanan'));
    }

    function cetak($id)  {
        $perjalanan = Perjalanan::find($id);
        $jamaah = $perjalanan->jamaah()->orderBy('nomor_urut','asc')->get();
        return view('halaman.laporan_cetak', compact('perjalanan','jamaah'));
    }

    function validasi($id) {
        $perjalanan = Perjalanan::find($id);
        $perjalanan->tgl_validasi=Carbon::now();
        $perjalanan->update();
        return redirect()->back();
    }

    function kepulangan(Request $request, $id)  {
        $perjalanan = Perjalanan::find($id);
        $kepulangan= new Kepulangan();
        $kepulangan->id_perjalanan=$perjalanan->id;
        $kepulangan->jumlah_jamaah = $request->jumlah_jamaah;
        $kepulangan->keterangan = $request->keterangan;
        $kepulangan->save();
        return redirect()->back();
    }
}
