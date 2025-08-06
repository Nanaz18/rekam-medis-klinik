<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    use HasFactory;

    // Menentukan nama tabel jika tidak menggunakan nama default (antrians)
    protected $table = 'antrians';
    protected $primaryKey = 'id_antrian';
    // Menentukan kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'id_antrian',
        'nomer_antrian',
        'status_antrian',
        'tanggal_antrian',
    ];


    public function pendaftaranPasien()
    {
        return $this->hasOne(PendaftaranPasien::class, 'id_antrian', 'id_antrian');
    }

}
