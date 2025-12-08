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
        Schema::create('surat_spts', function (Blueprint $table) {
            $table->id();
            $table->smallInteger('nomor_spt');       // -> no SPT
            $table->date('tanggal_surat');            // -> hari/tanggal
            $table->string('tujuan');
            $table->text('maksud_perjalanan');
            $table->text('pegawai_diperintahkan');  
            $table->string('lama_perjalanan');
            $table->text('keterangan')->nullable();  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_spts');
    }
};
