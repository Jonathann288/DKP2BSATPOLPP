<?php

namespace App\Http\Controllers;

use App\Models\Damkar;
use App\Models\StatistikDamkar;
use Illuminate\Http\Request;

class StatistikDamkarController extends Controller
{
    public function index()
    {
        $statistik = StatistikDamkar::with('damkar')->orderBy('tahun', 'desc')->get();
        return view('admin.damkarAdmin.statistikAdmin', compact('statistik'));
    }

    public function create()
    {
        $damkar = Damkar::all();
        return view('admin.damkar.createstatistikAdmin', compact('damkar'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'damkar_id' => 'required|exists:damkar,id',
            'tahun' => 'required|integer|min:2000|max:' . date('Y'),
            'jumlah_kebakaran' => 'nullable|integer|min:0',
            'penyelamatan_hewan' => 'nullable|integer|min:0',
            'kecelakaan_lalu_lintas' => 'nullable|integer|min:0',
            'evakuasi_bencana' => 'nullable|integer|min:0',
            'pelatihan_pencegahan' => 'nullable|integer|min:0',
            'lainnya' => 'nullable|integer|min:0',
        ]);

        StatistikDamkar::create($validated);

        return redirect()->route('admin.statistikAdmin')->with('success', 'Data statistik berhasil ditambahkan.');
    }

    public function show(StatistikDamkar $statistikDamkar)
    {
        return view('admin.statistikDamkar.show', compact('statistikDamkar'));
    }

    /**
     * Menampilkan form edit untuk memperbarui data statistik.
     */
    public function edit(StatistikDamkar $statistikDamkar)
    {
        $damkar = Damkar::all();
        return view('admin.statistikDamkar.edit', compact('statistikDamkar', 'damkar'));
    }

    /**
     * Memperbarui data statistik di database.
     */
    public function update(Request $request, StatistikDamkar $statistikDamkar)
    {
        $validated = $request->validate([
            'damkar_id' => 'required|exists:damkar,id',
            'tahun' => 'required|integer|min:2000|max:' . date('Y'),
            'jumlah_kebakaran' => 'nullable|integer|min:0',
            'penyelamatan_hewan' => 'nullable|integer|min:0',
            'kecelakaan_lalu_lintas' => 'nullable|integer|min:0',
            'evakuasi_bencana' => 'nullable|integer|min:0',
            'pelatihan_pencegahan' => 'nullable|integer|min:0',
            'lainnya' => 'nullable|integer|min:0',
        ]);

        $statistikDamkar->update($validated);

        return redirect()->route('statistik-damkar.index')
            ->with('success', 'Data statistik berhasil diperbarui.');
    }

    /**
     * Menghapus data statistik dari database.
     */
    public function destroy(StatistikDamkar $statistikDamkar)
    {
        $statistikDamkar->delete();

        return redirect()->route('statistik-damkar.index')
            ->with('success', 'Data statistik berhasil dihapus.');
    }
}
