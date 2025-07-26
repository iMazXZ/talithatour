<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Pemesanan;
use App\Models\Perjalanan;
use Auth;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    function tampil()  {
        $pemesanan = Auth::user()->pemesanan()->orderBy('id','desc')->get();
        return view('halaman.pemesanan', compact('pemesanan'));
    }

    function pemesananDetail($id)  {
        $pemesanan = Pemesanan::find($id);
        $paket = $pemesanan->perjalanan->paket;
        return view('halaman.pemesanan_detail', compact('pemesanan', 'paket'));
    }

    function pembayaranSubmit(Request $request, $id)  {
        $pemesanan = Pemesanan::find($id);
        $bukti_pembayaran= $request->file('bukti_pembayaran');
        $jenis = $request->jenis;

        if ($bukti_pembayaran){
            $nama_bukti_pembayaran= time().'_bukti_pembayaran.'.$bukti_pembayaran->getClientOriginalExtension();
            $folder= public_path("upload/pembayaran/");
            $bukti_pembayaran->move($folder, $nama_bukti_pembayaran);
        }

        if ($jenis =="lunas") {
            $pemesanan->status_pembayaran = "Proses Pembayaran Pelunasan";
            $pemesanan->bukti_pembayaran = $nama_bukti_pembayaran;        
        } else{
            $pemesanan->status_pembayaran = "Proses Pembayaran Uang Muka";
            $pemesanan->bukti_dp = $nama_bukti_pembayaran;
            $pemesanan->tanggal_dp = now();
        }
        $pemesanan->update();
        return redirect()->back();
    }

    function pesanPaket($id) {
        $paket = Paket::find($id);
        $perjalanan = $paket->perjalanan()->orderBy('tanggal_keberangkatan', 'DESC')->get();
        return view('pesan_paket', compact('paket', 'perjalanan'));
    }

    function pesanPaketSubmit(Request $request) {
        $data = $request->only([
            'id_perjalanan',
            'nama_lengkap', 
            'bin_binti', 
            'status_perkawinan', 
            'tempat_lahir', 
            'tanggal_lahir', 
            'nomor_passport', 
            'masa_berlaku_passport', 
            'nomor_ktp', 
            'nomor_hp', 
            'pekerjaan', 
            'jenis_kelamin', 
            'agama', 
            'dokumen_kelengkapan'
        ]);

        $data_alamat = $request->only([
            'alamat_rumah', 
            'rt_rw', 
            'desa', 
            'kode_pos', 
            'kecamatan', 
            'kabupaten', 
            'provinsi', 
        ]);

        $data_keluarga = $request->only([
            'nama_bapak', 
            'nama_ibu', 
            'jenis_kelamin_bapak', 
            'jenis_kelamin_ibu', 
            'tempat_lahir_bapak', 
            'tempat_lahir_ibu', 
            'tanggal_lahir_bapak', 
            'tanggal_lahir_ibu', 
            'pekerjaan_bapak', 
            'pekerjaan_ibu', 
            'nama_pasangan', 
            'jenis_kelamin_pasangan', 
            'tempat_lahir_pasangan', 
            'tanggal_lahir_pasangan', 
            'pekerjaan_pasangan', 
        ]);

        $perjalanan = Perjalanan::find($data['id_perjalanan']);

        $total_jamaah = $perjalanan->jamaah()->count();
        if ($perjalanan->kuota_jamaah <= $total_jamaah) {
            return redirect()->back()->with('gagal', 'Kuota jamaah sudah penuh untuk perjalanan ini silahkan pilih tanggal perjalanan lain');
        }


        $pas_foto= $request->file('pas_foto');

        if ($pas_foto){
            $nama_pas_foto= time().'_pas_foto.'.$pas_foto->getClientOriginalExtension();
            $folder= public_path("upload/dokumen/");
            $pas_foto->move($folder, $nama_pas_foto);
            $data['pas_foto'] = $nama_pas_foto;
        }

        $data['id_user'] = Auth::user()->id;
        $data['status_pembayaran'] = 'Belum bayar';

        $pemesanan = Pemesanan::create($data);
        $pemesanan->alamat()->create($data_alamat);
        $pemesanan->keluarga()->create($data_keluarga);
        return redirect("pemesanan/$pemesanan->id/detail");
    }

    //untuk admin
    function dataPemesanan()  {
        $perjalanan = Perjalanan::orderBy('tanggal_keberangkatan', 'DESC')->get();
        $pemesanan = Pemesanan::orderBy('id', 'desc')->get();
        return view('halaman.data_pemesanan', compact('pemesanan', 'perjalanan'));
    }

    function dataPemesananStatus(Request $request, $id)  {
        $pemesanan = Pemesanan::find($id);
        $jenis= $request->jenis;

        //Penerapan Metode FCFS
        $jamaah_terdaftar = $pemesanan->perjalanan->jamaah()->get();
        $no_urut_baru = $jamaah_terdaftar->count() + 1;

        if ($jenis=='dp') {
            if ($request->has('terima')) {
                $pemesanan->status_pembayaran='Menunggu Pelunasan';
                if ($pemesanan->nomor_urut==null) {    
                    $pemesanan->nomor_urut = $no_urut_baru;
                }
            } else{
                $alasan=$request->alasan;
                $pemesanan->status_pembayaran='DP Ditolak - '.$alasan;
            }
        }

        if ($jenis=='pelunasan') {
            if ($request->has('terima')) {
                $pemesanan->status_pembayaran='Lunas';
                if ($pemesanan->nomor_urut==null) {    
                    $pemesanan->nomor_urut = $no_urut_baru;
                }
            } else{
                $alasan=$request->alasan;
                $pemesanan->status_pembayaran='Pelunasan Ditolak - '.$alasan;
            }
        }

        $pemesanan->update();
        return redirect()->back();
    }

    function dataPemesananPerjalanan($id)  {
        $perjalanan = Perjalanan::find($id);
        $pemesanan = Pemesanan::where('id_perjalanan', $id)
                            ->orderByRaw('ISNULL(tanggal_dp), tanggal_dp ASC')
                            ->get();
        return view('halaman.data_pemesanan_perjalanan', compact('pemesanan', 'perjalanan'));
    }
}
