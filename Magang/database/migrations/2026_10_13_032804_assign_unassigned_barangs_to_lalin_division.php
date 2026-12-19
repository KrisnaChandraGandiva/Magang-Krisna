<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $divisionId = DB::table('divisions')->where('code', 'LALIN')->value('id');

        if ($divisionId === null) {
            return;
        }

        DB::table('barangs')
            ->whereNull('division_id')
            ->update(['division_id' => $divisionId]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Division ownership is intentionally retained on rollback.
    }
};
