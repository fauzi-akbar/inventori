<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HalamanDepanController extends Controller
{
    public function HalamanDepanBackend(){
        return view('backend.v_halamanDepan.index');
    }
}
