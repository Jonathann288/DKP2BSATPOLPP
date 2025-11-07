<?php

namespace App\Http\Controllers;

use App\Models\TupoksiDamkar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TupoksiDamkarController extends Controller
{
    public function index()
    {
        $tupoksidamkar = TupoksiDamkar::all();
        return view('admin.damkarAdmin.tupoksiDamkarAdmin', compact('tupoksidamkar'));
    }

    public function create()
    {
        return view('admin.damkarAdmin.createtupoksiDamkarAdmin');
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        TupoksiDamkar::create([
            'description' => $request->description,
        ]);

        return redirect()->route('admin.tupoksiDamkarAdmin')->with('success', 'Data Tupoksi Damkar berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tupoksidamkar = TupoksiDamkar::findOrFail($id);
        return view('admin.damkarAdmin.edittupoksiDamkarAdmin', compact('tupoksidamkar'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'description' => 'required|string',
        ]);

        $tupoksidamkar = TupoksiDamkar::findOrFail($id);

        $tupoksidamkar->update($validated);

        return redirect()->route('admin.tupoksiDamkarAdmin')->with('success', 'Data Tupoksi Damkar berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $tupoksidamkar = TupoksiDamkar::findOrFail($id);

        $tupoksidamkar->delete();

        return redirect()->back()->with('success', 'Data tupoksi damkar berhasil dihapus!');
    }
}
