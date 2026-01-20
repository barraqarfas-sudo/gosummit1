<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Harga;
use App\Models\Jalur;
use Illuminate\Http\Request;

class HargaController extends Controller
{
    public function index()
    {
        // PENTING:
        // Gunakan 'jalur.gunung' (singular) karena di Model Jalur nama fungsinya 'gunung()'
        $hargas = Harga::with('jalur.gunung')->latest()->get();
        
        return view('admin.harga.index', compact('hargas'));
    }

    public function create()
    {
        // Kita butuh data Jalur beserta Gunungnya untuk ditampilkan di dropdown
        // Contoh: "Gunung Rinjani - Via Sembalun"
        $jalurs = Jalur::with('gunung')->get();
        
        return view('admin.harga.create', compact('jalurs'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            // Pastikan tabelnya 'jalurs' dan kolomnya 'id_jalur'
            'jalur_id' => 'required|exists:jalurs,id_jalur', 
            'jenis_hari' => 'required|in:weekday,weekend',
            'harga' => 'required|numeric|min:0',
        ]);

        // Simpan data (aman karena menggunakan validatedData)
        Harga::create($validatedData);

        return redirect()->route('admin.harga.index')
            ->with('success', 'Harga tiket berhasil ditambahkan!');
    }

    public function edit($id)
    {
        // Ambil data harga yang mau diedit
        $harga = Harga::findOrFail($id);
        
        // Ambil daftar jalur untuk dropdown
        $jalurs = Jalur::with('gunung')->get();

        return view('admin.harga.edit', compact('harga', 'jalurs'));
    }

    public function update(Request $request, $id)
    {
        // Validasi input
        $validatedData = $request->validate([
            'jalur_id' => 'required|exists:jalurs,id_jalur',
            'jenis_hari' => 'required|in:weekday,weekend',
            'harga' => 'required|numeric|min:0',
        ]);

        $harga = Harga::findOrFail($id);
        $harga->update($validatedData);

        return redirect()->route('admin.harga.index')
            ->with('success', 'Harga tiket berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $harga = Harga::findOrFail($id);
        $harga->delete();

        return redirect()->route('admin.harga.index')
            ->with('success', 'Harga tiket berhasil dihapus.');
    }
}