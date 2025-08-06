<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    // database/migrations/xxxx_xx_xx_create_resep_table.php
    public function up()
    {
        Schema::create('resep', function (Blueprint $table) {
            $table->bigIncrements('id_resep');  // Primary key
            $table->decimal('biaya_dokter', 15, 2);
            $table->string('alergi_obat')->nullable();
            $table->date('tanggal_resep');
            $table->enum('status_resep', ['belum_dilayani', 'dilayani'])->default('belum_dilayani');
            $table->json('obat_data');  // Kolom JSON untuk menyimpan array obat, jumlah, dan signa
            $table->unsignedBigInteger('id_rekam_medis')->nullable();
            $table->timestamps();
        });
        
    }






    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('resep');
    }
};
