<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Perjalanan;
use Illuminate\Http\Request;

class PerjalananController extends Controller
{
    function tampil()  {
        $perjalanan= Perjalanan::orderBy('id','DESC')->get();
        return view('halaman.perjalanan', compact('perjalanan'));
    }

    function tambah(){
        $paket = Paket::get();
        return view('halaman.perjalanan_tambah', compact('paket'));
    }

    function submit(Request $request){
        $id_paket= $request->id_paket;
        $tanggal_keberangkatan= $request->tanggal_keberangkatan;
        $tanggal_kepulangan= $request->tanggal_kepulangan;
        $kuota_jamaah= $request->kuota_jamaah;
        $hotel_mekkah= $request->hotel_mekkah;
        $hotel_madinah= $request->hotel_madinah;
        

        $perjalanan= new Perjalanan();
        $perjalanan->id_paket= $id_paket;
        $perjalanan->tanggal_keberangkatan= $tanggal_keberangkatan;
        $perjalanan->tanggal_kepulangan= $tanggal_kepulangan;
        $perjalanan->kuota_jamaah= $kuota_jamaah;
        $perjalanan->hotel_mekkah= $hotel_mekkah;
        $perjalanan->hotel_madinah= $hotel_madinah;
        $perjalanan->save();

        return redirect()->back()->with('sukses','perjalanan berhasil di tambahkan');


    }
}
