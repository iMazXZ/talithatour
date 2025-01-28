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
}
