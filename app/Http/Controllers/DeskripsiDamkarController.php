<?php

namespace App\Http\Controllers;

use App\Models\DeskripsiDamkar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DeskripsiDamkarController extends Controller
{
    public function index()
    {
        $deskripsidamkar = DeskripsiDamkar::all();
        return view('admin.damkarAdmin.deskripsiDamkarAdmin', compact('deskripsidamkar'));
    }

    public function showdeskripsiDamkar()
    {
        $deskripsidamkar = DeskripsiDamkar::all();
        return view('HalamanDamkar', compact('deskripsidamkar'));
    }

    public function create()
    {
        $deskripsidamkar = DeskripsiDamkar::all();

        return view('admin.damkarAdmin.createdeskripsiDamkarAdmin', compact('deskripsidamkar'));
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
        $imagePath = $request->file('image_carousel')->store('deskripsidamkar', 'public');

        // Simpan data
        DeskripsiDamkar::create([
            'title' => $request->title,
            'description' => $request->description,
            'image_carousel' => $imagePath,
        ]);

        return redirect()
            ->route('admin.deskripsiDamkarAdmin')
            ->with('success', 'Data Damkar berhasil ditambahkan.');
    }


    public function edit($id)
    {
        $deskripsidamkar = DeskripsiDamkar::findOrFail($id);
        return view('admin.damkarAdmin.editdeskripsiDamkarAdmin', compact('deskripsidamkar'));
    }

    public function update(Request $request, $id)
    {
        $deskripsidamkar = DeskripsiDamkar::findOrFail($id);

        $validated = $request->validate([
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'image_carousel' => 'nullable|image|mimes:jpg,jpeg,png|max:10000',
        ]);


        // Jika ada file baru
        if ($request->hasFile('image_carousel')) {
            if ($deskripsidamkar->image_carousel && Storage::disk('public')->exists($deskripsidamkar->image_carousel)) {
                Storage::disk('public')->delete($deskripsidamkar->image_carousel);
            }

            $path = $request->file('image_carousel')->store('deskripsidamkar', 'public');
            $validated['image_carousel'] = $path;
        }

        // Update data
        $deskripsidamkar->update([
            'title' => $validated['title'] ?? $deskripsidamkar->title,
            'description' => $validated['description'] ?? $deskripsidamkar->description,
            'image_carousel' => $validated['image_carousel'] ?? $deskripsidamkar->image_carousel,
        ]);

        return redirect()
            ->route('admin.deskripsiDamkarAdmin')
            ->with('success', 'Data Damkar berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $deskripsidamkar = DeskripsiDamkar::findOrFail($id);

        if ($deskripsidamkar->image_carousel && Storage::disk('public')->exists(str_replace('storage/', '', $deskripsidamkar->image_carousel))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $deskripsidamkar->image_carousel));
        }

        $deskripsidamkar->delete();

        return redirect()->back()->with('success', 'Carousel Hero berhasil dihapus!');
    }
}
