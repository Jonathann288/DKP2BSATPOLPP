<?php

namespace App\Http\Controllers;

use App\Models\CarouselHero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroController extends Controller
{
    public function index()
    {
        $carouselHero = CarouselHero::all();
        return view('admin.carouselHeroAdmin.carouselHeroAdmin', compact('carouselHero'));
    }

    public function create()
    {
        return view('admin.carouselHeroAdmin.createCarousel');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:10000',
        ]);

        // Simpan gambar ke storage/public/carousel
        $path = $request->file('image')->store('carousel', 'public');
        $validated['image'] = 'storage/' . $path;

        CarouselHero::create($validated);

        return redirect()->route('admin.carouselHeroAdmin')->with('success', 'Carousel Hero berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $carouselHero = CarouselHero::findOrFail($id);
        return view('admin.carouselHeroAdmin.editCarousel', compact('carouselHero'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10000',
        ]);

        $carouselHero = CarouselHero::findOrFail($id);

        if ($request->hasFile('image')) {
            // Ambil path file lama
            $oldPath = str_replace('storage/', 'public/', $carouselHero->image);

            // Cek dan hapus file lama
            if ($carouselHero->image && Storage::disk('public')->exists(str_replace('storage/', '', $carouselHero->image))) {
                Storage::disk('public')->delete(str_replace('storage/', '', $carouselHero->image));
            }

            // Upload file baru
            $path = $request->file('image')->store('carousel', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        $carouselHero->update($validated);

        return redirect()->route('admin.carouselHeroAdmin')->with('success', 'Carousel Hero berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $carousel = CarouselHero::findOrFail($id);

        // Hapus gambar dari storage
        if ($carousel->image && Storage::disk('public')->exists(str_replace('storage/', '', $carousel->image))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $carousel->image));
        }

        $carousel->delete();

        return redirect()->back()->with('success', 'Carousel Hero berhasil dihapus!');
    }
}
