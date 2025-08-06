<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_obat', function (Blueprint $table) {
            // Mengubah kolom agar bisa NULL
            $table->foreignId('id_kategori')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('data_obat', function (Blueprint $table) {
            // Opsi untuk mengembalikan jika diperlukan
            $table->foreignId('id_kategori')->nullable(false)->change();
        });
    }
};