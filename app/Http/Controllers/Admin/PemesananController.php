<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PemesananController extends Controller
{
    /**
     * Menampilkan daftar semua pemesanan (Tunai & Transfer).
     */
    public function index()
    {
        // Ambil data pemesanan dengan relasi User dan Jalur+Gunung
        // Urutkan dari yang terbaru (latest)
        $pemesanans = Pemesanan::with(['user', 'jalur.gunung'])
            ->latest()
            ->get();

        return view('admin.pemesanan.index', compact('pemesanans'));
    }

    /**
     * Proses Verifikasi Pembayaran (Baik Tunai maupun Transfer).
     */
    public function update(Request $request, $id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        // Ubah status menjadi 'selesai' (artinya tiket sudah aktif/lunas)
        $pemesanan->update([
            'status' => 'terbayar'
        ]);

        // Buat pesan notifikasi yang sesuai konteks
        if ($pemesanan->metode_pembayaran == 'tunai') {
            $message = 'Pembayaran TUNAI telah diterima. Tiket user #' . $pemesanan->kode_unik . ' sekarang AKTIF.';
        } else {
            $message = 'Bukti TRANSFER berhasil diverifikasi. Tiket user sekarang AKTIF.';
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Menghapus data pemesanan (Misal: Spam atau batal).
     */
    public function destroy($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        // Hapus file bukti pembayaran jika ada (untuk menghemat penyimpanan)
        if ($pemesanan->bukti_pembayaran && Storage::disk('public')->exists($pemesanan->bukti_pembayaran)) {
            Storage::disk('public')->delete($pemesanan->bukti_pembayaran);
        }

        $pemesanan->delete();

        return redirect()->back()->with('success', 'Data pemesanan berhasil dihapus.');
    }
    // Tambahkan method ini
    public function batalkan($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        // Admin mengubah status jadi 'batal'
        $pemesanan->update([
            'status' => 'dibatalkan'
        ]);

        return back()->with('success', 'Pesanan berhasil ditolak/dibatalkan. Kuota jalur telah dikembalikan.');
    }
}
