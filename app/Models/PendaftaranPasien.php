<?php
// Run `php artisan make:model PendaftaranPasien` to create the model.

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftaranPasien extends Model
{
    use HasFactory;

    protected $table = 'pendaftaranpasiens';

    protected $primaryKey = 'id_pasien';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'id_pasien',
        'nama_pasien',
        'tanggal_lahir',
        'jenis_kelamin',
        'pekerjaan',
        'no_telp',
        'alamat',
        'id_profile',
        'id_antrian',
    ];


    public function antrian()
    {
        return $this->belongsTo(Antrian::class, 'id_antrian', 'id_antrian');
    }
    
    public function profile()
    {
        return $this->belongsTo(Profile::class, 'id_profile', 'id_profile');
    }

    
    public function rekamMedis()
    {
        return $this->hasOne(RekamMedis::class, 'id_pasien'); 
    }
    public function resep()
    {
        return $this->hasOne(Resep::class, 'id_rekam_medis', 'id_rekam_medis');
    }

    
}
