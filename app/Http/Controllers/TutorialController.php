<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TutorialController extends Controller
{
    public function HalamanTutorial(){
        return view('backend.v_tutorial.index');
    }
}
