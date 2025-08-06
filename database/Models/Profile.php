<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_profile';
    protected $fillable = [
        'nama',
        'alamat',
        'tanggal_lahir',
        'spesialis',
    ];
    protected $table = 'profiles';
    // Relasi ke User (One-to-One)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_profile', 'id_profile');
    }
    public function pendaftaranPasien()
    {
        return $this->hasMany(PendaftaranPasien::class, 'id_profile', 'id_profile');
    }

    

}
