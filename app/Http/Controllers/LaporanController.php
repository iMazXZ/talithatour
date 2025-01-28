<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LaporanController extends Controller
{
    function tampil()  {
        return view('halaman.laporan');
    }
}
