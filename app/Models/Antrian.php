<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    use HasFactory;

    protected $table = 'antrians';
    protected $primaryKey = 'id_antrian';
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
