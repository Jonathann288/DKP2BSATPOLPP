<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::first();
        return view('admin.kontakAdmin', compact('kontak'));
    }

    public function showProfilbadan()
    {
        $kontak = Kontak::first();
        return view('kontak', compact('kontak'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'alamat' => 'required|string|max:255',
            'notlp' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'maps' => 'required|string'
        ]);

        // 🔹 Hapus data lama agar hanya satu data tersimpan
        Kontak::truncate();

        // 🔹 Jika user menempel seluruh tag <iframe>, ambil hanya URL src-nya
        if (preg_match('/src="([^"]+)"/', $validated['maps'], $match)) {
            $validated['maps'] = $match[1];
        }

        Kontak::create($validated);

        return redirect()->route('admin.kontakAdmin')->with('success', 'Kontak berhasil disimpan!');
    }
}
