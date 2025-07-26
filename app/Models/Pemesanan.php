<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;
    protected $table='pemesanan';
    protected $guarded=['id'];

    function perjalanan()  {
        return $this->belongsTo(Perjalanan::class, 'id_perjalanan');
    }

    function alamat() {
        return $this->hasOne(Alamat::class, 'id_pemesanan');
    }

    function keluarga() {
        return $this->hasOne(Keluarga::class, 'id_pemesanan');
    }

    function cekDpSebelumnya() {
        if (Pemesanan::where('id_perjalanan', $this->id_perjalanan)->count() > 1) {
            if ($this->tanggal_dp) {
                $pemesanan = Pemesanan::where('status_pembayaran', 'Proses Pembayaran Uang Muka')
                            ->where('id_perjalanan', $this->id_perjalanan)
                            ->where('id', '!=', $this->id)
                            ->orderBy('tanggal_dp', 'asc')
                            ->whereNotNull('tanggal_dp')
                            ->where('tanggal_dp', '<', $this->tanggal_dp)
                            ->exists();
                return !$pemesanan;
            }
            return false;
        }
        return true;
    }
}
