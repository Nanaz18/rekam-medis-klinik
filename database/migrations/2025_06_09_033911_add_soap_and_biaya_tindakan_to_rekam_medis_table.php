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
        Schema::table('rekam_medis', function (Blueprint $table) {
            // Add SOAP fields (text type for potentially long descriptions)
            // Make them nullable in case older records don't have this data yet
            $table->text('subjective')->nullable()->after('tindakan');
            $table->text('objective')->nullable()->after('subjective');
            $table->text('assessment')->nullable()->after('objective');
            $table->text('plan')->nullable()->after('assessment');

            // Add biaya_tindakan (biaya tindakan) field
            // Use decimal for currency to avoid floating point issues
            $table->decimal('biaya_tindakan', 10, 2)->default(0.00)->after('keterangan'); // 10 total digits, 2 after decimal
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('rekam_medis', function (Blueprint $table) {
            // Drop the columns in reverse order of addition
            $table->dropColumn('biaya_tindakan');
            $table->dropColumn('plan');
            $table->dropColumn('assessment');
            $table->dropColumn('objective');
            $table->dropColumn('subjective');
        });
    }
};