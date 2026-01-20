<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gunung extends Model
{
    use HasFactory;

    protected $table = 'gunungs'; // Nama tabel di DB
    protected $primaryKey = 'id_gunungs'; // PK Kustom

    protected $fillable = [
        'nama',
        'lokasi',
        'deskripsi',
        'gambar', // Kolom gambar yang baru ditambahkan
    ];

    // Relasi: Satu Gunung punya banyak Jalur
    public function jalur()
    {
        return $this->hasMany(Jalur::class, 'gunung_id', 'id_gunungs');
    }
    public function bookings()
    {
        return $this->hasManyThrough(
            Pemesanan::class,   // Model Tujuan (Pemesanan)
            Jalur::class,       // Model Perantara (Jalur)
            'gunung_id',        // FK di tabel Jalur
            'jalur_id',         // FK di tabel Pemesanan
            'id_gunungs',       // PK di tabel Gunung
            'id_jalur'          // PK di tabel Jalur
        );
    }
}