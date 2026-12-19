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
            if (! Schema::hasColumn('barangs', 'barcode')) {
                $table->string('barcode')->nullable()->unique()->after('kode_barang');
            }
            if (! Schema::hasColumn('barangs', 'lead_time_days')) {
                $table->integer('lead_time_days')->default(7)->after('stok_minimum');
            }
            if (! Schema::hasColumn('barangs', 'safety_stock')) {
                $table->integer('safety_stock')->default(0)->after('lead_time_days');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn(['barcode', 'lead_time_days', 'safety_stock']);
        });
    }
};
