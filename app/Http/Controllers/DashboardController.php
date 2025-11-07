<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BPBD;
use App\Models\CarouselHero;
use App\Models\Damkar;
use App\Models\Sambutan;
use App\Models\SATPOLPP;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data terbaru (misalnya 3 data terakhir)
        $carouselHero = CarouselHero::all();
        $sambutan = Sambutan::first();
        $damkar = Damkar::latest()->take(3)->get();
        $bpbd = BPBD::latest()->take(3)->get();
        $satpolpp = SATPOLPP::latest()->take(3)->get();

        // Kirim ke view
        return view('HomePage', compact('carouselHero', 'sambutan', 'damkar', 'bpbd', 'satpolpp'));
    }
}
