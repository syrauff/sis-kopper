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
        Schema::create('surat_telaahs', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->unique();     // -> no
            $table->date('tanggal_surat');          // -> hari/tanggal
            $table->string('jenis_kegiatan');
            $table->text('keterangan')->nullable();
            // $table->string('file_surat')->nullable();  
            $table->string('status')->default('Draft'); // Draft, Selesai
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_telaahs');
    }
};
