<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardAdminController extends Controller
{
    public function index()
    {
        // === DAMKAR ===
        $damkar = [
            'deskripsi' => DB::table('deskripsidamkar')->count(),
            'foto' => DB::table('damkar')->count(),
            'tupoksi' => DB::table('tupoksidamkar')->count(),
        ];

        // === BPBD ===
        $bpbd = [
            'deskripsi' => DB::table('deskripsibpbd')->count(),
            'foto' => DB::table('bpbd')->count(),
            'tupoksi' => DB::table('tupoksibpbd')->count(),
        ];

        // === SATPOLPP ===
        $satpolpp = [
            'deskripsi' => DB::table('deskripsisatpolpp')->count(),
            'foto' => DB::table('satpolpp')->count(),
            'tupoksi' => DB::table('tupoksisatpolpp')->count(),
        ];

        return view('admin.dashboardAdmin', compact('damkar', 'bpbd', 'satpolpp'));
    }
}
