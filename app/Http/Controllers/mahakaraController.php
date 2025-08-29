<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class mahakaraController extends Controller
{
    public function home(){
        return view('about.home');
    }
    public function about(){
        return view('about.about');
    }

    public function maha(){
        return view('about.maha');
    }





}
