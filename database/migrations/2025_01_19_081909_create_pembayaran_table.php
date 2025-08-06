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
    public function up()
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran'); // Primary key with auto_increment
            $table->unsignedInteger('total_pembayaran'); // Total payment amount
            $table->unsignedInteger('uang_kembalian');  // Change given
            $table->unsignedInteger('jumlah_bayar');     // Amount paid
            $table->unsignedBigInteger('id_resep');     // Foreign key to resep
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
        Schema::dropIfExists('pembayaran');
    }
};
