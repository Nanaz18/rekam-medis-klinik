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
        'keluhan', // This should be subjective from old structure if keluhan is now subjective
        'anamnesis', // This should be objective from old structure if anamnesis is now objective
        'diagnosa',
        'tindakan',
        'keterangan',
        // Add the new fields here:
        'subjective',
        'objective',
        'assessment',
        'plan',
        'biaya_tindakan', // New field for action cost
    ];

    public function resep()
    {
        return $this->hasOne(Resep::class, 'id_rekam_medis', 'id_rekam_medis');
    }

    public function pasien()
    {
        return $this->belongsTo(PendaftaranPasien::class, 'id_pasien', 'id_pasien'); // Specify local and foreign keys for clarity
    }

    public function pendaftaranPasien()
    {
        // This seems to be a duplicate of the 'pasien' relationship, consider consolidating
        return $this->belongsTo(PendaftaranPasien::class, 'id_pasien', 'id_pasien');
    }

    public function pembayaran()
    {
        return $this->hasOneThrough(Pembayaran::class, Resep::class, 'id_rekam_medis', 'id_resep', 'id_rekam_medis', 'id_resep');
    }
}