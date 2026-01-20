<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Harga extends Model
{
    use HasFactory;

    protected $table = 'hargas';
    protected $primaryKey = 'id_harga';

    protected $fillable = [
        'jalur_id',
        'jenis_hari', // 'weekday' atau 'weekend'
        'harga',
    ];

    // Relasi: Harga milik satu Jalur
    public function jalur()
    {
        return $this->belongsTo(Jalur::class, 'jalur_id', 'id_jalur');
    }
}