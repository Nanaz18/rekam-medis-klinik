<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'resep';
    protected $primaryKey = 'id_resep';
    protected $fillable = ['biaya_dokter', 'alergi_obat', 'tanggal_resep', 'status_resep', 'id_rekam_medis', 'obat_data'];

    public function rekamMedis()
    {
        return $this->belongsTo(RekamMedis::class, 'id_rekam_medis', 'id_rekam_medis');
    }


    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_resep');
    }

    public function obat()
    {
        return $this->belongsToMany(DataObat::class, 'resep', 'id_resep', 'id_obat')
            ->withPivot('jumlah');
    }

}

