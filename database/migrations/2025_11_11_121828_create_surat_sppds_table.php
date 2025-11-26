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
        Schema::create('surat_sppds', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_sppd')->unique();       // -> no SPPD
            $table->date('tanggal_surat');            // -> hari/tanggal
            $table->string('tujuan');                 // -> tujuan
            $table->text('maksud_perjalanan');        // -> maksud perjalanan
            $table->text('pegawai_diperintahkan');  // -> pegawai yang diperintahkan
            $table->string('lama_perjalanan');        // -> lama perjalanan
            $table->text('keterangan')->nullable();
            $table->string('status')->default('Draft'); // Draft, Selesai
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_sppds');
    }
};
