<?php

namespace App\Http\Controllers;

use App\Models\TupoksiSATPOLPP;
use Illuminate\Http\Request;

class TupoksiSATPOLPPController extends Controller
{
    public function index()
    {
        $tupoksiSATPOLPP = TupoksiSATPOLPP::all();
        return view('admin.satpolppAdmin.tupoksiSATPOLPPAdmin', compact('tupoksiSATPOLPP'));
    }

    public function create()
    {
        return view('admin.satpolppAdmin.createtupoksiSATPOLPPAdmin');
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        tupoksiSATPOLPP::create([
            'description' => $request->description,
        ]);

        return redirect()->route('admin.tupoksiSATPOLPPAdmin')->with('success', 'Data Tupoksi SATPOLPP berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tupoksiSATPOLPP = tupoksiSATPOLPP::findOrFail($id);
        return view('admin.satpolppAdmin.edittupoksiSATPOLPPAdmin', compact('tupoksiSATPOLPP'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'description' => 'required|string',
        ]);

        $tupoksiSATPOLPP = TupoksiSATPOLPP::findOrFail($id);

        $tupoksiSATPOLPP->update($validated);

        return redirect()->route('admin.tupoksiSATPOLPPAdmin')->with('success', 'Data Tupoksi SATPOLPP berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $tupoksiSATPOLPP = TupoksiSATPOLPP::findOrFail($id);

        $tupoksiSATPOLPP->delete();

        return redirect()->back()->with('success', 'Data Tupoksi SATPOLPP  berhasil dihapus!');
    }
}
