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
    // Run `php artisan make:migration create_pendaftaranpasien_table` to create the migration file.

    public function up()
    {
        Schema::create('pendaftaranpasiens', function (Blueprint $table) {
            $table->string('id_pasien', 10)->primary(); // Define `id_pasien` as a varchar primary key
            $table->string('nama_pasien');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('pekerjaan');
            $table->string('no_telp');
            $table->text('alamat');
            $table->unsignedBigInteger('id_profile');
            $table->unsignedBigInteger('id_antrian');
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
        Schema::dropIfExists('pendaftaranpasien');
    }
};
