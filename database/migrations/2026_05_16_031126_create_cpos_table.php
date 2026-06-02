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
       Schema::create('cpo', function (Blueprint $table) {
    $table->id();
    $table->string('kode_cpo')->unique();
    $table->date('tanggal');
    $table->string('afdeling');
    $table->string('blok');
    $table->decimal('jumlah_cpo', 12, 2);
    $table->string('satuan')->default('Ton');
    $table->enum('status_verifikasi', ['Menunggu', 'Disetujui', 'Ditolak'])->default('Menunggu');
    $table->foreignId('user_id')->constrained(); // Uploaded By
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cpos');
    }
};
