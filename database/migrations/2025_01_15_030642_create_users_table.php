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
        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');  // ID user
            $table->string('username');  // Username
            $table->string('password');  // Password
            $table->enum('role', ['resepsionist', 'admin', 'apoteker', 'dokter']);  // Role
            $table->unsignedBigInteger('id_profile');  // Foreign key untuk profile
            $table->foreign('id_profile')->references('id_profile')->on('profiles');  // Relasi dengan tabel profiles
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
        Schema::dropIfExists('users');
    }
};
