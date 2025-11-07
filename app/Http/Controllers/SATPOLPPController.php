<?php

namespace App\Http\Controllers;

use App\Models\DeskripsiSATPOLPP;
use App\Models\SATPOLPP;
use App\Models\TupoksiSATPOLPP;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SATPOLPPController extends Controller
{
    public function index()
    {
        $satpolpp = SATPOLPP::all();
        return view('admin.satpolppAdmin.satpolppAdmin', compact('satpolpp'));
    }

    public function showSATPOLPP()
    {
        $satpolpp = SATPOLPP::all();
        $deskripsisatpolpp = DeskripsiSATPOLPP::all();
        $tupoksiSATPOLPP = TupoksiSATPOLPP::all();
        return view('HalamanSATPOLPP', compact('satpolpp', 'deskripsisatpolpp', 'tupoksiSATPOLPP'));
    }

    public function show($id)
    {
        $satpolpp = SATPOLPP::findOrFail($id);
        return view('detailDokumentasiSATPOLPP', compact('satpolpp'));
    }

    public function create()
    {
        return view('admin.satpolppAdmin.createsatpolppAdmin');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:10000',
            'title' => 'nullable|string', // boleh kosong
            'date' => 'nullable|date',
            'description_image' => 'nullable|string',
        ]);

        $imagePath = $request->file('image')->store('satpolpp', 'public');

        SATPOLPP::create([
            'image' => $imagePath,
            'title' => $request->title,
            'date' => $request->date,
            'description_image' => $request->description_image,
        ]);

        return redirect()->route('admin.satpolppAdmin')->with('success', 'Data SATPOLPP berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $satpolpp = SATPOLPP::findOrFail($id);
        return view('admin.satpolppAdmin.editsatpolppAdmin', compact('satpolpp'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10000',
            'title' => 'nullable|string',
            'date' => 'nullable|date',
            'description_image' => 'nullable|string',
        ]);

        $satpolpp = SATPOLPP::findOrFail($id);

        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($satpolpp->image && Storage::disk('public')->exists($satpolpp->image)) {
                Storage::disk('public')->delete($satpolpp->image);
            }

            // Upload file baru
            $path = $request->file('image')->store('satpolpp', 'public');
            $validated['image'] = $path; // simpan path relatif ke storage/app/public
        }

        $satpolpp->update($validated);

        return redirect()->route('admin.satpolppAdmin')->with('success', 'Data SATPOLPP berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $satpolpp = SATPOLPP::findOrFail($id);

        // Hapus gambar dari storage
        if ($satpolpp->image && Storage::disk('public')->exists(str_replace('storage/', '', $satpolpp->image))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $satpolpp->image));
        }

        $satpolpp->delete();

        return redirect()->back()->with('success', 'Data SATPOLPP berhasil dihapus!');
    }
}
