<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jalur;
use App\Models\Gunung;
use Illuminate\Http\Request;

class JalurController extends Controller
{
    public function index()
    {
        // Mengambil semua jalur beserta data gunung terkait (Eager Loading)
        $jalurs = Jalur::with('gunung')->latest()->get();
        return view('admin.jalur.index', compact('jalurs'));
    }

    public function create()
    {
        // Mengambil semua gunung untuk pilihan dropdown di form
        $gunungs = Gunung::all();
        return view('admin.jalur.create', compact('gunungs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gunung_id' => 'required|exists:gunungs,id_gunungs',
            'nama_jalur' => 'required|string|max:255',
            'kapasitas_harian' => 'required|integer|min:1',
        ]);

        Jalur::create($request->validate([
            'gunung_id' => 'required|exists:gunungs,id_gunungs',
            'nama_jalur' => 'required|string|max:255',
            'kapasitas_harian' => 'required|integer|min:1',
        ]));
        return redirect()->route('admin.jalur.index')->with('success', 'Jalur berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $jalur = Jalur::findOrFail($id);
        $gunungs = Gunung::all();
        return view('admin.jalur.edit', compact('jalur', 'gunungs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'gunung_id' => 'required|exists:gunungs,id_gunungs',
            'nama_jalur' => 'required|string|max:255',
            'kapasitas_harian' => 'required|integer|min:1',
        ]);

        $jalur = Jalur::findOrFail($id);
        $jalur->update($request->all());

        return redirect()->route('admin.jalur.index')->with('success', 'Jalur berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $jalur = Jalur::findOrFail($id);
        $jalur->delete();
        return redirect()->route('admin.jalur.index')->with('success', 'Jalur berhasil dihapus.');
    }
}
