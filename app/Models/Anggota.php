<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggotas';     // <-- Tabel berakhiran s
    protected $primaryKey = 'id_anggota';

    protected $fillable = [
        'pemesanan_id',
        'nama',
        'nik_paspor',
        'tgl_lahir',
        'kontak_darurat',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id', 'id_pemesanan');
    }
}