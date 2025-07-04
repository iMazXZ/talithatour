<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Perjalanan;
use App\Models\Pemesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PerjalananController extends Controller
{
    function tampil()  {
        $perjalanan= Perjalanan::orderBy ('id','DESC')->get();
        return view('halaman.perjalanan', compact('perjalanan'));
    }

    function tambah(){
        $paket = Paket::get();
        return view ('halaman.perjalanan_tambah', compact('paket'));
    }

    function submit(Request $request){
        $id_paket= $request->id_paket;
        $paket = Paket::find($id_paket);

        $tanggal_keberangkatan= $request->tanggal_keberangkatan;
        $tanggal_kepulangan= $request->tanggal_kepulangan;
        $kuota_jamaah= $request->kuota_jamaah;
        $hotel_mekkah= $request->hotel_mekkah;
        $hotel_madinah= $request->hotel_madinah;
        

        $perjalanan= new Perjalanan();
        $perjalanan->id_paket= $id_paket;
        $perjalanan->harga= $paket->harga;
        $perjalanan->tanggal_keberangkatan= $tanggal_keberangkatan;
        $perjalanan->tanggal_kepulangan= $tanggal_kepulangan;
        $perjalanan->kuota_jamaah= $kuota_jamaah;
        $perjalanan->hotel_mekkah= $hotel_mekkah;
        $perjalanan->hotel_madinah= $hotel_madinah;
        $perjalanan->save();

        return redirect()->back()->with('sukses','perjalanan berhasil di tambahkan');


    }

    function detail($id)  {
        $perjalanan = Perjalanan::find($id);
        $paket = $perjalanan->paket;
        $jamaah = $perjalanan->jamaah()->orderBy('nomor_urut','asc')->get();
        return view('halaman.perjalanan_detail', compact('perjalanan','paket', 'jamaah'));
    }

    function update(Request $request, $id)  {
        $perjalanan = Perjalanan::find($id);
        $perjalanan->tanggal_keberangkatan = $request->tanggal_keberangkatan;
        $perjalanan->tanggal_kepulangan = $request->tanggal_kepulangan;
        $perjalanan->kuota_jamaah = $request->kuota_jamaah;
        $perjalanan->hotel_mekkah = $request->hotel_mekkah;
        $perjalanan->hotel_madinah = $request->hotel_madinah;
        $perjalanan->update();
        return redirect()->back()->with('success', 'Perjalanan berhasil di edit');
    }
    
    function uploadRundown(Request $request, $id)  {
        $perjalanan = Perjalanan::find($id);
        $rundown= $request->file('rundown');

        if ($rundown){
            if ($perjalanan->rundown) {
                try {
                    unlink('upload/rundown/'.$perjalanan->rundown);
                } catch (\Throwable $th) {
                    //throw $th;
                }
            }
            $nama_rundown= time().'_perjalanan.'.$rundown->getClientOriginalExtension();
            $folder= public_path("upload/rundown/");
            $rundown->move($folder, $nama_rundown);

            $perjalanan->rundown = $nama_rundown;
            $perjalanan->update();
        }

        return redirect()->back();
    }

    function delete($id)  {
        $perjalanan = Perjalanan::find($id);
        if ($perjalanan->pemesanan()->count() < 1) {
            $perjalanan->delete();
        } else{
            return redirect()->back()->with('error','Anda tidak dapat menghapus perjalanan karna sudah terdapat pemesanan');
        }
        return redirect('/perjalanan')->with('success', "Perjalanan berhasil di hapus");
    }

    function cetakRundown(Request $request, $id) {
        Carbon::setLocale('id');
        $perjalanan = Perjalanan::find($id);
        $tanggal_keberangkatan = Carbon::parse($perjalanan->tanggal_keberangkatan);
        $tanggal_kepulangan = Carbon::parse($perjalanan->tanggal_kepulangan);
        
        return view('halaman.rundown_cetak', compact('perjalanan', 'tanggal_keberangkatan', 'tanggal_kepulangan'));

    }
}
