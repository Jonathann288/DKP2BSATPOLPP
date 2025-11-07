<?php

namespace App\Http\Controllers;

use App\Models\Damkar;
use App\Models\DeskripsiDamkar;
use App\Models\TupoksiDamkar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DamkarController extends Controller
{
    public function index()
    {
        $damkar = Damkar::all();
        return view('admin.damkarAdmin.damkarAdmin', compact('damkar'));
    }

    public function showDamkar()
    {
        $damkar = Damkar::all();
        $deskripsidamkar = DeskripsiDamkar::all();
        $tupoksidamkar = TupoksiDamkar::all();
        return view('Halamandamkar', compact('damkar', 'deskripsidamkar', 'tupoksidamkar'));
    }
    
    public function show($id)
    {
        $damkar = Damkar::findOrFail($id);
        return view('detailDokumentasi', compact('damkar'));
    }

    public function create()
    {
        return view('admin.damkarAdmin.createdamkarAdmin');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:10000',
            'title' => 'nullable|string', // boleh kosong
            'date' => 'nullable|date',
            'description_image' => 'nullable|string',
        ]);

        $imagePath = $request->file('image')->store('damkar', 'public');

        Damkar::create([
            'image' => $imagePath,
            'title' => $request->title,
            'date' => $request->date,
            'description_image' => $request->description_image,
        ]);

        return redirect()->route('admin.damkarAdmin')->with('success', 'Data Damkar berhasil ditambahkan.');
    }


    public function edit($id)
    {
        $damkar = Damkar::findOrFail($id);
        return view('admin.damkarAdmin.editdamkarAdmin', compact('damkar'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10000',
            'title' => 'nullable|string',
            'date' => 'nullable|date',
            'description_image' => 'nullable|string',
        ]);

        $damkar = Damkar::findOrFail($id);

        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($damkar->image && Storage::disk('public')->exists($damkar->image)) {
                Storage::disk('public')->delete($damkar->image);
            }

            // Upload file baru
            $path = $request->file('image')->store('damkar', 'public');
            $validated['image'] = $path; // simpan path relatif ke storage/app/public
        }

        $damkar->update($validated);

        return redirect()->route('admin.damkarAdmin')->with('success', 'Data Damkar berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $damkar = Damkar::findOrFail($id);

        // Hapus gambar dari storage
        if ($damkar->image && Storage::disk('public')->exists(str_replace('storage/', '', $damkar->image))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $damkar->image));
        }

        $damkar->delete();

        return redirect()->back()->with('success', 'Data damkar berhasil dihapus!');
    }

}
