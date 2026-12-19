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
        if (! Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
                $table->string('user_name');
                $table->string('role_name')->nullable();
                $table->string('division_name')->nullable();
                $table->string('action_type');
                $table->text('description');
                $table->json('old_data')->nullable();
                $table->json('new_data')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
            });

            return;
        }

        foreach ([
            'action' => 'action_type',
            'old_values' => 'old_data',
            'new_values' => 'new_data',
        ] as $existingColumn => $newColumn) {
            if (Schema::hasColumn('activity_logs', $existingColumn) && ! Schema::hasColumn('activity_logs', $newColumn)) {
                Schema::table('activity_logs', function (Blueprint $table) use ($existingColumn, $newColumn) {
                    $table->renameColumn($existingColumn, $newColumn);
                });
            }
        }

        $columnsToAdd = array_diff(
            ['user_name', 'role_name', 'division_name'],
            Schema::getColumnListing('activity_logs')
        );

        if ($columnsToAdd !== []) {
            Schema::table('activity_logs', function (Blueprint $table) use ($columnsToAdd) {
                foreach ($columnsToAdd as $column) {
                    $table->string($column)->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('activity_logs')) {
            return;
        }

        foreach ([
            'action_type' => 'action',
            'old_data' => 'old_values',
            'new_data' => 'new_values',
        ] as $existingColumn => $legacyColumn) {
            if (Schema::hasColumn('activity_logs', $existingColumn) && ! Schema::hasColumn('activity_logs', $legacyColumn)) {
                Schema::table('activity_logs', function (Blueprint $table) use ($existingColumn, $legacyColumn) {
                    $table->renameColumn($existingColumn, $legacyColumn);
                });
            }
        }

        $columnsToDrop = array_intersect(
            ['user_name', 'role_name', 'division_name'],
            Schema::getColumnListing('activity_logs')
        );

        if ($columnsToDrop !== []) {
            Schema::table('activity_logs', function (Blueprint $table) use ($columnsToDrop) {
                $table->dropColumn($columnsToDrop);
            });
        }
    }
};
