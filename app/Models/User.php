<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    // Definisikan Primary Key kustom
    protected $primaryKey = 'id_users'; 

    protected $fillable = [
    'name',
    'email',
    'password',
    'role', // Pastikan role bisa diisi
];

    // Relasi Pemesanan
    public function pemesanan()
    {
        // One-to-Many: Satu User punya banyak Pemesanan
        return $this->hasMany(Pemesanan::class, 'user_id', 'id_users');
    }

}