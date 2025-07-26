<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    use HasFactory;
    protected $table='paket';

    function perjalanan() {
        return $this->hasMany(Perjalanan::class, 'id_paket');
    }

    public function rundowns()
    {
        return $this->hasMany(Rundown::class);
    }

    

}
