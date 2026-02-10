<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('user_name');
            $table->string('unit_kerja')->nullable();
            $table->string('aksi', 50); // tambah, ubah, hapus, login, logout
            $table->string('modul', 50); // arsip_aktif, arsip_inaktif, arsip_vital, arsip_usul_musnah, user, unit_kerja
            $table->string('keterangan');
            $table->string('model_type')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->timestamps();

            $table->index(['modul', 'created_at']);
            $table->index('unit_kerja');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
