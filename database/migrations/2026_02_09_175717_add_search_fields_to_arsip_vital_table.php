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
        Schema::table('arsip_vital', function (Blueprint $table) {
            $table->string('nomor_arsip', 100)->nullable()->after('unit_kerja');
            $table->string('jenis_arsip')->nullable()->after('nomor_arsip');
            $table->text('uraian')->nullable()->after('jenis_arsip');
            $table->year('tahun')->nullable()->after('uraian');
            $table->text('link_dokumen')->nullable()->after('dokumen_url');
        });
    }

    public function down(): void
    {
        Schema::table('arsip_vital', function (Blueprint $table) {
            $table->dropColumn(['nomor_arsip', 'jenis_arsip', 'uraian', 'tahun', 'link_dokumen']);
        });
    }
};
