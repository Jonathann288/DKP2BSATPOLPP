<?php

namespace App\Http\Controllers;

use App\Models\Sambutan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SambutanController extends Controller
{
    public function index()
    {
        $sambutan = Sambutan::all();
        return view('admin.sambutanAdmin.sambutanAdmin', compact('sambutan'));
    }

    public function showSambutan()
    {
        $sambutan = Sambutan::all(); // ambil semua data, hasilnya berupa Collection
        return view('sambutan', compact('sambutan'));
    }

    public function create()
    {
        return view('admin.sambutanAdmin.createSambutan');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:10000',
        ]);

        // Simpan gambar ke storage/public/carousel
        $path = $request->file('image')->store('sambutan', 'public');
        $validated['image'] = 'storage/' . $path;

        Sambutan::create($validated);

        return redirect()->route('admin.sambutanAdmin')->with('success', 'Sambutan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $sambutan = Sambutan::findOrFail($id);
        return view('admin.sambutanAdmin.editSambutan', compact('sambutan'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10000',
        ]);

        $sambutan = Sambutan::findOrFail($id);

        if ($request->hasFile('image')) {
            // Ambil path file lama
            $oldPath = str_replace('storage/', 'public/', $sambutan->image);

            // Cek dan hapus file lama
            if ($sambutan->image && Storage::disk('public')->exists(str_replace('storage/', '', $sambutan->image))) {
                Storage::disk('public')->delete(str_replace('storage/', '', $sambutan->image));
            }

            // Upload file baru
            $path = $request->file('image')->store('sambutan', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        $sambutan->update($validated);

        return redirect()->route('admin.sambutanAdmin')->with('success', 'Carousel Hero berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $sambutan = Sambutan::findOrFail($id);

        // Hapus gambar dari storage
        if ($sambutan->image && Storage::disk('public')->exists(str_replace('storage/', '', $sambutan->image))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $sambutan->image));
        }

        $sambutan->delete();

        return redirect()->back()->with('success', 'Carousel Hero berhasil dihapus!');
    }
}
