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
        'role' => 'string', 
    ];
    protected $hidden = ['password', 'remember_token'];

    protected $primaryKey = 'id_user';  

    public function profile()
    {
        return $this->belongsTo(Profile::class, 'id_profile', 'id_profile');
    }
}
