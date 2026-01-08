<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SpinWheelController extends Controller
{
    public function index()
    {
        return view('welcome');
    }
    public function spin()
    {
        return view('spin');
    }
    public function teamPicker()
    {
        return view('team-picker');
    }
    public function yesNoPicker()
    {
        return view('yes-no-picker');
    }
    public function wheelNumber()
    {
        return view('wheel-number');
    }
    public function numberPicker()
    {
        return view('number-picker');
    }
    public function contact(){
        return view('contact');
    }
   
}
