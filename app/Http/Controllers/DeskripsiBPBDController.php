<?php

namespace App\Http\Controllers;


use App\Models\DeskripsiBPBD;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DeskripsiBPBDController extends Controller
{
    public function index()
    {
        $deskripsibpbd = DeskripsiBPBD::all();
        return view('admin.bpbdAdmin.deskripsiBPDBAdmin', compact('deskripsibpbd'));
    }

    public function showdeskripsiDamkar()
    {
        $deskripsibpbd = DeskripsiBPBD::all();
        return view('halamanBPBD', compact('deskripsibpbd'));
    }

    public function create()
    {
        $deskripsibpbd = DeskripsiBPBD::all();
        return view('admin.bpbdAdmin.createdeskripsiBPBDAdmin', compact('deskripsibpbd'));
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
        DeskripsiBPBD::create([
            'title' => $request->title,
            'description' => $request->description,
            'image_carousel' => $imagePath,
        ]);

        return redirect()
            ->route('admin.deskripsiBPBDAdmin')
            ->with('success', 'Data BPBD berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $deskripsibpbd = DeskripsiBPBD::findOrFail($id);
        return view('admin.bpbdAdmin.editdeskripsiBPBDAdmin', compact('deskripsibpbd'));
    }

    public function update(Request $request, $id)
    {
        $deskripsibpbd = DeskripsiBPBD::findOrFail($id);

        $validated = $request->validate([
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'image_carousel' => 'nullable|image|mimes:jpg,jpeg,png|max:10000',
        ]);


        // Jika ada file baru
        if ($request->hasFile('image_carousel')) {
            if ($deskripsibpbd->image_carousel && Storage::disk('public')->exists($deskripsibpbd->image_carousel)) {
                Storage::disk('public')->delete($deskripsibpbd->image_carousel);
            }

            $path = $request->file('image_carousel')->store('deskripsibpbd', 'public');
            $validated['image_carousel'] = $path;
        }

        // Update data
        $deskripsibpbd->update([
            'title' => $validated['title'] ?? $deskripsibpbd->title,
            'description' => $validated['description'] ?? $deskripsibpbd->description,
            'image_carousel' => $validated['image_carousel'] ?? $deskripsibpbd->image_carousel,
        ]);

        return redirect()->route('admin.deskripsiBPBDAdmin')->with('success', 'Data BPBD berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $deskripsibpbd = DeskripsiBPBD::findOrFail($id);

        if ($deskripsibpbd->image_carousel && Storage::disk('public')->exists(str_replace('storage/', '', $deskripsibpbd->image_carousel))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $deskripsibpbd->image_carousel));
        }

        $deskripsibpbd->delete();

        return redirect()->back()->with('success', 'Data BPBD berhasil dihapus!');
    }
}
