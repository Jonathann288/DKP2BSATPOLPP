<?php

namespace App\Http\Controllers;

use App\Models\TupoksiBPBD;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TupoksiBPBDController extends Controller
{
    public function index()
    {
        $tupoksiBPBD = TupoksiBPBD::all();
        return view('admin.bpbdAdmin.tupoksiBPBDAdmin', compact('tupoksiBPBD'));
    }

    public function create()
    {
        return view('admin.bpbdAdmin.createtupoksiBPBDAdmin');
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        TupoksiBPBD::create([
            'description' => $request->description,
        ]);

        return redirect()->route('admin.tupoksiBPBDAdmin')->with('success', 'Data Tupoksi BPBD berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tupoksiBPBD = TupoksiBPBD::findOrFail($id);
        return view('admin.bpbdAdmin.edittupoksiBPBDAdmin', compact('tupoksiBPBD'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'description' => 'required|string',
        ]);

        $tupoksiBPBD = TupoksiBPBD::findOrFail($id);

        $tupoksiBPBD->update($validated);

        return redirect()->route('admin.tupoksiBPBDAdmin')->with('success', 'Data Tupoksi BPBD berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $tupoksiBPBD = TupoksiBPBD::findOrFail($id);

        $tupoksiBPBD->delete();

        return redirect()->back()->with('success', 'Data tupoksi BPBD berhasil dihapus!');
    }
}
