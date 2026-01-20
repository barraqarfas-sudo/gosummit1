<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jalur extends Model
{
    use HasFactory;

    protected $table = 'jalurs'; // Pastikan sesuai nama tabel di phpMyAdmin (jalur/jalurs)
    protected $primaryKey = 'id_jalur';

    protected $fillable = [
        'gunung_id',
        'nama_jalur',
        'kapasitas_harian',
    ];

    // Relasi: Jalur milik satu Gunung
    public function gunung()
    {
        return $this->belongsTo(Gunung::class, 'gunung_id', 'id_gunungs');
    }

    // Relasi: Satu Jalur punya banyak jenis Harga
    public function harga()
    {
        return $this->hasMany(Harga::class, 'jalur_id', 'id_jalur');
    }

    // Relasi: Satu Jalur punya banyak Pemesanan
    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'jalur_id', 'id_jalur');
    }
}