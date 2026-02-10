<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_usul_musnah', function (Blueprint $table) {
            $table->id();
            $table->string('unit_pengolah');
            $table->string('nomor_arsip', 100);
            $table->string('kode_klasifikasi', 50);
            $table->text('uraian_informasi_arsip');
            $table->string('kurun_waktu', 100)->nullable();
            $table->enum('tingkat_perkembangan', ['Asli', 'Copy'])->default('Asli');
            $table->integer('jumlah')->default(1);
            $table->enum('kondisi_berkas', ['Baik', 'Rusak Ringan', 'Rusak Berat'])->default('Baik');
            $table->string('nomor_definitif_boks', 100)->nullable();
            $table->string('lokasi_simpan')->nullable();
            $table->string('jangka_simpan')->nullable();
            $table->text('dasar_pertimbangan_pemusnahan')->nullable();
            $table->string('kategori_arsip')->nullable();
            $table->enum('status_usulan', ['Draft', 'Diusulkan', 'Disetujui'])->default('Draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_usul_musnah');
    }
};
