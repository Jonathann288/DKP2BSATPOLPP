<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class KegiatanController extends Controller
{
    /**
     * Lokasi folder upload publik.
     */
    private function uploadDir(): string
    {
        return public_path('uploads/kegiatan');
    }

    /**
     * Pastikan folder upload ada & writable.
     */
    private function ensureUploadDir(): void
    {
        $dir = $this->uploadDir();
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0775, true);
        }
    }

    /**
     * List data kegiatan (terbaru di atas)
     */
    public function index()
    {
        $kegiatans = Kegiatan::orderBy('tanggal', 'desc')->get();
        // Ganti 'AdminDashboard' bila view-mu berbeda (Linux case-sensitive)
        return view('AdminDashboard', compact('kegiatans'));
    }

    /**
     * Simpan kegiatan baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required|string',
            'tanggal'   => 'required|date',
            'gambar'    => 'required|image|mimes:jpg,jpeg,png,webp|max:20480', // 20MB
        ]);

        $this->ensureUploadDir();

        // Upload file
        $file = $request->file('gambar');
        $namaFile = time().'_'.$file->getClientOriginalName();
        $file->move($this->uploadDir(), $namaFile);

        // Simpan DB (tanpa 'judul')
        Kegiatan::create([
            'deskripsi' => $request->deskripsi,
            'tanggal'   => $request->tanggal,
            'gambar'    => $namaFile,
        ]);

        return redirect()->back()->with('success', 'Kegiatan berhasil disimpan!');
    }

    /**
     * Form edit kegiatan
     */
    public function edit($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        // Ganti 'admin.kegiatanEdit' jika view-mu beda
        return view('admin.kegiatanEdit', compact('kegiatan'));
    }

    /**
     * Update kegiatan
     */
    public function update(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $request->validate([
            'deskripsi' => 'required|string',
            'tanggal'   => 'required|date',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
        ]);

        // Jika ada gambar baru, replace
        if ($request->hasFile('gambar')) {
            $this->ensureUploadDir();

            $file = $request->file('gambar');
            $namaFileBaru = time().'_'.$file->getClientOriginalName();
            $file->move($this->uploadDir(), $namaFileBaru);

            // Hapus file lama jika ada
            if ($kegiatan->gambar) {
                $lama = $this->uploadDir().'/'.$kegiatan->gambar;
                if (File::exists($lama)) {
                    File::delete($lama);
                }
            }

            $kegiatan->gambar = $namaFileBaru;
        }

        // Update field lain
        $kegiatan->deskripsi = $request->deskripsi;
        $kegiatan->tanggal   = $request->tanggal;
        $kegiatan->save();

        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil diperbarui!');
    }

    /**
     * Hapus kegiatan
     */
    public function destroy($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        // Hapus file gambar di lokasi upload publik
        if ($kegiatan->gambar) {
            $path = $this->uploadDir().'/'.$kegiatan->gambar;
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $kegiatan->delete();

        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
