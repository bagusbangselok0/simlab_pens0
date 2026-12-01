<?php

namespace App\Http\Controllers;

class AboutController extends Controller
{
    public function index()
    {
        $title = 'Tentang Aplikasi';

        return view('pages.about.index', compact('title'));
    }
}
