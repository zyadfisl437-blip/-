<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('store.pages.about');
    }

    public function contact()
    {
        return view('store.pages.contact');
    }
}

