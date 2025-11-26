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
        Schema::create('surat_keluars', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat'); // -> 'no'
            $table->date('tanggal_surat'); // -> 'hari/tanggal'
            $table->string('tujuan'); // Untuk di tabel (misal: Gubernur Jawa Barat)
            $table->text('alamat_penerima'); // -> 'alamat penerima'
            $table->string('perihal');
            $table->text('keterangan')->nullable();
            $table->string('status')->default('Draft'); // Misal: Draft, Terkirim
            $table->string('file_surat')->nullable(); // Path ke file
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_keluars');
    }
};
