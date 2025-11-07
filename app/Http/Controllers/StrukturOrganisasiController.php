<?php

namespace App\Http\Controllers;

use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StrukturOrganisasiController extends Controller
{
    public function index()
    {
        $strukturorganisasi = StrukturOrganisasi::all();
        return view('admin.strukturorganisasiAdmin.strukturorganisasiAdmin', compact('strukturorganisasi'));
    }

    public function showSO()
    {
        $strukturorganisasi = StrukturOrganisasi::all();
        return view('HalamanStrukturOrganisasi', compact('strukturorganisasi'));
    }

    public function create()
    {
        return view('admin.strukturorganisasiAdmin.createstrukturorganisasiAdmin');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image_SO' => 'required|image|mimes:jpg,jpeg,png|max:10000',
        ]);

        $imagePath = $request->file('image_SO')->store('strukturorganisasi', 'public');

        StrukturOrganisasi::create([
            'image_SO' => $imagePath,
        ]);

        return redirect()->route('admin.strukturorganisasiAdmin')->with('success', 'Data struktur organisasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $strukturorganisasi = StrukturOrganisasi::findOrFail($id);
        return view('admin.strukturorganisasiAdmin.editstrukturorganisasidAdmin', compact('strukturorganisasi'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'image_SO' => 'nullable|image|mimes:jpg,jpeg,png|max:10000',
        ]);

        $strukturorganisasi = StrukturOrganisasi::findOrFail($id);

        if ($request->hasFile('image_SO')) {
            // Hapus gambar lama
            if ($strukturorganisasi->image_SO && Storage::disk('public')->exists($strukturorganisasi->image_SO)) {
                Storage::disk('public')->delete($strukturorganisasi->image_SO);
            }

            // Upload file baru
            $path = $request->file('image_SO')->store('strukturorganisasi', 'public');
            $validated['image_SO'] = $path; // simpan path relatif ke storage/app/public
        }

        $strukturorganisasi->update($validated);

        return redirect()->route('admin.strukturorganisasiAdmin')->with('success', 'Data struktur organisasiAdmin berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $strukturorganisasi = StrukturOrganisasi::findOrFail($id);

        if ($strukturorganisasi->image_SO && Storage::disk('public')->exists(str_replace('storage/', '', $strukturorganisasi->image_SO))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $strukturorganisasi->image_SO));
        }

        $strukturorganisasi->delete();

        return redirect()->back()->with('success', 'Carousel Hero berhasil dihapus!');
    }
}
