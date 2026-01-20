<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Gunung;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $rekomendasi = Gunung::withCount(['bookings' => function ($query) {
            // Opsional: Hanya hitung yang statusnya valid (bukan batal)
            $query->where('status', '!=', 'batal');
        }])
            ->orderByDesc('bookings_count') // Urutkan angka booking terbesar
            ->take(3) // Ambil 3 gunung saja
            ->get();

        // Ambil semua gunung lainnya untuk daftar bawah (opsional)
        $semua_gunung = Gunung::latest()->get();

        return view('user.index', compact('rekomendasi', 'semua_gunung'));
    }
}
