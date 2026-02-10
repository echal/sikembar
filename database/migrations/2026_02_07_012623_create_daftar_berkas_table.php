<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daftar_berkas', function (Blueprint $table) {
            $table->id();
            $table->year('tahun');
            $table->string('unit_pengolah');
            $table->string('kode_klasifikasi', 50);
            $table->string('nomor_berkas', 50);
            $table->text('uraian_berkas');
            $table->string('kurun_waktu', 100)->nullable();
            $table->integer('jumlah_berkas')->default(1);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daftar_berkas');
    }
};
