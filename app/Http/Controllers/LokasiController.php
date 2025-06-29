<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function HalamanLokasi(){
        return view('backend.v_lokasi.index');
    }
}

