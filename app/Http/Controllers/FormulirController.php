<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormulirController extends Controller
{
    function tampil()  {
        return view('halaman.formulir');
    }
}

