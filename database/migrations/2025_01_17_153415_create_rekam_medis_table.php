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
    // database/migrations/xxxx_xx_xx_create_rekam_medis_table.php
    public function up()
    {
        Schema::create('rekam_medis', function (Blueprint $table) {
            $table->id('id_rekam_medis');  // Primary key
            $table->string('id_pasien');
            $table->date('tanggal_periksa');
            $table->integer('berat_badan');
            $table->integer('tensi_darah');
            $table->integer('tinggi_badan');
            $table->enum('buta_warna', ['ya', 'tidak'])->default('tidak');
            $table->text('keluhan');
            $table->text('anamnesis');
            $table->text('diagnosa');
            $table->text('tindakan');
            $table->text('keterangan')->nullable();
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
        Schema::dropIfExists('rekam_medis');
    }
};
