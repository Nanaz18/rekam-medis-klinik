<?php
// app/Models/Pembayaran.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'total_pembayaran',
        'uang_kembalian',
        'jumlah_bayar',
        'id_resep',
    ];

    // Define the relationship with the Resep model
    public function resep()
    {
        return $this->belongsTo(Resep::class, 'id_resep');
    }

    
}
