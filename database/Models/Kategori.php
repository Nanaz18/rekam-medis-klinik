<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    
    protected $table = 'kategoris'; // Nama tabel
    // Tentukan kolom primary key jika tidak menggunakan default 'id'
    protected $primaryKey = 'id_kategori';

    // Tentukan kolom yang bisa diisi (mass assignable)
    protected $fillable = ['nama_kategori'];



    public function dataObat()
    {
        return $this->hasMany(DataObat::class, 'id_kategori', 'id_kategori'); // Relasi ke data_obat
    }
}
