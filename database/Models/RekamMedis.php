<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    protected $table = 'rekam_medis';
    protected $primaryKey = 'id_rekam_medis';
    protected $fillable = [
        'id_pasien',
        'tanggal_periksa',
        'berat_badan',
        'tensi_darah',
        'tinggi_badan',
        'buta_warna',
        'keluhan',
        'anamnesis',
        'diagnosa',
        'tindakan',
        'keterangan',
    ];

    // Tambahkan relasi ke model Resep
    public function resep()
    {
        return $this->hasOne(Resep::class, 'id_rekam_medis', 'id_rekam_medis');
    }
    // In RekamMedis model
    public function pasien()
    {
        return $this->belongsTo(PendaftaranPasien::class, 'id_pasien');
    }
    // Di model RekamMedis
    public function pendaftaranPasien()
    {
        return $this->belongsTo(PendaftaranPasien::class, 'id_pasien', 'id_pasien');
    }

    // Relationship to Pembayaran through Resep
    public function pembayaran()
    {
        return $this->hasOneThrough(Pembayaran::class, Resep::class, 'id_rekam_medis', 'id_resep', 'id_rekam_medis', 'id_resep');
    }
}
