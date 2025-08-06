<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataObat extends Model
{
    protected $table = 'data_obat';
    protected $primaryKey = 'id_obat';
    protected $fillable = ['nama_obat', 'kandungan', 'id_kategori', 'stock', 'harga'];

    // App\Models\DataObat.php
    public function resep()
    {
        return $this->belongsToMany(Resep::class, 'resep', 'id_obat', 'id_resep')
            ->withPivot('jumlah');
    }
 
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori'); // Relasi ke tabel kategoris
    }
}
