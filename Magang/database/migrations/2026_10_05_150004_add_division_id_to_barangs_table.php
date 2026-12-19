<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->foreignId('division_id')->nullable()->after('id')->constrained('divisions')->onDelete('cascade');

            // Replace global unique on kode_barang with per-division composite unique
            $table->dropUnique(['kode_barang']);
            $table->unique(['kode_barang', 'division_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropUnique(['kode_barang', 'division_id']);
            $table->unique('kode_barang');
            $table->dropForeign(['division_id']);
            $table->dropColumn('division_id');
        });
    }
};
