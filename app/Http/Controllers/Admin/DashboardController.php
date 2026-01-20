<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pemesanan;
use App\Models\Gunung;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // --- BAGIAN 1: STATISTIK KARTU (Ringkasan Umum) ---
        $total_pendaki = User::where('role', 'user')->count();
        $total_gunung = Gunung::count();
        // Total pendapatan keseluruhan (sepanjang masa)
        $total_pendapatan_all = Pemesanan::whereIn('status', ['selesai', 'terbayar'])->sum('total_biaya');
        $transaksi_perlu_cek = Pemesanan::where('status', 'terbayar')->count();


        // --- BAGIAN 2: LOGIKA TABEL LAPORAN (Filter Tanggal) ---
        
        // Ambil input tanggal, atau default ke tanggal bulan ini (tanggal 1 s/d hari ini)
        $tgl_awal = $request->tgl_awal ?? date('Y-m-01');
        $tgl_akhir = $request->tgl_akhir ?? date('Y-m-d');
        $status_pilih = $request->status ?? 'semua';

        // Query Laporan
        $query = Pemesanan::with(['user', 'jalur.gunung'])
            ->whereDate('created_at', '>=', $tgl_awal)
            ->whereDate('created_at', '<=', $tgl_akhir);

        // Filter Status jika tidak pilih 'semua'
        if ($status_pilih != 'semua') {
            $query->where('status', $status_pilih);
        }

        $laporan = $query->latest()->get();

        // Hitung Pendapatan KHUSUS periode yang difilter
        $pendapatan_laporan = $laporan->whereIn('status', ['selesai', 'terbayar'])->sum('total_biaya');

        return view('admin.dashboard', compact(
            'total_pendaki', 
            'total_gunung', 
            'total_pendapatan_all', 
            'transaksi_perlu_cek',
            'laporan',
            'pendapatan_laporan',
            'tgl_awal',
            'tgl_akhir',
            'status_pilih'
        ));
    }
}