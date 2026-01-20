<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard & riwayat booking user.
     */
    public function index()
    {
        // Ambil data pemesanan milik user yang sedang login
        // Eager loading 'jalur' dan 'gunung' agar query efisien
        $riwayat = Pemesanan::with('jalur.gunung')
            ->where('user_id', Auth::id())
            ->latest() // Urutkan dari yang paling baru
            ->get();

        return view('user.dashboard', compact('riwayat'));
    }

    /**
     * Menangani proses upload bukti pembayaran (Khusus Non-Tunai).
     */
    public function uploadPembayaran(Request $request, $id)
    {
        // 1. Validasi File Gambar
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpg,png,jpeg|max:2048', // Maksimal 2MB
        ]);

        // 2. Cari Data Pemesanan
        $pemesanan = Pemesanan::findOrFail($id);

        // (Opsional) Keamanan: Pastikan yang upload adalah pemilik pesanan
        if ($pemesanan->user_id != Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // 3. Proses Upload
        if ($request->hasFile('bukti_pembayaran')) {

            // Fitur Bersih-bersih: Hapus bukti lama jika ada (misal user salah upload dan ingin revisi)
            if ($pemesanan->bukti_pembayaran && Storage::disk('public')->exists($pemesanan->bukti_pembayaran)) {
                Storage::disk('public')->delete($pemesanan->bukti_pembayaran);
            }

            // Simpan file baru ke folder 'storage/app/public/pembayaran'
            $path = $request->file('bukti_pembayaran')->store('pembayaran', 'public');

            // 4. Update Database
            $pemesanan->update([
                'bukti_pembayaran' => $path,
                'status' => 'menunggu pembayaran' // Ubah status agar Admin tahu perlu verifikasi
            ]);
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah! Mohon tunggu verifikasi admin.');
    }
    public function cancel($id)
    {
        // Cari pesanan milik user yang sedang login
        $pemesanan = Pemesanan::where('user_id', Auth::id())->findOrFail($id);

        // Validasi: Pesanan yang sudah 'selesai' (aktif) atau 'batal' tidak bisa dibatalkan user
        if ($pemesanan->status == 'selesai' || $pemesanan->status == 'batal') {
            return back()->with('error', 'Pesanan yang sudah selesai atau dibatalkan tidak dapat diubah.');
        }

        // Update status jadi 'batal'
        $pemesanan->update([
            'status' => 'dibatalkan'
        ]);

        return back()->with('success', 'Pesanan berhasil dibatalkan. Kuota pendakian telah dikembalikan.');
    }
}
