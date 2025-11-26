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
        Schema::create('surat_keputusans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->unique();
            $table->date('tanggal_surat'); // -> 'hari/tanggal'
            $table->string('penerima'); // -> 'penerima' (bisa individu atau grup)
            $table->string('perihal');
            $table->text('keterangan')->nullable();
            $table->string('file_surat')->nullable(); // File SK (PDF/DOCX)
            $table->string('status')->default('Draft'); // Draft, Ditetapkan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_keputusans');
    }
};
