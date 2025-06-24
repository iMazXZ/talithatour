<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perjalanan extends Model
{
    use HasFactory;
    protected $table='perjalanan';

    function paket()  {
       return $this->belongsTo(Paket::class, 'id_paket');
    }

    function pemesanan() {
        return $this->hasMany(Pemesanan::class, 'id_perjalanan');
    }

    function jamaah()  {
        return $this->pemesanan()->where('nomor_urut', '!=', null);
    }

    
    function kepulangan() {
        return $this->hasOne(Kepulangan::class, 'id_perjalanan');
    }
}
