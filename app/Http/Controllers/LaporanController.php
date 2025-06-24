<?php

namespace App\Http\Controllers;

use App\Models\Kepulangan;
use App\Models\Paket;
use App\Models\Perjalanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class LaporanController extends Controller
{
    function tampil()  {
        $perjalanan= Perjalanan::orderBy('tanggal_keberangkatan','DESC')->get();
        return view ('halaman.laporan', compact('perjalanan'));
    }

    function cetak($id)  {
        $perjalanan = Perjalanan::find($id);
        $jamaah = $perjalanan->jamaah()->orderBy('nomor_urut','asc')->get();

        $qr_direktur = QrCode::size(100)->generate('Sudah Tervalidasi Oleh Direktur PT. Talitha Aldi Lestari pada '. $perjalanan->tgl_validasi);
        $qr_admin = QrCode::size(100)->generate('Sudah Tervalidasi Oleh Admin PT. Talitha Aldi Lestari pada '. $perjalanan->tgl_validasi_admin);

        return view('halaman.laporan_cetak', compact('perjalanan','jamaah', 'qr_direktur', 'qr_admin'));
    }

    function validasi(Request $request, $id) {
        $jenis=$request->jenis;
        $perjalanan = Perjalanan::find($id);
        if ($jenis=='admin') {  
            $perjalanan->tgl_validasi_admin=Carbon::now();
        }else { 
            $perjalanan->tgl_validasi=Carbon::now();
        }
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

    function tampil_arsip()  {
        $perjalanan= Perjalanan::whereNotNull('tgl_validasi')->orderBy('tanggal_keberangkatan','DESC')->get();
        return view ('halaman.laporan_arsip', compact('perjalanan'));
    }
}
