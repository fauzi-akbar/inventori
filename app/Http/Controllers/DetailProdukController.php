<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DetailProdukController extends Controller
{
     public function DetailProduk(){
        return view('backend.v_detailproduk.index');
    }
}
