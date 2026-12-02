<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function admissions()
    {
        return view('admissions');
    }

    public function social()
    {
        return view('social');
    }
}