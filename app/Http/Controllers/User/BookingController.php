<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Jalur;
use App\Models\Pemesanan;
use App\Models\Anggota;
use App\Models\Harga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str; // Untuk random string kode unik
use Carbon\Carbon; // Untuk olah tanggal

class BookingController extends Controller
{
    /**
     * Menampilkan halaman form booking.
     */
    public function index($id_jalur)
    {
        // Ambil data jalur beserta harganya dan info gunung
        $jalur = Jalur::with(['harga', 'gunung'])->findOrFail($id_jalur);

        return view('user.booking', compact('jalur'));
    }

    /**
     * Memproses penyimpanan data booking.
     */
    public function store(Request $request)
    {
        // 1. VALIDASI INPUT
        $request->validate([
            'jalur_id' => 'required|exists:jalurs,id_jalur',
            'tanggal_mulai' => 'required|date|after:today',
            'lama_pendakian' => 'required|integer|min:1|max:7',
            'metode_pembayaran' => 'required|in:tunai,transfer',
            'nama_anggota.*' => 'required|string',
            'nik_anggota.*' => 'required|string',
            'tgl_lahir_anggota.*' => 'required|date',
        ]);

        // 1. Ambil Data Jalur
        $jalur = Jalur::findOrFail($request->jalur_id);
        $kapasitas_harian = $jalur->kapasitas_harian;

        // 2. HITUNG JUMLAH KEPALA (ANGGOTA) YANG SUDAH BOOKING
        // "Cari data di tabel Anggota, di mana Pemesanannya memiliki jalur_id ini, tanggal ini, dan statusnya valid"
        $pendaki_terdaftar = Anggota::whereHas('pemesanan', function ($q) use ($request) {
            $q->where('jalur_id', $request->jalur_id)
                ->where('tanggal_mulai', $request->tanggal_mulai)
                // Abaikan status yang sudah batal/ditolak admin
                ->whereNotIn('status', ['batal', 'ditolak']);
        })->count();

        // 3. Hitung Sisa
        $sisa_kuota = $kapasitas_harian - $pendaki_terdaftar;

        // 4. Hitung Jumlah yang Mau Masuk Sekarang
        $jumlah_pendaki_baru = count($request->nama_anggota);

        // 5. Cek Kapasitas
        if ($jumlah_pendaki_baru > $sisa_kuota) {
            return back()->withErrors(['msg' => "Kuota Penuh! Kapasitas: $kapasitas_harian. Terisi: $pendaki_terdaftar. Sisa: $sisa_kuota. Tim Anda: $jumlah_pendaki_baru orang."])->withInput();
        }

        // 3. TENTUKAN JENIS HARI (WEEKDAY/WEEKEND)
        $tanggal = Carbon::parse($request->tanggal_mulai);
        $jenis_hari = $tanggal->isWeekend() ? 'weekend' : 'weekday';

        // 4. AMBIL HARGA DARI DATABASE
        $harga_tiket = Harga::where('jalur_id', $request->jalur_id)
            ->where('jenis_hari', $jenis_hari)
            ->first();

        // Fallback: Jika admin lupa set harga weekend, pakai harga weekday (atau sebaliknya)
        if (!$harga_tiket) {
            $harga_tiket = Harga::where('jalur_id', $request->jalur_id)->first();
        }

        if (!$harga_tiket) {
            return back()->withErrors(['msg' => 'Maaf, harga tiket belum tersedia untuk jalur ini. Silakan hubungi admin.']);
        }

        // 5. HITUNG TOTAL BIAYA
        // Rumus: Harga x Jumlah Orang x Lama Hari
        $harga_per_orang = $harga_tiket->harga;
        $total_biaya = $harga_per_orang * $jumlah_pendaki_baru * $request->lama_pendakian;

        // 6. GENERATE KODE UNIK (Contoh: GS-A7X9)
        $kode_unik = 'GS-' . strtoupper(Str::random(5));

        // 7. SIMPAN TRANSAKSI UTAMA (PEMESANAN)
        $booking = Pemesanan::create([
            'user_id' => Auth::id(),
            'jalur_id' => $request->jalur_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'lama_pendakian' => $request->lama_pendakian,
            'total_biaya' => $total_biaya,
            'metode_pembayaran' => $request->metode_pembayaran,
            'kode_unik' => $kode_unik,
            'status' => 'menunggu pembayaran', // Status awal default
        ]);

        // 8. SIMPAN DATA ANGGOTA TIM
        foreach ($request->nama_anggota as $key => $nama) {
            Anggota::create([
                'pemesanan_id' => $booking->id_pemesanan,
                'nama' => $nama,
                'nik_paspor' => $request->nik_anggota[$key],
                'tgl_lahir' => $request->tgl_lahir_anggota[$key],
            ]);
        }

        // 9. SIAPKAN PESAN SUKSES SESUAI METODE BAYAR
        if ($request->metode_pembayaran == 'tunai') {
            $message = 'Booking Berhasil! Kode tiket Anda: <b>' . $kode_unik . '</b>. Tunjukkan kode ini di pos pendakian untuk pembayaran tunai.';
        } else {
            $message = 'Booking Berhasil! Silakan transfer sebesar <b>Rp ' . number_format($total_biaya, 0, ',', '.') . '</b> dan upload bukti pembayaran di menu Dashboard.';
        }

        // 10. REDIRECT
        return redirect()->route('user.dashboard')->with('success', $message);
    }

    // Tambahkan method ini di dalam class BookingController

    public function checkQuota(Request $request)
    {
        // 1. Ambil Input dari AJAX
        $jalur_id = $request->jalur_id;
        $tanggal = $request->tanggal;

        if (!$jalur_id || !$tanggal) {
            return response()->json(['error' => 'Data tidak lengkap'], 400);
        }

        // 2. Ambil Kapasitas Master
        $jalur = Jalur::findOrFail($jalur_id);
        $kapasitas = $jalur->kapasitas_harian;

        // 3. Hitung yang Sudah Booking
        $terisi = Pemesanan::where('jalur_id', $jalur_id)
            ->where('tanggal_mulai', $tanggal)
            ->where('status', '!=', 'batal') // Abaikan yang batal
            ->withCount('anggota')
            ->get()
            ->sum('anggota_count');

        // 4. Hitung Sisa
        $sisa = $kapasitas - $terisi;

        // 5. Kirim Jawaban JSON ke Browser
        return response()->json([
            'status' => 'success',
            'kapasitas' => $kapasitas,
            'terisi' => $terisi,
            'sisa' => $sisa,
            'text' => "Sisa Kuota: $sisa orang (Kapasitas: $kapasitas)"
        ]);
    }
}
