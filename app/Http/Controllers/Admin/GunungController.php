<?php

namespace App\Http\Controllers\Admin;

use App\Models\Gunung;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GunungController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gunungs = Gunung::latest()->get();
        return view('admin.gunung.index', compact('gunungs'));
    }

    public function create()
    {
        return view('admin.gunung.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required',
            // Validasi gambar: harus gambar (jpg,png,jpeg) dan maks 2MB
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        // Cek apakah ada file gambar yang diupload
        if ($request->hasFile('gambar')) {
            // Simpan gambar ke folder 'public/gunung-images'
            $path = $request->file('gambar')->store('gunung-images', 'public');
            $data['gambar'] = $path;
        }

        Gunung::create($data);
        return redirect()->route('admin.gunung.index')->with('success', 'Gunung berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Mencari gunung berdasarkan PK kustom id_gunungs
        $gunung = Gunung::findOrFail($id);
        return view('admin.gunung.edit', compact('gunung'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $gunung = Gunung::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('gambar')) {
            // 1. Hapus gambar lama jika ada
            if ($gunung->gambar && Storage::disk('public')->exists($gunung->gambar)) {
                Storage::disk('public')->delete($gunung->gambar);
            }

            // 2. Upload gambar baru
            $path = $request->file('gambar')->store('gunung-images', 'public');
            $data['gambar'] = $path;
        }
        // Jika tidak ada file baru diupload, 'gambar' tidak akan diupdate (tetap yang lama)

        $gunung->update($data);

        return redirect()->route('admin.gunung.index')->with('success', 'Data gunung berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $gunung = Gunung::findOrFail($id);

        // Hapus file gambarnya juga dari penyimpanan agar tidak menumpuk
        if ($gunung->gambar && Storage::disk('public')->exists($gunung->gambar)) {
            Storage::disk('public')->delete($gunung->gambar);
        }

        $gunung->delete();

        return redirect()->route('admin.gunung.index')->with('success', 'Gunung telah dihapus.');
    }
}
