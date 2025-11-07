<?php

namespace App\Http\Controllers;

use App\Models\BPBD;
use App\Models\TupoksiBPBD;
use App\Models\DeskripsiBPBD;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BPBDController extends Controller
{
    public function index()
    {
        $bpbd = BPBD::all();
        return view('admin.bpbdAdmin.bpbdAdmin', compact('bpbd'));
    }

    public function showBPBD()
    {
        $bpbd = BPBD::all();
        $deskripsibpbd = DeskripsiBPBD::all();
        $tupoksiBPBD = TupoksiBPBD::all();
        return view('HalamanBPBD', compact('bpbd', 'deskripsibpbd', 'tupoksiBPBD'));
    }
    
    public function show($id)
    {
        $bpbd = BPBD::findOrFail($id);
        return view('detailDokumentasiBPBD', compact('bpbd'));
    }

    public function create()
    {
        return view('admin.bpbdAdmin.createbpbdAdmin');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:10000',
            'title' => 'nullable|string', // boleh kosong
            'date' => 'nullable|date',
            'description_image' => 'nullable|string',
        ]);

        $imagePath = $request->file('image')->store('bpbd', 'public');

        BPBD::create([
            'image' => $imagePath,
            'title' => $request->title,
            'date' => $request->date,
            'description_image' => $request->description_image,
        ]);

        return redirect()->route('admin.bpbdAdmin')->with('success', 'Data BPBD berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $bpbd = BPBD::findOrFail($id);
        return view('admin.bpbdAdmin.editbpbdAdmin', compact('bpbd'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10000',
            'title' => 'nullable|string',
            'date' => 'nullable|date',
            'description_image' => 'nullable|string',
        ]);

        $bpbd = BPBD::findOrFail($id);

        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($bpbd->image && Storage::disk('public')->exists($bpbd->image)) {
                Storage::disk('public')->delete($bpbd->image);
            }

            // Upload file baru
            $path = $request->file('image')->store('bpbd', 'public');
            $validated['image'] = $path; // simpan path relatif ke storage/app/public
        }

        $bpbd->update($validated);

        return redirect()->route('admin.bpbdAdmin')->with('success', 'Data BPBD berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $bpbd = BPBD::findOrFail($id);

        // Hapus gambar dari storage
        if ($bpbd->image && Storage::disk('public')->exists(str_replace('storage/', '', $bpbd->image))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $bpbd->image));
        }

        $bpbd->delete();

        return redirect()->back()->with('success', 'Data BPBD berhasil dihapus!');
    }
}
