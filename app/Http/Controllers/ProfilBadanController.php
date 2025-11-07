<?php

namespace App\Http\Controllers;

use App\Models\ProfilBadan;
use Illuminate\Http\Request;

class ProfilBadanController extends Controller
{
    public function index()
    {
        $profilbadan = ProfilBadan::all();
        return view('admin.profilBadanAdmin.profilBadanAdmin', compact('profilbadan'));
    }

    public function showProfilbadan()
    {
        $profilbadan = ProfilBadan::first();
        return view('profilBadan', compact('profilbadan'));
    }

    public function create()
    {
        return view('admin.profilBadanAdmin.createprofilBadanAdmin');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
        ]);

        ProfilBadan::create($validated);

        return redirect()->route('admin.profilBadanAdmin')->with('success', 'Profil badan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $profilbadan = ProfilBadan::findOrFail($id);
        return view('admin.profilBadanAdmin.editprofilBadanAdmin', compact('profilbadan'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'description' => 'required|string',
            'visi' => 'required|string',
            'misi' => 'required|string',
        ]);

        $profilbadan = ProfilBadan::findOrFail($id);

        $profilbadan->update($validated);

        return redirect()->route('admin.profilBadanAdmin')->with('success', 'Carousel Hero berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $profilbadan = ProfilBadan::findOrFail($id);

        $profilbadan->delete();

        return redirect()->back()->with('success', 'Profil badan berhasil dihapus!');
    }
}
