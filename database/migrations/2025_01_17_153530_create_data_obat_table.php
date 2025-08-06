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
    // database/migrations/xxxx_xx_xx_create_data_obat_table.php
    public function up()
    {
        Schema::create('data_obat', function (Blueprint $table) {
            $table->id('id_obat'); // Primary key untuk data_obat
            $table->string('nama_obat');
            $table->string('kandungan');
            $table->unsignedBigInteger('id_kategori'); // Menambahkan kolom id_kategori sebagai foreign key
            $table->integer('stock');
            $table->decimal('harga', 15, 2);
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
        Schema::dropIfExists('data_obat');
    }
};
