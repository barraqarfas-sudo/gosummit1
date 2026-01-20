<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $table = 'pemesanans';    // <-- Tabel berakhiran s
    protected $primaryKey = 'id_pemesanan';

    protected $fillable = [
        'user_id',
        'jalur_id',
        'tanggal_mulai',
        'lama_pendakian',
        'total_biaya',
        'status',
        'bukti_pembayaran',
        'metode_pembayaran', 
        'kode_unik',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_users');
    }

    public function jalur()
    {
        return $this->belongsTo(Jalur::class, 'jalur_id', 'id_jalur');
    }

    public function anggota()
    {
        return $this->hasMany(Anggota::class, 'pemesanan_id', 'id_pemesanan');
    }
}