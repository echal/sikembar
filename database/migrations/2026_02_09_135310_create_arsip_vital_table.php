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
        Schema::create('arsip_vital', function (Blueprint $table) {
            $table->id();
            $table->string('nama_instansi');
            $table->string('unit_kerja');
            $table->text('jenis_series_arsip');
            $table->string('media_simpan_rekam')->nullable();
            $table->string('media_simpan')->nullable();
            $table->integer('volume')->default(1);
            $table->string('kurun_waktu', 100)->nullable();
            $table->string('jangka_simpan')->nullable();
            $table->enum('status_hukum', ['Asli', 'Salinan'])->default('Asli');
            $table->string('lokasi_simpan')->nullable();
            $table->string('metode_pelindung')->nullable();
            $table->text('keterangan')->nullable();
            $table->text('dokumen_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arsip_vital');
    }
};
