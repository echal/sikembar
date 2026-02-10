<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daftar_isi_berkas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daftar_berkas_id')->constrained('daftar_berkas')->cascadeOnDelete();
            $table->integer('nomor_item');
            $table->string('kode_klasifikasi', 50);
            $table->text('uraian_informasi_arsip');
            $table->date('tanggal')->nullable();
            $table->integer('jumlah')->default(1);
            $table->enum('klasifikasi_keamanan', ['Terbuka', 'Terbatas', 'Rahasia'])->default('Terbuka');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daftar_isi_berkas');
    }
};
