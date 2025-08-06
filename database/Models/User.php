<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Ganti Model dengan Authenticatable

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'username',
        'password',
        'role',
        'id_profile',
    ];

    protected $casts = [
        'role' => 'string',  // Untuk enum
    ];
    protected $hidden = ['password', 'remember_token'];

    // Tentukan primary key yang digunakan pada tabel 'users'
    protected $primaryKey = 'id_user';  // Gunakan kolom 'id_user' sebagai primary key

    // Relasi ke Profile (One-to-One)
    public function profile()
    {
        return $this->belongsTo(Profile::class, 'id_profile', 'id_profile');
    }
}
