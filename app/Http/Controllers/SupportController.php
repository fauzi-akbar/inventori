<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function index()
    {
        // Anda dapat mengirim data tambahan ke view jika diperlukan
        return view('support.index');
    }
}
