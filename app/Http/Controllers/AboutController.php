<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function HalamanTentang(){
        return view('backend.v_about.index');
    }
}
