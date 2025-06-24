<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kepulangan extends Model
{
    use HasFactory;
    
    protected $table='kepulangan';
    protected $guarded=['id'];
}
