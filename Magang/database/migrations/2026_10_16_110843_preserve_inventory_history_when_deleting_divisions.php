<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('barang_requests', 'from_division_name')) {
            Schema::table('barang_requests', function (Blueprint $table) {
                $table->string('from_division_name')->nullable();
                $table->string('to_division_name')->nullable();
                $table->timestamp('received_at')->nullable();
            });
        }

        if (! Schema::hasColumn('barang_transfers', 'from_division_name')) {
            Schema::table('barang_transfers', function (Blueprint $table) {
                $table->string('from_division_name')->nullable();
                $table->string('to_division_name')->nullable();
            });
        }

        foreach (DB::table('divisions')->get(['id', 'name']) as $division) {
            DB::table('barang_requests')->where('from_division_id', $division->id)
                ->whereNull('from_division_name')->update(['from_division_name' => $division->name]);
            DB::table('barang_requests')->where('to_division_id', $division->id)
                ->whereNull('to_division_name')->update(['to_division_name' => $division->name]);
            DB::table('barang_transfers')->where('from_division_id', $division->id)
                ->whereNull('from_division_name')->update(['from_division_name' => $division->name]);
            DB::table('barang_transfers')->where('to_division_id', $division->id)
                ->whereNull('to_division_name')->update(['to_division_name' => $division->name]);
        }

        Schema::table('barangs', function (Blueprint $table) {
            $table->dropForeign(['division_id']);
        });
        Schema::table('barangs', function (Blueprint $table) {
            $table->foreign('division_id')->references('id')->on('divisions')->nullOnDelete();
        });

        Schema::table('barang_requests', function (Blueprint $table) {
            $table->dropForeign(['from_division_id']);
            $table->dropForeign(['to_division_id']);
            $table->dropForeign(['requester_id']);
        });
        Schema::table('barang_requests', function (Blueprint $table) {
            $table->foreignId('from_division_id')->nullable()->change();
            $table->foreignId('to_division_id')->nullable()->change();
            $table->foreignId('requester_id')->nullable()->change();
        });
        Schema::table('barang_requests', function (Blueprint $table) {
            $table->foreign('from_division_id')->references('id')->on('divisions')->nullOnDelete();
            $table->foreign('to_division_id')->references('id')->on('divisions')->nullOnDelete();
            $table->foreign('requester_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('barang_transfers', function (Blueprint $table) {
            $table->dropForeign(['from_division_id']);
            $table->dropForeign(['to_division_id']);
            $table->dropForeign(['user_id']);
        });
        Schema::table('barang_transfers', function (Blueprint $table) {
            $table->foreignId('from_division_id')->nullable()->change();
            $table->foreignId('to_division_id')->nullable()->change();
            $table->foreignId('user_id')->nullable()->change();
        });
        Schema::table('barang_transfers', function (Blueprint $table) {
            $table->foreign('from_division_id')->references('id')->on('divisions')->nullOnDelete();
            $table->foreign('to_division_id')->references('id')->on('divisions')->nullOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('stok_masuks', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
        Schema::table('stok_masuks', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
        });
        Schema::table('stok_masuks', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('stok_keluars', function (Blueprint $table) {
            $table->dropForeign(['petugas_id']);
        });
        Schema::table('stok_keluars', function (Blueprint $table) {
            $table->foreignId('petugas_id')->nullable()->change();
        });
        Schema::table('stok_keluars', function (Blueprint $table) {
            $table->foreign('petugas_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('pemeliharaans', function (Blueprint $table) {
            $table->dropForeign(['petugas_id']);
        });
        Schema::table('pemeliharaans', function (Blueprint $table) {
            $table->foreignId('petugas_id')->nullable()->change();
        });
        Schema::table('pemeliharaans', function (Blueprint $table) {
            $table->foreign('petugas_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropForeign(['division_id']);
        });
        Schema::table('barangs', function (Blueprint $table) {
            $table->foreign('division_id')->references('id')->on('divisions')->cascadeOnDelete();
        });

        Schema::table('barang_requests', function (Blueprint $table) {
            $table->dropForeign(['from_division_id']);
            $table->dropForeign(['to_division_id']);
            $table->dropForeign(['requester_id']);
        });
        Schema::table('barang_requests', function (Blueprint $table) {
            $table->foreign('from_division_id')->references('id')->on('divisions')->cascadeOnDelete();
            $table->foreign('to_division_id')->references('id')->on('divisions')->cascadeOnDelete();
            $table->foreign('requester_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('barang_transfers', function (Blueprint $table) {
            $table->dropForeign(['from_division_id']);
            $table->dropForeign(['to_division_id']);
            $table->dropForeign(['user_id']);
        });
        Schema::table('barang_transfers', function (Blueprint $table) {
            $table->foreign('from_division_id')->references('id')->on('divisions')->cascadeOnDelete();
            $table->foreign('to_division_id')->references('id')->on('divisions')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('stok_masuks', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
        Schema::table('stok_masuks', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('stok_keluars', function (Blueprint $table) {
            $table->dropForeign(['petugas_id']);
        });
        Schema::table('stok_keluars', function (Blueprint $table) {
            $table->foreign('petugas_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('pemeliharaans', function (Blueprint $table) {
            $table->dropForeign(['petugas_id']);
        });
        Schema::table('pemeliharaans', function (Blueprint $table) {
            $table->foreign('petugas_id')->references('id')->on('users')->cascadeOnDelete();
        });

        // Preserve nullable references and snapshots because deleted records cannot be reconstructed.
    }
};
