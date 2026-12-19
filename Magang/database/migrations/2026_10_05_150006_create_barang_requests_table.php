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
        Schema::create('barang_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique();
            $table->foreignId('from_division_id')->constrained('divisions')->onDelete('cascade');
            $table->foreignId('to_division_id')->constrained('divisions')->onDelete('cascade');
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('cascade');
            $table->foreignId('target_barang_id')->nullable()->constrained('barangs')->onDelete('set null');
            $table->integer('quantity');
            $table->text('reason');
            $table->enum('status', ['Menunggu', 'Disetujui', 'Ditolak', 'Dibatalkan', 'Selesai'])->default('Menunggu');
            $table->foreignId('requester_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('responder_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_requests');
    }
};
