<?php

namespace App\Http\Controllers;

use App\Models\DokumenPublik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenPublikController extends Controller
{
    public function index()
    {
        $dokumenpublik = DokumenPublik::all();
        return view('admin.dokumenPublikAdmin.dokumenPublikAdmin', compact('dokumenpublik'));
    }

    public function showdokumenPublik(Request $request)
    {
        // Ambil semua kategori unik untuk filter dropdown
        $kategoriList = DokumenPublik::select('kategori')->distinct()->pluck('kategori');

        // Mulai query dasar
        $query = DokumenPublik::query();

        // Filter pencarian
        if ($request->filled('search')) {
            $query->where('nama_file', 'like', '%' . $request->search . '%');
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Urutan
        switch ($request->sort) {
            case 'tanggal_asc':
                $query->orderBy('tanggal', 'asc');
                break;
            case 'nama_asc':
                $query->orderBy('nama_file', 'asc');
                break;
            case 'nama_desc':
                $query->orderBy('nama_file', 'desc');
                break;
            default:
                $query->orderBy('tanggal', 'desc'); // default terbaru
                break;
        }

        // Pagination (10 data per halaman)
        $dokumenpublik = $query->paginate(10)->withQueryString();

        return view('dokumenPublik', compact('dokumenpublik', 'kategoriList'));
    }

    public function create()
    {
        $dokumenpublik = DokumenPublik::all();
        return view('admin.dokumenPublikAdmin.createdokumenPublikAdmin', compact('dokumenpublik'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_file' => 'required|string|max:255',
            'tahun' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'file' => 'required|mimes:pdf|max:10240',
        ]);

        $filePath = $request->file('file')->store('dokumen', 'public');

        DokumenPublik::create([
            'nama_file' => $request->nama_file,
            'tahun' => $request->tahun,
            'kategori' => $request->kategori,
            'tanggal' => $request->tanggal,
            'file_path' => $filePath,
        ]);

        return redirect()->route('admin.dokumenPublikAdmin')->with('success', 'Dokumen berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $dokumenpublik = DokumenPublik::findOrFail($id);
        return view('admin.dokumenPublikAdmin.editdokumenPublikAdmin', compact('dokumenpublik'));
    }

    public function update(Request $request, $id)
    {
        $dokumen = DokumenPublik::findOrFail($id);

        $request->validate([
            'nama_file' => 'required|string|max:255',
            'tahun' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'file' => 'nullable|mimes:pdf|max:10240',
        ]);

        if ($request->hasFile('file')) {
            if (Storage::disk('public')->exists($dokumen->file_path)) {
                Storage::disk('public')->delete($dokumen->file_path);
            }
            $dokumen->file_path = $request->file('file')->store('dokumen', 'public');
        }

        $dokumen->update([
            'nama_file' => $request->nama_file,
            'tahun' => $request->tahun,
            'kategori' => $request->kategori,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('admin.dokumenPublikAdmin')->with('success', 'Dokumen berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $dokumen = DokumenPublik::findOrFail($id);

        if (Storage::disk('public')->exists($dokumen->file_path)) {
            Storage::disk('public')->delete($dokumen->file_path);
        }

        $dokumen->delete();

        return redirect()->back()->with('success', 'Dokumen berhasil dihapus.');
    }
}
