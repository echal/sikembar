<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('arsip_inaktif');

        Schema::create('arsip_inaktif', function (Blueprint $table) {
            $table->id();
            $table->string('unit_pengolah');
            $table->integer('nomor_urut');
            $table->string('jenis_arsip');
            $table->string('nomor_berkas', 100)->nullable();
            $table->string('kode_klasifikasi', 50);
            $table->text('uraian_informasi_arsip');
            $table->string('kurun_waktu', 100)->nullable();
            $table->integer('jumlah')->default(1);
            $table->string('satuan', 50)->default('Berkas');
            $table->enum('tingkat_perkembangan', ['Asli', 'Copy', 'Salinan'])->default('Asli');
            $table->enum('kondisi', ['Baik', 'Rusak Ringan', 'Rusak Berat'])->default('Baik');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_inaktif');
    }
};
