<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Gunung;
use Illuminate\Http\Request;

class GunungController extends Controller
{
    public function index(Request $request)
    {
        // Fitur Pencarian
        $query = Gunung::query();

        if ($request->has('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                ->orWhere('lokasi', 'like', '%' . $request->search . '%');
        }

        $gunungs = $query->latest()->get();

        return view('user.cari_gunung', compact('gunungs'));
    }

    public function show($id)
    {
        // Eager Loading: Ambil gunung, beserta jalur, beserta harga dari jalur tersebut
        $gunung = Gunung::with('jalur.harga')->findOrFail($id);

        return view('user.detail_gunung', compact('gunung'));
    }
}
