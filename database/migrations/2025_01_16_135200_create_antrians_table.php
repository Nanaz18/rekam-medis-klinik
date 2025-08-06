<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('antrians', function (Blueprint $table) {
            $table->id('id_antrian');  // Kolom primary key id_antrian
            $table->string('nomer_antrian');  // Kolom nomer_antrian
            $table->enum('status_antrian', ['menunggu', 'masuk', 'selesai']);  // Kolom status_antrian dengan enum
            $table->date('tanggal_antrian');  // Kolom tanggal_antrian
            $table->timestamps();  // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('antrians');
    }
};
