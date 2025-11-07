<?php

namespace App\Http\Controllers;

use App\Models\BPBD;
use App\Models\Damkar;
use App\Models\SATPOLPP;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function galeriview(){
        $bpbd = BPBD::all();
        $damkar = Damkar::all();
        $satpolpp = SATPOLPP::all();

        return view('HalamanGaleriDokumentasi', compact('bpbd', 'damkar', 'satpolpp'));
    }
}