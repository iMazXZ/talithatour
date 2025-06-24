<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    function tampil()  {
        $paket= Paket::orderBy('id','DESC')->get();
        return view('halaman.paket', compact('paket'));
    }

    function tambah(){
        return view('halaman.paket_tambah');
    }

    function submit(Request $request){
        $judul= $request->judul;
        $jenis= $request->jenis;
        $harga= $request->harga;
        $deskripsi= "-";
        $penerbangan= $request->penerbangan;
        $hotel= $request->hotel;
        $kuota= $request->kuota;
        $fasilitas= $request->fasilitas;
        $foto= $request->file('foto');

        if ($foto){
            $nama_foto= time().'_paket.'.$foto->getClientOriginalExtension();
            $folder= public_path("upload/gambar/");
            $foto->move($folder, $nama_foto);
        }

        $paket= new Paket();
        $paket->judul= $judul;
        $paket->jenis= $jenis;
        $paket->harga= $harga;
        $paket->deskripsi= $deskripsi;
        $paket->penerbangan= $penerbangan;
        $paket->hotel= $hotel;
        $paket->kuota= $kuota;
        $paket->fasilitas= $fasilitas;
        $paket->foto= $nama_foto;
        $paket->save();

        return redirect()->back()->with('sukses','paket berhasil di tambahkan');


    }
    
    function detail($id)  {
        $paket = Paket::find($id);
        return view('halaman.paket_detail', compact('paket'));
    }

    function update(Request $request, $id)  {
        $paket = Paket::find($id);

        $judul= $request->judul;
        $jenis= $request->jenis;
        $harga= $request->harga;
        $deskripsi= $request->deskripsi;
        $penerbangan= $request->penerbangan;
        $hotel= $request->hotel;
        $kuota= $request->kuota;
        $fasilitas= $request->fasilitas;
        $foto= $request->file('foto');

        if ($foto){
            $nama_foto= time().'_paket.'.$foto->getClientOriginalExtension();
            $folder= public_path("upload/gambar/");
            $foto->move($folder, $nama_foto);
            $paket->foto= $nama_foto;
        }

        $paket->judul= $judul;
        $paket->jenis= $jenis;
        $paket->harga= $harga;
        $paket->deskripsi= $deskripsi;
        $paket->penerbangan= $penerbangan;
        $paket->hotel= $hotel;
        $paket->kuota= $kuota;
        $paket->fasilitas= $fasilitas;
        
        $paket->update();
        return redirect()->back()->with('success', 'Paket berhasil di edit');
    }

    function delete($id)  {
        $paket = Paket::find($id);
        if ($paket->perjalanan()->count() < 1) {
            $paket->delete();
        } else{
            return redirect()->back()->with('error','Anda tidak dapat menghapus paket karna sudah terdapat perjalanan');
        }
        return redirect('/paket')->with('success', "paket berhasil dihapus");
    }
}
