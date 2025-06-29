<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class LatihanController extends Controller
{
    public function getTabel()
    {
        // Contoh data tabel

        // Tampilkan disain tabel
        return view('v_html.getTabel', compact('data'));
    }

    public function getForm()
    {
        // Tampilkan disain form
        return view('v_html.form');
    }
}