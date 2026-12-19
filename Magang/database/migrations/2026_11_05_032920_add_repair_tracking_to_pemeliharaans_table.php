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
        Schema::table('pemeliharaans', function (Blueprint $table) {
            $table->unsignedInteger('jumlah')->default(1)->after('biaya');
            $table->string('status')->default('Sudah Diperbaiki')->after('jumlah');
            $table->timestamp('repaired_at')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pemeliharaans', function (Blueprint $table) {
            $table->dropColumn(['jumlah', 'status', 'repaired_at']);
        });
    }
};
