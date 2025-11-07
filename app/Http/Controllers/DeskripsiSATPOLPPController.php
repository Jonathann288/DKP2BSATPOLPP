<?php

namespace App\Http\Controllers;

use App\Models\DeskripsiSATPOLPP;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DeskripsiSATPOLPPController extends Controller
{
    public function index()
    {
        $deskripsisatpolpp = DeskripsiSATPOLPP::all();
        return view('admin.satpolppAdmin.deskripsiSATPOLPPAdmin', compact('deskripsisatpolpp'));
    }

    public function showdeskripsiSatpolpp()
    {
        $deskripsisatpolpp = DeskripsiSATPOLPP::all();
        return view('halamanDamkar', compact('deskripsidamkar'));
    }
    
    public function create()
    {
        $deskripsisatpolpp = DeskripsiSATPOLPP::all();

        return view('admin.satpolppAdmin.createdeskripsiSatpolppAdmin', compact('deskripsisatpolpp'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'image_carousel' => 'required|image|mimes:jpg,jpeg,png|max:10000',
        ]);

        // Simpan gambar
        $imagePath = $request->file('image_carousel')->store('deskripsisatpolpp', 'public');

        // Simpan data
        DeskripsiSATPOLPP::create([
            'title' => $request->title,
            'description' => $request->description,
            'image_carousel' => $imagePath,
        ]);

        return redirect()
            ->route('admin.deskripsiSATPOLPPAdmin')
            ->with('success', 'Data SATPOLPP berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $deskripsisatpolpp = DeskripsiSATPOLPP::findOrFail($id);
        return view('admin.satpolppAdmin.editdeskripsiSATPOLPPAdmin', compact('deskripsisatpolpp'));
    }

    public function update(Request $request, $id)
    {
        $deskripsisatpolpp = DeskripsiSATPOLPP::findOrFail($id);

        $validated = $request->validate([
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'image_carousel' => 'nullable|image|mimes:jpg,jpeg,png|max:10000',
        ]);


        // Jika ada file baru
        if ($request->hasFile('image_carousel')) {
            if ($deskripsisatpolpp->image_carousel && Storage::disk('public')->exists($deskripsisatpolpp->image_carousel)) {
                Storage::disk('public')->delete($deskripsisatpolpp->image_carousel);
            }

            $path = $request->file('image_carousel')->store('deskripsisatpolpp', 'public');
            $validated['image_carousel'] = $path;
        }

        // Update data
        $deskripsisatpolpp->update([
            'title' => $validated['title'] ?? $deskripsisatpolpp->title,
            'description' => $validated['description'] ?? $deskripsisatpolpp->description,
            'image_carousel' => $validated['image_carousel'] ?? $deskripsisatpolpp->image_carousel,
        ]);

        return redirect()
            ->route('admin.deskripsiSATPOLPPAdmin')
            ->with('success', 'Data SATPOLPP berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $deskripsisatpolpp = DeskripsiSATPOLPP::findOrFail($id);

        if ($deskripsisatpolpp->image_carousel && Storage::disk('public')->exists(str_replace('storage/', '', $deskripsisatpolpp->image_carousel))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $deskripsisatpolpp->image_carousel));
        }

        $deskripsisatpolpp->delete();

        return redirect()->back()->with('success', 'Carousel Hero berhasil dihapus!');
    }
}
