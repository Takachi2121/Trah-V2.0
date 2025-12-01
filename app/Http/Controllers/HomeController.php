<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $status = "beranda";
        $galeri = Galeri::where('type', 'trah')->take(6)->get();

        return view('page.home', compact('status', 'galeri'));
    }

    public function galeri()
    {
        $status = "galeri";
        $data = Galeri::where('type', 'trah')->get();

        return view('subPage.galeri', compact('status', 'data'));
    }
}
