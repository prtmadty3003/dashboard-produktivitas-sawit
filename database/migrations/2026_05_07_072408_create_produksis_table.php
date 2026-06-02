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
        Schema::create('produksis', function (Blueprint $table) {
            $table->id();
            
            // Kolom Tambahan untuk Produktivitas Sawit
            $table->string('nama_blok')->comment('Lokasi blok lahan sawit');
            $table->date('tanggal_panen')->comment('Tanggal pengambilan data');
            
            // Data Tonase (Produktivitas)
            // Menggunakan decimal(12,2) agar bisa menampung angka yang lebih besar untuk skala perusahaan
            $table->decimal('berat_tonase', 12, 2)->default(0)->comment('Berat dalam satuan Ton');
            $table->integer('jumlah_janjang')->default(0)->comment('Jumlah janjang buah');
            
            // Opsional: Jika ingin membedakan jenis produksi sesuai proposal (TBS/CPO/Kernel)
            // Anda bisa menambahkan kolom kategori atau membuat tabel terpisah nanti
            $table->enum('jenis_produk', ['TBS', 'CPO', 'Kernel'])->default('TBS');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produksis');
    }
};