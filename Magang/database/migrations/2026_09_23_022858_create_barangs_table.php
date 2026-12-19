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
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->unique();
            $table->string('nama_barang');
            $table->foreignId('kategori_id')->constrained('kategori_barangs')->onDelete('cascade');
            $table->foreignId('satuan_id')->constrained('satuans')->onDelete('cascade');
            $table->string('merek')->nullable();
            $table->decimal('harga_beli', 15, 2)->default(0);
            $table->integer('stok_minimum')->default(0);
            $table->integer('stok_akhir')->default(0);
            $table->enum('kondisi', ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Hilang'])->default('Baik');
            $table->enum('status', ['Di Gudang', 'Terpasang', 'Dalam Perbaikan', 'Dihapuskan'])->default('Di Gudang');
            $table->date('tanggal_expired')->nullable();
            $table->foreignId('lokasi_gudang_id')->nullable()->constrained('lokasi_gudangs')->onDelete('set null');
            $table->string('foto')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
